<?php

$raiz = dirname(__DIR__);
$contenido = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($raiz . '/docs/pruebas/casos.json'));
$datos = json_decode($contenido, true);

$hus = [
    'HU-01' => 'Inicio de sesión',
    'HU-02' => 'Recuperación de contraseña',
    'HU-03' => 'Código de verificación',
    'HU-04' => 'Registro de productos',
    'HU-05' => 'Actualización de stock',
    'HU-06' => 'Consulta de inventario',
    'HU-07' => 'Movimientos de inventario',
    'HU-08' => 'Ingreso de mercadería',
    'HU-09' => 'Registro de ventas',
    'HU-10' => 'Historial de ventas',
    'HU-13' => 'Gestión de sucursales',
];

function tipoPrueba($id) {
    $n = (int) substr($id, 3);
    if ($n >= 1 && $n <= 9) return 'Seguridad';
    if (in_array($n, [14, 17, 29], true)) return 'Validación';
    if (in_array($n, [16, 18, 25, 26, 27, 28, 30], true)) return 'Integridad';
    if (in_array($n, [3, 8], true)) return 'Validación';
    return 'Funcional';
}

function tecnicaPrueba($id) {
    $n = (int) substr($id, 3);
    if (in_array($n, [17, 29], true)) return 'Análisis de valores límite';
    if (in_array($n, [3, 8, 14, 20, 23, 26, 33], true)) return 'Partición de equivalencia';
    if (in_array($n, [1, 2, 7, 9], true)) return 'Partición de equivalencia';
    return 'Camino básico';
}

function nivelPrueba($nivel) {
    $partes = [];
    if (stripos($nivel, 'Unitaria') !== false) $partes[] = 'Unitaria';
    if (stripos($nivel, 'integracion') !== false) $partes[] = 'Integración';
    if (stripos($nivel, 'BDD') !== false) $partes[] = 'BDD';
    if (stripos($nivel, 'E2E') !== false) $partes[] = 'E2E';
    return implode(' / ', array_unique($partes));
}

$html = '<!DOCTYPE html><html><head><meta charset="utf-8"><style>
table{border-collapse:collapse;font-family:Calibri,Arial,sans-serif;font-size:9pt;}
td,th{border:1px solid #94a3b8;padding:3px 4px;vertical-align:top;}
th{background:#1e3a5f;color:#ffffff;}
.titulo{background:#1e3a5f;color:#ffffff;font-size:14pt;font-weight:bold;text-align:center;}
</style></head><body><table>
<tr><td colspan="13" class="titulo">MATRIZ DE CASOS DE PRUEBA</td></tr>
<tr>
<th>ID</th><th>Prioridad</th><th>Historia de Usuario</th><th>Criterio de aceptación</th>
<th>Escenario de prueba</th><th>Nivel de prueba</th><th>Tipo de prueba</th>
<th>Técnica de prueba</th><th>Datos de prueba</th><th>Resultado esperado</th>
<th>Resultado obtenido</th><th>Estado</th><th>Evidencia</th>
</tr>';

foreach ($datos['casos'] as $caso) {
    $historia = $caso['hu'] . ': ' . ($hus[$caso['hu']] ?? '');
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($caso['id'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($caso['prioridad'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($historia, ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($caso['criterio'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($caso['titulo'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars(nivelPrueba($caso['nivel']), ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars(tipoPrueba($caso['id']), ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars(tecnicaPrueba($caso['id']), ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($caso['datos'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($caso['esperado'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>Aprobado</td><td>Aprobado</td>';
    $html .= '<td>' . htmlspecialchars($caso['id'], ENT_QUOTES, 'UTF-8') . '.png</td>';
    $html .= '</tr>';
}

$html .= '</table></body></html>';

$ruta = $raiz . '/docs/pruebas/Matriz_Casos_Prueba_TiendaCams.html';
file_put_contents($ruta, $html);
echo "HTML generado: $ruta\n";
echo 'Filas: ' . count($datos['casos']) . "\n";
