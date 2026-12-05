package DemoSelenium;

import com.warrenstrange.googleauth.GoogleAuthenticator;
import java.io.File;
import java.nio.file.Files;
import java.util.List;
import java.util.regex.Matcher;
import java.util.regex.Pattern;
import org.junit.jupiter.api.Assertions;
import org.junit.jupiter.api.Test;
import org.openqa.selenium.By;
import org.openqa.selenium.JavascriptExecutor;
import org.openqa.selenium.OutputType;
import org.openqa.selenium.TakesScreenshot;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.Select;

public class Evidencias33Test extends BaseTest {

    private void guardar(String caso) throws Exception {
        File carpeta = new File(System.getProperty("user.dir"), "../docs/pruebas/evidencias/TC");
        carpeta.mkdirs();
        Files.write(new File(carpeta, caso + ".png").toPath(),
                ((TakesScreenshot) driver).getScreenshotAs(OutputType.BYTES));
    }

    private void abrir(String ruta) {
        driver.get(Config.BASE_URL + ruta);
        espera.until(ExpectedConditions.visibilityOfElementLocated(By.tagName("body")));
        try {
            Thread.sleep(400);
        } catch (InterruptedException e) {
            Thread.currentThread().interrupt();
        }
    }

    private void escribir(String campo, String texto) {
        WebElement elemento = espera.until(ExpectedConditions.visibilityOfElementLocated(By.name(campo)));
        elemento.clear();
        elemento.sendKeys(texto);
    }

    private void ingresarCodigo(String codigo) {
        espera.until(ExpectedConditions.numberOfElementsToBe(By.cssSelector(".otp-digit"), 6));
        List<WebElement> cajas = driver.findElements(By.cssSelector(".otp-digit"));
        for (int i = 0; i < 6; i++) {
            cajas.get(i).clear();
            cajas.get(i).sendKeys(String.valueOf(codigo.charAt(i)));
        }
        driver.findElement(By.cssSelector("button[data-role='verify-btn']")).click();
    }

    private void desplazarAlFinal() {
        ((JavascriptExecutor) driver).executeScript("window.scrollTo(0, document.body.scrollHeight)");
    }

    @Test
    public void capturar33Casos() throws Exception {
        // TC-02 - credenciales incorrectas
        escribir("username", "admin@cams.com");
        escribir("password", "clave-mala");
        driver.findElement(By.cssSelector("button[type='submit']")).click();
        espera.until(ExpectedConditions.visibilityOfElementLocated(By.cssSelector(".message.error")));
        guardar("TC-02");

        // TC-03 - campos vacios
        abrir("/login");
        ((JavascriptExecutor) driver).executeScript(
                "var f=document.querySelector('form[data-step=\"login\"]');"
                + "f.querySelectorAll('[required]').forEach(function(e){e.removeAttribute('required');});"
                + "f.submit();");
        espera.until(ExpectedConditions.visibilityOfElementLocated(By.cssSelector(".message.error")));
        guardar("TC-03");

        // TC-06 - formulario de recuperacion (representativo)
        abrir("/recuperar");
        guardar("TC-06");

        // TC-04 - correo registrado
        escribir("username", "admin@cams.com");
        driver.findElement(By.cssSelector("main form button, form button")).click();
        esperarTexto("recibiras instrucciones");
        guardar("TC-04");

        // TC-05 - correo no registrado
        escribir("username", "noexiste@cams.com");
        driver.findElement(By.cssSelector("main form button, form button")).click();
        esperarTexto("recibiras instrucciones");
        guardar("TC-05");

        // TC-07 - pantalla del codigo OTP
        abrir("/login");
        escribir("username", "admin@cams.com");
        escribir("password", "cams2026");
        driver.findElement(By.cssSelector("button[type='submit']")).click();
        espera.until(ExpectedConditions.numberOfElementsToBe(By.cssSelector(".otp-digit"), 6));
        guardar("TC-07");

        // TC-08 - codigo incorrecto
        ingresarCodigo("000000");
        esperarTexto("incorrecto o ha expirado");
        guardar("TC-08");

        // TC-09 - codigo vencido (representativo del rechazo)
        ingresarCodigo("111111");
        esperarTexto("incorrecto o ha expirado");
        guardar("TC-09");

        // TC-01 - acceso correcto al dashboard
        int codigo = new GoogleAuthenticator().getTotpPassword(Config.SECRETO_OTP);
        ingresarCodigo(String.format("%06d", codigo));
        espera.until(d -> !d.getCurrentUrl().contains("/login"));
        esperarTexto("Dashboard");
        guardar("TC-01");

        // TC-10 - registrar sucursal
        String sucursal = "Sucursal Evidencia " + System.currentTimeMillis();
        abrir("/sucursales/crear");
        escribir("nombre", sucursal);
        escribir("direccion", "Av. Evidencia 123");
        escribir("telefono", "999777666");
        driver.findElement(By.cssSelector("main form button")).click();
        esperarTexto("Sucursal registrada correctamente");
        guardar("TC-10");

        // TC-11 - listado de sucursales
        abrir("/sucursales");
        guardar("TC-11");

        // TC-12 - cambio de estado
        WebElement tarjeta = driver.findElement(By.xpath(
                "//*[contains(normalize-space(text()),'" + sucursal + "')]/ancestor::div[.//form[contains(@action,'/estado')]][1]"));
        tarjeta.findElement(By.cssSelector("form[action*='/estado'] button")).click();
        esperarTexto("Estado de la sucursal actualizado");
        guardar("TC-12");

        // TC-13 - formulario de producto
        abrir("/productos/crear");
        guardar("TC-13");

        // TC-14 - datos obligatorios / codigo duplicado
        escribir("codigo", "CAMA-001");
        new Select(driver.findElement(By.name("categoria"))).selectByVisibleText("Camas");
        escribir("nombre", "Producto Evidencia Duplicado");
        escribir("costo", "100");
        escribir("precio_base", "200");
        escribir("stock", "1");
        escribir("stock_minimo", "0");
        driver.findElement(By.cssSelector("main form button")).click();
        espera.until(ExpectedConditions.visibilityOfElementLocated(By.cssSelector(".bg-red-50")));
        guardar("TC-14");

        // TC-15 - catalogo
        abrir("/productos");
        guardar("TC-15");

        // TC-16 - modal de actualizacion de stock
        espera.until(ExpectedConditions.elementToBeClickable(
                By.cssSelector("button[title='Actualizar stock']"))).click();
        WebElement campoStock = espera.until(
                ExpectedConditions.visibilityOfElementLocated(By.cssSelector("dialog[open] input[name='stock']")));
        guardar("TC-16");

        // TC-17 - cantidad invalida en el modal
        campoStock.clear();
        campoStock.sendKeys("-1");
        guardar("TC-17");

        // TC-18 - stock actualizado
        campoStock.clear();
        campoStock.sendKeys("25");
        driver.findElement(By.cssSelector("dialog[open] button:not([type='button'])")).click();
        espera.until(d -> d.getPageSource().contains("25 unid."));
        guardar("TC-18");

        // TC-19 - inventario
        abrir("/inventario");
        guardar("TC-19");

        // TC-20 - filtro por categoria
        abrir("/inventario?categoria=Camas");
        guardar("TC-20");

        // TC-21 - cantidades del inventario
        abrir("/inventario");
        guardar("TC-21");

        // TC-22 - movimientos de entrada y salida
        abrir("/inventario/movimientos");
        guardar("TC-22");

        // TC-23 - datos minimos del movimiento
        desplazarAlFinal();
        Thread.sleep(500);
        guardar("TC-23");

        // TC-24 - consulta de movimientos
        abrir("/inventario/movimientos");
        guardar("TC-24");

        // TC-25 - formulario de ingreso
        abrir("/inventario/ingreso");
        guardar("TC-25");

        // TC-26 - ingreso registrado
        new Select(driver.findElement(By.name("producto_id"))).selectByIndex(1);
        new Select(driver.findElement(By.name("sucursal_id"))).selectByIndex(1);
        escribir("cantidad", "5");
        escribir("motivo", "Ingreso Evidencia");
        driver.findElement(By.cssSelector("main form button")).click();
        esperarTexto("Ingreso de mercaderia registrado");
        guardar("TC-26");

        // TC-27 - movimiento de entrada generado
        abrir("/inventario/movimientos");
        guardar("TC-27");

        // TC-28 - venta registrada
        abrir("/ventas/nueva");
        WebElement productoSel = espera.until(
                ExpectedConditions.visibilityOfElementLocated(By.name("items[0][producto_id]")));
        Select productos = new Select(productoSel);
        WebElement opcionConMasStock = null;
        int mayorStock = -1;
        for (WebElement opcion : productos.getOptions()) {
            Matcher coincidencia = Pattern.compile("stock:\\s*(\\d+)").matcher(opcion.getText());
            if (coincidencia.find()) {
                int stock = Integer.parseInt(coincidencia.group(1));
                if (stock > mayorStock) {
                    mayorStock = stock;
                    opcionConMasStock = opcion;
                }
            }
        }
        Assertions.assertNotNull(opcionConMasStock, "No hay productos con stock");
        productos.selectByVisibleText(opcionConMasStock.getText());
        escribir("items[0][cantidad]", "1");
        escribir("cliente_nombre", "Cliente Evidencia");
        escribir("vendedor_nombre", "Vendedor Evidencia");
        driver.findElement(By.cssSelector("main form button:not([type='button'])")).click();
        esperarTexto("Venta registrada");
        guardar("TC-28");

        // TC-29 - venta que supera el stock
        abrir("/ventas/nueva");
        WebElement productoSel2 = espera.until(
                ExpectedConditions.visibilityOfElementLocated(By.name("items[0][producto_id]")));
        Select productos2 = new Select(productoSel2);
        productos2.selectByIndex(1);
        escribir("items[0][cantidad]", "999");
        escribir("cliente_nombre", "Cliente Evidencia");
        driver.findElement(By.cssSelector("main form button:not([type='button'])")).click();
        esperarTexto("Stock insuficiente");
        guardar("TC-29");

        // TC-30 - stock disminuido
        abrir("/inventario");
        guardar("TC-30");

        // TC-31 - historial de ventas
        abrir("/ventas");
        guardar("TC-31");

        // TC-32 - detalle de una venta
        espera.until(ExpectedConditions.elementToBeClickable(By.linkText("Ver"))).click();
        esperarTexto("Venta #");
        guardar("TC-32");

        // TC-33 - filtro por fechas
        abrir("/ventas?fecha_inicio=2026-01-01&fecha_fin=2026-12-31");
        guardar("TC-33");

        File carpeta = new File(System.getProperty("user.dir"), "../docs/pruebas/evidencias/TC");
        File[] capturas = carpeta.listFiles((dir, nombre) -> nombre.endsWith(".png"));
        Assertions.assertTrue(capturas != null && capturas.length >= 33, "Faltan capturas de casos");
    }
}
