$ErrorActionPreference = "Stop"
$raiz = "C:\Users\luisa\tienda-cams"
$d = Get-Content (Join-Path $raiz "docs\pruebas\pc11_datos.json") -Raw -Encoding UTF8 | ConvertFrom-Json
$src = "C:\Users\luisa\Downloads\PC_11_T3_Formato_UPN.docx"
$dst = "C:\Users\luisa\PC_11_T3_COMPLETADO_v4.docx"

$w0 = New-Object -ComObject Word.Application; $w0.Visible=$false; $w0.DisplayAlerts=0
$d0 = $w0.Documents.Open($src,$false,$true); $d0.SaveAs([ref]$dst,[ref]12); $d0.Close($false); try { $w0.Quit() } catch {}

$word = New-Object -ComObject Word.Application; $word.Visible=$false; $word.DisplayAlerts=0
$doc = $word.Documents.Open($dst,$false,$false)

foreach ($p in $doc.Paragraphs) { if (-not $p.Range.Information(12)) { $p.Range.Font.Color = 0 } }

$t1=$doc.Tables.Item(1); $t1.Cell(2,1).Range.Text=$d.proyecto; $t1.Cell(2,2).Range.Text=$d.equipo; $t1.Rows.Item(2).Range.Font.Color=0

$t2=$doc.Tables.Item(2)
for($i=0;$i -lt $d.cobertura.Count;$i++){ $r=$i+2; for($c=0;$c -lt 5;$c++){ $t2.Cell($r,$c+1).Range.Text=[string]$d.cobertura[$i][$c] } }
for($r=2;$r -le $t2.Rows.Count;$r++){ $t2.Rows.Item($r).Range.Font.Size=10; $t2.Rows.Item($r).Range.Font.Color=0 }

$t3=$doc.Tables.Item(3)
for($i=0;$i -lt $d.defectos.Count;$i++){ $r=$i+2; for($c=0;$c -lt 4;$c++){ $t3.Cell($r,$c+1).Range.Text=[string]$d.defectos[$i][$c] } }
for($r=2;$r -le $t3.Rows.Count;$r++){ $t3.Rows.Item($r).Range.Font.Size=9; $t3.Rows.Item($r).Range.Font.Color=0 }

$t4=$doc.Tables.Item(4)
for($i=0;$i -lt $d.riesgos.Count;$i++){ $r=$i+2; for($c=0;$c -lt 3;$c++){ $t4.Cell($r,$c+1).Range.Text=[string]$d.riesgos[$i][$c] } }
for($r=2;$r -le $t4.Rows.Count;$r++){ $t4.Rows.Item($r).Range.Font.Size=9; $t4.Rows.Item($r).Range.Font.Color=0 }

$t5=$doc.Tables.Item(5); $t5.Cell(1,1).Range.Text=""
$img1=$doc.InlineShapes.AddPicture($d.imagenes.productos,$false,$true,$t5.Cell(1,1).Range); $img1.LockAspectRatio=-1; $img1.Width=430

$heading5=$null
foreach ($par in $doc.Paragraphs) { if ($par.Range.Text -like "*5. Conclusi*") { $heading5=$par; break } }
if ($heading5 -ne $null) {
    $heading5.Range.InsertParagraphBefore()
    $nuevo=$heading5.Previous(1)
    $nuevo.Range.ParagraphFormat.Alignment=1
    $img2=$doc.InlineShapes.AddPicture($d.imagenes.dashboard,$false,$true,$nuevo.Range); $img2.LockAspectRatio=-1; $img2.Width=430
}

function InsertarAntes($doc, $patron, $texto) {
    foreach ($par in $doc.Paragraphs) {
        if ($par.Range.Text -like $patron) {
            $par.Range.InsertBefore($texto + "`r")
            $par.Range.Font.Color = 0
            return
        }
    }
}

InsertarAntes $doc "*1. Cobertura*" $d.parrafos.s1
InsertarAntes $doc "*2. Defectos*" $d.parrafos.s2
InsertarAntes $doc "*3. Riesgos*" $d.parrafos.s3
InsertarAntes $doc "*4. Inspecci*" $d.parrafos.s4
InsertarAntes $doc "*5. Conclusi*" $d.parrafos.s5

$doc.Content.InsertAfter("`r`n" + $d.conclusion)
$doc.Paragraphs.Item($doc.Paragraphs.Count).Range.Font.Color=0

$doc.Save(); $pag=$doc.ComputeStatistics(2); $imgs=$doc.InlineShapes.Count; $doc.Close($false); try { $word.Quit() } catch {}
"PC_11 v4 paginas: $pag | imagenes: $imgs"
