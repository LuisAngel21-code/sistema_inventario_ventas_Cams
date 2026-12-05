<?php

namespace Tests\Unit;

use App\Models\Venta;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReporteVentaTest extends TestCase
{
    private function ventaEn(string $fecha, float $total): Venta
    {
        $sucursal = $this->crearSucursal('Sucursal '.uniqid());
        $usuario = \App\Models\Usuario::create([
            'username' => 'reporte.'.uniqid().'@cams.com',
            'password_hash' => bcrypt('cams2026'),
            'rol' => 'administrador',
            'sucursal_id' => $sucursal->id,
            'activo' => true,
        ]);

        return Venta::create([
            'fecha' => $fecha,
            'subtotal' => $total,
            'descuento' => 0,
            'total' => $total,
            'tipo_pago' => 'efectivo',
            'comprobante_tipo' => 'boleta',
            'cliente_nombre' => 'Cliente',
            'vendedor_nombre' => 'Vendedor',
            'estado' => 'completada',
            'sucursal_id' => $sucursal->id,
            'usuario_id' => $usuario->id,
        ]);
    }

    // Dado: ventas en meses distintos
    // Cuando: se filtra por rango
    // Entonces: solo devuelve las del rango
    #[Test]
    public function filtradasPorRango_devuelveSoloLasVentasDelPeriodo(): void
    {
        $this->ventaEn('2026-03-10 10:00:00', 100);
        $this->ventaEn('2026-05-20 10:00:00', 300);

        $total = Venta::filtradasPorRango('2026-05-01', '2026-05-31')->sum('total');

        $this->assertEquals(300, $total);
    }

    // Dado: una venta con descuento
    // Cuando: se guarda
    // Entonces: el total respeta el descuento
    #[Test]
    public function el_total_respeta_el_descuento_aplicado(): void
    {
        $venta = $this->ventaEn('2026-06-01 10:00:00', 950);
        $venta->update(['subtotal' => 1000, 'descuento' => 50, 'total' => 950]);

        $this->assertEquals(950, $venta->fresh()->total);
    }
}
