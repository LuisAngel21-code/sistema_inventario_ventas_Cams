package Ejemplo;

import java.io.ByteArrayOutputStream;
import java.nio.ByteBuffer;
import java.time.Instant;
import javax.crypto.Mac;
import javax.crypto.spec.SecretKeySpec;

public final class Totp {

    private static final String ALFABETO = "ABCDEFGHIJKLMNOPQRSTUVWXYZ234567";

    private Totp() {
    }

    public static String now(String secretoBase32) {
        return generar(secretoBase32, Instant.now().getEpochSecond() / 30);
    }

    static String generar(String secretoBase32, long contador) {
        byte[] clave = decodificarBase32(secretoBase32);
        byte[] datos = ByteBuffer.allocate(8).putLong(contador).array();

        try {
            Mac mac = Mac.getInstance("HmacSHA1");
            mac.init(new SecretKeySpec(clave, "HmacSHA1"));
            byte[] hash = mac.doFinal(datos);

            int offset = hash[hash.length - 1] & 0x0F;
            int binario = ((hash[offset] & 0x7F) << 24)
                    | ((hash[offset + 1] & 0xFF) << 16)
                    | ((hash[offset + 2] & 0xFF) << 8)
                    | (hash[offset + 3] & 0xFF);

            return String.format("%06d", binario % 1_000_000);
        } catch (Exception e) {
            throw new IllegalStateException("No se pudo calcular el codigo OTP", e);
        }
    }

    static byte[] decodificarBase32(String texto) {
        String limpio = texto.replace("=", "").replace(" ", "").toUpperCase();
        ByteArrayOutputStream salida = new ByteArrayOutputStream();
        int buffer = 0;
        int bits = 0;

        for (char caracter : limpio.toCharArray()) {
            int valor = ALFABETO.indexOf(caracter);
            if (valor < 0) {
                continue;
            }
            buffer = (buffer << 5) | valor;
            bits += 5;
            if (bits >= 8) {
                salida.write((buffer >> (bits - 8)) & 0xFF);
                bits -= 8;
            }
        }

        return salida.toByteArray();
    }
}
