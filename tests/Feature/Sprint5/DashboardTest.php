<?php

namespace Tests\Feature\Sprint5;

use App\Models\Sucursal;
use App\Models\Usuario;
use App\Models\Venta;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    private Usuario $admin;
    private Sucursal $sucursal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sucursal = $this->crearSucursal();
        $this->admin = $this->crearUsuario('administrador', $this->sucursal->id);

        Venta::create([
            'fecha' => now(),
            'subtotal' => 5000,
            'descuento' => 0,
            'total' => 5000,
            'tipo_pago' => 'tarjeta',
            'comprobante_tipo' => 'factura',
            'cliente_nombre' => 'Ana Lopez',
            'vendedor_nombre' => 'Maria Garcia',
            'estado' => 'completada',
            'sucursal_id' => $this->sucursal->id,
            'usuario_id' => $this->admin->id,
        ]);
    }

    #[Test]
    public function administrador_ve_el_dashboard_con_graficos(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/dashboard');

        $respuesta->assertOk();
        $respuesta->assertSee('Dashboard');
        $respuesta->assertSee('Evolución mensual');
    }

    #[Test]
    public function el_dashboard_calcula_las_ventas_del_mes(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/dashboard');

        $respuesta->assertOk();
        $respuesta->assertSee('5,000.00');
    }

    #[Test]
    public function el_dashboard_permite_filtrar_por_sucursal(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/dashboard?sucursal_id='.$this->sucursal->id);

        $respuesta->assertOk();
    }

    #[Test]
    public function un_encargado_de_tienda_no_accede_al_dashboard(): void
    {
        $vendedor = $this->crearUsuario('encargado_tienda', $this->sucursal->id);

        $this->actingAs($vendedor)->get('/dashboard')->assertForbidden();
    }
}
