<?php
declare(strict_types=1);

/**
 * Regresión de la auditoría de noviembre de 2026 (AUDITORIA_PROYECTO.md). Contra la BD local:
 *   php tests/HardeningTest.php
 * Cubre: saneador del diario frente a XSS, clave de respaldos y modo debug en producción (fallan en cerrado),
 * cotización del Estudio (caso válido y rechazos), redirección canónica y reglas de reserva desde la configuración.
 */

define('TESTING', true);
require dirname(__DIR__) . '/app/bootstrap.php';

use App\Http\Csrf;
use App\Http\Request;
use App\Kernel;
use App\Support\Config;
use App\Support\HtmlSanitizer;

if (config('app.env') === 'production') {
    fwrite(STDERR, "No se ejecuta en producción.\n");
    exit(1);
}

$fails = 0;
$check = static function (string $name, bool $ok) use (&$fails): void {
    echo ($ok ? 'OK    ' : 'FALLO ') . $name . "\n";
    if (!$ok) {
        $fails++;
    }
};
$srv = static fn(): array => ['REMOTE_ADDR' => '10.8.0.' . random_int(1, 254), 'HTTP_USER_AGENT' => 'HardeningTest'];

// 1. Saneador del diario: nada ejecutable sobrevive
$cases = [
    'script' => '<p>a</p><script>alert(1)</script>',
    'onerror' => '<img src="/assets/x.jpg" onerror="alert(1)">',
    'javascript:' => '<a href="javascript:alert(1)">x</a>',
    'javascript: con entidad' => '<a href="jav&#x09;ascript:alert(1)">x</a>',
    'mayúsculas' => '<a href="JAVASCRIPT:alert(1)">x</a>',
    'data:' => '<a href="data:text/html,<script>alert(1)</script>">x</a>',
    'svg' => '<svg><script>alert(1)</script></svg>',
    'style' => '<p style="background:url(javascript:alert(1))">x</p>',
    'iframe' => '<iframe src="https://evil.example"></iframe>',
    'img externa' => '<img src="https://evil.example/x.png">',
    'img traversal' => '<img src="/assets/../.env">',
    'protocolo relativo' => '<a href="//evil.example">x</a>',
    'barra invertida' => '<a href="/\\evil.example">x</a>',
];
foreach ($cases as $name => $html) {
    $out = HtmlSanitizer::clean($html);
    $bad = (bool) preg_match('/<script|onerror|javascript:|data:|<svg|style=|<iframe|evil\.example|\.\.\//i', $out);
    $check("saneador elimina {$name}", !$bad);
}
$out = HtmlSanitizer::clean('<p>Ver <a href="https://example.org/a">guía</a> y <a href="/precios-maquillaje-bucaramanga">precios</a></p>');
$check('saneador conserva enlaces legítimos y marca los externos', str_contains($out, 'href="/precios-maquillaje-bucaramanga"') && str_contains($out, 'rel="noopener nofollow"'));

// 2. Producción falla en cerrado: sin APP_KEY válida no hay clave derivable; debug siempre apagado
$probe = static function (string $code, array $env): string {
    $cmd = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg('define("BASE_PATH", ' . var_export(BASE_PATH, true) . '); require BASE_PATH . "/app/bootstrap.php"; ' . $code);
    $prefix = '';
    foreach ($env as $k => $v) {
        $prefix .= $k . '=' . escapeshellarg($v) . ' ';
    }
    return trim((string) shell_exec('env ' . $prefix . $cmd . ' 2>&1'));
};
$check('app_key() sin APP_KEY válida en producción → excepción',
    $probe('try { app_key(); echo "derivada"; } catch (RuntimeException) { echo "cerrado"; }', ['APP_ENV' => 'production', 'APP_KEY' => 'no-es-base64-de-32-bytes']) === 'cerrado');
$check('app_key() en desarrollo sigue funcionando sin APP_KEY válida',
    $probe('echo strlen(app_key());', ['APP_ENV' => 'local', 'APP_KEY' => 'corta']) === '32');
$check('APP_DEBUG=true se ignora en producción',
    $probe('var_export(config("app.debug"));', ['APP_ENV' => 'production', 'APP_DEBUG' => 'true']) === 'false');
$check('APP_DEBUG=true se respeta fuera de producción',
    $probe('var_export(config("app.debug"));', ['APP_ENV' => 'local', 'APP_DEBUG' => 'true']) === 'true');

// 3. Cotización del Estudio: caso válido → WhatsApp; rechazos se quedan en el formulario
$_SESSION = [];
$tok = Csrf::token();
$post = static fn(array $data): App\Http\Response => Kernel::handle(new Request('POST', '/estudio-maquillaje-floridablanca/cotizar', [], $data + ['_token' => $tok], $srv(), []));
$valid = ['nombre' => 'Laura Prueba', 'fecha' => gmdate('Y-m-d', time() + 86400 * 20), 'hora' => '09:30', 'servicio' => 'social', 'lugar' => 'giron', 'mensaje' => 'Piel mixta'];
$r = $post($valid);
$loc = $r->headers()['Location'] ?? '';
$text = rawurldecode((string) parse_url($loc, PHP_URL_QUERY));
$check('cotización válida → 303 a wa.me', $r->status() === 303 && str_starts_with($loc, 'https://wa.me/'));
$check('el mensaje lleva servicio, lugar con tarifa, nombre y nota', str_contains($text, 'Social o grado') && str_contains($text, 'Girón · + 35.000 COP') && str_contains($text, 'Laura Prueba') && str_contains($text, 'Piel mixta'));
$check('servicio fuera de la lista → 422', $post(['servicio' => 'gratis'] + $valid)->status() === 422);
$check('lugar fuera de la lista → 422', $post(['lugar' => 'luna'] + $valid)->status() === 422);
$check('fecha imposible → 422', $post(['fecha' => '2026-02-31'] + $valid)->status() === 422);
$check('hora fuera de formato → 422', $post(['hora' => '25:00'] + $valid)->status() === 422);
Config::set('app.booking.min_days_ahead', 30);
$r = $post($valid); // 20 días < 30
$check('la anticipación mínima sale de la configuración (validación y mensaje)', $r->status() === 422 && str_contains($r->body(), 'mínimo 30 días'));
Config::set('app.booking.min_days_ahead', 2);

// 4. Redirección canónica: solo a la misma ruta interna y conserva la consulta
$r = Kernel::handle(new Request('GET', '/precios-maquillaje-bucaramanga/', ['a' => '1'], [], $srv(), []));
$check('barra final → 301 a la ruta sin barra con su consulta', $r->status() === 301 && ($r->headers()['Location'] ?? '') === '/precios-maquillaje-bucaramanga?a=1');
foreach (['//evil.example/', '/\\evil.example/'] as $p) {
    $r = Kernel::handle(new Request('GET', $p, [], [], $srv(), []));
    $check('ruta ' . json_encode($p) . ' nunca redirige fuera', $r->status() === 404 && !isset($r->headers()['Location']));
}

// 5. Las vistas no aceptan rutas fuera de app/Views
$threw = false;
try {
    App\View::partial('../../.env');
} catch (InvalidArgumentException) {
    $threw = true;
}
$check('View::partial rechaza rutas con «..»', $threw);

// 6. Textos de reserva visibles siguen la configuración (una sola fuente de verdad)
Config::set('app.booking.deposit_percent', 40);
Config::set('app.booking.min_days_ahead', 5);
$home = Kernel::handle(new Request('GET', '/', [], [], $srv(), []))->body();
$precios = Kernel::handle(new Request('GET', '/precios-maquillaje-bucaramanga', [], [], $srv(), []))->body();
$check('Inicio muestra el abono y la anticipación de la configuración', str_contains($home, 'abono del 40 %') && str_contains($home, 'Mínimo con 5 días') && !str_contains($home, 'abono del 50 %'));
$check('Precios muestra el abono y la anticipación de la configuración', str_contains($precios, 'abono del 40 %') && str_contains($precios, 'mínimo 5 días'));
Config::set('app.booking.deposit_percent', 50);
Config::set('app.booking.min_days_ahead', 2);

echo $fails === 0 ? "\nTodas las pruebas de endurecimiento pasaron.\n" : "\n{$fails} prueba(s) de endurecimiento fallaron.\n";
exit($fails === 0 ? 0 : 1);
