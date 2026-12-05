package DemoSelenium;

import org.junit.jupiter.api.Assertions;
import org.junit.jupiter.api.Test;
import org.openqa.selenium.By;
import org.openqa.selenium.support.ui.ExpectedConditions;

public class DashboardTest extends BaseTest {

    @Test
    public void dashboard_debeMostrarIndicadoresYGraficos() {
        iniciarSesion("admin@cams.com", "cams2026");

        driver.get(Config.BASE_URL + "/dashboard");

        espera.until(ExpectedConditions.visibilityOfElementLocated(By.id("chart-mensual")));

        String origen = driver.getPageSource();
        Assertions.assertTrue(origen.contains("Dashboard"), "No se muestra el dashboard");
        Assertions.assertTrue(origen.contains("Ventas del mes"), "No se muestra el KPI de ventas");
        Assertions.assertTrue(origen.contains("Evolución mensual"), "No se muestra el grafico mensual");
    }
}
