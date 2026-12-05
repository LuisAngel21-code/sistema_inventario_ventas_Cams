$ErrorActionPreference = "Stop"
$raiz = "C:\Users\luisa\tienda-cams"
$d = Get-Content (Join-Path $raiz "docs\pruebas\pc13_datos.json") -Raw -Encoding UTF8 | ConvertFrom-Json
$src = "C:\Users\luisa\Downloads\PC_13_T3_Formato_UPN.docx"
$dst = "C:\Users\luisa\PC_13_T3_COMPLETADO_v3.docx"

$w0 = New-Object -ComObject Word.Application; $w0.Visible=$false; $w0.DisplayAlerts=0
$d0 = $w0.Documents.Open($src,$false,$true); $d0.SaveAs([ref]$dst,[ref]12); $d0.Close($false); try { $w0.Quit() } catch {}

$word = New-Object -ComObject Word.Application; $word.Visible=$false; $word.DisplayAlerts=0
$doc = $word.Documents.Open($dst,$false,$false)

foreach ($p in $doc.Paragraphs) { if (-not $p.Range.Information(12)) { $p.Range.Font.Color = 0 } }

$t1=$doc.Tables.Item(1); $t1.Cell(2,1).Range.Text=$d.proyecto; $t1.Cell(2,2).Range.Text=$d.equipo; $t1.Rows.Item(2).Range.Font.Color=0

$t2=$doc.Tables.Item(2)
while ($t2.Rows.Count -lt ($d.metricas.Count + 1)) { $t2.Rows.Add() | Out-Null }
for($i=0;$i -lt $d.metricas.Count;$i++){ $r=$i+2; for($c=0;$c -lt 3;$c++){ $t2.Cell($r,$c+1).Range.Text=[string]$d.metricas[$i][$c] } }
for($r=2;$r -le $t2.Rows.Count;$r++){ $t2.Rows.Item($r).Range.Font.Size=9; $t2.Rows.Item($r).Range.Font.Color=0 }

$t3=$doc.Tables.Item(3)
for($i=0;$i -lt $d.accesibilidad.Count;$i++){ $r=$i+2; for($c=0;$c -lt 3;$c++){ $t3.Cell($r,$c+1).Range.Text=[string]$d.accesibilidad[$i][$c] } }
for($r=2;$r -le $t3.Rows.Count;$r++){ $t3.Rows.Item($r).Range.Font.Size=8; $t3.Rows.Item($r).Range.Font.Color=0 }

$t4=$doc.Tables.Item(4)
for($c=0;$c -lt 3;$c++){ $t4.Cell(2,$c+1).Range.Text=[string]$d.jmeter[0][$c] }
$t4.Rows.Item(2).Range.Font.Size=9; $t4.Rows.Item(2).Range.Font.Color=0

$t5=$doc.Tables.Item(5); $t5.Cell(1,1).Range.Text=""
$img=$doc.InlineShapes.AddPicture($d.imagenes.lighthouse,$false,$true,$t5.Cell(1,1).Range); $img.LockAspectRatio=-1; $img.Width=430

$heading5=$null
foreach ($par in $doc.Paragraphs) { if ($par.Range.Text -like "*5. Entregables*") { $heading5=$par; break } }
if ($heading5 -ne $null) {
    $rutas = @($d.imagenes.jmeter, $d.imagenes.wave_productos, $d.imagenes.wave_dashboard, $d.imagenes.wave_login, $d.imagenes.wave_reports)
    foreach ($ruta in $rutas) {
        $heading5.Range.InsertParagraphBefore()
        $nuevo=$heading5.Previous(1)
        $nuevo.Range.ParagraphFormat.Alignment=1
        $im=$doc.InlineShapes.AddPicture($ruta,$false,$true,$nuevo.Range); $im.LockAspectRatio=-1; $im.Width=430
    }
}

$t6=$doc.Tables.Item(6)
while ($t6.Rows.Count -lt ($d.entregables.Count + 1)) { $t6.Rows.Add() | Out-Null }
for($i=0;$i -lt $d.entregables.Count;$i++){ $r=$i+2; $t6.Cell($r,1).Range.Text=[string]$d.entregables[$i][0]; $t6.Cell($r,2).Range.Text=[string]$d.entregables[$i][1] }
for($r=2;$r -le $t6.Rows.Count;$r++){ $t6.Rows.Item($r).Range.Font.Size=8; $t6.Rows.Item($r).Range.Font.Color=0 }

$doc.Content.InsertAfter("`r`n" + $d.conclusion)
$doc.Paragraphs.Item($doc.Paragraphs.Count).Range.Font.Color=0

$doc.Save(); $pag=$doc.ComputeStatistics(2); $imgs=$doc.InlineShapes.Count; $doc.Close($false); try { $word.Quit() } catch {}
"PC_13 v3 paginas: $pag | imagenes: $imgs"
