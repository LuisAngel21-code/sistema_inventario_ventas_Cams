<?php

$raiz = dirname(__DIR__);
$contenido = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($raiz . '/docs/pruebas/casos.json'));
$datos = json_decode($contenido, true);

function prioridadTestomat($p) {
    return ['Alta' => 'high', 'Media' => 'normal', 'Baja' => 'low'][$p] ?? 'normal';
}

$ruta = $raiz . '/docs/pruebas/Casos_Prueba_Testomat_Campos.csv';
$archivo = fopen($ruta, 'w');

fputcsv($archivo, [
    'ID', 'Title', 'Status', 'Folder', 'Emoji', 'Priority', 'Tags',
    'Description', 'Labels', 'Issues',
    'Datos de prueba', 'Resultado esperado', 'Criterio de aceptacion'
]);

foreach ($datos['casos'] as $caso) {
    $emoji = ['Alta' => '🔴', 'Media' => '🟡', 'Baja' => '🟢'][$caso['prioridad']] ?? '⚪';
    $sprint = explode('/', $caso['folder'])[0];

    $issues = 'N/A';
    if ($caso['id'] === 'TC-01') { $issues = 'DEF-02'; }
    if ($caso['id'] === 'TC-29') { $issues = 'DEF-01'; }

    $descripcion = implode("\n", [
        '**Precondiciones:** ' . $caso['pre'],
        '',
        '**Datos de prueba:** ' . $caso['datos'],
        '',
        '**Pasos:**',
        $caso['pasos'],
        '',
        '**Resultado esperado:** ' . $caso['esperado'],
        '',
        '**Criterio de aceptacion:** ' . $caso['criterio'],
        '',
        '**Automatizacion:** ' . $caso['automatizacion'],
    ]);

    fputcsv($archivo, [
        '',
        $caso['id'] . ' - ' . $caso['titulo'],
        'automated',
        $caso['folder'],
        $emoji,
        prioridadTestomat($caso['prioridad']),
        $sprint . ', ' . $caso['hu'] . ', ' . $caso['ca'] . ', ' . $caso['prioridad'],
        $descripcion,
        $caso['hu'] . ', ' . $caso['ca'],
        $issues,
        $caso['datos'],
        $caso['esperado'],
        $caso['criterio'],
    ]);
}

fclose($archivo);
echo "CSV generado: $ruta\n";
echo 'Casos: ' . count($datos['casos']) . "\n";
