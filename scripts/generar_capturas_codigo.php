<?php

$raiz = dirname(__DIR__);
$dir = $raiz . '/docs/pruebas/evidencias/codigo';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

function leerLineas($ruta) {
    $c = file_get_contents($ruta);
    if (substr($c, 0, 2) === "\xFF\xFE") { $c = mb_convert_encoding(substr($c, 2), "UTF-8", "UTF-16LE"); }
    elseif (substr($c, 0, 2) === "\xFE\xFF") { $c = mb_convert_encoding(substr($c, 2), "UTF-8", "UTF-16BE"); }
    elseif (substr($c, 0, 3) === "\xEF\xBB\xBF") { $c = substr($c, 3); }
    return preg_split("/\r\n|\r|\n/", $c);
}

function esc($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// ---------- Captura del codigo de VentaTest ----------
$archivo = $raiz . '/selenium/src/test/java/DemoSelenium/VentaTest.java';
$lineas = file($archivo, FILE_IGNORE_NEW_LINES);
$filas = '';
foreach ($lineas as $i => $linea) {
    $numero = $i + 1;
    $texto = esc($linea);
    if (preg_match('/^\s*\/\//', $linea)) {
        $texto = '<span class="c">' . $texto . '</span>';
    } else {
        $texto = preg_replace_callback(
            '/\b(public|private|protected|class|void|new|return|import|package|static|final|int|String|var|if|else|for|true|false|null|extends|this)\b/',
            function ($m) { return '<span class="k">' . $m[1] . '</span>'; },
            $texto
        );
    }
    $filas .= '<div class="ln"><span class="num">' . $numero . '</span><span class="txt">' . $texto . '</span></div>';
}

$alto = count($lineas) * 22 + 110;
$html = '<!DOCTYPE html><html><head><meta charset="utf-8"><style>
body{margin:0;background:#ffffff;font-family:Consolas,"Courier New",monospace;font-size:15px;}
.bar{background:#1e3a5f;color:#ffffff;padding:11px 18px;font-family:Segoe UI,Arial,sans-serif;font-size:14px;font-weight:600;}
.wrap{padding:14px 0 18px 0;}
.ln{display:flex;line-height:22px;white-space:pre;}
.num{width:48px;text-align:right;color:#94a3b8;padding-right:14px;}
.txt{color:#1e293b;}
.k{color:#1d4ed8;font-weight:600;}
.c{color:#15803d;font-style:italic;}
</style></head><body>
<div class="bar">selenium/src/test/java/DemoSelenium/VentaTest.java</div>
<div class="wrap">' . $filas . '</div></body></html>';
file_put_contents($dir . '/codigo_ventatest.html', $html);
echo "codigo_ventatest.html alto={$alto}\n";

// ---------- Captura de la ejecucion de Selenium ----------
$log = leerLineas($raiz . '/docs/pruebas/evidencias/logs/selenium.log');
$sel = [];
foreach ($log as $linea) {
    if (strpos($linea, 'Tests run:') !== false || strpos($linea, 'BUILD SUCCESS') !== false) {
        $sel[] = preg_replace('/^\[INFO\]\s*/', '', $linea);
    }
}
$sel = array_slice($sel, -16);

function consolaHtml($titulo, $lineas, $alto) {
    $filas = '';
    foreach ($lineas as $linea) {
        $clase = 'n';
        if (strpos($linea, 'BUILD SUCCESS') !== false) { $clase = 'ok'; }
        if (strpos($linea, 'ERROR') !== false || strpos($linea, 'FAILURE') !== false) { $clase = 'err'; }
        $filas .= '<div class="l ' . $clase . '">' . esc($linea) . '</div>';
    }
    return '<!DOCTYPE html><html><head><meta charset="utf-8"><style>
body{margin:0;background:#0b1220;font-family:Consolas,"Courier New",monospace;font-size:15px;}
.bar{background:#1e293b;color:#e2e8f0;padding:11px 18px;font-family:Segoe UI,Arial,sans-serif;font-size:14px;font-weight:600;}
.wrap{padding:14px 20px;}
.l{line-height:24px;color:#cbd5e1;white-space:pre-wrap;}
.ok{color:#4ade80;font-weight:700;}
.err{color:#f87171;}
</style></head><body>
<div class="bar">' . esc($titulo) . '</div>
<div class="wrap">' . $filas . '</div></body></html>';
}

file_put_contents($dir . '/ejecucion_selenium.html', consolaHtml('mvn test -Dtest=Evidencias33Test / suite Selenium', $sel, count($sel) * 24 + 110));
echo "ejecucion_selenium.html lineas=" . count($sel) . "\n";

// ---------- Captura de la ejecucion de PHPUnit ----------
$logPhp = leerLineas($raiz . '/docs/pruebas/evidencias/logs/phpunit.log');
$php = array_values(array_filter($logPhp, function ($linea) {
    return strpos($linea, '/ 56') !== false || strpos($linea, 'Time:') !== false || strpos($linea, 'OK (') !== false;
}));
$php = array_slice($php, -5);
file_put_contents($dir . '/ejecucion_phpunit.html', consolaHtml('vendor/bin/phpunit (unitarias e integracion)', $php, count($php) * 24 + 110));
echo "ejecucion_phpunit.html lineas=" . count($php) . "\n";
