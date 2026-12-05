<?php

namespace Tests\Feature\Sprint1;

use App\Models\Sucursal;
use App\Models\Usuario;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class QrPrimeraVezTest extends TestCase
{
    private Sucursal $sucursal;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sucursal = $this->crearSucursal();
    }

    #[Test]
    public function el_qr_se_muestra_solo_la_primera_vez(): void
    {
        $usuario = $this->crearUsuario('encargado_tienda', $this->sucursal->id);

        // Primera vez: aun no tiene secreto, se muestra el QR para escanear.
        $this->post('/login', ['username' => $usuario->username, 'password' => 'cams2026']);
        $this->get('/login')->assertOk()->assertSee('Escanea');

        // Ya con secreto guardado: no vuelve a mostrar el QR.
        $usuario->two_factor_secret = 'JBSWY3DPEHPK3PXP';
        $usuario->save();

        $this->post('/login', ['username' => $usuario->username, 'password' => 'cams2026']);
        $this->get('/login')->assertOk()->assertDontSee('Escanea')->assertSee('autenticadora');
    }
}
