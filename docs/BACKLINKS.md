# Plan de backlinks y citas gratuitas · Make Up by Fletcher

**Fecha:** 6 de diciembre de 2026.

**Fuentes:**
- DataForSEO Backlinks: perfil del dominio y de 8 competidores locales.
- Investigación web de plataformas colombianas, cada una visitada ese día.

Lo marcado como «no verificado» no se pudo comprobar en la web de la plataforma: muchas bloquean las consultas automáticas.

---

## 1. Punto de partida

| | Dominios que enlazan | Calidad |
|---|---|---|
| **maquillajebucaramanga.com** | 2 | Ninguno útil: un casino spam (`lancelot88-lucky.xyz`, nofollow) y una herramienta SEO (`rankvance.com`) |
| Color Club, Daniela Flórez, Karends, Lenis Elles, Marlene, Euroestetika, So Beauty, Freya Divina | 0 a 536 | Casi todo spam (granjas de enlaces, casinos, subdominios hackeados). Solo hay 6 fuentes limpias y replicables, todas directorios |

**Conclusión:**
- Nadie en el nicho local ha trabajado sus enlaces. Con 10 a 15 perfiles bien hechos y 2 o 3 enlaces locales reales, Fletcher tendría el mejor perfil de enlaces de las maquilladoras de Bucaramanga.
- **Ningún competidor tiene enlaces de bodas, medios o proveedores**, y ese es el hueco que más aporta.
- El enlace del casino no requiere acción: Google ignora este tipo de spam. Solo conviene vigilarlo cuando esté verificada la propiedad en Search Console (Enlaces → Sitios externos).

---

## 2. Datos idénticos para todas las fichas (NAP)

Copiar **siempre igual**: Google cruza estos datos entre plataformas y cualquier diferencia resta confianza.

| Campo | Valor |
|---|---|
| Nombre | Make Up by Fletcher |
| Categoría | Maquillador/a (Make-up artist). Secundarias: salón de belleza; escuela o cursos de maquillaje |
| Dirección | Calle 200 #12-290, Floridablanca, Santander, 681004, Colombia |
| Área de servicio | Bucaramanga, Floridablanca, Piedecuesta, Girón |
| Horario | Con cita previa (definir franjas reales y usar las mismas en todas partes) |
| Teléfono / WhatsApp | +57 316 191 0936 |
| Correo | makeupbyfletcher@gmail.com |
| Web | https://maquillajebucaramanga.com/ (añadir UTM, ver abajo) |
| Instagram | https://www.instagram.com/makeupbyfletcher/ |
| TikTok | https://www.tiktok.com/@makeupbyfletcher |
| Facebook | https://www.facebook.com/makeupbyfletcher |
| Responsable | María Paula Fletcher |

**UTM por plataforma**, para medir en GA4 qué ficha trae visitas:
`https://maquillajebucaramanga.com/?utm_source=NOMBRE&utm_medium=referral&utm_campaign=citas`, donde `NOMBRE` es `matrimonio`, `bing`, `gestabiz`, `cylex`, etc. En Google Business usar `utm_source=gbp&utm_medium=organic`, como dice `docs/DESPLIEGUE.md`.

### Descripción corta (≤ 160 caracteres)
> Maquilladora profesional en Bucaramanga y Floridablanca: novias, quinceañeras, grados y eventos. Estudio y domicilio. Cursos de automaquillaje.

### Descripción larga
> Make Up by Fletcher es el estudio de maquillaje profesional de María Paula Fletcher en Floridablanca, Santander. Maquillamos novias, quinceañeras, grados y eventos sociales con un acabado natural y duradero, en el estudio o a domicilio en Bucaramanga, Floridablanca, Piedecuesta y Girón. El pack de novias y quinceañeras incluye prueba previa con dos propuestas, skin care, video reel de la preparación y extra fijación. También dictamos cursos de automaquillaje y de maquillaje profesional. Solo maquillaje: no hacemos peinados. Agenda por WhatsApp con mínimo 2 días de anticipación. Precios y tarifas de domicilio en maquillajebucaramanga.com.

Las fotos de cada ficha deben ser propias (las mismas de la web): estudio, María Paula trabajando y resultados por servicio.

---

## 3. Plan por fases

### Fase 1 · Esta semana: fichas de mapa (base del SEO local y del GEO)

| # | Plataforma | Gratis | Enlace a la web | Registro | Por qué |
|---|---|---|---|---|---|
| 1 | **Google Business Profile**: **corregir** la ficha existente (cid 4101305735757453095) | Sí | Sí (campo «Sitio web») | https://business.google.com/ | Hoy tiene la categoría «Tienda de belleza y salud», enlaza a Instagram y tiene 1 reseña. Es lo que ChatGPT usa para recomendar maquilladoras en Bucaramanga |
| 2 | **Bing Places for Business** | Sí | Sí | https://www.bing.com/forbusiness/ | Desde oct-2025 importa y verifica desde Google Business. **ChatGPT y Copilot usan el índice de Bing** |
| 3 | **Apple Business** (Maps) | Sí, la gestión de ubicación | Sí (no verificado) | https://business.apple.com/ | Disponible en Colombia (support.apple.com/126603). Alimenta Apple Maps y Siri |
| 4 | Foursquare | Sí | Sí | https://foursquare.com/add-place | Alimenta otras apps y servicios de mapas |

Al terminar, añadir la URL de Bing Places y la de Apple al `sameAs` del JSON-LD (`config/app.php` → `business`).

### Fase 2 · Semanas 1–2: bodas y reservas (el hueco que nadie ocupa)

| # | Plataforma | Gratis | Enlace a la web | Registro | Notas |
|---|---|---|---|---|---|
| 5 | **Matrimonio.com.co** (red Bodas.net; Zankyou Colombia ahora redirige aquí) | Ficha básica gratis en la red (no verificado para .co); Premium de pago | No verificado | Patrón de la red: https://www.matrimonio.com.co/emp-Acceso.php (no verificado) | Activo, con categoría «Belleza novias» por ciudad y competidoras de Bucaramanga ya listadas. ~557 000 visitas/mes (Semrush). **El de mayor valor para «maquillaje de novia Bucaramanga».** Pedir reseñas a las novias también aquí |
| 6 | **Gestabiz** | **Sí: plan Gratis** (50 citas/mes, sin tarjeta) | Perfil propio; enlace externo no verificado | https://gestabiz.com/co/register | Software colombiano con directorio por ciudad, y ya aparece en los resultados de «maquilladora bucaramanga» |
| 7 | **AgendaPro** (marketplace) | Registro de marketplace gratis; los planes de agenda son de pago | No claro (el minisitio es Premium) | https://agendapro.com/lp/registra-gratis-tu-negocio-marketplace | **Es la fuente de precios que más citan ChatGPT y Perplexity** («maquillaje de novia Bucaramanga»). Poner precios reales |

### Fase 3 · Semanas 2–3: directorios locales limpios (los que usa la competencia)

| # | Plataforma | Gratis | Dofollow | Registro / ejemplo | Notas |
|---|---|---|---|---|---|
| 8 | healthandbeauty1.com | No verificado | **Sí** | Ej.: https://www.healthandbeauty1.com/CO/Bucaramanga/212879392592928/Freya | Enlaza a Color Club y Freya Divina. Parece generarse desde páginas de Facebook: tener la página de Facebook completa con la web |
| 9 | misamarillas.co | No verificado | **Sí** | Ej.: https://www.misamarillas.co/educacion/institutos-de-belleza/1921-siljer | Enlaza a Marlene |
| 10 | yellowpages.com.co | No verificado | No (nofollow) | Ej.: ficha de Euroestetika | Cita NAP; enlaza a 2 competidores |
| 11 | Cylex Colombia | Sí (no verificado: bloquea consultas) | No verificado | https://www.cylex.com.co/ | Activo con fichas de Bucaramanga y Floridablanca |
| 12 | Hotfrog Colombia | Alta gratuita | No (nofollow, comprobado) | https://www.hotfrog.com.co/admin/add | Activo (altas del 5-dic-2026). Cita NAP |
| 13 | direccion.com.co | No verificado | No | Ej.: ficha de Euroestetika | Cita NAP |
| 14 | maps24.net | No verificado | No | Ej.: https://maps24.net/colombia/bucaramanga/beauty-salon/802774 | Cita con reseñas |

Se descarta **Páginas Amarillas** (`paginasamarillas.com.co`): el registro lleva a un servicio de pago. También se descartan Fresha (19,95 USD/mes), Yelp y Treatwell (sin presencia útil en Colombia), Tupalo, Infoisinfo y Planeta Colombia (sin actividad confirmada), q10.com (solo para academias que usan su software) y beautymarket.es (portal español: verificar antes si acepta negocios de Colombia).

### Fase 4 · Cursos

| # | Plataforma | Gratis | Registro | Notas |
|---|---|---|---|---|
| 15 | Tusclases.co | **Sí** (comprobado) | https://www.tusclases.co/dar-clases-particulares/ | Para «cursos de maquillaje Bucaramanga». Enlace externo no verificado |
| 16 | Superprof Colombia | Gratis para el profesor (no verificado) | https://www.superprof.co/ | Hay perfiles de maquillaje en Bucaramanga. Visibilidad más que enlace |

### Fase 5 · Perfiles propios (identidad de marca para Google y las IAs)

Instagram, TikTok, Facebook, **YouTube**, **Pinterest**, LinkedIn (María Paula, como maquilladora en Make Up by Fletcher) y Linktree o Behance. Son enlaces nofollow, pero confirman la entidad. Reglas:
- La web en la bio de cada uno.
- Mismo nombre y la misma descripción corta en todos.
- Añadir YouTube y Pinterest al `sameAs` cuando existan.
- Títulos locales en vídeos y pines: «Maquillaje de novia en Bucaramanga: prueba previa paso a paso». Google cita TikTok, YouTube y Pinterest en el AI Overview de «maquillaje para grados».

---

## 4. Enlaces editoriales y locales (los de más valor)

| # | Oportunidad | Coste | Fecha | Acción |
|---|---|---|---|---|
| 1 | **Red de Emprendimiento para Mujeres 2027** (Fundación Mundo Mujer, publicada por la Cámara de Comercio de Bucaramanga) | Gratis (no se indica costo) | **Cierra el 10-dic-2026** | Postular ya. Pide al menos 1 año de antigüedad. Incluye feria-vitrina en ago-2027. https://www.camaradirecta.com/convocatorias-basicas/red-de-emprendimiento-para-mujeres-2027 |
| 2 | **ExpoMujer Floridablanca** (Alcaldía; Vanguardia la cubre cada año) | Gratis para expositoras (edición 2026: 59) | Junio 2027 | Preguntar por la edición 2027 a la Dirección de la Mujer y Equidad de Género de Floridablanca |
| 3 | **Premio Emprendedor / Expoemprende de Comultrasan** (stand gratis para las seleccionadas y cobertura en Vanguardia) | Requiere ser asociada de la Financiera Comultrasan | Edición 2027 (la de 2026 cerró el 14-oct) | Seguir la convocatoria |
| 4 | **Vanguardia, sección Emprendedores** | Gratis | Cuando quieras | Proponer la historia a la redacción (María Paula, estudio en Floridablanca, cursos). Pedir que enlacen la web y no solo el Instagram |
| 5 | **Fotógrafos, planners y salones de boda de Bucaramanga** | Gratis | Continuo | Pedir crédito con enlace en sus publicaciones de «boda real» y en sus listas de proveedores, y dar lo mismo a cambio (una sección «Bodas reales» en el diario con créditos). Salones con ficha pública: Hotel Ciudad Bonita, Club Campestre, Ruitoque |
| 6 | **ClikRank** (la agencia del sitio) | Gratis | Ya | El pie de la web ya enlaza a clikrank.com. Pedir un caso de estudio o una entrada de portafolio en clikrank.com con enlace a maquillajebucaramanga.com |
| 7 | **Marcas y tiendas de maquillaje locales** (distribuidoras, tiendas de Cabecera y Cañaveral) | Gratis | Continuo | Colaboraciones como «maquilladora invitada», talleres en tienda o sorteos, con mención y enlace en su web o blog |

**Qué no hacer:** comprar enlaces, intercambiar en masa, usar directorios genéricos de «envío masivo» ni comentar en blogs para dejar enlaces. Es justo el perfil de spam que tiene la competencia y no le funciona.

---

## 5. Seguimiento

- Llevar un registro de cada ficha creada: plataforma, URL de la ficha, fecha, usuario y correo de acceso **guardados fuera del repositorio**, y si el enlace se ve.
- A los 30 y 60 días, revisar Search Console → Enlaces, y el perfil en DataForSEO.
- Tras la fase 1–2, repetir las preguntas de prueba en ChatGPT y Perplexity («mejor maquilladora en Bucaramanga para novias», «cuánto cuesta un maquillaje de novia en Bucaramanga»), para ver si ya citan la ficha o la web.

### Fuentes consultadas (6-dic-2026)
- DataForSEO Backlinks: summary, referring domains, backlinks e intersección de maquillajebucaramanga.com y competidores.
- https://www.bing.com/forbusiness/ · https://blogs.bing.com/search/October-2025/Introducing-the-New-Bing-Places-for-Business-Built-for-Business-Owners,-Powered-by-Research
- https://business.apple.com/ · https://support.apple.com/126603
- https://www.matrimonio.com.co/belleza-novias/milena-lozada--e118909 · https://www.zankyou.com.co/ (301 a matrimonio.com.co)
- https://gestabiz.com/co · https://agendapro.com/lp/registra-gratis-tu-negocio-marketplace
- https://www.hotfrog.com.co/admin/add · https://www.cylex.com.co/floridablanca/spa.html
- https://www.tusclases.co/dar-clases-particulares/ · https://www.paginasamarillas.com.co/ · https://www.fresha.com/es/pricing
- https://www.camaradirecta.com/convocatorias-basicas/red-de-emprendimiento-para-mujeres-2027
- https://www.vanguardia.com/area-metropolitana/floridablanca/2026/06/04/floridablanca-celebra-expomujer-para-impulsar-emprendimientos-femeninos-locales/
- https://www.vanguardia.com/informes-comerciales/2026/10/02/su-negocio-tiene-una-historia-para-contar-el-premio-emprendedor-puede-reconocerla/
- https://bridebook.com/co-en/wedding-venues/hotel-ciudad-bonita-bucaramanga-santander-coMqgnj7gN
