$ErrorActionPreference = "Stop"
$raiz = "C:\Users\luisa\tienda-cams"
$d = Get-Content (Join-Path $raiz "docs\pruebas\pc12_datos.json") -Raw -Encoding UTF8 | ConvertFrom-Json
$src = "C:\Users\luisa\Downloads\PC_12_T3_Formato_UPN.docx"
$dst = "C:\Users\luisa\PC_12_T3_COMPLETADO.docx"

$w0 = New-Object -ComObject Word.Application; $w0.Visible=$false; $w0.DisplayAlerts=0
$d0 = $w0.Documents.Open($src,$false,$true); $d0.SaveAs([ref]$dst,[ref]12); $d0.Close($false); $w0.Quit()

$word = New-Object -ComObject Word.Application; $word.Visible=$false; $word.DisplayAlerts=0
$doc = $word.Documents.Open($dst,$false,$false)

foreach ($p in $doc.Paragraphs) { if (-not $p.Range.Information(12)) { $p.Range.Font.Color = 0 } }

$t1=$doc.Tables.Item(1); $t1.Cell(2,1).Range.Text=$d.proyecto; $t1.Cell(2,2).Range.Text=$d.equipo; $t1.Rows.Item(2).Range.Font.Color=0

$t2=$doc.Tables.Item(2)
for($i=0;$i -lt $d.refactors.Count;$i++){ $r=$i+2; for($c=0;$c -lt 3;$c++){ $t2.Cell($r,$c+1).Range.Text=[string]$d.refactors[$i][$c] } }
for($r=2;$r -le $t2.Rows.Count;$r++){ $t2.Rows.Item($r).Range.Font.Size=9; $t2.Rows.Item($r).Range.Font.Color=0 }

$t3=$doc.Tables.Item(3)
for($i=0;$i -lt $d.pruebas.Count;$i++){ $r=$i+2; for($c=0;$c -lt 4;$c++){ $t3.Cell($r,$c+1).Range.Text=[string]$d.pruebas[$i][$c] } }
for($r=2;$r -le $t3.Rows.Count;$r++){ $t3.Rows.Item($r).Range.Font.Size=9; $t3.Rows.Item($r).Range.Font.Color=0 }

# Evidencia: codigo en la celda, ejecucion debajo antes de la seccion 5
$t4=$doc.Tables.Item(4); $t4.Cell(1,1).Range.Text=""
$img1=$doc.InlineShapes.AddPicture($d.imagenes.codigo,$false,$true,$t4.Cell(1,1).Range); $img1.LockAspectRatio=-1; $img1.Width=430

$heading5=$null
foreach ($par in $doc.Paragraphs) { if ($par.Range.Text -like "*5. Repositorio*") { $heading5=$par; break } }
if ($heading5 -ne $null) {
    $heading5.Range.InsertParagraphBefore()
    $nuevo=$heading5.Previous(1)
    $nuevo.Range.ParagraphFormat.Alignment=1
    $img2=$doc.InlineShapes.AddPicture($d.imagenes.ejecucion,$false,$true,$nuevo.Range); $img2.LockAspectRatio=-1; $img2.Width=430
}

$t5=$doc.Tables.Item(5)
while ($t5.Rows.Count -lt ($d.repo.Count + 1)) { $t5.Rows.Add() | Out-Null }
for($i=0;$i -lt $d.repo.Count;$i++){ $r=$i+2; $t5.Cell($r,1).Range.Text=[string]$d.repo[$i][0]; $t5.Cell($r,2).Range.Text=[string]$d.repo[$i][1] }
for($r=2;$r -le $t5.Rows.Count;$r++){ $t5.Rows.Item($r).Range.Font.Size=9; $t5.Rows.Item($r).Range.Font.Color=0 }

$doc.Save(); $pag=$doc.ComputeStatistics(2); $imgs=$doc.InlineShapes.Count; $doc.Close($false); $word.Quit()
"PC_12 paginas: $pag | imagenes: $imgs"
