$ErrorActionPreference = "Stop"

$raiz = "C:\Users\luisa\tienda-cams"
$datos = Get-Content (Join-Path $raiz "docs\pruebas\pc10_datos.json") -Raw -Encoding UTF8 | ConvertFrom-Json
$wordCasos = (Get-Content (Join-Path $raiz "docs\pruebas\pc10_word.json") -Raw -Encoding UTF8 | ConvertFrom-Json).casos

$src = "C:\Users\luisa\Downloads\PC_10_Formato_Proyecto.docx"
$dst = "C:\Users\luisa\PC_10_Formato_Proyecto_COMPLETADO.docx"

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
$t1.Cell(2, 1).Range.Text = $datos.proyecto
$t1.Cell(2, 2).Range.Text = $datos.equipo
$t1.Cell(2, 3).Range.Text = $datos.herramienta
$t1.Rows.Item(2).Range.Font.Color = 0

# Tabla 2: 20 casos (10 PU + 10 PF)
$t2 = $doc.Tables.Item(2)
while ($t2.Rows.Count -lt ($wordCasos.Count + 1)) { $t2.Rows.Add() | Out-Null }
for ($i = 0; $i -lt $wordCasos.Count; $i++) {
    $r = $i + 2
    $c = $wordCasos[$i]
    $t2.Cell($r, 1).Range.Text = $c[0]
    $t2.Cell($r, 2).Range.Text = $c[1]
    $t2.Cell($r, 3).Range.Text = $c[2]
    $t2.Cell($r, 4).Range.Text = $c[3]
    $t2.Cell($r, 5).Range.Text = $c[4]
    $t2.Cell($r, 6).Range.Text = $c[5]
}
for ($r = 2; $r -le $t2.Rows.Count; $r++) {
    $t2.Rows.Item($r).Range.Font.Size = 8
    $t2.Rows.Item($r).Range.Font.Color = 0
}

# Tabla 3: defectos
$t3 = $doc.Tables.Item(3)
while ($t3.Rows.Count -lt ($datos.defectos.Count + 1)) { $t3.Rows.Add() | Out-Null }
for ($i = 0; $i -lt $datos.defectos.Count; $i++) {
    $d = $datos.defectos[$i]
    $r = $i + 2
    $t3.Cell($r, 1).Range.Text = $d.id
    $t3.Cell($r, 2).Range.Text = $d.caso
    $t3.Cell($r, 3).Range.Text = $d.descripcion
    $t3.Cell($r, 4).Range.Text = $d.severidad
    $t3.Cell($r, 5).Range.Text = $d.estado
}
for ($r = 2; $r -le $t3.Rows.Count; $r++) {
    $t3.Rows.Item($r).Range.Font.Size = 9
    $t3.Rows.Item($r).Range.Font.Color = 0
}

# Reemplazar la nota de ejemplo
foreach ($par in $doc.Paragraphs) {
    if ($par.Range.Text -like "*registros anteriores*") {
        $rango = $par.Range
        $rango.MoveEnd(1, -1) | Out-Null
        $rango.Text = "Nota: " + $datos.nota
        $rango.Font.Color = 0
        break
    }
}

# Tabla 4: evidencias (2 imagenes)
$t4 = $doc.Tables.Item(4)
$t4.Cell(1, 1).Range.Text = ""
$img1 = $doc.InlineShapes.AddPicture($datos.imagenes.phpunit, $false, $true, $t4.Cell(1, 1).Range)
$img1.LockAspectRatio = -1
$img1.Width = 430

$doc.Content.InsertParagraphAfter()
$ultimo = $doc.Paragraphs.Item($doc.Paragraphs.Count)
$ultimo.Range.ParagraphFormat.Alignment = 1
$img2 = $doc.InlineShapes.AddPicture($datos.imagenes.selenium, $false, $true, $ultimo.Range)
$img2.LockAspectRatio = -1
$img2.Width = 430

$doc.Save()
$paginas = $doc.ComputeStatistics(2)
$imagenes = $doc.InlineShapes.Count
$doc.Close($false)
$word.Quit()

"Paginas: $paginas"
"Imagenes: $imagenes"
"Archivo: $dst"
