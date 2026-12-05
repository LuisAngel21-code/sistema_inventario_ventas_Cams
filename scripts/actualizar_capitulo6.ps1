$ErrorActionPreference = "Stop"
$docx = "C:\Users\luisa\tienda-cams\docs\pruebas\Capitulo_VI_Aseguramiento_Pruebas.docx"

$word = New-Object -ComObject Word.Application
$word.Visible = $false
$word.DisplayAlerts = 0
$doc = $word.Documents.Open($docx, $false, $false)

function Reemplazar($find, $repl) {
    $f = $doc.Content.Find
    $f.ClearFormatting()
    $f.Replacement.ClearFormatting()
    $f.Execute($find, $false, $false, $false, $false, $false, $true, 1, $false, $repl, 2) | Out-Null
}

Reemplazar "Sprints 1 al 4" "Sprints 1 al 5"
Reemplazar "11 historias de usuario y 33 criterios de aceptación, todos con al menos una prueba automatizada y evidencia de ejecución. Las historias HU-11 y HU-12, correspondientes al Sprint 5, quedaron fuera del alcance de esta entrega y no se incluyeron en la matriz." "13 historias de usuario y 39 criterios de aceptación, todos con al menos una prueba automatizada y evidencia de ejecución. El Sprint 5 incorpora la HU-11 (reportes con exportación a PDF y Excel) y la HU-12 (dashboard con indicadores y gráficos), ya incluidas en la matriz."
Reemplazar "11 de 11 (100%)" "13 de 13 (100%)"
Reemplazar "33 de 33 (100%)" "39 de 39 (100%)"

# Anexo del Sprint 5
$doc.Content.InsertAfter("`r`n")
$doc.Content.InsertAfter("Sprint 5. Reportes y dashboard`r`n")
$doc.Content.InsertAfter("En el Sprint 5 se completaron la HU-11 (reportes de ventas e inventario) y la HU-12 (dashboard). Los reportes filtran por fecha y sucursal, agrupan las ventas por dia, mes, sucursal, producto, vendedor y tipo de pago, y se exportan a PDF y Excel. El dashboard resume los indicadores con graficos de barras y lineas en escala de azules.`r`n")
$doc.Content.InsertAfter("Pruebas: unitarias ReporteVentaTest (2); integracion ReporteTest (5) y DashboardTest (4); BDD hu11_reportes (3) y hu12_dashboard (2); Selenium ReporteTest.java (1) y DashboardTest.java (1).`r`n")

$doc.Save()
$pag = $doc.ComputeStatistics(2)
$doc.Close($false)
try { $word.Quit() } catch {}
"Capitulo VI actualizado: paginas=$pag"
