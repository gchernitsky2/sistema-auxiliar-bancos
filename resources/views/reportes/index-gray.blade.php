@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Reportes y Análisis';
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                    <i class="fas fa-chart-pie mr-2" style="color: var(--accent);"></i>
                    Reportes y Análisis Financiero
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.25rem;">
                    Genere reportes detallados y visualice datos con gráficos interactivos
                </p>
            </div>
        </div>
    </div>

    <!-- Filtros de Reportes -->
    <form method="GET" action="{{ route('reportes.index') }}" class="gray-card mb-6" id="reportForm">
        <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-filter mr-2" style="color: var(--accent);"></i>
            Configuración del Reporte
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
            <div>
                <label class="form-label">
                    <i class="fas fa-chart-bar mr-1"></i>
                    Tipo de Reporte
                </label>
                <select name="tipo_reporte" class="input-gray" required onchange="toggleFilters()">
                    <option value="">Seleccione tipo de reporte</option>
                    <option value="flujo_fechas" {{ request('tipo_reporte') == 'flujo_fechas' ? 'selected' : '' }}>Flujo por Fechas</option>
                    <option value="flujo_mensual" {{ request('tipo_reporte') == 'flujo_mensual' ? 'selected' : '' }}>Flujo Mensual</option>
                    <option value="ingresos_categoria" {{ request('tipo_reporte') == 'ingresos_categoria' ? 'selected' : '' }}>Ingresos por Categoría</option>
                    <option value="egresos_categoria" {{ request('tipo_reporte') == 'egresos_categoria' ? 'selected' : '' }}>Egresos por Categoría</option>
                    <option value="por_clase" {{ request('tipo_reporte') == 'por_clase' ? 'selected' : '' }}>Por Clase</option>
                    <option value="por_cliente" {{ request('tipo_reporte') == 'por_cliente' ? 'selected' : '' }}>Por Cliente</option>
                    <option value="por_inmueble" {{ request('tipo_reporte') == 'por_inmueble' ? 'selected' : '' }}>Por Inmueble</option>
                    <option value="www" {{ request('tipo_reporte') == 'www' ? 'selected' : '' }}>Transacciones WWW</option>
                    <option value="prestamo_socios" {{ request('tipo_reporte') == 'prestamo_socios' ? 'selected' : '' }}>Préstamos a Socios</option>
                    <option value="iva_desglosado" {{ request('tipo_reporte') == 'iva_desglosado' ? 'selected' : '' }}>IVA Desglosado</option>
                </select>
            </div>

            <div>
                <label class="form-label">
                    <i class="fas fa-wallet mr-1"></i>
                    Cuenta Bancaria
                </label>
                <select name="cuenta_id" class="input-gray">
                    <option value="">Todas las cuentas</option>
                    @foreach($cuentas as $cuenta)
                        <option value="{{ $cuenta->id }}" {{ request('cuenta_id') == $cuenta->id ? 'selected' : '' }}>
                            {{ $cuenta->nombre }} - {{ $cuenta->banco->nombre ?? 'Sin banco' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="fecha-filter">
                <label class="form-label">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Fecha Desde
                </label>
                <input type="date" name="fecha_desde" class="input-gray" value="{{ request('fecha_desde', date('Y-m-d')) }}">
            </div>

            <div class="fecha-filter">
                <label class="form-label">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Fecha Hasta
                </label>
                <input type="date" name="fecha_hasta" class="input-gray" value="{{ request('fecha_hasta', date('Y-m-d')) }}">
            </div>
        </div>

        <div class="año-filter" style="display: none;">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="form-label">
                        <i class="fas fa-calendar mr-1"></i>
                        Año
                    </label>
                    <select name="año" class="input-gray">
                        @for($year = date('Y'); $year >= date('Y') - 5; $year--)
                            <option value="{{ $year }}" {{ request('año', date('Y')) == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <button type="button" onclick="clearFilters()" class="btn-gray-outline">
                <i class="fas fa-eraser mr-2"></i>
                Limpiar
            </button>
            <button type="submit" class="btn-gray">
                <i class="fas fa-chart-line mr-2"></i>
                Generar Reporte
            </button>
        </div>
    </form>

    @if(!empty($reportData) && count($reportData) > 0)
        <!-- Resultados del Reporte -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Tabla de Datos -->
            <div class="gray-card">
                <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                    <i class="fas fa-table mr-2" style="color: var(--accent);"></i>
                    Datos del Reporte
                </h3>
                
                <div class="overflow-x-auto">
                    <table class="table-gray">
                        @if(request('tipo_reporte') == 'flujo_fechas')
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Concepto</th>
                                    <th>Tipo</th>
                                    <th>Monto</th>
                                    <th>Cuenta</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ $item->fecha_movimiento ? \Carbon\Carbon::parse($item->fecha_movimiento)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ $item->concepto }}</td>
                                        <td>
                                            <span class="badge {{ $item->tipo == 'abono' ? 'badge-success' : 'badge-danger' }}">
                                                {{ $item->tipo == 'abono' ? 'Ingreso' : 'Egreso' }}
                                            </span>
                                        </td>
                                        <td class="{{ $item->tipo == 'abono' ? 'text-green-600' : 'text-red-600' }}">
                                            ${{ number_format($item->monto, 2, '.', ',') }}
                                        </td>
                                        <td>{{ $item->cuentaBancaria->nombre ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @elseif(request('tipo_reporte') == 'flujo_mensual')
                            <thead>
                                <tr>
                                    <th>Mes</th>
                                    <th>Ingresos</th>
                                    <th>Egresos</th>
                                    <th>Neto</th>
                                    <th>Movimientos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    @php
                                        $neto = $item->ingresos - $item->egresos;
                                        $meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                                    @endphp
                                    <tr>
                                        <td>{{ $meses[$item->mes] ?? $item->mes }}</td>
                                        <td class="text-green-600">${{ number_format($item->ingresos, 2, '.', ',') }}</td>
                                        <td class="text-red-600">${{ number_format($item->egresos, 2, '.', ',') }}</td>
                                        <td class="{{ $neto >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            ${{ number_format($neto, 2, '.', ',') }}
                                        </td>
                                        <td>{{ $item->total_movimientos }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @elseif(in_array(request('tipo_reporte'), ['ingresos_categoria', 'egresos_categoria']))
                            <thead>
                                <tr>
                                    <th>Categoría</th>
                                    <th>{{ request('tipo_reporte') == 'ingresos_categoria' ? 'Total Ingresos' : 'Total Egresos' }}</th>
                                    <th>Cantidad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ ucfirst($item->categoria) }}</td>
                                        <td class="{{ request('tipo_reporte') == 'ingresos_categoria' ? 'text-green-600' : 'text-red-600' }}">
                                            ${{ number_format(request('tipo_reporte') == 'ingresos_categoria' ? $item->total_ingresos : $item->total_egresos, 2, '.', ',') }}
                                        </td>
                                        <td>{{ $item->cantidad }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @elseif(in_array(request('tipo_reporte'), ['por_clase', 'por_cliente', 'por_inmueble']))
                            <thead>
                                <tr>
                                    <th>{{ ucfirst(str_replace('por_', '', request('tipo_reporte'))) }}</th>
                                    <th>Ingresos</th>
                                    <th>Egresos</th>
                                    <th>Total Neto</th>
                                    <th>Cantidad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ ucfirst($item->{str_replace('por_', '', request('tipo_reporte'))}) }}</td>
                                        <td class="text-green-600">${{ number_format($item->ingresos, 2, '.', ',') }}</td>
                                        <td class="text-red-600">${{ number_format($item->egresos, 2, '.', ',') }}</td>
                                        <td class="{{ $item->total >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            ${{ number_format($item->total, 2, '.', ',') }}
                                        </td>
                                        <td>{{ $item->cantidad }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @elseif(request('tipo_reporte') == 'www')
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Ingresos</th>
                                    <th>Egresos</th>
                                    <th>Cantidad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ $item->tipo_www }}</td>
                                        <td class="text-green-600">${{ number_format($item->ingresos, 2, '.', ',') }}</td>
                                        <td class="text-red-600">${{ number_format($item->egresos, 2, '.', ',') }}</td>
                                        <td>{{ $item->cantidad }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @elseif(request('tipo_reporte') == 'prestamo_socios')
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Concepto</th>
                                    <th>Monto</th>
                                    <th>Tipo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ $item->fecha_movimiento ? \Carbon\Carbon::parse($item->fecha_movimiento)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ $item->cliente ?? 'N/A' }}</td>
                                        <td>{{ $item->concepto }}</td>
                                        <td class="{{ $item->tipo == 'abono' ? 'text-green-600' : 'text-red-600' }}">
                                            ${{ number_format($item->monto, 2, '.', ',') }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $item->tipo == 'abono' ? 'badge-success' : 'badge-danger' }}">
                                                {{ $item->tipo == 'abono' ? 'Ingreso' : 'Egreso' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @elseif(request('tipo_reporte') == 'iva_desglosado')
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Concepto</th>
                                    <th>Cliente</th>
                                    <th>Neto</th>
                                    <th>IVA</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ $item->fecha_movimiento ? \Carbon\Carbon::parse($item->fecha_movimiento)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ $item->concepto }}</td>
                                        <td>{{ $item->cliente ?? 'N/A' }}</td>
                                        <td>${{ number_format($item->monto_neto, 2, '.', ',') }}</td>
                                        <td class="text-yellow-600">${{ number_format($item->monto_iva, 2, '.', ',') }}</td>
                                        <td class="font-semibold">${{ number_format($item->monto, 2, '.', ',') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @endif
                    </table>
                </div>
            </div>

            <!-- Gráficos -->
            @if(!empty($chartData) && count($chartData) > 0)
                <div class="gray-card">
                    <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                        <i class="fas fa-chart-pie mr-2" style="color: var(--accent);"></i>
                        Visualización
                    </h3>
                    
                    <!-- Botones para cambiar tipo de gráfico -->
                    <div class="mb-4 flex gap-2">
                        <button onclick="showChart('pie')" class="btn-sm btn-gray chart-btn active" data-chart="pie">
                            <i class="fas fa-chart-pie mr-1"></i>
                            Pie
                        </button>
                        <button onclick="showChart('bar')" class="btn-sm btn-gray-outline chart-btn" data-chart="bar">
                            <i class="fas fa-chart-bar mr-1"></i>
                            Barras
                        </button>
                    </div>
                    
                    <!-- Contenedor del gráfico -->
                    <div style="position: relative; height: 400px;">
                        <canvas id="reportChart" width="400" height="400"></canvas>
                    </div>
                </div>
            @endif
        </div>
    @elseif(request()->filled('tipo_reporte'))
        <div class="gray-card text-center py-8">
            <i class="fas fa-chart-line text-4xl mb-4" style="color: var(--text-muted);"></i>
            <p style="color: var(--text-muted);">No se encontraron datos para los filtros seleccionados.</p>
        </div>
    @else
        <div class="gray-card text-center py-8">
            <i class="fas fa-chart-pie text-4xl mb-4" style="color: var(--text-muted);"></i>
            <p style="color: var(--text-muted);">Seleccione un tipo de reporte para comenzar.</p>
        </div>
    @endif
@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let currentChart = null;
const chartData = @json($chartData ?? []);

function toggleFilters() {
    const tipoReporte = document.querySelector('select[name="tipo_reporte"]').value;
    const fechaFilters = document.querySelectorAll('.fecha-filter');
    const añoFilter = document.querySelector('.año-filter');
    
    if (tipoReporte === 'flujo_mensual') {
        fechaFilters.forEach(filter => filter.style.display = 'none');
        añoFilter.style.display = 'block';
    } else {
        fechaFilters.forEach(filter => filter.style.display = 'block');
        añoFilter.style.display = 'none';
    }
}

function clearFilters() {
    document.getElementById('reportForm').reset();
    toggleFilters();
}

function showChart(type) {
    // Actualizar botones activos
    document.querySelectorAll('.chart-btn').forEach(btn => {
        btn.classList.remove('active', 'btn-gray');
        btn.classList.add('btn-gray-outline');
    });
    document.querySelector(`[data-chart="${type}"]`).classList.add('active', 'btn-gray');
    document.querySelector(`[data-chart="${type}"]`).classList.remove('btn-gray-outline');
    
    if (currentChart) {
        currentChart.destroy();
    }
    
    const ctx = document.getElementById('reportChart').getContext('2d');
    
    const colors = [
        '#8B5CF6', '#06B6D4', '#10B981', '#F59E0B', '#EF4444',
        '#6366F1', '#84CC16', '#F97316', '#EC4899', '#64748B'
    ];
    
    const config = {
        type: type,
        data: {
            labels: chartData.map(item => item.label),
            datasets: [{
                data: chartData.map(item => Math.abs(item.value)),
                backgroundColor: colors.slice(0, chartData.length),
                borderColor: colors.slice(0, chartData.length).map(color => color + '80'),
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: type === 'pie' ? 'right' : 'top',
                    labels: {
                        color: 'var(--text-primary)',
                        font: { size: 12 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': $' + new Intl.NumberFormat('es-MX').format(context.raw);
                        }
                    }
                }
            }
        }
    };
    
    if (type === 'pie') {
        config.options.cutout = 0; // Sin centro hueco para pie chart
    } else {
        config.options.scales = {
            y: {
                beginAtZero: true,
                ticks: {
                    color: 'var(--text-muted)',
                    callback: function(value) {
                        return '$' + new Intl.NumberFormat('es-MX').format(value);
                    }
                },
                grid: { color: 'rgba(255,255,255,0.1)' }
            },
            x: {
                ticks: { color: 'var(--text-muted)' },
                grid: { color: 'rgba(255,255,255,0.1)' }
            }
        };
    }
    
    currentChart = new Chart(ctx, config);
}

// Inicializar
document.addEventListener('DOMContentLoaded', function() {
    toggleFilters();
    
    if (chartData && chartData.length > 0) {
        showChart('pie');
    }
});
</script>

<style>
.form-label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--text-secondary);
    font-size: 0.875rem;
    font-weight: 500;
}

.badge {
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 500;
}

.badge-success {
    background-color: rgba(34, 197, 94, 0.2);
    color: #16a34a;
}

.badge-danger {
    background-color: rgba(239, 68, 68, 0.2);
    color: #dc2626;
}

.btn-sm {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

.chart-btn.active {
    background: var(--accent) !important;
    color: white !important;
}
</style>
@endpush