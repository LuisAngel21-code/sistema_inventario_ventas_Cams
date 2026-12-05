$ErrorActionPreference = "Stop"

$raiz = "C:\Users\luisa\tienda-cams"
$datos = Get-Content (Join-Path $raiz "docs\pruebas\pc08_datos.json") -Raw -Encoding UTF8 | ConvertFrom-Json

$src = "C:\Users\luisa\Downloads\PC_08_Formato_Proyecto.docx"
$dst = "C:\Users\luisa\PC_08_Formato_Proyecto_COMPLETADO_v4.docx"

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

# Texto negro solo en parrafos fuera de tablas (encabezados de tabla se conservan)
foreach ($p in $doc.Paragraphs) {
    if (-not $p.Range.Information(12)) {
        $p.Range.Font.Color = 0
    }
}

# Tabla 1
$t1 = $doc.Tables.Item(1)
$t1.Cell(2, 2).Range.Text = $datos.proyecto + " / " + $datos.equipo
$t1.Cell(3, 2).Range.Text = $datos.flujo
$t1.Cell(4, 2).Range.Text = $datos.lenguaje
for ($r = 2; $r -le $t1.Rows.Count; $r++) { $t1.Rows.Item($r).Range.Font.Color = 0 }

# Tabla 2: 10 pruebas
$t2 = $doc.Tables.Item(2)
while ($t2.Rows.Count -lt 11) { $t2.Rows.Add() | Out-Null }
for ($i = 0; $i -lt 10; $i++) {
    $r = $i + 2
    $pr = $datos.pruebas[$i]
    $t2.Cell($r, 1).Range.Text = $pr.id
    $t2.Cell($r, 2).Range.Text = $pr.objetivo
    $t2.Cell($r, 3).Range.Text = $pr.esperado
}
for ($r = 2; $r -le $t2.Rows.Count; $r++) {
    $t2.Rows.Item($r).Range.Font.Size = 9
    $t2.Rows.Item($r).Range.Font.Color = 0
}

# Tabla 3: pasos
$t3 = $doc.Tables.Item(3)
for ($i = 0; $i -lt 5; $i++) {
    $r = $i + 2
    $t3.Cell($r, 2).Range.Text = $datos.pasos[$i].accion
    $t3.Cell($r, 3).Range.Text = $datos.pasos[$i].dato
}
for ($r = 2; $r -le $t3.Rows.Count; $r++) {
    $t3.Rows.Item($r).Range.Font.Size = 9
    $t3.Rows.Item($r).Range.Font.Color = 0
}

# Tabla 4: scripts + imagen de codigo
$t4 = $doc.Tables.Item(4)
$archivos = ($datos.scripts | ForEach-Object { $_.archivo }) -join "`r"
$rutas = ($datos.scripts | ForEach-Object { $_.ruta }) -join "`r"
$t4.Cell(2, 1).Range.Text = $archivos
$t4.Cell(2, 2).Range.Text = $rutas
$t4.Rows.Item(2).Range.Font.Size = 8
$t4.Rows.Item(2).Range.Font.Color = 0
$t4.Rows.Item(3).Delete()
$heading5 = $null
foreach ($par in $doc.Paragraphs) {
    if ($par.Range.Text -like "*5. Ejecuci*") { $heading5 = $par; break }
}
if ($heading5 -ne $null) {
    $heading5.Range.InsertParagraphBefore()
    $nuevo = $heading5.Previous(1)
    $nuevo.Range.ParagraphFormat.Alignment = 1
    $imgCodigo = $doc.InlineShapes.AddPicture($datos.imagenes.codigo, $false, $true, $nuevo.Range)
    $imgCodigo.LockAspectRatio = -1
    $imgCodigo.Width = 450
}

# Tabla 5: evidencias
$t5 = $doc.Tables.Item(5)
$t5.Cell(1, 1).Range.Text = ""
$imgEjec = $doc.InlineShapes.AddPicture($datos.imagenes.ejecucion, $false, $true, $t5.Cell(1, 1).Range)
$imgEjec.LockAspectRatio = -1
$imgEjec.Width = 400
$t5.Cell(2, 1).Range.Text = ""
$imgRes = $doc.InlineShapes.AddPicture($datos.imagenes.resultado, $false, $true, $t5.Cell(2, 1).Range)
$imgRes.LockAspectRatio = -1
$imgRes.Width = 400

# Tabla 6: resultado
$t6 = $doc.Tables.Item(6)
$t6.Cell(2, 1).Range.Text = $datos.resultado.esperado
$t6.Cell(2, 2).Range.Text = $datos.resultado.obtenido
$t6.Cell(2, 3).Range.Text = $datos.resultado.estado
for ($r = 2; $r -le $t6.Rows.Count; $r++) {
    $t6.Rows.Item($r).Range.Font.Size = 9
    $t6.Rows.Item($r).Range.Font.Color = 0
}

# Observaciones al final
$doc.Content.InsertAfter("`r`n" + $datos.observaciones)
$doc.Paragraphs.Item($doc.Paragraphs.Count).Range.Font.Color = 0

$doc.Save()
$paginas = $doc.ComputeStatistics(2)
$imagenes = $doc.InlineShapes.Count
$doc.Close($false)
$word.Quit()

"Paginas: $paginas"
"Imagenes insertadas: $imagenes"
"Archivo: $dst"
