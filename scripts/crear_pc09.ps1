$ErrorActionPreference = "Stop"

$raiz = "C:\Users\luisa\tienda-cams"
$datos = Get-Content (Join-Path $raiz "docs\pruebas\pc09_datos.json") -Raw -Encoding UTF8 | ConvertFrom-Json
$casosJson = Get-Content (Join-Path $raiz "docs\pruebas\casos.json") -Raw -Encoding UTF8 | ConvertFrom-Json
$casos = $casosJson.casos

$src = "C:\Users\luisa\Downloads\PC_09_Formato_Proyecto.docx"
$dst = "C:\Users\luisa\PC_09_Formato_Proyecto_COMPLETADO.docx"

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

# Tabla 1 - Datos del proyecto
$t1 = $doc.Tables.Item(1)
$t1.Cell(2, 2).Range.Text = $datos.proyecto
$t1.Cell(3, 2).Range.Text = $datos.equipo
$t1.Cell(4, 2).Range.Text = $datos.herramienta
for ($r = 2; $r -le $t1.Rows.Count; $r++) { $t1.Rows.Item($r).Range.Font.Color = 0 }

# Tabla 2 - 33 casos
$t2 = $doc.Tables.Item(2)
$totalCasos = $casos.Count
while ($t2.Rows.Count -lt ($totalCasos + 1)) { $t2.Rows.Add() | Out-Null }
for ($i = 0; $i -lt $totalCasos; $i++) {
    $r = $i + 2
    $c = $casos[$i]
    $t2.Cell($r, 1).Range.Text = $c.id
    $t2.Cell($r, 2).Range.Text = $c.prioridad
    $t2.Cell($r, 3).Range.Text = $c.datos
    $t2.Cell($r, 4).Range.Text = $c.esperado
    $t2.Cell($r, 5).Range.Text = $c.criterio
}
for ($r = 2; $r -le $t2.Rows.Count; $r++) {
    $t2.Rows.Item($r).Range.Font.Size = 8
    $t2.Rows.Item($r).Range.Font.Color = 0
}

# Tabla 4 - enlaces / archivos
$t4 = $doc.Tables.Item(4)
while ($t4.Rows.Count -lt 4) { $t4.Rows.Add() | Out-Null }
for ($i = 0; $i -lt 3; $i++) {
    $e = $datos.enlaces[$i]
    $r = $i + 2
    $t4.Cell($r, 1).Range.Text = $e.nombre
    $t4.Cell($r, 2).Range.Text = $e.detalle
}
for ($r = 2; $r -le $t4.Rows.Count; $r++) {
    $t4.Rows.Item($r).Range.Font.Size = 9
    $t4.Rows.Item($r).Range.Font.Color = 0
}

$doc.Save()
$paginas = $doc.ComputeStatistics(2)
$doc.Close($false)
$word.Quit()

"Paginas: $paginas"
"Casos: $totalCasos"
"Archivo: $dst"
