$ErrorActionPreference = "Stop"
$raiz = "C:\Users\luisa\tienda-cams"
$d = Get-Content (Join-Path $raiz "docs\pruebas\pc13_datos.json") -Raw -Encoding UTF8 | ConvertFrom-Json
$src = "C:\Users\luisa\Downloads\PC_13_T3_Formato_UPN.docx"
$dst = "C:\Users\luisa\PC_13_T3_COMPLETADO_v2.docx"

$w0 = New-Object -ComObject Word.Application; $w0.Visible=$false; $w0.DisplayAlerts=0
$d0 = $w0.Documents.Open($src,$false,$true); $d0.SaveAs([ref]$dst,[ref]12); $d0.Close($false); try { $w0.Quit() } catch {}

$word = New-Object -ComObject Word.Application; $word.Visible=$false; $word.DisplayAlerts=0
$doc = $word.Documents.Open($dst,$false,$false)

foreach ($p in $doc.Paragraphs) { if (-not $p.Range.Information(12)) { $p.Range.Font.Color = 0 } }

$t1=$doc.Tables.Item(1); $t1.Cell(2,1).Range.Text=$d.proyecto; $t1.Cell(2,2).Range.Text=$d.equipo; $t1.Rows.Item(2).Range.Font.Color=0

$t2=$doc.Tables.Item(2)
for($i=0;$i -lt $d.metricas.Count;$i++){ $r=$i+2; for($c=0;$c -lt 3;$c++){ $t2.Cell($r,$c+1).Range.Text=[string]$d.metricas[$i][$c] } }
for($r=2;$r -le $t2.Rows.Count;$r++){ $t2.Rows.Item($r).Range.Font.Size=9; $t2.Rows.Item($r).Range.Font.Color=0 }

$t3=$doc.Tables.Item(3)
for($i=0;$i -lt $d.accesibilidad.Count;$i++){ $r=$i+2; for($c=0;$c -lt 3;$c++){ $t3.Cell($r,$c+1).Range.Text=[string]$d.accesibilidad[$i][$c] } }
for($r=2;$r -le $t3.Rows.Count;$r++){ $t3.Rows.Item($r).Range.Font.Size=9; $t3.Rows.Item($r).Range.Font.Color=0 }

$t4=$doc.Tables.Item(4)
for($c=0;$c -lt 3;$c++){ $t4.Cell(2,$c+1).Range.Text=[string]$d.jmeter[0][$c] }
$t4.Rows.Item(2).Range.Font.Size=9; $t4.Rows.Item(2).Range.Font.Color=0

# Evidencias: lighthouse en la celda, jmeter debajo antes de la seccion 5
$t5=$doc.Tables.Item(5); $t5.Cell(1,1).Range.Text=""
$img1=$doc.InlineShapes.AddPicture($d.imagenes.lighthouse,$false,$true,$t5.Cell(1,1).Range); $img1.LockAspectRatio=-1; $img1.Width=430

$heading5=$null
foreach ($par in $doc.Paragraphs) { if ($par.Range.Text -like "*5. Entregables*") { $heading5=$par; break } }
if ($heading5 -ne $null) {
    $heading5.Range.InsertParagraphBefore()
    $nuevo=$heading5.Previous(1)
    $nuevo.Range.ParagraphFormat.Alignment=1
    $img2=$doc.InlineShapes.AddPicture($d.imagenes.jmeter,$false,$true,$nuevo.Range); $img2.LockAspectRatio=-1; $img2.Width=430
}

$t6=$doc.Tables.Item(6)
while ($t6.Rows.Count -lt ($d.entregables.Count + 1)) { $t6.Rows.Add() | Out-Null }
for($i=0;$i -lt $d.entregables.Count;$i++){ $r=$i+2; $t6.Cell($r,1).Range.Text=[string]$d.entregables[$i][0]; $t6.Cell($r,2).Range.Text=[string]$d.entregables[$i][1] }
for($r=2;$r -le $t6.Rows.Count;$r++){ $t6.Rows.Item($r).Range.Font.Size=8; $t6.Rows.Item($r).Range.Font.Color=0 }

$doc.Content.InsertAfter("`r`n" + $d.conclusion)
$doc.Paragraphs.Item($doc.Paragraphs.Count).Range.Font.Color=0

$doc.Save(); $pag=$doc.ComputeStatistics(2); $imgs=$doc.InlineShapes.Count; $doc.Close($false); try { $word.Quit() } catch {}
"PC_13 paginas: $pag | imagenes: $imgs"
