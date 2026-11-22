# Auditoría de seguridad y calidad · Make Up by Fletcher

Fecha: 22 de noviembre de 2026 · Modo: AUDITAR_Y_MEJORAR · Rama: `claude/wizardly-faraday-rrkg2d`
Base auditada: `75cbc28` · Cambios: `3e864e3`, `e4d9093`, `4a9180b`, `452fc49` (más este informe)

## 1. Resumen

Sitio público en PHP 8.3 puro, sin framework, con MariaDB/MySQL vía PDO y despliegue por archivos en Hostinger.
Desde que se retiraron el panel, los pagos y las reservas en base de datos, la superficie de ataque es pequeña:
no hay autenticación, cuentas ni carga de archivos, y las solicitudes no guardan datos personales (arman un texto y
redirigen a `wa.me`). Los controles base son sólidos: consultas preparadas, escape sistemático, CSP con nonce,
saneador por lista blanca, lista blanca de redirecciones y CSRF por sesión.

No se encontró ninguna vulnerabilidad explotable de severidad alta o crítica. Se corrigieron tres debilidades
de configuración y robustez y una de mantenibilidad; se añadieron 31 pruebas de regresión. El HTML generado de
las 14 rutas públicas es idéntico antes y después de los cambios.

## 2. Alcance

**Revisado (código propio completo):** `public/index.php`, `app/` (Kernel, Router, View, Http/*, Support/*,
Domain, Repositories, todos los controladores y las vistas que imprimen sin `e()`), `config/*`, `cron/*`,
`tests/*`, `tools/dev-router.php`, `.htaccess` de la raíz y de `public/`, `public/.user.ini`, `.gitignore`,
`composer.json` y `composer.lock`, y los módulos JS propios (`public/assets/js/*.js`) en busca de sumideros DOM.

**Excluido:** `vendor/` y `public/assets/vendor/` (GSAP, ScrollTrigger y Leaflet 1.9.4, código de terceros: se
revisaron sus versiones, no su código), imágenes y CSS, y las migraciones SQL históricas (solo se revisó la
existencia de tablas usadas).

**Limitaciones:**
- No se consultó producción. El `.env`, la topología (CDN o proxy delante) y los valores de PHP del servidor no se
  verificaron.
- No hay CI ni análisis estático (PHPStan/Psalm) en el repositorio.
- `composer audit` se ejecutó el 2026-11-22 contra la base de avisos de Packagist sobre `composer.lock`.

## 3. Mapa del sistema

| Pieza | Detalle |
|---|---|
| Entrada | `public/index.php` → `App\Kernel::handle()`: normaliza la ruta (rechaza caracteres de control, `\` y `//`), redirección canónica, Router, CSRF en POST, controlador, cabeceras de seguridad |
| Rutas | 17 en `config/routes.php`: páginas GET, `POST /reservar`, `POST /estudio-…/cotizar`, `GET /wa`, sitemap y robots |
| Datos | PDO con preparadas reales. Tablas leídas: `posts`, `services`; escritas: `metrics_daily` (contadores anónimos) |
| Sesión | Solo en páginas con formulario (token CSRF), en `storage/cache/sessions` |
| Integraciones | WhatsApp por enlace `wa.me` (sin API), GTM tras consentimiento, teselas de OpenStreetMap en el mapa |
| Cron | `respaldo.php` (volcado cifrado con libsodium y clave derivada de `APP_KEY`), `sitemap.php`, `migrate.php`; todos solo por CLI |
| Activos sensibles | `.env` (BD, `APP_KEY`), respaldos cifrados en `storage/backups`, logs |
| Límites de confianza | Navegador → PHP (formularios y consulta), BD → vistas (cuerpo de artículos saneado al mostrarse) |

## 4. Hallazgos

Severidad: crítica, alta, media o baja. Certeza: confirmado (con el método indicado), probable o pendiente.

| ID | Cat. | Sev. | Certeza | Hallazgo y evidencia | Estado |
|---|---|---|---|---|---|
| H1 | Seguridad | Media | Confirmado (prueba) | `app_key()` en `app/Support/helpers.php`: sin `APP_KEY` válida usaba `sha256('mubf-dev-key|'.BASE_PATH)` también en producción. Los respaldos (`cron/respaldo.php`) quedaban cifrados con una clave derivable de una ruta adivinable (`/home/u…/public_html`). Hace falta que falte la clave y que se filtre un respaldo. | Corregido y verificado |
| H2 | Seguridad | Media | Confirmado (prueba) | `config/app.php`: `APP_DEBUG=true` en producción activaba `display_errors` y la traza completa en la página 500 (`Kernel::handle`), con rutas y SQL. Depende de un error de configuración. | Corregido y verificado |
| H3 | Robustez | Media | Probable en producción, confirmado en local | `Session::start()` guarda en `storage/cache/sessions`, carpeta que no limpia ningún cron del sistema, y no fijaba `gc_probability`. Con el valor 0 (Debian/Ubuntu) los archivos se acumulan sin límite: cada visita a `/reservar` o `/estudio…` crea uno (había 310 en local). En hosting compartido agota la cuota de inodos. | Corregido y verificado (purga probada en carpeta aislada) |
| H4 | Mantenibilidad | Baja | Confirmado (lectura) | Reglas de reserva duplicadas como literales («2 días», «50 %», «1 día») en Inicio, Novias, Precios, Estudio y en el mensaje de error de la cotización, mientras la validación usa `config('app.booking')`. Si cambia la configuración, el texto miente. | Corregido y verificado (prueba con 5 días y 40 %) |
| H5 | Mantenibilidad | Baja | Confirmado (búsqueda y alcance) | Código muerto: `DiarioController::lowerToken()` (privado, sin llamadas) y `mask_phone()`/`mask_email()` (sin usos); docblock del Diario que hablaba de una guía con doble opt-in ya retirada. | Corregido |
| H6 | Seguridad | Baja | Confirmado (petición local) | `Request::isHttps()` y la regla HTTPS del `.htaccess` confían en `X-Forwarded-Proto` de cualquier cliente. Por HTTP con esa cabecera se obtiene HSTS y no se fuerza la redirección, pero solo afecta a la petición de quien la envía. Restringirlo exige conocer si Hostinger o su CDN terminan TLS delante. | Pendiente de verificación (topología) |
| H7 | Seguridad | Baja | Confirmado (búsqueda) | Sin límite de frecuencia en `POST /reservar` y `/cotizar`: `RateLimiter` existe pero nadie lo usa, y `config('app.security.form_rate_limit')` y `form_min_seconds` están declarados sin efecto. El abuso solo infla los contadores `booking_submits`/`quotes` y crea sesiones; no se guardan datos. | Propuesto (decisión de negocio) |
| H8 | Dependencias | Baja | Confirmado | `phpmailer/phpmailer 6.9.3` sigue en `composer.json` sin ningún uso (se retiró el correo). `composer audit` (2026-11-22): sin avisos. Es superficie innecesaria y mantenimiento extra. | Propuesto |
| H9 | Secretos | Baja | Confirmado (inspección con valores redactados) | El `.env` local conserva variables de integraciones retiradas (`WOMPI_*`, `MAIL_*`, `OWNER_EMAIL`, `PARTNER_EMAIL`). No están en git (`.gitignore`, `git ls-files`). Si el `.env` de producción también las tiene, sobran. | Pendiente (acción del responsable) |
| H10 | Funcional | Baja | Confirmado (lectura) | Horizonte de fechas inconsistente: la cotización del Estudio acepta hasta 2 años y Reservar hasta `max_days_ahead` (540 días). | Propuesto (decisión de negocio) |
| H11 | Configuración | Baja | Confirmado | La CSP permite `img-src https:` (cualquier origen), necesario hoy por las teselas OSM y GTM. Se podría limitar a `tile.openstreetmap.org` y los dominios de Google tras probar las etiquetas de GTM. | Propuesto (opcional) |
| H12 | Mantenibilidad | Baja | Confirmado (búsqueda) | Métodos sin uso tras la simplificación: `phone_display()`, `Request::ip/referer/int`, `Session::flash/regenerate/destroy/forget`, `Metrics::totals`, `Db::insert`, la clase `RateLimiter` y `composer.json` → «description» desactualizada. No se borraron por ser API genérica que puede reutilizarse si se cablea H7. | Propuesto |
| H13 | Proceso | Baja | Confirmado | Sin CI ni análisis estático: las pruebas solo se ejecutan a mano. | Propuesto |

Controles verificados sin hallazgos:
- SQL: todas las consultas son preparadas; los `LIMIT` se acotan con `min()`/`max()`.
- XSS en vistas: todas las salidas sin `e()` son valores internos (enteros, SVG fijos o el cuerpo ya saneado).
- Saneador del diario: 13 vectores probados.
- Redirecciones: lista blanca más rechazo de `//`, `\` y caracteres de control.
- Traversal: `View::partial`, `Config::get` y el router de desarrollo.
- JS: no hay sumideros `innerHTML` ni `eval` con datos externos.
- `.htaccess`: bloqueo de `app/`, `config/`, `storage/`, archivos ocultos y `.sql/.log/.md`.
- Cron: solo CLI.

## 5. Cambios realizados

| Commit | Archivos | Motivo |
|---|---|---|
| `3e864e3` | `app/Support/helpers.php`, `config/app.php` | H1 y H2: fallar en cerrado en producción. Fuera de producción el comportamiento no cambia. |
| `e4d9093` | `app/Http/Session.php` | H3: `session.gc_probability=1`, `gc_divisor=100`. |
| `4a9180b` | Controladores Estudio, Inicio, Novias y Diario; vistas estudio, novias y servicios; `helpers.php` | H4 y H5. Texto visible idéntico con la configuración actual. |
| `452fc49` | `tests/HardeningTest.php` | 31 pruebas de regresión: saneador, producción, cotización (válida y 4 rechazos), anticipación, redirección canónica, traversal de vistas y textos desde la configuración. |

Cambio de comportamiento intencional: con `APP_ENV=production` y sin `APP_KEY` válida, `php cron/respaldo.php`
ahora termina con error en vez de crear un respaldo débil. Antes del próximo despliegue conviene confirmar que el
`.env` de producción tiene `APP_KEY` (32 bytes en base64).

## 6. Validación

| Comando | Resultado |
|---|---|
| `php -l` sobre los archivos PHP versionados (72 en la base, 73 con la prueba nueva) | Sin errores (antes y después) |
| `node --check public/assets/js/*.js` | Sin errores |
| `php tests/run.php` | Base: 1 suite en verde. Final: 2 suites en verde (SecurityTest y HardeningTest) |
| Prueba de mutación: código original con las pruebas nuevas | Fallan las 3 pruebas que cubren H1, H2 y H4; con las correcciones pasan |
| Comparación de HTML de 14 rutas antes y después (sin nonce ni token) | Idéntico |
| Purga de sesiones con `Session::start()` en carpeta aislada (30 archivos vencidos) | 30 purgados |
| `composer validate` / `composer audit --locked` (2026-11-22) | Válido (aviso por versión exacta) / sin avisos |
| Petición local con `X-Forwarded-Proto: https` por HTTP | Devuelve HSTS (confirma H6) |

Pendiente: no se pudo comprobar en producción la configuración de PHP (`gc_probability`), el `.env` ni la topología TLS.

## 7. Riesgos residuales y siguientes acciones (por impacto)

1. **Confirmar `APP_KEY` en el `.env` de producción** antes de desplegar `3e864e3`, para que el respaldo nocturno no falle. Guardar la clave fuera del servidor junto a los respaldos.
2. **H9:** quitar del `.env` de producción las variables de Wompi y correo y revocar esas credenciales en sus paneles si siguen activas.
3. **H6:** averiguar si Hostinger o su CDN terminan TLS delante del sitio. Si no hay proxy, confiar en `X-Forwarded-Proto` solo con una opción `app.trusted_proxy`; si lo hay, dejarlo como está.
4. **H7:** decidir si se limita la frecuencia de los formularios. Opción mínima: cablear `RateLimiter` con `form_rate_limit` solo para los envíos válidos, teniendo en cuenta que en redes móviles muchas clientas comparten IP. Si no se quiere límite, borrar la configuración engañosa.
5. **H8 y H12:** retirar PHPMailer (`composer remove phpmailer/phpmailer`) y el código sin uso en un lote propio, con `composer dump-autoload` y despliegue de `vendor/` completo.
6. **H10:** unificar el horizonte de fechas (Estudio y Reservar) en `max_days_ahead`.
7. **H13:** añadir un flujo de CI (lint, `php tests/run.php` con MariaDB de servicio) y PHPStan a nivel bajo.
8. **H11:** acotar `img-src` cuando se revisen las etiquetas de GTM.

Una revisión estática y estas pruebas no garantizan la ausencia total de fallos. Lo que queda pendiente se lista arriba.
