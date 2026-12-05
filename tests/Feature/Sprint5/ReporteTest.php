<?php

namespace Tests\Feature\Sprint5;

use App\Models\Sucursal;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReporteTest extends TestCase
{
    private Usuario $admin;
    private Sucursal $sucursal;
    private \App\Models\Producto $producto;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sucursal = $this->crearSucursal();
        $this->admin = $this->crearUsuario('administrador', $this->sucursal->id);
        $this->producto = $this->crearProducto([
            'codigo' => 'REP-001',
            'nombre' => 'Cama Reporte',
            'precio_base' => 1000,
            'stock' => 5,
            'stock_minimo' => 8,
        ]);
        $this->crearStock($this->producto, $this->sucursal, 5);

        $venta = Venta::create([
            'fecha' => now(),
            'subtotal' => 2000,
            'descuento' => 0,
            'total' => 2000,
            'tipo_pago' => 'efectivo',
            'comprobante_tipo' => 'boleta',
            'cliente_nombre' => 'Juan Perez',
            'vendedor_nombre' => 'Maria Garcia',
            'estado' => 'completada',
            'sucursal_id' => $this->sucursal->id,
            'usuario_id' => $this->admin->id,
        ]);

        DB::table('detalle_ventas')->insert([
            'venta_id' => $venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
            'precio_unitario' => 1000,
        ]);
    }

    #[Test]
    public function administrador_ve_el_reporte_de_ventas(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/reportes');

        $respuesta->assertOk();
        $respuesta->assertSee('Reportes');
        $respuesta->assertSee('Ventas por sucursal');
    }

    #[Test]
    public function el_reporte_respeta_el_filtro_de_fechas(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/reportes?fecha_inicio=2000-01-01&fecha_fin=2000-01-31');

        $respuesta->assertOk();
        $respuesta->assertSee('Sin ventas en el periodo.');
    }

    #[Test]
    public function se_puede_exportar_el_reporte_en_pdf(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/reportes/pdf');

        $respuesta->assertOk();
        $respuesta->assertHeader('content-type', 'application/pdf');
    }

    #[Test]
    public function se_puede_exportar_el_reporte_en_excel(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/reportes/excel');

        $respuesta->assertOk();
        $this->assertStringContainsString('spreadsheet', $respuesta->headers->get('content-type'));
    }

    #[Test]
    public function el_reporte_muestra_los_productos_con_stock_bajo(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/reportes');

        $respuesta->assertOk();
        $respuesta->assertSee('Cama Reporte');
    }
}
