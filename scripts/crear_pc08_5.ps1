$ErrorActionPreference = "Stop"

$raiz = "C:\Users\luisa\tienda-cams"
$datos = Get-Content (Join-Path $raiz "docs\pruebas\pc08_datos5.json") -Raw -Encoding UTF8 | ConvertFrom-Json

$src = "C:\Users\luisa\Downloads\PC_08_Formato_Proyecto.docx"
$dst = "C:\Users\luisa\PC_08_Formato_Proyecto_COMPLETADO_5.docx"

$w0 = New-Object -ComObject Word.Application
$w0.Visible = $false
$w0.DisplayAlerts = 0
$d0 = $w0.Documents.Open($src, $false, $true)
$d0.SaveAs([ref]$dst, [ref]12)
$d0.Close($false)
$w0.Quit()

$word = New-Object -ComObject Word.Application
$word.Visible = $false
$word.DisplayAlerts = 0
$doc = $word.Documents.Open($dst, $false, $false)

foreach ($p in $doc.Paragraphs) {
    if (-not $p.Range.Information(12)) { $p.Range.Font.Color = 0 }
}

# Tabla 1
$t1 = $doc.Tables.Item(1)
$t1.Cell(2, 2).Range.Text = $datos.proyecto + " / " + $datos.equipo
$t1.Cell(3, 2).Range.Text = $datos.flujo
$t1.Cell(4, 2).Range.Text = $datos.lenguaje
for ($r = 2; $r -le $t1.Rows.Count; $r++) { $t1.Rows.Item($r).Range.Font.Color = 0 }

# Tabla 2: 13 pruebas
$t2 = $doc.Tables.Item(2)
while ($t2.Rows.Count -lt 14) { $t2.Rows.Add() | Out-Null }
for ($i = 0; $i -lt 13; $i++) {
    $r = $i + 2
    $pr = $datos.pruebas[$i]
    $t2.Cell($r, 1).Range.Text = $pr.id
    $t2.Cell($r, 2).Range.Text = $pr.titulo
    $t2.Cell($r, 3).Range.Text = $pr.esperado
}
for ($r = 2; $r -le $t2.Rows.Count; $r++) {
    $t2.Rows.Item($r).Range.Font.Size = 9
    $t2.Rows.Item($r).Range.Font.Color = 0
}

# Tabla 3: pasos de las 13
$t3 = $doc.Tables.Item(3)
$totalFilas = 1
foreach ($g in $datos.pasos) { $totalFilas += 1 + $g.pasos.Count }
while ($t3.Rows.Count -lt $totalFilas) { $t3.Rows.Add() | Out-Null }

$fila = 2
foreach ($g in $datos.pasos) {
    $t3.Cell($fila, 1).Range.Text = $g.id
    $t3.Cell($fila, 2).Range.Text = $g.titulo
    $t3.Cell($fila, 3).Range.Text = "Datos de la prueba"
    $t3.Rows.Item($fila).Range.Font.Bold = 1
    $fila++
    $n = 1
    foreach ($paso in $g.pasos) {
        $t3.Cell($fila, 1).Range.Text = [string]$n
        $t3.Cell($fila, 2).Range.Text = $paso.accion
        $t3.Cell($fila, 3).Range.Text = $paso.dato
        $fila++
        $n++
    }
}
for ($r = 2; $r -le $t3.Rows.Count; $r++) {
    $t3.Rows.Item($r).Range.Font.Size = 9
    $t3.Rows.Item($r).Range.Font.Color = 0
}

# Tabla 4: scripts (la fila de la captura se deja como texto)
$t4 = $doc.Tables.Item(4)
$archivos = ($datos.scripts | ForEach-Object { $_.archivo }) -join "`r"
$rutas = ($datos.scripts | ForEach-Object { $_.ruta }) -join "`r"
$t4.Cell(2, 1).Range.Text = $archivos
$t4.Cell(2, 2).Range.Text = $rutas
$t4.Rows.Item(2).Range.Font.Size = 8
$t4.Rows.Item(2).Range.Font.Color = 0

# Tabla 5: 5 evidencias (texto + ruta, sin imagenes)
$t5 = $doc.Tables.Item(5)
while ($t5.Rows.Count -lt 5) { $t5.Rows.Add() | Out-Null }
for ($i = 0; $i -lt 5; $i++) {
    $ev = $datos.evidencias[$i]
    $t5.Cell($i + 1, 1).Range.Text = $ev.texto + "`r`nRuta: " + $ev.ruta
    $t5.Rows.Item($i + 1).Range.Font.Size = 9
    $t5.Rows.Item($i + 1).Range.Font.Color = 0
}

# Tabla 6: resultados de las 5
$t6 = $doc.Tables.Item(6)
while ($t6.Rows.Count -lt 6) { $t6.Rows.Add() | Out-Null }
for ($i = 0; $i -lt 5; $i++) {
    $res = $datos.resultados[$i]
    $r = $i + 2
    $t6.Cell($r, 1).Range.Text = $res.esperado
    $t6.Cell($r, 2).Range.Text = $res.obtenido
    $t6.Cell($r, 3).Range.Text = $res.estado
}
for ($r = 2; $r -le $t6.Rows.Count; $r++) {
    $t6.Rows.Item($r).Range.Font.Size = 9
    $t6.Rows.Item($r).Range.Font.Color = 0
}

# Observaciones
$doc.Content.InsertAfter("`r`n" + $datos.observaciones)
$doc.Paragraphs.Item($doc.Paragraphs.Count).Range.Font.Color = 0

$doc.Save()
$paginas = $doc.ComputeStatistics(2)
$imagenes = $doc.InlineShapes.Count
$doc.Close($false)
$word.Quit()

"Paginas: $paginas"
"Imagenes: $imagenes"
"Archivo: $dst"
