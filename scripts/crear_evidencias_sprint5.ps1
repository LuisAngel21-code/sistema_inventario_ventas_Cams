$ErrorActionPreference = "Stop"
$raiz = "C:\Users\luisa\tienda-cams"
$dst = "C:\Users\luisa\Evidencias_Sprint5.docx"
$sel = "$raiz\docs\pruebas\evidencias\selenium"
$s5 = "$raiz\docs\pruebas\evidencias\sprint5"

$items = @(
    @{ img = "$sel\ReporteTest_reportes_debeMostrarResumenGraficosYExportaciones.png"; txt = "Reportes: resumen de ventas, graficos con escala de azules y botones de exportacion." },
    @{ img = "$sel\DashboardTest_dashboard_debeMostrarIndicadoresYGraficos.png"; txt = "Dashboard: indicadores del mes y graficos de barras y linea." },
    @{ img = "$s5\evidencia_pdf.png"; txt = "Reporte exportado en PDF." },
    @{ img = "$s5\evidencia_excel.png"; txt = "Reporte exportado en Excel." }
)

$word = New-Object -ComObject Word.Application
$word.Visible = $false
$word.DisplayAlerts = 0
$doc = $word.Documents.Add()

$p = $doc.Content.Paragraphs.Add()
$p.Range.Text = "Evidencias Sprint 5 - Reportes y Dashboard"
$p.Range.Font.Bold = $true
$p.Range.Font.Size = 16
$p.Range.Font.Color = 0
$p.Range.InsertParagraphAfter()

foreach ($it in $items) {
    if (-not (Test-Path $it.img)) { continue }
    $par = $doc.Content.Paragraphs.Add()
    $par.Range.Text = $it.txt
    $par.Range.Font.Size = 11
    $par.Range.Font.Color = 0
    $par.Range.InsertParagraphAfter()

    $parImg = $doc.Content.Paragraphs.Add()
    $img = $doc.InlineShapes.AddPicture($it.img, $false, $true, $parImg.Range)
    $img.LockAspectRatio = -1
    $img.Width = 430
    $parImg.Range.InsertParagraphAfter()
}

$doc.SaveAs([ref]$dst, [ref]12)
$pag = $doc.ComputeStatistics(2)
$imgs = $doc.InlineShapes.Count
$doc.Close($false)
try { $word.Quit() } catch {}
"Evidencias_Sprint5 paginas=$pag imagenes=$imgs -> $dst"
