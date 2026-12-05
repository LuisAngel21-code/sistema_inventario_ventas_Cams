@extends('layouts.app')

@section('titulo', 'Reportes')
@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Reportes</h1>
            <p class="text-slate-500 text-sm mt-1">Ventas e inventario para toma de decisiones (HU-11)</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('reportes.pdf', request()->query()) }}"
               class="px-4 py-2 rounded-lg bg-[#1e3a5f] text-white text-sm hover:bg-[#16304f] transition-colors">Exportar PDF</a>
            <a href="{{ route('reportes.excel', request()->query()) }}"
               class="px-4 py-2 rounded-lg border border-[#1e3a5f] text-[#1e3a5f] text-sm hover:bg-[#1e3a5f]/5 transition-colors">Exportar Excel</a>
        </div>
    </div>

    <form class="flex flex-wrap gap-2 mb-6 bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <input type="date" name="fecha_inicio" value="{{ $fechaInicio }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#1e3a5f] outline-none">
        <input type="date" name="fecha_fin" value="{{ $fechaFin }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#1e3a5f] outline-none">
        <select name="sucursal_id" class="px-3 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#1e3a5f] outline-none">
            <option value="">Todas las sucursales</option>
            @foreach ($sucursales as $sucursal)
            <option value="{{ $sucursal->id }}" @selected($sucursalId == $sucursal->id)>{{ $sucursal->nombre }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2 rounded-lg bg-[#1e3a5f] text-white text-sm hover:bg-[#16304f]">Generar</button>
    </form>

    <!-- KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-sm text-slate-500">Ventas totales (periodo)</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">S/ {{ number_format($ventasTotales, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-sm text-slate-500">Cantidad de ventas</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($cantidadVentas) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-sm text-slate-500">Ticket promedio</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">S/ {{ number_format($ticketPromedio, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-sm text-slate-500">Movimientos</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">Entradas {{ number_format((int) ($movimientosResumen['entrada'] ?? 0)) }}</p>
            <p class="text-xs text-slate-400 mt-1">Salidas {{ number_format((int) ($movimientosResumen['salida'] ?? 0)) }}</p>
        </div>
    </div>

    <!-- Graficos -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Ventas por dia</h2>
            <div class="h-64"><canvas id="chart-dia"></canvas></div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Evolucion mensual</h2>
            <div class="h-64"><canvas id="chart-mes"></canvas></div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Top productos</h2>
            <div class="h-64"><canvas id="chart-producto"></canvas></div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Ventas por sucursal</h2>
            <div class="h-64"><canvas id="chart-sucursal"></canvas></div>
        </div>
    </div>

    <!-- Tablas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Ventas por sucursal</h2>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-slate-400 text-xs uppercase border-b border-slate-100">
                    <th class="py-2">Sucursal</th><th class="py-2 text-right">Ventas</th><th class="py-2 text-right">Total</th>
                </tr></thead>
                <tbody>
                    @forelse ($ventasPorSucursal as $v)
                    <tr class="border-b border-slate-50">
                        <td class="py-2 text-slate-700">{{ $v->sucursal->nombre ?? '-' }}</td>
                        <td class="py-2 text-right text-slate-600">{{ $v->cantidad }}</td>
                        <td class="py-2 text-right font-medium text-slate-800">S/ {{ number_format($v->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="py-6 text-center text-slate-500">Sin ventas en el periodo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Top productos</h2>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-slate-400 text-xs uppercase border-b border-slate-100">
                    <th class="py-2">Producto</th><th class="py-2 text-right">Unid.</th><th class="py-2 text-right">Total</th>
                </tr></thead>
                <tbody>
                    @forelse ($ventasPorProducto as $v)
                    <tr class="border-b border-slate-50">
                        <td class="py-2 text-slate-700">{{ $v->nombre }} <span class="text-xs text-slate-400">({{ $v->categoria }})</span></td>
                        <td class="py-2 text-right text-slate-600">{{ $v->unidades }}</td>
                        <td class="py-2 text-right font-medium text-slate-800">S/ {{ number_format($v->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="py-6 text-center text-slate-500">Sin productos vendidos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Ventas por vendedor</h2>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-slate-400 text-xs uppercase border-b border-slate-100">
                    <th class="py-2">Vendedor</th><th class="py-2 text-right">Ventas</th><th class="py-2 text-right">Total</th>
                </tr></thead>
                <tbody>
                    @forelse ($ventasPorVendedor as $v)
                    <tr class="border-b border-slate-50">
                        <td class="py-2 text-slate-700">{{ $v->username }}</td>
                        <td class="py-2 text-right text-slate-600">{{ $v->cantidad }}</td>
                        <td class="py-2 text-right font-medium text-slate-800">S/ {{ number_format($v->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="py-6 text-center text-slate-500">Sin ventas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Ventas por tipo de pago</h2>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-slate-400 text-xs uppercase border-b border-slate-100">
                    <th class="py-2">Tipo de pago</th><th class="py-2 text-right">Ventas</th><th class="py-2 text-right">Total</th>
                </tr></thead>
                <tbody>
                    @forelse ($ventasPorTipoPago as $v)
                    <tr class="border-b border-slate-50">
                        <td class="py-2 text-slate-700 capitalize">{{ $v->tipo_pago }}</td>
                        <td class="py-2 text-right text-slate-600">{{ $v->cantidad }}</td>
                        <td class="py-2 text-right font-medium text-slate-800">S/ {{ number_format($v->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="py-6 text-center text-slate-500">Sin pagos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Inventario - stock bajo</h2>
            <div class="space-y-3">
                @forelse ($productosStockBajo as $producto)
                <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50">
                    <div>
                        <p class="text-sm font-medium text-slate-700">{{ $producto->nombre }}</p>
                        <p class="text-xs text-slate-500">{{ $producto->categoria }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-medium">{{ $producto->stock }} unid.</span>
                </div>
                @empty
                <p class="text-sm text-slate-500">Sin alertas de stock bajo.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-700 mb-4">Movimientos recientes</h2>
            <div class="space-y-3 max-h-80 overflow-y-auto">
                @forelse ($movimientosRecientes as $movimiento)
                <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50">
                    <div>
                        <p class="text-sm font-medium text-slate-700">{{ $movimiento->producto->nombre }}</p>
                        <p class="text-xs text-slate-500">{{ $movimiento->fecha->format('d/m/Y H:i') }} - {{ $movimiento->sucursal->nombre }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $movimiento->tipo === 'entrada' ? 'bg-emerald-50 text-emerald-700' : 'bg-orange-50 text-orange-700' }}">{{ $movimiento->tipo }} {{ $movimiento->cantidad }}</span>
                </div>
                @empty
                <p class="text-sm text-slate-500">Sin movimientos en el periodo.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
(function () {
    Chart.defaults.font.family = 'Inter, sans-serif';
    Chart.defaults.color = '#64748b';

    // Escala de azules institucional.
    var azules = ['#16304f', '#1e3a5f', '#244066', '#2f527d', '#3b6494', '#4d78ab', '#6b91bd', '#8fadce', '#b3c9e0', '#d7e3f0'];

    function degradado(ctx, area, desde, hasta) {
        if (!area) return desde;
        var g = ctx.createLinearGradient(0, area.bottom, 0, area.top);
        g.addColorStop(0, hasta);
        g.addColorStop(1, desde);
        return g;
    }

    var porDia = @json($ventasPorDia->map(fn ($v) => ['dia' => \Carbon\Carbon::parse($v->dia)->format('d/m'), 'total' => (float) $v->total]));
    var porMes = @json($ventasPorMes->map(fn ($v) => ['mes' => $v->mes, 'total' => (float) $v->total]));
    var porProducto = @json($ventasPorProducto->map(fn ($v) => ['nombre' => $v->nombre, 'total' => (float) $v->total]));
    var porSucursal = @json($ventasPorSucursal->map(fn ($v) => ['nombre' => $v->sucursal->nombre ?? '-', 'total' => (float) $v->total]));

    new Chart(document.getElementById('chart-dia'), {
        type: 'bar',
        data: {
            labels: porDia.map(v => v.dia),
            datasets: [{
                label: 'Ventas (S/)',
                data: porDia.map(v => v.total),
                backgroundColor: function (c) { return degradado(c.chart.ctx, c.chart.chartArea, '#1e3a5f', '#8fadce'); },
                borderRadius: 6,
                maxBarThickness: 34,
            }],
        },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { callback: v => 'S/' + v } } } },
    });

    new Chart(document.getElementById('chart-mes'), {
        type: 'line',
        data: {
            labels: porMes.map(v => v.mes),
            datasets: [{
                label: 'Ventas (S/)',
                data: porMes.map(v => v.total),
                borderColor: '#1e3a5f',
                backgroundColor: 'rgba(30,58,95,.12)',
                fill: true,
                tension: .35,
                pointBackgroundColor: '#16304f',
                pointRadius: 4,
            }],
        },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { callback: v => 'S/' + v } } } },
    });

    new Chart(document.getElementById('chart-producto'), {
        type: 'bar',
        data: {
            labels: porProducto.map(v => v.nombre),
            datasets: [{
                label: 'Ventas (S/)',
                data: porProducto.map(v => v.total),
                backgroundColor: azules,
                borderRadius: 6,
            }],
        },
        options: { indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { callback: v => 'S/' + v } }, y: { grid: { display: false } } } },
    });

    new Chart(document.getElementById('chart-sucursal'), {
        type: 'bar',
        data: {
            labels: porSucursal.map(v => v.nombre),
            datasets: [{
                label: 'Ventas (S/)',
                data: porSucursal.map(v => v.total),
                backgroundColor: azules,
                borderRadius: 6,
                maxBarThickness: 60,
            }],
        },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { callback: v => 'S/' + v } } } },
    });
})();
</script>
@endsection
