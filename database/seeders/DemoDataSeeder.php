<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    // HU-11/HU-12: carga datos de demostracion para que los reportes y el dashboard se vean llenos.
    public function run(): void
    {
        mt_srand(2026);

        $this->limpiar();

        $sucursales = [
            ['nombre' => 'Tienda Central', 'direccion' => 'Av. Principal 123', 'telefono' => '987654321'],
            ['nombre' => 'Sucursal Norte', 'direccion' => 'Av. Norte 456', 'telefono' => '987654322'],
            ['nombre' => 'Sucursal Sur', 'direccion' => 'Av. Sur 789', 'telefono' => '987654323'],
            ['nombre' => 'Sucursal Este', 'direccion' => 'Av. Este 321', 'telefono' => '987654324'],
        ];
        DB::table('sucursales')->insert($sucursales);
        $sucursalIds = DB::table('sucursales')->pluck('id')->all();

        $secreto = 'JBSWY3DPEHPK3PXP';
        $usuarios = [
            ['admin@cams.com', 'administrador', 1],
            ['jefe@cams.com', 'jefe', 1],
            ['almacen@cams.com', 'encargado_almacen', 1],
            ['tienda@cams.com', 'encargado_tienda', 2],
            ['carga@cams.com', 'encargado_tienda', 1],
            ['ventas.norte@cams.com', 'encargado_tienda', 2],
            ['ventas.sur@cams.com', 'encargado_tienda', 3],
            ['ventas.este@cams.com', 'encargado_tienda', 4],
            ['almacen.norte@cams.com', 'encargado_almacen', 2],
            ['almacen.sur@cams.com', 'encargado_almacen', 3],
        ];
        $filasUsuarios = [];
        foreach ($usuarios as [$username, $rol, $sucursalId]) {
            $filasUsuarios[] = [
                'username' => $username,
                'password_hash' => Hash::make('cams2026'),
                'rol' => $rol,
                'sucursal_id' => $sucursalId,
                'activo' => 1,
                'two_factor_secret' => $secreto,
            ];
        }
        DB::table('usuarios')->insert($filasUsuarios);

        // Catalogo variado de muebleria.
        $catalogo = [
            ['Camas', 'Cama', 2500, 3500],
            ['Colchones', 'Colchon', 1800, 2520],
            ['Bases', 'Base', 800, 1120],
            ['Cabeceras', 'Cabecera', 600, 950],
            ['Roperos', 'Ropero', 1500, 2200],
            ['Mesas', 'Mesa', 700, 1100],
            ['Sillas', 'Silla', 180, 320],
            ['Sofas', 'Sofa', 1600, 2400],
            ['Veladores', 'Velador', 350, 580],
            ['Comedores', 'Comedor', 1900, 2900],
        ];
        $marcas = ['Cams', 'Rosen', 'Paraiso', 'Dormilux', 'Maderas Perú'];
        $proveedores = ['Maderas del Sur', 'Importaciones Andinas', 'Distribuidora Pacífico', 'Corporación Lima', 'Muebles Perú'];
        $nombres = ['Oslo', 'Milán', 'Atenas', 'Roma', 'París', 'Tokio', 'Boston', 'Verona'];
        $etiquetas = ['Cama Queen', 'Colchón Viscoelástico', 'Base Cama', 'Cabecera Tapizada', 'Ropero 3 Puertas', 'Mesa de Comedor', 'Silla Ejecutiva', 'Sofá 3 Cuerpos', 'Velador Nórdico', 'Comedor 6 Sillas'];

        $filasProductos = [];
        $contador = 1;
        for ($i = 0; $i < 50; $i++) {
            [$categoria, $base, $costo, $precio] = $catalogo[$i % count($catalogo)];
            $codigo = strtoupper(substr($base, 0, 3)).'-'.str_pad((string) $contador, 3, '0', STR_PAD_LEFT);
            $filasProductos[] = [
                'codigo' => $codigo,
                'nombre' => $etiquetas[$i % count($etiquetas)].' '.$nombres[$i % count($nombres)],
                'descripcion' => 'Línea '.$categoria.' para el hogar',
                'categoria' => $categoria,
                'marca' => $marcas[$i % count($marcas)],
                'proveedor' => $proveedores[$i % count($proveedores)],
                'costo' => $costo + mt_rand(0, 120),
                'precio_base' => $precio + mt_rand(0, 200),
                'stock' => 0,
                'stock_minimo' => mt_rand(3, 8),
                'activo' => 1,
            ];
            $contador++;
        }
        DB::table('productos')->insert($filasProductos);
        $productos = DB::table('productos')->get(['id', 'precio_base', 'costo']);

        // Stock por sucursal y total en el producto.
        $filasStock = [];
        $totalesPorProducto = [];
        foreach ($productos as $producto) {
            foreach ($sucursalIds as $sucursalId) {
                $cantidad = mt_rand(0, 40);
                $filasStock[] = ['producto_id' => $producto->id, 'sucursal_id' => $sucursalId, 'cantidad' => $cantidad];
                $totalesPorProducto[$producto->id] = ($totalesPorProducto[$producto->id] ?? 0) + $cantidad;
            }
        }
        // El producto 2 (usado por la prueba de carga) siempre tiene stock en la sucursal 1.
        foreach ($filasStock as &$fila) {
            if ($fila['producto_id'] == 2 && $fila['sucursal_id'] == 1) {
                $fila['cantidad'] = 500;
                $totalesPorProducto[2] = ($totalesPorProducto[2] ?? 0) + 500;
            }
        }
        unset($fila);
        DB::table('stock')->insert($filasStock);
        foreach ($totalesPorProducto as $productoId => $total) {
            DB::table('productos')->where('id', $productoId)->update(['stock' => $total]);
        }

        // Movimientos de los ultimos 6 meses.
        $motivos = ['Compra a proveedor', 'Reposición de stock', 'Venta', 'Ajuste de inventario', 'Devolución de cliente'];
        $filasMovimientos = [];
        for ($i = 0; $i < 600; $i++) {
            $producto = $productos[mt_rand(0, count($productos) - 1)];
            $filasMovimientos[] = [
                'producto_id' => $producto->id,
                'sucursal_id' => $sucursalIds[mt_rand(0, 3)],
                'tipo' => mt_rand(0, 1) ? 'entrada' : 'salida',
                'cantidad' => mt_rand(1, 15),
                'motivo' => $motivos[mt_rand(0, count($motivos) - 1)],
                'usuario_id' => mt_rand(1, 10),
                'fecha' => now()->subDays(mt_rand(0, 180))->subMinutes(mt_rand(0, 1440))->toDateTimeString(),
            ];
        }
        foreach (array_chunk($filasMovimientos, 150) as $lote) {
            DB::table('movimientos')->insert($lote);
        }

        // Ventas de los ultimos 6 meses.
        $tiposPago = ['efectivo', 'tarjeta', 'transferencia', 'yape', 'plin'];
        $comprobantes = ['boleta', 'factura'];
        $clientes = ['María Fernanda Quispe Huamán', 'Carlos Alberto Ramírez Salazar', 'Ana Lucía Torres Vega', 'Jorge Luis Mendoza Ríos', 'Sofía Alejandra Díaz Paredes', 'Pedro Antonio Silva Castro', 'Lucía Elena Rojas Campos', 'Luis Miguel Ramos Flores', 'Elena Isabel Vargas Núñez', 'Diego Fernando Castro Lozano'];
        $vendedores = ['María García Paredes', 'Carlos Torres Ríos', 'Ana López Vega', 'Luis Ramos Flores', 'Sofía Díaz Campos'];

        for ($i = 0; $i < 500; $i++) {
            $sucursalId = $sucursalIds[mt_rand(0, 3)];
            $usuarioId = mt_rand(4, 10);
            $fecha = now()->subDays(mt_rand(0, 180))->subMinutes(mt_rand(0, 1440));

            $detalles = [];
            $subtotal = 0;
            $cantidadItems = mt_rand(1, 4);
            $usados = [];
            for ($j = 0; $j < $cantidadItems; $j++) {
                $producto = $productos[mt_rand(0, count($productos) - 1)];
                if (isset($usados[$producto->id])) {
                    continue;
                }
                $usados[$producto->id] = true;
                $cantidad = mt_rand(1, 5);
                $precio = (float) $producto->precio_base;
                $subtotal += $cantidad * $precio;
                $detalles[] = ['producto_id' => $producto->id, 'cantidad' => $cantidad, 'precio_unitario' => $precio];
            }

            $descuento = mt_rand(0, 10) === 0 ? round($subtotal * 0.05, 2) : 0;
            $total = $subtotal - $descuento;

            $ventaId = DB::table('ventas')->insertGetId([
                'fecha' => $fecha->toDateTimeString(),
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'total' => $total,
                'tipo_pago' => $tiposPago[mt_rand(0, count($tiposPago) - 1)],
                'comprobante_tipo' => $comprobantes[mt_rand(0, 1)],
                'cliente_nombre' => $clientes[mt_rand(0, count($clientes) - 1)],
                'vendedor_nombre' => $vendedores[mt_rand(0, count($vendedores) - 1)],
                'estado' => 'completada',
                'sucursal_id' => $sucursalId,
                'usuario_id' => $usuarioId,
            ]);

            foreach ($detalles as $detalle) {
                DB::table('detalle_ventas')->insert([
                    'venta_id' => $ventaId,
                    'producto_id' => $detalle['producto_id'],
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                ]);
            }
        }

        $this->command?->info('Datos de demostracion cargados: 4 sucursales, 10 usuarios, 50 productos, 600 movimientos y 500 ventas.');
    }

    // Limpia los datos de prueba respetando el orden de las llaves foraneas.
    private function limpiar(): void
    {
        foreach (['detalle_ventas', 'ventas', 'detalle_compras', 'compras', 'movimientos', 'stock', 'productos', 'otp_codes', 'recovery_tokens', 'usuarios', 'sucursales'] as $tabla) {
            DB::table($tabla)->delete();
        }

        foreach (['detalle_ventas', 'ventas', 'detalle_compras', 'compras', 'movimientos', 'stock', 'productos', 'otp_codes', 'recovery_tokens', 'usuarios', 'sucursales'] as $tabla) {
            DB::statement("DBCC CHECKIDENT ('{$tabla}', RESEED, 0)");
        }
    }
}
