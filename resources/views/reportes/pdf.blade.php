<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte Tienda Cams</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { color: #1e293b; font-size: 11px; }
        h1 { color: #1e3a5f; font-size: 20px; margin: 0; }
        h2 { color: #1e3a5f; font-size: 13px; margin: 16px 0 6px; border-bottom: 1px solid #cbd5e1; padding-bottom: 3px; }
        .meta { color: #64748b; font-size: 11px; margin: 4px 0 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th { background: #1e3a5f; color: #fff; text-align: left; padding: 5px 7px; font-size: 10px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 4px 7px; }
        .num { text-align: right; }
        .kpis { width: 100%; margin-bottom: 8px; }
        .kpi { display: inline-block; width: 23%; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px; margin-right: 1%; }
        .kpi .t { color: #64748b; font-size: 9px; }
        .kpi .v { color: #1e3a5f; font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Reporte de ventas e inventario - Tienda Cams</h1>
    <p class="meta">Periodo: {{ $fechaInicio }} a {{ $fechaFin }} @if ($sucursalId) - Sucursal seleccionada @endif</p>

    <div class="kpis">
        <div class="kpi"><div class="t">Ventas totales</div><div class="v">S/ {{ number_format($ventasTotales, 2) }}</div></div>
        <div class="kpi"><div class="t">Cantidad de ventas</div><div class="v">{{ number_format($cantidadVentas) }}</div></div>
        <div class="kpi"><div class="t">Ticket promedio</div><div class="v">S/ {{ number_format($ticketPromedio, 2) }}</div></div>
        <div class="kpi"><div class="t">Stock bajo</div><div class="v">{{ $productosStockBajo->count() }}</div></div>
    </div>

    <h2>Ventas por dia</h2>
    <table>
        <thead><tr><th>Fecha</th><th class="num">Cantidad</th><th class="num">Total</th></tr></thead>
        <tbody>
            @forelse ($ventasPorDia as $v)
            <tr><td>{{ \Carbon\Carbon::parse($v->dia)->format('d/m/Y') }}</td><td class="num">{{ $v->cantidad }}</td><td class="num">S/ {{ number_format($v->total, 2) }}</td></tr>
            @empty
            <tr><td colspan="3">Sin ventas en el periodo.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Ventas por sucursal</h2>
    <table>
        <thead><tr><th>Sucursal</th><th class="num">Cantidad</th><th class="num">Total</th></tr></thead>
        <tbody>
            @foreach ($ventasPorSucursal as $v)
            <tr><td>{{ $v->sucursal->nombre ?? '-' }}</td><td class="num">{{ $v->cantidad }}</td><td class="num">S/ {{ number_format($v->total, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h2>Top productos</h2>
    <table>
        <thead><tr><th>Producto</th><th>Categoria</th><th class="num">Unidades</th><th class="num">Total</th></tr></thead>
        <tbody>
            @foreach ($ventasPorProducto as $v)
            <tr><td>{{ $v->nombre }}</td><td>{{ $v->categoria }}</td><td class="num">{{ $v->unidades }}</td><td class="num">S/ {{ number_format($v->total, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h2>Ventas por vendedor</h2>
    <table>
        <thead><tr><th>Vendedor</th><th class="num">Cantidad</th><th class="num">Total</th></tr></thead>
        <tbody>
            @foreach ($ventasPorVendedor as $v)
            <tr><td>{{ $v->username }}</td><td class="num">{{ $v->cantidad }}</td><td class="num">S/ {{ number_format($v->total, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h2>Stock bajo</h2>
    <table>
        <thead><tr><th>Producto</th><th>Categoria</th><th class="num">Stock</th><th class="num">Minimo</th></tr></thead>
        <tbody>
            @forelse ($productosStockBajo as $p)
            <tr><td>{{ $p->nombre }}</td><td>{{ $p->categoria }}</td><td class="num">{{ $p->stock }}</td><td class="num">{{ $p->stock_minimo }}</td></tr>
            @empty
            <tr><td colspan="4">Sin alertas de stock bajo.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
