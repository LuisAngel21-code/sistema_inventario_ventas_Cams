<?php

namespace App\Http\Controllers;

use App\Exports\ReporteExport;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\Stock;
use App\Models\Sucursal;
use App\Models\Venta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReporteController extends Controller
{
    // HU-11: reportes de ventas e inventario para la toma de decisiones.
    public function index(Request $request)
    {
        return view('reportes.index', $this->datos($request));
    }

    // HU-11: el mismo reporte en PDF para imprimir o archivar.
    public function pdf(Request $request)
    {
        $datos = $this->datos($request);
        $pdf = Pdf::loadView('reportes.pdf', $datos)->setPaper('a4', 'landscape');

        return $pdf->download("reporte_{$datos['fechaInicio']}_{$datos['fechaFin']}.pdf");
    }

    // HU-11: el mismo reporte en Excel para seguir analizando.
    public function excel(Request $request)
    {
        $datos = $this->datos($request);

        return Excel::download(new ReporteExport($datos), "reporte_{$datos['fechaInicio']}_{$datos['fechaFin']}.xlsx");
    }

    // HU-11: concentra todos los cálculos que alimentan la vista y las exportaciones.
    private function datos(Request $request): array
    {
        $fechaInicio = $request->get('fecha_inicio', now()->startOfMonth()->toDateString());
        $fechaFin = $request->get('fecha_fin', now()->toDateString());
        $sucursalId = $request->get('sucursal_id');

        $ventas = Venta::filtradasPorRango($fechaInicio, $fechaFin)
            ->when($sucursalId, fn ($q) => $q->where('sucursal_id', $sucursalId));

        $ventasTotales = (clone $ventas)->sum('total');
        $cantidadVentas = (clone $ventas)->count();
        $ticketPromedio = $cantidadVentas > 0 ? $ventasTotales / $cantidadVentas : 0;

        $ventasPorDia = (clone $ventas)
            ->selectRaw('CAST(fecha AS DATE) as dia, SUM(total) as total, COUNT(*) as cantidad')
            ->groupByRaw('CAST(fecha AS DATE)')
            ->orderByRaw('CAST(fecha AS DATE)')
            ->get();

        $ventasPorMes = (clone $ventas)
            ->selectRaw("FORMAT(fecha, 'yyyy-MM') as mes, SUM(total) as total, COUNT(*) as cantidad")
            ->groupByRaw("FORMAT(fecha, 'yyyy-MM')")
            ->orderByRaw("FORMAT(fecha, 'yyyy-MM')")
            ->get();

        $ventasPorSucursal = (clone $ventas)
            ->selectRaw('sucursal_id, SUM(total) as total, COUNT(*) as cantidad')
            ->groupBy('sucursal_id')
            ->with('sucursal')
            ->orderByDesc('total')
            ->get();

        $ventasPorProducto = DB::table('detalle_ventas as dv')
            ->join('ventas as v', 'v.id', '=', 'dv.venta_id')
            ->join('productos as p', 'p.id', '=', 'dv.producto_id')
            ->whereBetween('v.fecha', [$fechaInicio, $fechaFin])
            ->when($sucursalId, fn ($q) => $q->where('v.sucursal_id', $sucursalId))
            ->selectRaw('p.nombre, p.categoria, SUM(dv.cantidad) as unidades, SUM(dv.cantidad * dv.precio_unitario) as total')
            ->groupBy('p.nombre', 'p.categoria')
            ->orderByRaw('SUM(dv.cantidad * dv.precio_unitario) DESC')
            ->limit(10)
            ->get();

        $ventasPorVendedor = DB::table('ventas as v')
            ->join('usuarios as u', 'u.id', '=', 'v.usuario_id')
            ->whereBetween('v.fecha', [$fechaInicio, $fechaFin])
            ->when($sucursalId, fn ($q) => $q->where('v.sucursal_id', $sucursalId))
            ->selectRaw('u.username, COUNT(*) as cantidad, SUM(v.total) as total')
            ->groupBy('u.username')
            ->orderByRaw('SUM(v.total) DESC')
            ->get();

        $ventasPorTipoPago = (clone $ventas)
            ->selectRaw('tipo_pago, COUNT(*) as cantidad, SUM(total) as total')
            ->groupBy('tipo_pago')
            ->orderByDesc('total')
            ->get();

        $productosStockBajo = Producto::whereRaw('stock <= stock_minimo')->orderBy('stock')->get();

        $stockPorSucursal = Stock::with(['producto', 'sucursal'])
            ->when($sucursalId, fn ($q) => $q->where('sucursal_id', $sucursalId))
            ->orderBy('sucursal_id')
            ->orderByDesc('cantidad')
            ->get();

        $movimientosResumen = Movimiento::whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->when($sucursalId, fn ($q) => $q->where('sucursal_id', $sucursalId))
            ->selectRaw('tipo, SUM(cantidad) as total')
            ->groupBy('tipo')
            ->pluck('total', 'tipo');

        $movimientosRecientes = Movimiento::with(['producto', 'sucursal'])
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->when($sucursalId, fn ($q) => $q->where('sucursal_id', $sucursalId))
            ->orderByDesc('fecha')
            ->limit(50)
            ->get();

        return [
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'sucursalId' => $sucursalId,
            'sucursales' => Sucursal::orderBy('nombre')->get(),
            'ventasTotales' => $ventasTotales,
            'cantidadVentas' => $cantidadVentas,
            'ticketPromedio' => $ticketPromedio,
            'ventasPorDia' => $ventasPorDia,
            'ventasPorMes' => $ventasPorMes,
            'ventasPorSucursal' => $ventasPorSucursal,
            'ventasPorProducto' => $ventasPorProducto,
            'ventasPorVendedor' => $ventasPorVendedor,
            'ventasPorTipoPago' => $ventasPorTipoPago,
            'productosStockBajo' => $productosStockBajo,
            'stockPorSucursal' => $stockPorSucursal,
            'movimientosResumen' => $movimientosResumen,
            'movimientosRecientes' => $movimientosRecientes,
        ];
    }
}
