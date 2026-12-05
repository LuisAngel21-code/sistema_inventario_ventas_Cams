package Ejemplo;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertTrue;
import static us.abstracta.jmeter.javadsl.JmeterDsl.*;

import java.io.IOException;
import java.time.Duration;
import org.junit.jupiter.api.Test;
import us.abstracta.jmeter.javadsl.core.TestPlanStats;

public class PruebaVentaCamsTest {

    private static final String BASE = "http://127.0.0.1:8000";
    private static final String USUARIO = "carga@cams.com";
    private static final String CLAVE = "cams2026";
    private static final String SECRETO_2FA = "JBSWY3DPEHPK3PXP";
    private static final String PRODUCTO_ID = "2";
    private static final String REGEX_TOKEN = "name=\"_token\"[^>]*value=\"([^\"]+)\"";

    @Test
    public void pruebaLoginYVenta() throws IOException {
        TestPlanStats r = testPlan(
                threadGroup(5, 2,
                        httpSampler("01 GET /login", BASE + "/login")
                                .followRedirects(true)
                                .children(regexExtractor("token", REGEX_TOKEN).defaultValue("SIN_TOKEN")),
                        httpSampler("02 POST /login", BASE + "/login")
                                .method("POST")
                                .followRedirects(true)
                                .param("_token", "${token}")
                                .param("username", USUARIO)
                                .param("password", CLAVE),
                        httpSampler("03 GET /login (2FA)", BASE + "/login")
                                .followRedirects(true)
                                .children(regexExtractor("token", REGEX_TOKEN).defaultValue("SIN_TOKEN")),
                        httpSampler("04 POST /login/verificar", BASE + "/login/verificar")
                                .method("POST")
                                .followRedirects(true)
                                .param("_token", "${token}")
                                .param("codigo", "${codigo}")
                                .children(jsr223PreProcessor("totp", vars -> {
                                    vars.vars.put("codigo", Totp.now(SECRETO_2FA));
                                })),
                        httpSampler("05 GET /ventas/nueva", BASE + "/ventas/nueva")
                                .followRedirects(true)
                                .children(regexExtractor("token", REGEX_TOKEN).defaultValue("SIN_TOKEN")),
                        httpSampler("06 POST /ventas", BASE + "/ventas")
                                .method("POST")
                                .followRedirects(true)
                                .param("_token", "${token}")
                                .param("sucursal_id", "1")
                                .param("tipo_pago", "efectivo")
                                .param("comprobante_tipo", "boleta")
                                .param("cliente_nombre", "Cliente Carga")
                                .param("vendedor_nombre", "Vendedor Carga")
                                .param("items[0][producto_id]", PRODUCTO_ID)
                                .param("items[0][cantidad]", "1")
                                .children(responseAssertion().containsSubstrings("Venta registrada"))
                ),
                httpCookies().clearCookiesBetweenIterations(true),
                jtlWriter("resultados"),
                htmlReporter("reporte-ventas")
        ).run();

        long solicitudes = r.overall().samplesCount();
        long errores = r.overall().errorsCount();
        Duration promedio = r.overall().sampleTime().mean();
        Duration p95 = r.overall().sampleTime().perc95();
        Duration p99 = r.overall().sampleTimePercentile99();
        Duration minimo = r.overall().sampleTime().min();
        Duration maximo = r.overall().sampleTime().max();
        Duration mediana = r.overall().sampleTime().median();
        Duration duracion = r.duration();
        double porSegundo = solicitudes / (duracion.toMillis() / 1000.0);

        System.out.println("**** RESULTADOS FLUJO LOGIN + VENTA ****");
        System.out.println("Usuarios virtuales : 5 (2 iteraciones cada uno)");
        System.out.println("Ventas registradas esperadas : 10");
        System.out.println("Solicitudes ejecutadas : " + solicitudes);
        System.out.println("Solicitudes con errores : " + errores);
        System.out.println("Tiempo promedio de respuesta : " + promedio.toMillis() + " ms");
        System.out.println("Tiempo minimo : " + minimo.toMillis() + " ms");
        System.out.println("Tiempo maximo : " + maximo.toMillis() + " ms");
        System.out.println("Mediana : " + mediana.toMillis() + " ms");
        System.out.println("Percentil 95 (p95) : " + p95.toMillis() + " ms");
        System.out.println("Percentil 99 (p99) : " + p99.toMillis() + " ms");
        System.out.println("Duracion total : " + duracion.toMillis() + " ms");
        System.out.println("Rendimiento : " + String.format("%.2f", porSegundo) + " req/s");

        assertTrue(solicitudes >= 6, "Se esperaban al menos 6 peticiones");
        assertEquals(0, errores, "Hubo peticiones con error o la venta no se registro");
    }
}
