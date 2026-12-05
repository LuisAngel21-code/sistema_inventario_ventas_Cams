<?php

$raiz = dirname(__DIR__);
$salida = $raiz . '/docs/pruebas/pc10_matriz.html';

$columnas = ['ID', 'Tipo', 'HU/RF', 'Escenario', 'Prioridad', 'Datos de prueba', 'Resultado esperado', 'Criterio de aceptación', 'Resultado obtenido', 'Estado', 'Evidencia'];

$pu = [
    ['PU-001', 'Unitaria', 'HU-08', 'Relación de detalles de compra', 'Media', 'Compra con 2 detalles', 'Devuelve la colección de detalles', 'La relación retorna los detalles registrados', 'Colección devuelta', 'Aprobado', 'phpunit.log'],
    ['PU-002', 'Unitaria', 'HU-09', 'Cálculo de subtotal de venta', 'Media', 'Cantidad 2 × precio 3500', 'Subtotal 7000', 'El subtotal es cantidad × precio', '7000', 'Aprobado', 'phpunit.log'],
    ['PU-003', 'Unitaria', 'HU-09', 'Relación detalle-producto', 'Media', 'Detalle con producto', 'Devuelve el producto', 'La relación retorna el producto', 'Producto devuelto', 'Aprobado', 'phpunit.log'],
    ['PU-004', 'Unitaria', 'HU-07', 'Tipos de movimiento', 'Media', 'Constantes entrada/salida', 'Existen entrada y salida', 'Los tipos están definidos', 'Constantes válidas', 'Aprobado', 'phpunit.log'],
    ['PU-005', 'Unitaria', 'HU-07', 'Relación movimiento-producto', 'Media', 'Movimiento con producto', 'Devuelve el producto', 'La relación retorna el producto', 'Producto devuelto', 'Aprobado', 'phpunit.log'],
    ['PU-006', 'Unitaria', 'HU-03', 'Código OTP correcto y vigente', 'Media', 'Código vigente', 'true', 'Acepta un código válido', 'true', 'Aprobado', 'phpunit.log'],
    ['PU-007', 'Unitaria', 'HU-03', 'Código OTP incorrecto', 'Media', 'Código incorrecto', 'false', 'Rechaza un código inválido', 'false', 'Aprobado', 'phpunit.log'],
    ['PU-008', 'Unitaria', 'HU-05', 'Actualizar stock con cantidad válida', 'Media', 'Stock 15', 'Guarda 15', 'Actualiza la cantidad', '15', 'Aprobado', 'phpunit.log'],
    ['PU-009', 'Unitaria', 'HU-05', 'Actualizar stock con cantidad cero', 'Media', 'Stock 0', 'Guarda 0', 'Permite cantidad cero', '0', 'Aprobado', 'phpunit.log'],
    ['PU-010', 'Unitaria', 'HU-05', 'Stock igual al mínimo', 'Media', 'Stock 2, mínimo 2', 'true', 'Detecta stock bajo', 'true', 'Aprobado', 'phpunit.log'],
    ['PU-011', 'Unitaria', 'HU-05', 'Stock mayor al mínimo', 'Media', 'Stock 5, mínimo 2', 'false', 'No marca stock bajo', 'false', 'Aprobado', 'phpunit.log'],
    ['PU-012', 'Unitaria', 'HU-02', 'Token de recuperación vigente', 'Media', 'Token no usado y vigente', 'true', 'Token válido', 'true', 'Aprobado', 'phpunit.log'],
    ['PU-013', 'Unitaria', 'HU-02', 'Token de recuperación usado', 'Media', 'Token ya usado', 'false', 'Rechaza token usado', 'false', 'Aprobado', 'phpunit.log'],
    ['PU-014', 'Unitaria', 'HU-08', 'Incrementar stock', 'Media', '10 + 5', '15', 'Suma correctamente', '15', 'Aprobado', 'phpunit.log'],
    ['PU-015', 'Unitaria', 'HU-09', 'Decrementar stock', 'Media', '10 - 3', '7', 'Resta correctamente', '7', 'Aprobado', 'phpunit.log'],
    ['PU-016', 'Unitaria', 'HU-13', 'Relación sucursal-usuarios', 'Media', 'Sucursal con usuarios', 'Devuelve los usuarios', 'La relación retorna los usuarios', 'Usuarios devueltos', 'Aprobado', 'phpunit.log'],
    ['PU-017', 'Unitaria', 'HU-01', 'Contraseña correcta', 'Media', 'Clave correcta', 'true', 'Valida credenciales', 'true', 'Aprobado', 'phpunit.log'],
    ['PU-018', 'Unitaria', 'HU-01', 'Contraseña incorrecta', 'Media', 'Clave incorrecta', 'false', 'Rechaza credenciales', 'false', 'Aprobado', 'phpunit.log'],
    ['PU-019', 'Unitaria', 'HU-01', 'Rol administrador', 'Media', 'Rol administrador', 'true', 'Identifica admin', 'true', 'Aprobado', 'phpunit.log'],
    ['PU-020', 'Unitaria', 'HU-01', 'Rol no administrador', 'Media', 'Rol tienda', 'false', 'No identifica admin', 'false', 'Aprobado', 'phpunit.log'],
    ['PU-021', 'Unitaria', 'HU-01', 'Rol jefe', 'Media', 'Rol jefe', 'true', 'Identifica jefe', 'true', 'Aprobado', 'phpunit.log'],
    ['PU-022', 'Unitaria', 'HU-01', 'Rol encargado de tienda', 'Media', 'Rol encargado_tienda', 'true', 'Identifica tienda', 'true', 'Aprobado', 'phpunit.log'],
];

$pf = [
    ['PF-001', 'Funcional', 'HU-01', 'Iniciar sesión con credenciales correctas', 'Alta', 'admin@cams.com / cams2026', 'Accede al dashboard', 'Ingresa con credenciales y OTP', 'Dashboard visible', 'Aprobado', 'LoginTest_acceso_credencialesCorrectas_debePedirCodigo.png'],
    ['PF-002', 'Funcional', 'HU-01', 'Iniciar sesión con credenciales incorrectas', 'Alta', 'admin@cams.com / clave-mala', 'Mensaje de error', 'Rechaza credenciales inválidas', 'Mensaje mostrado', 'Aprobado', 'LoginTest_acceso_credencialesIncorrectas_debeMostrarMensaje.png'],
    ['PF-003', 'Funcional', 'HU-01', 'Iniciar sesión con campos vacíos', 'Media', 'Campos vacíos', 'Mensajes de validación', 'Valida campos obligatorios', 'Mensajes mostrados', 'Aprobado', 'LoginTest_acceso_credencialesVacias_debeMostrarError.png'],
    ['PF-004', 'Funcional', 'HU-03', 'Verificar código OTP válido', 'Alta', 'OTP JBSWY3DPEHPK3PXP', 'Acceso al dashboard', 'Código vigente permite acceso', 'Dashboard visible', 'Aprobado', 'CodigoTest_verificar_codigoValido_debePermitirAcceso.png'],
    ['PF-005', 'Funcional', 'HU-02', 'Recuperar contraseña', 'Baja', 'admin@cams.com', 'Mensaje de instrucciones', 'Correo registrado continúa el proceso', 'Mensaje mostrado', 'Aprobado', 'RecuperacionTest_recuperar_correoRegistrado_debeContinuarProceso.png'],
    ['PF-006', 'Funcional', 'HU-13', 'Registrar sucursal', 'Media', 'Nombre, dirección y teléfono', 'Aparece en el listado', 'Sucursal registrada', 'Sucursal visible', 'Aprobado', 'SucursalTest_registrar_sucursal_debeAparecerEnListado.png'],
    ['PF-007', 'Funcional', 'HU-04', 'Registrar producto', 'Media', 'Código, nombre, categoría, precios y stock', 'Aparece en el catálogo', 'Producto registrado', 'Producto visible', 'Aprobado', 'ProductoTest_registrar_producto_debeGuardarseYVerseEnCatalogo.png'],
    ['PF-008', 'Funcional', 'HU-05', 'Actualizar stock', 'Alta', 'Stock 25', 'Muestra 25 unid.', 'Actualiza la cantidad', '25 unid.', 'Aprobado', 'StockTest_actualizar_stock_debeMostrarNuevoValor.png'],
    ['PF-009', 'Funcional', 'HU-06', 'Consultar inventario', 'Media', 'Inventario por sucursal', 'Lista productos y cantidades', 'Muestra productos y stock', 'Listado visible', 'Aprobado', 'InventarioTest_consultar_inventario_debeMostrarStock.png'],
    ['PF-010', 'Funcional', 'HU-07', 'Consultar movimientos', 'Media', 'Movimientos registrados', 'Muestra entradas y salidas', 'Lista los movimientos', 'Listado visible', 'Aprobado', 'MovimientoTest_consultar_movimientos_debeMostrarListado.png'],
    ['PF-011', 'Funcional', 'HU-08', 'Registrar ingreso', 'Alta', 'Producto, sucursal, cantidad 5', 'Stock incrementado', 'Registra el ingreso y el movimiento', 'Stock incrementado', 'Aprobado', 'IngresoTest_registrar_ingreso_debeIncrementarStock.png'],
    ['PF-012', 'Funcional', 'HU-09', 'Registrar venta', 'Alta', 'Producto con stock, cantidad 1', 'Venta registrada', 'Registra la venta y descuenta stock', 'Venta registrada', 'Aprobado', 'VentaTest_registrar_venta_debeGuardarse.png'],
    ['PF-013', 'Funcional', 'HU-10', 'Consultar historial', 'Media', 'Ventas registradas', 'Lista fecha, productos y monto', 'Muestra el historial de ventas', 'Listado visible', 'Aprobado', 'HistorialTest_consultar_historial_debeMostrarVentas.png'],
];

$html = '<!DOCTYPE html><html><head><meta charset="utf-8"><style>
table{border-collapse:collapse;font-family:Calibri,Arial,sans-serif;font-size:8pt;}
td,th{border:1px solid #94a3b8;padding:3px 4px;vertical-align:top;}
th{background:#1e3a5f;color:#ffffff;}
.titulo{background:#1e3a5f;color:#ffffff;font-size:13pt;font-weight:bold;text-align:center;}
</style></head><body><table>
<tr><td colspan="11" class="titulo">MATRIZ MAESTRA DE CASOS DE PRUEBA - TIENDA CAMS</td></tr>
<tr>';
foreach ($columnas as $columna) {
    $html .= '<th>' . htmlspecialchars($columna, ENT_QUOTES, 'UTF-8') . '</th>';
}
$html .= '</tr>';

foreach (array_merge($pu, $pf) as $fila) {
    $html .= '<tr>';
    foreach ($fila as $valor) {
        $html .= '<td>' . htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8') . '</td>';
    }
    $html .= '</tr>';
}

$html .= '</table></body></html>';
file_put_contents($salida, $html);
$wordCasos = [];
foreach (array_slice($pu, 0, 10) as $f) { $wordCasos[] = [$f[0], $f[1], $f[3], $f[6], $f[8], $f[9]]; }
foreach (array_slice($pf, 0, 10) as $f) { $wordCasos[] = [$f[0], $f[1], $f[3], $f[6], $f[8], $f[9]]; }
file_put_contents($raiz . '/docs/pruebas/pc10_word.json', json_encode(['casos' => $wordCasos], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "Word JSON: " . count($wordCasos) . " filas\n";

echo "HTML generado: $salida\n";
echo 'PU: ' . count($pu) . ' | PF: ' . count($pf) . ' | Total: ' . (count($pu) + count($pf)) . "\n";
