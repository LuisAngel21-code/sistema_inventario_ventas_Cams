<?php

$raiz = dirname(__DIR__);
$contenido = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($raiz . '/docs/pruebas/casos.json'));
$datos = json_decode($contenido, true);

$ids = ['TC-01', 'TC-02', 'TC-28'];
$casos = [];
foreach ($datos['casos'] as $caso) {
    if (in_array($caso['id'], $ids, true)) {
        $casos[$caso['id']] = $caso;
    }
}

$prioridad = ['Alta' => 'high', 'Media' => 'normal', 'Baja' => 'low'];
$prioridadQase = ['Alta' => 'high', 'Media' => 'medium', 'Baja' => 'low'];

// ---------- Variante 1: formato Testomat con los campos en Labels ----------
$ruta1 = $raiz . '/docs/pruebas/prueba_labels_3.csv';
$f1 = fopen($ruta1, 'w');
fputcsv($f1, ['ID', 'Title', 'Status', 'Folder', 'Priority', 'Labels']);
foreach ($ids as $id) {
    $caso = $casos[$id];
    $labels = implode("\n", [
        'Datos de prueba: ' . $caso['datos'],
        'Resultado esperado: ' . $caso['esperado'],
        'Criterio de aceptacion: ' . $caso['criterio'],
    ]);
    fputcsv($f1, [
        '',
        $caso['id'] . ' - ' . $caso['titulo'],
        'automated',
        'ZZ Prueba',
        $prioridad[$caso['prioridad']] ?? 'normal',
        $labels,
    ]);
}
fclose($f1);

// ---------- Variante 2: formato Qase con columnas de propiedades ----------
$ruta2 = $raiz . '/docs/pruebas/prueba_qase_3.csv';
$f2 = fopen($ruta2, 'w');
fputcsv($f2, [
    'id', 'title', 'description', 'preconditions', 'postconditions', 'priority',
    'severity', 'type', 'behavior', 'automation', 'status', 'is_flaky', 'layer',
    'steps_actions', 'steps_result', 'steps_data', 'milestone_id', 'milestone',
    'suite_id', 'suite_parent_id', 'suite', 'suite_without_cases',
    'Datos de prueba', 'Resultado esperado', 'Criterio de aceptacion',
]);

// Fila de suite
fputcsv($f2, array_merge(
    array_fill(0, 18, ''),
    [1, '', 'ZZ Prueba', 1, '', '', '']
));

$n = 1;
foreach ($ids as $id) {
    $caso = $casos[$id];
    fputcsv($f2, [
        $n,
        $caso['titulo'],
        $caso['pre'],
        '',
        '',
        $prioridadQase[$caso['prioridad']] ?? 'medium',
        'normal',
        'functional',
        'positive',
        'is-automated',
        'actual',
        'no',
        'e2e',
        $caso['pasos'],
        $caso['esperado'],
        $caso['datos'],
        '',
        '',
        1,
        '',
        'ZZ Prueba',
        '',
        $caso['datos'],
        $caso['esperado'],
        $caso['criterio'],
    ]);
    $n++;
}
fclose($f2);

echo "Generados:\n$ruta1\n$ruta2\n";
