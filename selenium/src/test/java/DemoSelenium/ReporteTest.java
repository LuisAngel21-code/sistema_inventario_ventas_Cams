package DemoSelenium;

import org.junit.jupiter.api.Assertions;
import org.junit.jupiter.api.Test;
import org.openqa.selenium.By;
import org.openqa.selenium.support.ui.ExpectedConditions;

public class ReporteTest extends BaseTest {

    @Test
    public void reportes_debeMostrarResumenGraficosYExportaciones() {
        iniciarSesion("admin@cams.com", "cams2026");

        driver.get(Config.BASE_URL + "/reportes");

        espera.until(ExpectedConditions.visibilityOfElementLocated(By.tagName("canvas")));

        String origen = driver.getPageSource();
        Assertions.assertTrue(origen.contains("Reportes"), "No se muestra el titulo de reportes");
        Assertions.assertTrue(origen.contains("Ventas por sucursal"), "No se muestra el resumen por sucursal");
        Assertions.assertTrue(origen.contains("Exportar PDF"), "No se muestra el boton PDF");
        Assertions.assertTrue(origen.contains("Exportar Excel"), "No se muestra el boton Excel");
    }
}
