-- Artículo de precio de novia: rangos de precio en Colombia (consulta de Search Console
-- «cuanto vale un maquillaje de novia en colombia», posición 25,8). Datos públicos consultados el 2-dic-2026:
-- guía de precios de Gestabiz (Medellín, junio de 2026), tarifas publicadas por Freya Vega (Sabaneta)
-- y listados de AgendaPro para Bucaramanga, Bogotá, Medellín y Cali.
SET NAMES utf8mb4;

UPDATE posts
SET body_html = REPLACE(
        body_html,
        '<h2 id="precios-para-el-cortejo">',
        CONCAT(
'<h2 id="precios-en-colombia">¿Cuánto vale un maquillaje de novia en Colombia en 2026?</h2>
<p>No hay una tarifa única: el valor cambia según la ciudad, si incluye prueba previa y si la maquilladora se desplaza. Estos son los rangos que publicaban directorios y maquilladoras en diciembre de 2026:</p>
<table>
<thead><tr><th scope="col">Ciudad</th><th scope="col">Rango publicado</th><th scope="col">Fuente</th></tr></thead>
<tbody>
<tr><td>Medellín</td><td>Con prueba previa: 300.000 a 900.000 COP. Domicilio: 30.000 a 80.000 COP adicionales</td><td>Guía de precios de Gestabiz (junio de 2026)</td></tr>
<tr><td>Sabaneta (Antioquia)</td><td>Sin prueba: 300.000 COP. Con prueba: 450.000 COP</td><td>Tarifas publicadas por la maquilladora Freya Vega</td></tr>
<tr><td>Bucaramanga</td><td>La mayoría de los servicios de novia listados, entre 125.000 y 350.000 COP; los más completos, hasta 600.000 COP</td><td>Listados de AgendaPro</td></tr>
<tr><td>Bogotá</td><td>Hasta 560.000 COP</td><td>Listados de AgendaPro</td></tr>
<tr><td>Cali</td><td>Hasta 618.000 COP</td><td>Listados de AgendaPro</td></tr>
</tbody>
</table>
<p>Ojo con los valores más bajos de los directorios, desde 10.000 o 25.000 COP: suelen ser abonos, retoques o servicios sueltos publicados en la misma categoría, no un maquillaje de novia completo.</p>
<p>En resumen, en Colombia un maquillaje de novia <strong>sin prueba previa</strong> suele costar entre 150.000 y 350.000 COP, y uno <strong>con prueba previa</strong>, entre 300.000 y 900.000 COP. Con {{precio:pack3}}, nuestro Pack 3 está en la franja de los servicios con prueba, y suma dos propuestas, skin care, video reel y extra fijación. Si te maquillamos en casa, el domicilio se cobra aparte según el municipio: consulta las tarifas en <a href="/maquillaje-a-domicilio-bucaramanga">maquillaje a domicilio</a>.</p>
',
'<h2 id="precios-para-el-cortejo">')
    ),
    -- La FAQ se amplía como texto (igual en MySQL y MariaDB): se quita el «]» final y se añade la pregunta
    faq = CONCAT(
        LEFT(TRIM(faq), CHAR_LENGTH(TRIM(faq)) - 1),
        ',{"q":"¿Cuánto vale un maquillaje de novia en Colombia?","a":"En 2026, sin prueba previa suele costar entre 150.000 y 350.000 COP, y con prueba previa entre 300.000 y 900.000 COP, según la ciudad y lo que incluya. En Make Up by Fletcher el Pack 3 cuesta {{precio:pack3}}, con prueba previa, dos propuestas, skin care, video reel y extra fijación."}]'
    ),
    meta_description = 'Precio del maquillaje de novia en Bucaramanga en 2026, rangos en Colombia, qué incluye el Pack 3, cuánto suma el cortejo y cómo separar la fecha.',
    reading_minutes = 7,
    updated_at = UTC_TIMESTAMP()
WHERE slug = 'precio-maquillaje-de-novia-bucaramanga'
  AND body_html LIKE '%<h2 id="precios-para-el-cortejo">%'
  AND body_html NOT LIKE '%Cuánto vale un maquillaje de novia en Colombia%'
  AND TRIM(faq) LIKE '[%]';
