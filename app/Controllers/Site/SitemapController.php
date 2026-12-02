<?php
declare(strict_types=1);

namespace App\Controllers\Site;

use App\Controllers\Controller;
use App\Http\Request;
use App\Http\Response;
use App\Support\Db;

/** /sitemap.xml dinámico y /robots.txt (§12.4). */
final class SitemapController extends Controller
{
    private const PRIORITY = [
        'home' => '1.0', 'novias' => '0.9', 'servicios' => '0.9', 'quinceaneras' => '0.9', 'grados' => '0.9', 'domicilio' => '0.8', 'cursos' => '0.8', 'estudio' => '0.8',
        'tienda' => '0.7', 'portafolio' => '0.7', 'diario' => '0.6', 'privacidad' => '0.2', 'terminos' => '0.2',
    ];

    public function sitemap(Request $request): Response
    {
        $urls = [];
        foreach ((array) config('seo', []) as $key => $page) {
            // Reservar arma un mensaje de WhatsApp y la tienda está en «próximamente»: no se indexan
            if (in_array($key, ['reservar', 'tienda'], true) || !isset($page['path'])) {
                continue;
            }
            $urls[] = ['key' => $key, 'loc' => url($page['path']), 'priority' => self::PRIORITY[$key] ?? '0.5', 'lastmod' => self::lastmod($key)];
        }

        try {
            $latest = null;
            foreach (Db::all("SELECT slug, COALESCE(updated_at, published_at) AS mod_at FROM posts WHERE status = 'publicado' AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC") as $p) {
                $mod = $p['mod_at'] ? gmdate('Y-m-d', (int) strtotime($p['mod_at'] . ' UTC')) : null;
                $latest = max($latest ?? '', $mod ?? '') ?: null;
                $urls[] = ['loc' => url('/diario/' . $p['slug']), 'priority' => '0.6', 'lastmod' => $mod];
            }
            // El índice del diario cambia cuando cambia su artículo más reciente
            foreach ($urls as &$u) {
                if (($u['key'] ?? '') === 'diario' && $latest !== null) {
                    $u['lastmod'] = max((string) $u['lastmod'], $latest);
                }
            }
            unset($u);
        } catch (\Throwable $e) {
            app_log('warning', 'Sitemap sin BD: ' . $e->getMessage());
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>'
                . ($u['lastmod'] ? '<lastmod>' . $u['lastmod'] . '</lastmod>' : '')
                . '<priority>' . $u['priority'] . '</priority></url>' . "\n";
        }
        $xml .= '</urlset>' . "\n";

        return Response::text($xml, 'application/xml')->header('Cache-Control', 'public, max-age=3600');
    }

    /** Vistas de cada página: su fecha de modificación es la de la página (para que Google priorice el rastreo). */
    private const VIEWS = [
        'home' => ['site/home', 'Site/HomeController'], 'novias' => ['site/novias', 'Site/NoviasController'],
        'servicios' => ['site/servicios', 'Site/ServiciosController'], 'cursos' => ['site/cursos', 'Site/CursosController'],
        'portafolio' => ['site/portafolio', 'Site/PortafolioController'], 'estudio' => ['site/estudio', 'Site/EstudioController'],
        'diario' => ['site/diario', 'Site/DiarioController'],
        'quinceaneras' => ['site/landing', 'Site/LandingController'], 'grados' => ['site/landing', 'Site/LandingController'],
        'domicilio' => ['site/landing', 'Site/LandingController'], 'privacidad' => ['site/legal-privacidad'], 'terminos' => ['site/legal-terminos'],
    ];

    private static function lastmod(string $key): ?string
    {
        $files = [];
        foreach (self::VIEWS[$key] ?? [] as $i => $f) {
            $files[] = BASE_PATH . ($i === 0 ? '/app/Views/' . $f . '.php' : '/app/Controllers/' . $f . '.php');
        }
        $times = array_filter(array_map(static fn(string $f): int|false => @filemtime($f), $files));
        return $times ? gmdate('Y-m-d', max($times)) : null;
    }

    /**
     * /llms.txt (formato llmstxt.org): resumen del negocio para motores de IA (ChatGPT, Perplexity, Gemini…).
     * Se arma con el catálogo y la configuración vigentes para que precios y tarifas nunca queden desactualizados.
     */
    public function llms(Request $request): Response
    {
        $b = config('app.business');
        $bk = config('app.booking');
        $cop = static fn(int $v): string => money($v);
        $packs = \App\Domain\Catalog::packs();
        $courses = \App\Domain\Catalog::courses();
        $fees = (array) ($bk['home_fees'] ?? []);
        asort($fees);
        $link = static fn(string $label, string $path, string $note = ''): string => '- [' . $label . '](' . url($path) . ')' . ($note !== '' ? ': ' . $note : '');

        $l = [];
        $l[] = '# ' . $b['legal_name'];
        $l[] = '';
        $l[] = '> Maquilladora profesional en Bucaramanga y Floridablanca (Santander, Colombia). '
            . 'Maquillaje de novia, quinceañera, grados y eventos sociales, en estudio o a domicilio, y cursos de maquillaje. '
            . 'Creadora: ' . $b['owner'] . '. Acabado natural y duradero. Solo maquillaje (no hacemos peinados). Todo se reserva por WhatsApp.';
        $l[] = '';
        $l[] = '- Estudio: ' . $b['address'] . ', ' . $b['city'] . ', ' . $b['region'] . ', Colombia. ' . $b['hours_text'] . '.';
        $l[] = '- Zona de servicio a domicilio: ' . implode(', ', $b['area_served']) . '.';
        $l[] = '- WhatsApp y teléfono: ' . $b['phone_display'] . ' · Correo: ' . $b['email'];
        $l[] = '- Instagram: ' . $b['instagram'];
        if (!empty($b['gbp_url'])) {
            $l[] = '- Google Maps: ' . $b['gbp_url'];
        }
        $l[] = '';
        $l[] = '## Servicios y precios ' . gmdate('Y') . ' (COP, por persona)';
        $l[] = '';
        foreach ($packs as $p) {
            $l[] = '- ' . $p['name'] . ': ' . $cop((int) $p['price']) . '. Incluye: ' . implode('; ', $p['includes']) . '.';
        }
        if ($fees !== []) {
            $l[] = '- Domicilio (adicional al servicio, zona urbana): '
                . implode(', ', array_map(static fn(string $t, int $v): string => $t . ' ' . money($v), array_keys($fees), $fees))
                . '. En el estudio no tiene costo. Áreas rurales y fincas a convenir.';
        }
        $l[] = '';
        $l[] = '## Cursos (en el estudio de Floridablanca)';
        $l[] = '';
        foreach ($courses as $c) {
            $l[] = '- ' . $c['name'] . ': ' . $cop((int) $c['price']) . (isset($c['format']) ? ' (' . $c['format'] . ')' : '') . '.';
        }
        $l[] = '';
        $l[] = '## Reservas';
        $l[] = '';
        $l[] = '- Mínimo ' . (int) $bk['min_days_ahead'] . ' días de anticipación; la fecha se separa con un abono del ' . (int) $bk['deposit_percent'] . ' % (Nequi o Bancolombia).';
        $l[] = '- Si no puedes asistir, se reagenda; el abono no es reembolsable. Cambios con ' . (int) $bk['change_notice_days'] . ' día de anticipación.';
        $l[] = '- Temporada alta: octubre a diciembre (bodas y grados).';
        $l[] = '';
        $l[] = '## Páginas';
        $l[] = '';
        $l[] = $link('Maquillaje de novia en Bucaramanga', '/maquillaje-de-novia-bucaramanga', 'Pack 3 con prueba previa, dos propuestas, video reel y extra fijación');
        $l[] = $link('Maquillaje para quinceañeras', '/maquillaje-para-quinceaneras-bucaramanga');
        $l[] = $link('Maquillaje para grados', '/maquillaje-para-grados-bucaramanga');
        $l[] = $link('Maquillaje a domicilio (tarifas por municipio)', '/maquillaje-a-domicilio-bucaramanga');
        $l[] = $link('Precios de maquillaje 2026', '/precios-maquillaje-bucaramanga', 'comparación de los tres packs');
        $l[] = $link('Cursos de maquillaje en Bucaramanga', '/cursos-de-maquillaje-bucaramanga');
        $l[] = $link('Estudio en Floridablanca', '/estudio-maquillaje-floridablanca', 'dirección y cómo llegar');
        $l[] = $link('Portafolio', '/portafolio');
        $l[] = $link('Términos, reservas y abonos', '/terminos');
        try {
            $posts = Db::all("SELECT slug, title, meta_description FROM posts WHERE status = 'publicado' AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC LIMIT 20");
            if ($posts !== []) {
                $l[] = '';
                $l[] = '## Guías del diario';
                $l[] = '';
                foreach ($posts as $p) {
                    $l[] = $link((string) $p['title'], '/diario/' . $p['slug'], (string) $p['meta_description']);
                }
            }
        } catch (\Throwable $e) {
            app_log('warning', 'llms.txt sin BD: ' . $e->getMessage());
        }

        return Response::text(implode("\n", $l) . "\n", 'text/plain')->header('Cache-Control', 'public, max-age=3600');
    }

    public function robots(Request $request): Response
    {
        $lines = ['User-agent: *'];
        if (config('app.env') !== 'production') {
            $lines[] = 'Disallow: /';
        } else {
            foreach (['/wa'] as $p) {
                $lines[] = 'Disallow: ' . $p;
            }
            $lines[] = 'Allow: /';
        }
        $lines[] = '';
        $lines[] = 'Sitemap: ' . url('/sitemap.xml');
        return Response::text(implode("\n", $lines) . "\n")->header('Cache-Control', 'public, max-age=3600');
    }
}
