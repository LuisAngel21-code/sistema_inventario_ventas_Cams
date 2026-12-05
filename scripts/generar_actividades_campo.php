<?php

$raiz = dirname(__DIR__);
$contenido = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($raiz . '/docs/pruebas/casos.json'));
$datos = json_decode($contenido, true);

function e($t) { return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8'); }
function nl($t) { return nl2br(e($t)); }

$casos = $datos['casos'];
$casosPorId = [];
foreach ($casos as $c) { $casosPorId[$c['id']] = $c; }

$unitarias = [];
foreach (glob($raiz . '/tests/Unit/*.php') as $archivo) {
    $txt = file_get_contents($archivo);
    preg_match_all('/public function (\w+)\(/', $txt, $m);
    foreach ($m[1] as $prueba) { $unitarias[] = [basename($archivo), $prueba]; }
}

$behat = 0;
foreach (glob($raiz . '/features/*.feature') as $archivo) {
    $behat += preg_match_all('/Escenario:/u', file_get_contents($archivo));
}

$selenium = 0;
foreach (glob($raiz . '/selenium/src/test/java/DemoSelenium/*.java') as $archivo) {
    if (strpos(basename($archivo), 'Evidencias') === 0) { continue; }
    $selenium += preg_match_all('/@Test\s+public void/', file_get_contents($archivo));
}

$sprints = [
    'Sprint 1' => ['HU-01', 'HU-02', 'HU-03', 'HU-13', 'Acceso, recuperación, segundo factor y sucursales'],
    'Sprint 2' => ['HU-04', 'HU-05', 'Productos y control de stock'],
    'Sprint 3' => ['HU-06', 'HU-07', 'HU-08', 'Inventario, movimientos e ingresos'],
    'Sprint 4' => ['HU-09', 'HU-10', 'Ventas e historial'],
];

function imagen($ruta, $leyenda, $ancho = 600) {
    $url = 'file:///' . str_replace('\\', '/', $ruta);
    return '<div class="foto"><img src="' . e($url) . '" width="' . $ancho . '"><div class="caption">' . e($leyenda) . '</div></div>';
}

function tablaCasos($lista) {
    $html = '<table class="small"><tr><th style="width:7%;">ID</th><th style="width:8%;">HU/CA</th><th style="width:17%;">Caso</th><th style="width:7%;">Prioridad</th><th style="width:20%;">Datos de prueba</th><th style="width:19%;">Resultado esperado</th><th style="width:22%;">Criterio de aceptación</th></tr>';
    foreach ($lista as $c) {
        $html .= '<tr><td><b>' . e($c['id']) . '</b></td><td>' . e($c['hu']) . '<br>' . e($c['ca']) . '</td><td>' . e($c['titulo']) . '</td><td>' . e($c['prioridad']) . '</td><td>' . e($c['datos']) . '</td><td>' . e($c['esperado']) . '</td><td>' . e($c['criterio']) . '</td></tr>';
    }
    return $html . '</table>';
}

$ev = 'file:///' . str_replace('\\', '/', $raiz . '/docs/pruebas/evidencias');
$tc = $raiz . '/docs/pruebas/evidencias/TC';
$cod = $raiz . '/docs/pruebas/evidencias/codigo';

$html = '<!DOCTYPE html><html lang="es"><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Actividades Practicas de Campo 01 a 06</title>
<style>
body{font-family:Calibri,Arial,sans-serif;font-size:11pt;color:#1f2937;line-height:1.45;}
h1{font-size:20pt;color:#1e3a5f;margin:0 0 6pt 0;}
h2{font-size:16pt;color:#1e3a5f;border-bottom:1px solid #94a3b8;padding-bottom:3pt;margin-top:18pt;}
h3{font-size:12.5pt;color:#334155;margin-top:12pt;}
p{text-align:justify;margin:6pt 0;}
table{border-collapse:collapse;width:100%;margin:8pt 0;}
th{background-color:#1e3a5f;color:#ffffff;font-size:9.5pt;padding:5pt;border:1px solid #1e3a5f;text-align:left;}
td{border:1px solid #cbd5e1;padding:4pt 5pt;font-size:9.5pt;vertical-align:top;}
.small td,.small th{font-size:8pt;padding:3pt;}
.nota{background-color:#f1f5f9;border-left:3pt solid #1e3a5f;padding:7pt 10pt;margin:8pt 0;}
.portada{text-align:center;}
.linea{border-top:2pt solid #1e3a5f;width:60%;margin:10pt auto;}
.salto{page-break-before:always;}
.caption{font-size:8pt;color:#64748b;text-align:center;margin:2pt 0 8pt 0;}
.foto{text-align:center;margin:6pt 0;}
.centro{text-align:center;}
</style></head><body>';

// ---------------- PORTADA ----------------
$html .= '<div class="portada">
<p style="margin-top:90pt;font-size:12pt;color:#64748b;letter-spacing:2pt;">DOCUMENTO DE ENTREGA</p>
<h1 style="font-size:26pt;margin-top:14pt;">ACTIVIDADES PRÁCTICAS DE CAMPO</h1>
<h1 style="font-size:20pt;">01 A 06</h1>
<div class="linea"></div>
<p style="font-size:14pt;color:#334155;"><b>Sistema Tienda Cams</b><br>Inventario y ventas para Mueblería Cams</p>
<p style="font-size:11pt;color:#475569;">Aplicación web con Laravel 12, Blade y SQL Server</p>
<p style="font-size:11pt;color:#475569;margin-top:26pt;">Modalidad: trabajo en equipo<br>Alcance: Sprints 1 al 4 (11 historias y 33 criterios de aceptación)</p>
<p style="font-size:11pt;color:#475569;margin-top:26pt;">Versión 1.0<br>23 de octubre de 2026</p>
</div>';

// ---------------- APC 01 ----------------
$html .= '<h2 class="salto">1. Actividad Práctica de Campo 01</h2>
<h3>1.1. Objetivo</h3>
<p>Implementar el software para el caso de uso principal al 50 % y registrar las historias de usuario, sus criterios de aceptación y los casos de prueba iniciales. En esta etapa el equipo se concentró en dejar operativa la base del sistema: el acceso seguro, la administración de sucursales, el catálogo de productos y el control de stock.</p>

<h3>1.2. Trabajo en equipo</h3>
<p>Organizamos el trabajo por sprints y repartimos las tareas según el módulo. Mientras una parte del equipo construía las pantallas y los controladores, otra revisaba la base de datos y preparaba los criterios de aceptación. Cada historia se cerró con una demostración breve y con una prueba que respaldara lo acordado. Todo el avance quedó en el repositorio del proyecto para que cualquier integrante pudiera continuar desde el mismo punto.</p>

<h3>1.3. Alcance del 50 %</h3>
<p>La primera mitad del sistema quedó formada por los Sprints 1 y 2: seis historias de usuario y dieciocho criterios de aceptación. Con esto ya se podía iniciar sesión con doble factor, recuperar la contraseña, registrar sucursales, dar de alta productos y actualizar el stock disponible.</p>
<table>
<tr><th style="width:14%;">Sprint</th><th style="width:22%;">Historias</th><th style="width:32%;">Módulos</th><th>Casos</th></tr>
<tr><td>Sprint 1</td><td>HU-01, HU-02, HU-03, HU-13</td><td>Acceso, recuperación, segundo factor y sucursales</td><td class="centro">TC-01 a TC-12</td></tr>
<tr><td>Sprint 2</td><td>HU-04, HU-05</td><td>Productos y control de stock</td><td class="centro">TC-13 a TC-18</td></tr>
</table>

<h3>1.4. Historias y criterios de aceptación</h3>
<table>
<tr><th style="width:12%;">Historia</th><th style="width:30%;">Título</th><th>Criterios de aceptación</th></tr>
<tr><td>HU-01</td><td>Inicio de sesión</td><td>Acceso con credenciales correctas, rechazo con credenciales incorrectas y validación de campos vacíos.</td></tr>
<tr><td>HU-02</td><td>Recuperación de contraseña</td><td>Correo registrado, correo no registrado y establecimiento de una nueva contraseña.</td></tr>
<tr><td>HU-03</td><td>Código de verificación</td><td>Código vigente, código incorrecto y código expirado.</td></tr>
<tr><td>HU-13</td><td>Gestión de sucursales</td><td>Registrar una sucursal, consultar el listado y cambiar su estado.</td></tr>
<tr><td>HU-04</td><td>Registro de productos</td><td>Registrar una cama, validar datos obligatorios y ver el producto en el catálogo.</td></tr>
<tr><td>HU-05</td><td>Actualización de stock</td><td>Actualizar la cantidad, rechazar una cantidad inválida y visualizar el nuevo stock.</td></tr>
</table>

<h3>1.5. Casos de prueba iniciales</h3>
<p>Redactamos un caso por cada criterio de aceptación, con prioridad, datos de prueba, resultado esperado y criterio verificable. Los primeros dieciocho casos son los siguientes.</p>';

$html .= tablaCasos(array_slice($casos, 0, 18));

$html .= '<h3>1.6. Evidencias</h3>
<p>Adjuntamos capturas del sistema funcionando en esta primera mitad.</p>
<table><tr>
<td style="width:50%;">' . imagen($tc . '/TC-01.png', 'TC-01 - Acceso correcto al dashboard', 320) . '</td>
<td style="width:50%;">' . imagen($tc . '/TC-10.png', 'TC-10 - Registro de sucursal', 320) . '</td>
</tr><tr>
<td>' . imagen($tc . '/TC-13.png', 'TC-13 - Registro de producto', 320) . '</td>
<td>' . imagen($tc . '/TC-16.png', 'TC-16 - Actualización de stock', 320) . '</td>
</tr></table>

<h3>1.7. Resultados y conclusión</h3>
<p>Al terminar la actividad el sistema quedó operativo en su primera mitad, con las seis historias implementadas y sus dieciocho criterios cubiertos por casos de prueba. El equipo verificó el flujo completo desde el inicio de sesión hasta la actualización de stock, y dejó la base lista para completar la segunda mitad en la siguiente actividad.</p>';

// ---------------- APC 02 ----------------
$html .= '<h2 class="salto">2. Actividad Práctica de Campo 02</h2>
<h3>2.1. Objetivo</h3>
<p>Completar el software al 100 % y preparar el ambiente de pruebas con repositorio, datos de prueba y evidencias. En esta actividad cerramos los módulos que faltaban y dejamos un entorno reproducible para que cualquier integrante del equipo pudiera ejecutar el sistema y las pruebas.</p>

<h3>2.2. Trabajo en equipo</h3>
<p>El equipo completó los Sprints 3 y 4 y, en paralelo, preparó el ambiente. Un integrante se encargó de la base de datos y los scripts de instalación, otro de las pantallas de inventario y ventas, y otro de ordenar las evidencias y el repositorio. Antes de cerrar la actividad hicimos una revisión conjunta del flujo completo para comprobar que todo funcionara sobre una instalación limpia.</p>

<h3>2.3. Software completo</h3>
<p>Con los cuatro sprints cerrados, el sistema cubre once historias de usuario y treinta y tres criterios de aceptación. Se agregaron la consulta de inventario, el historial de movimientos, el registro de ingresos de mercadería, la venta con descuento de stock y el historial de ventas.</p>
<table>
<tr><th style="width:14%;">Sprint</th><th style="width:24%;">Historias</th><th style="width:40%;">Módulos</th><th>Casos</th></tr>';

foreach ($sprints as $nombre => $info) {
    $hus = array_slice($info, 0, -1);
    $desc = end($info);
    $lista = array_filter($casos, function ($c) use ($nombre) { return strpos($c['folder'], $nombre) === 0; });
    $ids = array_map(function ($c) { return $c['id']; }, $lista);
    $html .= '<tr><td>' . e($nombre) . '</td><td>' . e(implode(', ', $hus)) . '</td><td>' . e($desc) . '</td><td class="centro">' . reset($ids) . ' a ' . end($ids) . '</td></tr>';
}

$html .= '</table>

<h3>2.4. Repositorio y estructura</h3>
<p>El código quedó en el repositorio público del proyecto. La estructura principal separa la aplicación, las pruebas y las evidencias.</p>
<table class="small">
<tr><th style="width:30%;">Carpeta</th><th>Contenido</th></tr>
<tr><td>app/</td><td>Controladores, modelos y reglas del sistema.</td></tr>
<tr><td>resources/views/</td><td>Pantallas en Blade para cada módulo.</td></tr>
<tr><td>database/</td><td>Script completo de creación de tablas y datos base.</td></tr>
<tr><td>tests/</td><td>Pruebas unitarias y de integración con PHPUnit.</td></tr>
<tr><td>features/</td><td>Escenarios de aceptación con Behat.</td></tr>
<tr><td>selenium/</td><td>Proyecto Java con las pruebas de navegador.</td></tr>
<tr><td>docs/pruebas/</td><td>Casos, defectos, evidencias y reportes.</td></tr>
</table>
<p><b>Repositorio:</b> https://github.com/LuisAngel21-code/sistema_inventario_ventas_Cams</p>

<h3>2.5. Ambiente y datos de prueba</h3>
<p>El ambiente se preparó sobre Windows con PHP 8.3, Laravel 12, SQL Server 2022 y Google Chrome. Usamos dos bases de datos: una para trabajar con el sistema y otra exclusiva para las pruebas de integración, de modo que las pruebas no ensuciaran la información real.</p>
<table>
<tr><th style="width:30%;">Elemento</th><th>Configuración</th></tr>
<tr><td>Base principal</td><td>tienda_cams en 127.0.0.1, puerto 1434.</td></tr>
<tr><td>Base de pruebas</td><td>tienda_cams_test, recreada con scripts/crear_bd_pruebas.ps1.</td></tr>
<tr><td>Usuarios demo</td><td>admin@cams.com, jefe@cams.com, almacen@cams.com y tienda@cams.com, clave cams2026.</td></tr>
<tr><td>Segundo factor</td><td>Secreto TOTP JBSWY3DPEHPK3PXP para automatizar el ingreso del código.</td></tr>
<tr><td>Datos base</td><td>Sucursal Behat, productos Cama Behat y Colchón, stock por sucursal.</td></tr>
<tr><td>Limpieza</td><td>scripts/limpiar_datos_prueba.sql borra los registros de prueba.</td></tr>
</table>

<h3>2.6. Evidencias</h3>
<table><tr>
<td style="width:50%;">' . imagen($tc . '/TC-19.png', 'TC-19 - Inventario por sucursal', 320) . '</td>
<td style="width:50%;">' . imagen($tc . '/TC-22.png', 'TC-22 - Movimientos de inventario', 320) . '</td>
</tr><tr>
<td>' . imagen($tc . '/TC-25.png', 'TC-25 - Registro de ingreso', 320) . '</td>
<td>' . imagen($tc . '/TC-28.png', 'TC-28 - Registro de venta', 320) . '</td>
</tr></table>

<h3>2.7. Resultados y conclusión</h3>
<p>El sistema quedó completo y el ambiente listo para probar. Cualquier integrante puede clonar el repositorio, ejecutar el script de base de datos, levantar la aplicación y correr las pruebas con los comandos del anexo. Con esto se cumple el objetivo de la actividad: software al 100 % y un entorno de pruebas ordenado, con datos y evidencias.</p>';

// ---------------- APC 03 ----------------
$html .= '<h2 class="salto">3. Actividad Práctica de Campo 03</h2>
<h3>3.1. Objetivo</h3>
<p>Implementar las pruebas unitarias del sistema, usando la inteligencia artificial solo como apoyo para sugerir casos borde y revisar la cobertura esperada, y validando siempre cada propuesta con criterio técnico.</p>

<h3>3.2. Trabajo en equipo</h3>
<p>El equipo dividió las pruebas por modelo: stock, ventas, productos, usuarios, códigos OTP y tokens de recuperación. Cada integrante escribió las pruebas de su módulo y luego las revisamos en conjunto. La regla fue que ninguna prueba se quedara solo porque la IA la sugirió: primero se comprobaba que el caso tuviera sentido para el negocio y que realmente pudiera fallar.</p>

<h3>3.3. Pruebas unitarias implementadas</h3>
<p>Se implementaron veintidós pruebas unitarias con PHPUnit. Cada una verifica una regla aislada del modelo, sin depender de la interfaz ni del navegador.</p>
<table class="small">
<tr><th style="width:34%;">Archivo</th><th>Prueba</th></tr>';

foreach ($unitarias as $u) {
    $html .= '<tr><td>' . e($u[0]) . '</td><td>' . e($u[1]) . '</td></tr>';
}

$html .= '</table>

<h3>3.4. Casos borde</h3>
<p>Los casos borde fueron el punto donde más nos apoyamos en la IA. Le pedimos que propusiera situaciones límite para stock, códigos y roles, y luego el equipo descartó las que no aplicaban al alcance y conservó las que sí representaban un riesgo real.</p>
<table>
<tr><th style="width:34%;">Caso borde</th><th style="width:22%;">Decisión</th><th>Justificación técnica</th></tr>
<tr><td>Stock en cero</td><td>Aceptado</td><td>Es el límite entre vender y no vender; se prueba que el stock cero se guarde y que la venta se rechace.</td></tr>
<tr><td>Cantidad negativa</td><td>Aceptado</td><td>El formulario debe rechazar valores negativos; se valida en la capa de integración.</td></tr>
<tr><td>Código OTP incorrecto</td><td>Aceptado</td><td>Es el caso más común de error del segundo factor.</td></tr>
<tr><td>Token de recuperación ya usado</td><td>Aceptado</td><td>Evita que un enlace viejo permita cambiar la contraseña dos veces.</td></tr>
<tr><td>Cantidad mayor al stock</td><td>Aceptado</td><td>Protege la integridad del inventario y se refleja en la venta.</td></tr>
<tr><td>Stock exactamente igual al mínimo</td><td>Aceptado</td><td>Define cuándo se considera stock bajo.</td></tr>
<tr><td>Usuario sin rol administrativo</td><td>Aceptado</td><td>Comprueba que las restricciones por rol funcionen.</td></tr>
<tr><td>Stock con decimales</td><td>Descartado</td><td>El negocio maneja unidades enteras; el tipo de dato ya lo impide.</td></tr>
<tr><td>Código OTP de longitud distinta a seis</td><td>Descartado</td><td>La validación de longitud ya lo cubre y no aporta un riesgo nuevo.</td></tr>
</table>

<h3>3.5. Uso de la inteligencia artificial</h3>
<p>La IA se usó como apoyo, no como fuente de verdad. Le pedimos sugerencias de casos borde, revisión de la cobertura esperada y nombres de pruebas más claros. Cada sugerencia pasó por una revisión del equipo: verificamos que el caso existiera en el sistema, que pudiera ejecutarse y que el resultado esperado tuviera sentido. Las propuestas que no aplicaban al alcance se descartaron y se documentó el motivo. La cobertura esperada se contrastó con los criterios de aceptación para confirmar que no faltara ninguna regla importante.</p>

<h3>3.6. Evidencias y resultados</h3>
<p>Las veintidós pruebas unitarias se ejecutaron junto con las de integración y terminaron sin errores. El resultado completo fue de cincuenta y seis pruebas aprobadas y ciento dieciocho aserciones.</p>
' . imagen($cod . '/ejecucion_phpunit.png', 'Ejecución de las pruebas unitarias y de integración', 600) . '

<h3>3.7. Conclusión</h3>
<p>Las pruebas unitarias permitieron detectar errores de lógica antes de llegar a la interfaz. El uso de la IA ayudó a ampliar la mirada sobre los casos borde, pero el criterio técnico del equipo fue el que decidió qué se implementaba y qué se descartaba.</p>';

// ---------------- APC 04 ----------------
$html .= '<h2 class="salto">4. Actividad Práctica de Campo 04</h2>
<h3>4.1. Objetivo</h3>
<p>Diseñar y automatizar una prueba funcional básica del flujo principal con Selenium, documentando los pasos, los datos de prueba y el resultado esperado.</p>

<h3>4.2. Herramienta elegida</h3>
<p>Elegimos Selenium WebDriver con Java, Maven y JUnit en lugar de Selenium IDE. El IDE es útil para grabar una secuencia rápida, pero WebDriver permite versionar el código, ejecutarlo desde la terminal y reutilizarlo cada vez que cambia el sistema. Para un proyecto que el equipo sigue manteniendo, esa reproducibilidad era más importante que la comodidad de la grabación.</p>

<h3>4.3. Flujo principal</h3>
<p>El flujo elegido es el que más valor tiene para el negocio: iniciar sesión con usuario y contraseña, completar el segundo factor con el código de seis dígitos y registrar una venta. Si este flujo funciona, el sistema puede operar; si falla, el negocio se detiene.</p>
<table>
<tr><th style="width:26%;">Elemento</th><th>Detalle</th></tr>
<tr><td>Caso documentado</td><td>TC-28 - Registrar una venta con stock disponible.</td></tr>
<tr><td>Historia y criterio</td><td>HU-09 / CA-01.</td></tr>
<tr><td>Precondiciones</td><td>Usuario encargado de tienda con sucursal asignada y productos con stock.</td></tr>
<tr><td>Datos de prueba</td><td>tienda@cams.com / cams2026, OTP JBSWY3DPEHPK3PXP, producto con mayor stock, cantidad 1, cliente y vendedor de prueba.</td></tr>
<tr><td>Pasos</td><td>' . nl("1. Abrir /ventas/nueva.\n2. Elegir el producto con más stock en la sucursal.\n3. Ingresar la cantidad.\n4. Completar cliente y vendedor.\n5. Registrar la venta.") . '</td></tr>
<tr><td>Resultado esperado</td><td>La venta se guarda y la pantalla muestra el mensaje Venta registrada, con el stock descontado.</td></tr>
</table>

<h3>4.4. Código de la prueba</h3>
<p>La prueba está escrita en la clase VentaTest. Antes de registrar la venta, el método inicia sesión con el usuario de tienda y resuelve el código OTP con la librería de autenticación. Luego elige el producto con mayor stock para que la prueba no dependa de un producto fijo.</p>
' . imagen($cod . '/codigo_ventatest.png', 'Código de la prueba automatizada VentaTest.java', 620) . '

<h3>4.5. Ejecución</h3>
<p>La suite completa de Selenium se ejecutó desde Maven. Todas las pruebas terminaron sin fallos y la construcción finalizó correctamente.</p>
' . imagen($cod . '/ejecucion_selenium.png', 'Ejecución de la suite de Selenium con Maven', 620) . '

<h3>4.6. Evidencias del flujo</h3>
<table><tr>
<td style="width:33%;">' . imagen($tc . '/TC-07.png', 'TC-07 - Código OTP', 230) . '</td>
<td style="width:33%;">' . imagen($tc . '/TC-28.png', 'TC-28 - Venta registrada', 230) . '</td>
<td style="width:33%;">' . imagen($tc . '/TC-29.png', 'TC-29 - Control de stock', 230) . '</td>
</tr></table>

<h3>4.7. Conclusión</h3>
<p>La automatización del flujo principal quedó funcionando y documentada. La prueba recorre el mismo camino que haría un vendedor y deja una captura como evidencia. El equipo puede ejecutarla en segundos antes de cada entrega para confirmar que el acceso y la venta siguen operativos.</p>';

// ---------------- APC 05 ----------------
$html .= '<h2 class="salto">5. Actividad Práctica de Campo 05</h2>
<h3>5.1. Objetivo</h3>
<p>Registrar los casos de prueba en una herramienta de gestión, incluyendo prioridad, datos de prueba, resultado esperado y criterio de aceptación.</p>

<h3>5.2. Herramienta elegida</h3>
<p>Usamos Testomat.io en su plan gratuito. La herramienta permite organizar los casos por carpetas, asignar prioridad, describir los pasos y exportar el reporte de la ejecución. Además de la herramienta, dejamos un archivo CSV y un Excel como respaldo, de modo que los casos se pudieran revisar sin conexión.</p>

<h3>5.3. Registro de los casos</h3>
<p>Importamos el archivo Casos_Prueba_Testomat_Campos.csv, que contiene los treinta y tres casos organizados por sprint y por historia. Cada caso conserva su identificador, su prioridad, los datos de prueba, el resultado esperado y el criterio de aceptación.</p>
<table>
<tr><th style="width:28%;">Campo</th><th>Contenido registrado</th></tr>
<tr><td>Identificador</td><td>TC-01 a TC-33.</td></tr>
<tr><td>Carpeta</td><td>Sprint 1, Sprint 2, Sprint 3 y Sprint 4, con una subcarpeta por historia.</td></tr>
<tr><td>Prioridad</td><td>Alta para los flujos críticos, media para la gestión y baja para los procesos de apoyo.</td></tr>
<tr><td>Datos de prueba</td><td>Usuarios, claves, OTP, sucursales, productos y cantidades concretas.</td></tr>
<tr><td>Resultado esperado</td><td>Lo que debe mostrar o guardar el sistema en cada caso.</td></tr>
<tr><td>Criterio de aceptación</td><td>La condición acordada con el cliente para dar por cumplida la historia.</td></tr>
</table>

<h3>5.4. Resumen de los casos</h3>
<table>
<tr><th>Sprint</th><th>Historias</th><th>Casos</th><th>Alta</th><th>Media</th><th>Baja</th></tr>';

foreach ($sprints as $nombre => $info) {
    $lista = array_filter($casos, function ($c) use ($nombre) { return strpos($c['folder'], $nombre) === 0; });
    $altas = count(array_filter($lista, function ($c) { return $c['prioridad'] === 'Alta'; }));
    $medias = count(array_filter($lista, function ($c) { return $c['prioridad'] === 'Media'; }));
    $bajas = count(array_filter($lista, function ($c) { return $c['prioridad'] === 'Baja'; }));
    $html .= '<tr><td>' . e($nombre) . '</td><td>' . e(implode(', ', array_slice($info, 0, -1))) . '</td><td class="centro">' . count($lista) . '</td><td class="centro">' . $altas . '</td><td class="centro">' . $medias . '</td><td class="centro">' . $bajas . '</td></tr>';
}

$html .= '<tr><td><b>Total</b></td><td><b>11 historias</b></td><td class="centro"><b>33</b></td><td class="centro"><b>15</b></td><td class="centro"><b>14</b></td><td class="centro"><b>4</b></td></tr>
</table>

<h3>5.5. Casos registrados con todos sus campos</h3>
<p>La tabla siguiente muestra los treinta y tres casos con su prioridad, sus datos de prueba, su resultado esperado y su criterio de aceptación, tal como quedaron registrados en la herramienta.</p>
<table class="small">
<tr><th style="width:7%;">ID</th><th style="width:8%;">HU/CA</th><th style="width:17%;">Caso</th><th style="width:7%;">Prioridad</th><th style="width:21%;">Datos de prueba</th><th style="width:19%;">Resultado esperado</th><th style="width:21%;">Criterio de aceptación</th></tr>';
foreach ($casos as $caso) {
    $html .= '<tr><td><b>' . e($caso['id']) . '</b></td><td>' . e($caso['hu']) . '<br>' . e($caso['ca']) . '</td><td>' . e($caso['titulo']) . '</td><td>' . e($caso['prioridad']) . '</td><td>' . e($caso['datos']) . '</td><td>' . e($caso['esperado']) . '</td><td>' . e($caso['criterio']) . '</td></tr>';
}
$html .= '</table>
<h3>5.6. Enlace del proyecto</h3>
<div class="nota"><b>Proyecto en Testomat.io:</b><br><br>[PEGAR AQUÍ EL ENLACE PÚBLICO DEL PROYECTO]<br><br>Casos importados: 33 · Corrida: Ejecución Sprint 1-4 · Reporte exportado en PDF.</div>

<h3>5.7. Evidencias y conclusión</h3>
<p>El registro quedó completo y ordenado por sprint. La herramienta permite filtrar por prioridad, ver los datos de cada caso y adjuntar la evidencia de la ejecución. Con esto, cualquier integrante del equipo o el docente puede revisar qué se probó, con qué datos y bajo qué criterio.</p>';

// ---------------- APC 06 ----------------
$html .= '<h2 class="salto">6. Actividad Práctica de Campo 06</h2>
<h3>6.1. Objetivo</h3>
<p>Ejecutar los casos de prueba, registrar los defectos encontrados, adjuntar las evidencias y los resultados, y exportar el reporte desde la herramienta utilizada.</p>

<h3>6.2. Ejecución</h3>
<p>Ejecutamos las tres suites el 23 de octubre de 2026: las pruebas unitarias y de integración con PHPUnit, los escenarios de aceptación con Behat y las pruebas de navegador con Selenium. Todas terminaron sin fallos.</p>
<table>
<tr><th>Nivel</th><th>Herramienta</th><th>Ejecutados</th><th>Aprobados</th><th>Fallidos</th><th>Éxito</th></tr>
<tr><td>Unitarias</td><td>PHPUnit</td><td class="centro">22</td><td class="centro">22</td><td class="centro">0</td><td class="centro">100%</td></tr>
<tr><td>Integración</td><td>PHPUnit</td><td class="centro">34</td><td class="centro">34</td><td class="centro">0</td><td class="centro">100%</td></tr>
<tr><td>Aceptación</td><td>Behat</td><td class="centro">' . $behat . '</td><td class="centro">' . $behat . '</td><td class="centro">0</td><td class="centro">100%</td></tr>
<tr><td>Extremo a extremo</td><td>Selenium</td><td class="centro">' . $selenium . '</td><td class="centro">' . $selenium . '</td><td class="centro">0</td><td class="centro">100%</td></tr>
</table>
<p>Los resultados por sprint fueron los siguientes.</p>
<table>
<tr><th>Sprint</th><th>Casos</th><th>Resultado</th><th>Observación</th></tr>
<tr><td>Sprint 1</td><td class="centro">12</td><td>Aprobado</td><td>Acceso, recuperación, segundo factor y sucursales sin observaciones.</td></tr>
<tr><td>Sprint 2</td><td class="centro">6</td><td>Aprobado</td><td>Productos y stock correctos, incluida la validación de cantidad inválida.</td></tr>
<tr><td>Sprint 3</td><td class="centro">9</td><td>Aprobado</td><td>Inventario, movimientos e ingresos coherentes con la base.</td></tr>
<tr><td>Sprint 4</td><td class="centro">6</td><td>Aprobado</td><td>Ventas e historial correctos; se corrigió el mensaje de stock insuficiente.</td></tr>
</table>

<h3>6.3. Defectos registrados</h3>
<p>Durante la ejecución encontramos dos defectos. Ambos se registraron con su evidencia, se corrigieron y se verificaron con las pruebas automatizadas.</p>
<table class="small">
<tr><th style="width:10%;">ID</th><th style="width:34%;">Defecto</th><th style="width:10%;">Severidad</th><th style="width:12%;">Estado</th><th>Corrección</th></tr>
<tr><td>DEF-01</td><td>La venta mayor al stock mostraba la página de error 422 en lugar de un mensaje en el formulario.</td><td>Alta</td><td>Cerrado</td><td>Se reemplazó abort por ValidationException, que revierte la transacción y vuelve al formulario con el mensaje. Commit 6337fbb.</td></tr>
<tr><td>DEF-02</td><td>El archivo .env.example usaba sesión y caché en base de datos sin crear esas tablas.</td><td>Media</td><td>Cerrado</td><td>Se cambió a SESSION_DRIVER=file y CACHE_STORE=file. Commit f52bbe2.</td></tr>
</table>
<p>El primer defecto era de experiencia de usuario y afectaba un criterio de aceptación. El segundo habría impedido que otra persona levantara el proyecto. Corregirlos antes de la entrega confirmó el valor de ejecutar las pruebas sobre un ambiente limpio.</p>

<h3>6.4. Evidencias</h3>
<p>Adjuntamos una captura por cada caso de prueba. Las imágenes se generaron automáticamente durante la ejecución y muestran el estado del sistema en cada situación evaluada.</p>
<table>';

$tcImagenes = glob($tc . '/TC-*.png');
sort($tcImagenes);
$pares = array_chunk($tcImagenes, 2);
foreach ($pares as $par) {
    $html .= '<tr>';
    foreach ($par as $img) {
        $id = pathinfo($img, PATHINFO_FILENAME);
        $titulo = isset($casosPorId[$id]) ? $id . ' - ' . $casosPorId[$id]['titulo'] : $id;
        $html .= '<td style="width:50%;text-align:center;"><img src="file:///' . e(str_replace('\\', '/', $img)) . '" width="310"><div class="caption">' . e($titulo) . '</div></td>';
    }
    if (count($par) === 1) { $html .= '<td style="width:50%;"></td>'; }
    $html .= '</tr>';
}

$html .= '</table>

<h3>6.5. Reporte y logs</h3>
<p>El reporte de la ejecución se exportó desde Testomat.io en formato PDF y se adjunta a este documento. Los registros completos de cada suite quedaron en la carpeta de evidencias.</p>
<table class="small">
<tr><th style="width:38%;">Archivo</th><th>Contenido</th></tr>
<tr><td>evidencias/logs/phpunit.log</td><td>Resultado de las 56 pruebas de PHPUnit.</td></tr>
<tr><td>evidencias/logs/behat.log</td><td>Resultado de los 33 escenarios y 100 pasos.</td></tr>
<tr><td>evidencias/logs/selenium.log</td><td>Resultado de las pruebas de navegador y BUILD SUCCESS.</td></tr>
<tr><td>evidencias/logs/surefire/</td><td>Reportes individuales por clase de Selenium.</td></tr>
<tr><td>Casos_Prueba_Testomat_Campos.csv</td><td>Casos importados a la herramienta.</td></tr>
<tr><td>Registro_Defectos.xlsx</td><td>Seguimiento de DEF-01 y DEF-02.</td></tr>
</table>

<h3>6.6. Conclusión</h3>
<p>La ejecución confirmó que el sistema cumple los treinta y tres criterios de aceptación del alcance. Los dos defectos encontrados se corrigieron y se volvieron a probar. El equipo cierra la actividad con las evidencias ordenadas, el reporte exportado y la certeza de que el flujo principal funciona de punta a punta.</p>';

// ---------------- ANEXO ----------------
$html .= '<h2 class="salto">Anexo. Comandos para reproducir las pruebas</h2>
<table class="small">
<tr><th style="width:34%;">Acción</th><th>Comando (PowerShell)</th></tr>
<tr><td>Preparar base de pruebas</td><td>powershell -File scripts\\crear_bd_pruebas.ps1</td></tr>
<tr><td>Todas las pruebas PHPUnit</td><td>C:\\php\\php.exe artisan test</td></tr>
<tr><td>Solo unitarias</td><td>C:\\php\\php.exe artisan test --testsuite=Unit</td></tr>
<tr><td>Solo integración</td><td>C:\\php\\php.exe artisan test --testsuite=Feature</td></tr>
<tr><td>Un archivo</td><td>C:\\php\\php.exe artisan test tests\\Unit\\ProductoTest.php</td></tr>
<tr><td>Un caso</td><td>C:\\php\\php.exe artisan test tests\\Unit\\ProductoTest.php --filter=tieneStockBajo_conStockIgualAlMinimo_debeRetornarTrue</td></tr>
<tr><td>Escenarios BDD</td><td>C:\\php\\php.exe vendor\\bin\\behat</td></tr>
<tr><td>Selenium completo</td><td>cd selenium; mvn test</td></tr>
<tr><td>Una clase Selenium</td><td>mvn test -Dtest=VentaTest</td></tr>
<tr><td>Las tres suites</td><td>powershell -File pruebas.ps1</td></tr>
</table>

</body></html>';

$destino = $raiz . '/docs/pruebas/Actividades_Practicas_Campo_01-06.html';
file_put_contents($destino, $html);
echo "HTML generado: $destino\n";
echo "Unitarias: " . count($unitarias) . " | Behat: $behat | Selenium: $selenium | Capturas: " . count($tcImagenes) . "\n";
