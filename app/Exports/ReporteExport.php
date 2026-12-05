<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReporteExport implements FromArray, ShouldAutoSize, WithStyles
{
    public function __construct(private array $datos)
    {
    }

    // HU-11: arma el contenido del Excel con todas las secciones del reporte.
    public function array(): array
    {
        $d = $this->datos;
        $filas = [];

        $filas[] = ['REPORTE DE VENTAS E INVENTARIO - TIENDA CAMS'];
        $filas[] = ['Periodo', $d['fechaInicio'].' a '.$d['fechaFin']];
        $filas[] = [];
        $filas[] = ['RESUMEN'];
        $filas[] = ['Ventas totales', round($d['ventasTotales'], 2)];
        $filas[] = ['Cantidad de ventas', $d['cantidadVentas']];
        $filas[] = ['Ticket promedio', round($d['ticketPromedio'], 2)];
        $filas[] = ['Entradas', (int) ($d['movimientosResumen']['entrada'] ?? 0)];
        $filas[] = ['Salidas', (int) ($d['movimientosResumen']['salida'] ?? 0)];
        $filas[] = [];

        $filas[] = ['VENTAS POR DIA'];
        $filas[] = ['Fecha', 'Cantidad', 'Total'];
        foreach ($d['ventasPorDia'] as $v) {
            $filas[] = [$v->dia, $v->cantidad, round((float) $v->total, 2)];
        }
        $filas[] = [];

        $filas[] = ['VENTAS POR MES'];
        $filas[] = ['Mes', 'Cantidad', 'Total'];
        foreach ($d['ventasPorMes'] as $v) {
            $filas[] = [$v->mes, $v->cantidad, round((float) $v->total, 2)];
        }
        $filas[] = [];

        $filas[] = ['VENTAS POR SUCURSAL'];
        $filas[] = ['Sucursal', 'Cantidad', 'Total'];
        foreach ($d['ventasPorSucursal'] as $v) {
            $filas[] = [$v->sucursal->nombre ?? 'Sin sucursal', $v->cantidad, round((float) $v->total, 2)];
        }
        $filas[] = [];

        $filas[] = ['TOP PRODUCTOS'];
        $filas[] = ['Producto', 'Categoria', 'Unidades', 'Total'];
        foreach ($d['ventasPorProducto'] as $v) {
            $filas[] = [$v->nombre, $v->categoria, $v->unidades, round((float) $v->total, 2)];
        }
        $filas[] = [];

        $filas[] = ['VENTAS POR VENDEDOR'];
        $filas[] = ['Vendedor', 'Cantidad', 'Total'];
        foreach ($d['ventasPorVendedor'] as $v) {
            $filas[] = [$v->username, $v->cantidad, round((float) $v->total, 2)];
        }
        $filas[] = [];

        $filas[] = ['VENTAS POR TIPO DE PAGO'];
        $filas[] = ['Tipo de pago', 'Cantidad', 'Total'];
        foreach ($d['ventasPorTipoPago'] as $v) {
            $filas[] = [$v->tipo_pago, $v->cantidad, round((float) $v->total, 2)];
        }
        $filas[] = [];

        $filas[] = ['STOCK BAJO'];
        $filas[] = ['Producto', 'Categoria', 'Stock', 'Stock minimo'];
        foreach ($d['productosStockBajo'] as $p) {
            $filas[] = [$p->nombre, $p->categoria, $p->stock, $p->stock_minimo];
        }

        return $filas;
    }

    // HU-11: deja los encabezados en azul institucional.
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '1E3A5F']]],
        ];
    }
}
