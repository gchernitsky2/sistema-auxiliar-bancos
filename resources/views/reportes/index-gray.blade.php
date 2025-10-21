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
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-3">
            <div>
                <label class="form-label-compact">
                    <i class="fas fa-chart-bar mr-1"></i>
                    Tipo de Reporte
                </label>
                <select name="tipo_reporte" class="input-gray-compact" required onchange="toggleFilters()">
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
                    <option value="adeudo_agua" {{ request('tipo_reporte') == 'adeudo_agua' ? 'selected' : '' }}>Adeudos de Agua</option>
                    <option value="adeudo_predial" {{ request('tipo_reporte') == 'adeudo_predial' ? 'selected' : '' }}>Adeudos de Prediales</option>
                    <option value="rentas_pagadas" {{ request('tipo_reporte') == 'rentas_pagadas' ? 'selected' : '' }}>Rentas Pagadas</option>
                </select>
            </div>

            <div>
                <label class="form-label-compact">
                    <i class="fas fa-wallet mr-1"></i>
                    Cuenta Bancaria
                </label>
                <select name="cuenta_id" id="cuentaSelect" class="input-gray-compact">
                    <option value="">Todas las cuentas</option>
                    @foreach($cuentas as $cuenta)
                        <option value="{{ $cuenta->id }}" {{ request('cuenta_id') == $cuenta->id ? 'selected' : '' }}>
                            {{ $cuenta->nombre }} - {{ $cuenta->banco->nombre ?? 'Sin banco' }}
                        </option>
                    @endforeach
                </select>
                <div class="mt-1">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="seleccionarTodas" class="form-checkbox h-3 w-3 text-purple-600" onchange="toggleTodasCuentas()" {{ !request('cuenta_id') ? 'checked' : '' }}>
                        <span class="ml-1 text-xs" style="color: var(--text-muted);">Todas las cuentas</span>
                    </label>
                </div>
            </div>

            <div class="fecha-filter">
                <label class="form-label-compact">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Fecha Desde
                </label>
                <input type="date" name="fecha_desde" class="input-gray-compact" value="{{ request('fecha_desde', \Carbon\Carbon::now()->startOfYear()->format('Y-m-d')) }}">
            </div>

            <div class="fecha-filter">
                <label class="form-label-compact">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Fecha Hasta
                </label>
                <input type="date" name="fecha_hasta" class="input-gray-compact" value="{{ request('fecha_hasta', \Carbon\Carbon::now()->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="año-filter" style="display: none;">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="form-label-compact">
                        <i class="fas fa-calendar mr-1"></i>
                        Año
                    </label>
                    <select name="año" class="input-gray-compact">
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
        <!-- Botones de Exportación -->
        <div class="gray-card mb-6 no-print">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-share-square mr-2" style="color: var(--accent);"></i>
                Exportar y Compartir
            </h3>
            <div class="export-buttons">
                <button onclick="imprimirReporte()" class="export-btn print">
                    <i class="fas fa-print"></i>
                    Imprimir
                </button>
                <button onclick="descargarPDF()" class="export-btn pdf">
                    <i class="fas fa-file-pdf"></i>
                    Descargar PDF
                </button>
                <button onclick="compartirWhatsApp()" class="export-btn whatsapp">
                    <i class="fab fa-whatsapp"></i>
                    WhatsApp
                </button>
                <button onclick="compartirTelegram()" class="export-btn telegram">
                    <i class="fab fa-telegram"></i>
                    Telegram
                </button>
            </div>
        </div>

        <!-- Resultados del Reporte -->
        <div id="reporteContenido" class="print-area">
            <!-- Encabezado para impresión -->
            <div class="print-header" style="display: none; margin-bottom: 2rem; text-align: center; border-bottom: 2px solid #333; padding-bottom: 1rem;">
                <h1 style="margin: 0; font-size: 1.75rem; color: #1e293b;">
                    <i class="fas fa-chart-line"></i> Reporte Financiero
                </h1>
                <p style="margin: 0.5rem 0 0 0; font-size: 0.875rem; color: #64748b;">
                    {{ ucfirst(str_replace('_', ' ', request('tipo_reporte'))) }}
                </p>
                <div style="display: flex; justify-content: space-between; margin-top: 1rem; font-size: 0.75rem; color: #64748b;">
                    <span>Generado: <span id="fechaImpresion"></span></span>
                    <span>Sistema Auxiliar Bancos</span>
                </div>
            </div>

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
                                    <th style="text-align: right;">{{ request('tipo_reporte') == 'ingresos_categoria' ? 'Total Ingresos' : 'Total Egresos' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ ucfirst($item->categoria) }}</td>
                                        <td class="money-cell tooltip-trigger {{ request('tipo_reporte') == 'ingresos_categoria' ? 'text-green-600' : 'text-red-600' }}">
                                            <span class="currency">$</span>
                                            <span class="amount">{{ number_format(request('tipo_reporte') == 'ingresos_categoria' ? $item->total_ingresos : $item->total_egresos, 2, '.', ',') }}</span>
                                            <div class="tooltip-content">
                                                <strong>{{ ucfirst($item->categoria) }}</strong><br>
                                                Cantidad de movimientos: {{ $item->cantidad }}<br>
                                                Monto: ${{ number_format(request('tipo_reporte') == 'ingresos_categoria' ? $item->total_ingresos : $item->total_egresos, 2, '.', ',') }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @elseif(in_array(request('tipo_reporte'), ['por_clase', 'por_cliente', 'por_inmueble']))
                            <thead>
                                <tr>
                                    <th>{{ ucfirst(str_replace('por_', '', request('tipo_reporte'))) }}</th>
                                    <th style="text-align: right;">Ingresos</th>
                                    <th style="text-align: right;">Egresos</th>
                                    <th style="text-align: right;">Total Neto</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ ucfirst($item->{str_replace('por_', '', request('tipo_reporte'))}) }}</td>
                                        <td class="money-cell tooltip-trigger text-green-600">
                                            <span class="currency">$</span>
                                            <span class="amount">{{ number_format($item->ingresos, 2, '.', ',') }}</span>
                                            <div class="tooltip-content">
                                                Ingresos: ${{ number_format($item->ingresos, 2, '.', ',') }}<br>
                                                Movimientos: {{ $item->cantidad }}
                                            </div>
                                        </td>
                                        <td class="money-cell tooltip-trigger text-red-600">
                                            <span class="currency">$</span>
                                            <span class="amount">{{ number_format($item->egresos, 2, '.', ',') }}</span>
                                            <div class="tooltip-content">
                                                Egresos: ${{ number_format($item->egresos, 2, '.', ',') }}<br>
                                                Movimientos: {{ $item->cantidad }}
                                            </div>
                                        </td>
                                        <td class="money-cell tooltip-trigger {{ $item->total >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            <span class="currency">$</span>
                                            <span class="amount">{{ number_format($item->total, 2, '.', ',') }}</span>
                                            <div class="tooltip-content">
                                                Total Neto: ${{ number_format($item->total, 2, '.', ',') }}<br>
                                                {{ $item->total >= 0 ? 'Ganancia' : 'Pérdida' }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @elseif(request('tipo_reporte') == 'www')
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th style="text-align: right;">Ingresos</th>
                                    <th style="text-align: right;">Egresos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ $item->tipo_www }}</td>
                                        <td class="money-cell tooltip-trigger text-green-600">
                                            <span class="currency">$</span>
                                            <span class="amount">{{ number_format($item->ingresos, 2, '.', ',') }}</span>
                                            <div class="tooltip-content">
                                                Ingresos: ${{ number_format($item->ingresos, 2, '.', ',') }}<br>
                                                Movimientos: {{ $item->cantidad }}
                                            </div>
                                        </td>
                                        <td class="money-cell tooltip-trigger text-red-600">
                                            <span class="currency">$</span>
                                            <span class="amount">{{ number_format($item->egresos, 2, '.', ',') }}</span>
                                            <div class="tooltip-content">
                                                Egresos: ${{ number_format($item->egresos, 2, '.', ',') }}<br>
                                                Movimientos: {{ $item->cantidad }}
                                            </div>
                                        </td>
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
                        @elseif(request('tipo_reporte') == 'rentas_pagadas')
                            <thead>
                                <tr>
                                    <th>Fecha Pago</th>
                                    <th>Inmueble</th>
                                    <th>Cliente</th>
                                    <th>Mes de Renta</th>
                                    <th>Concepto</th>
                                    <th>Monto</th>
                                    <th>Tipo Pago</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td>{{ $item->fecha_movimiento ? \Carbon\Carbon::parse($item->fecha_movimiento)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ $item->inmueble ?? 'N/A' }}</td>
                                        <td>{{ $item->cliente ?? 'N/A' }}</td>
                                        <td>{{ $item->mes_renta ? \Carbon\Carbon::createFromFormat('Y-m', $item->mes_renta)->locale('es')->isoFormat('MMMM YYYY') : 'N/A' }}</td>
                                        <td>{{ $item->concepto }}</td>
                                        <td class="text-green-600 font-semibold">
                                            ${{ number_format($item->monto, 2, '.', ',') }}
                                        </td>
                                        <td>
                                            <span class="badge badge-success">
                                                {{ $item->tipo_pago_renta ?? 'Completo' }}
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
                        <button onclick="showChart('doughnut')" class="btn-sm btn-gray chart-btn active" data-chart="doughnut">
                            <i class="fas fa-circle-notch mr-1"></i>
                            Dona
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
        </div> <!-- Cierre de reporteContenido -->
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

function toggleTodasCuentas() {
    const checkbox = document.getElementById('seleccionarTodas');
    const select = document.getElementById('cuentaSelect');

    if (checkbox.checked) {
        select.value = '';
        select.disabled = true;
    } else {
        select.disabled = false;
    }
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
                    position: type === 'doughnut' ? 'right' : 'top',
                    labels: {
                        color: 'var(--text-primary)',
                        font: { size: 11 },
                        padding: 15,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.raw / total) * 100).toFixed(1);
                            return context.label + ': $' + new Intl.NumberFormat('es-MX').format(context.raw) + ' (' + percentage + '%)';
                        }
                    }
                },
                datalabels: {
                    color: '#fff',
                    font: {
                        weight: 'bold',
                        size: 12
                    },
                    formatter: (value, ctx) => {
                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        if (percentage < 5) return ''; // No mostrar si es muy pequeño
                        return '$' + new Intl.NumberFormat('es-MX', {notation: 'compact'}).format(value);
                    },
                    anchor: 'center',
                    align: 'center',
                    offset: 0
                }
            }
        }
    };

    if (type === 'doughnut') {
        config.options.cutout = '60%'; // Centro hueco para dona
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

// ==================== FUNCIONES DE EXPORTACIÓN ====================

function imprimirReporte() {
    // Mostrar header de impresión
    document.querySelector('.print-header').style.display = 'block';

    // Establecer fecha de impresión
    const ahora = new Date();
    document.getElementById('fechaImpresion').textContent =
        ahora.toLocaleDateString('es-MX', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

    // Imprimir
    window.print();

    // Ocultar header después de imprimir
    setTimeout(() => {
        document.querySelector('.print-header').style.display = 'none';
    }, 1000);
}

function descargarPDF() {
    alert('Funcionalidad de PDF en desarrollo.\n\nEn la próxima actualización podrás:\n- Descargar reporte en PDF\n- Ajustar escala y márgenes\n- Vista previa antes de descargar\n\nPor ahora, usa la función "Imprimir" y selecciona "Guardar como PDF" en tu navegador.');
}

function compartirWhatsApp() {
    const tipoReporte = '{{ ucfirst(str_replace("_", " ", request("tipo_reporte"))) }}';
    const texto = `Reporte Financiero: ${tipoReporte}\n\nGenerado desde Sistema Auxiliar Bancos\n${window.location.href}`;
    const url = `https://wa.me/?text=${encodeURIComponent(texto)}`;
    window.open(url, '_blank');
}

function compartirTelegram() {
    const tipoReporte = '{{ ucfirst(str_replace("_", " ", request("tipo_reporte"))) }}';
    const texto = `Reporte Financiero: ${tipoReporte}\n\nGenerado desde Sistema Auxiliar Bancos`;
    const url = `https://t.me/share/url?url=${encodeURIComponent(window.location.href)}&text=${encodeURIComponent(texto)}`;
    window.open(url, '_blank');
}

// Inicializar
document.addEventListener('DOMContentLoaded', function() {
    toggleFilters();

    // Inicializar estado de checkbox y select de cuentas
    const checkbox = document.getElementById('seleccionarTodas');
    const select = document.getElementById('cuentaSelect');
    if (checkbox && select) {
        if (checkbox.checked) {
            select.disabled = true;
        }
    }

    if (chartData && chartData.length > 0) {
        showChart('doughnut');
    }
});
</script>

<!-- Chart.js DataLabels Plugin -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<style>
.form-label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--text-secondary);
    font-size: 0.875rem;
    font-weight: 500;
}

/* Estilos compactos para formularios */
.form-label-compact {
    display: block;
    margin-bottom: 0.25rem;
    color: var(--text-muted);
    font-size: 0.75rem;
    font-weight: 400;
}

.input-gray-compact {
    width: 100%;
    padding: 0.375rem 0.625rem;
    background: var(--gray-800);
    border: 1px solid var(--gray-700);
    border-radius: 6px;
    color: var(--text-primary);
    font-size: 0.8125rem;
    transition: all 0.2s;
}

.input-gray-compact:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.1);
}

.input-gray-compact:disabled {
    opacity: 0.5;
    cursor: not-allowed;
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

/* Formato mejorado de montos */
.money-cell {
    font-family: 'Courier New', monospace;
    white-space: nowrap;
    position: relative;
}

.money-cell .currency {
    display: inline-block;
    text-align: left;
    margin-right: 0.25rem;
}

.money-cell .amount {
    display: inline-block;
    text-align: right;
    min-width: 100px;
}

/* Tooltips */
.tooltip-trigger {
    cursor: help;
    position: relative;
}

.tooltip-content {
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 0, 0, 0.95);
    color: white;
    padding: 0.75rem;
    border-radius: 8px;
    font-size: 0.75rem;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s;
    z-index: 1000;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.tooltip-trigger:hover .tooltip-content {
    opacity: 1;
}

/* Área de impresión */
@media print {
    body * {
        visibility: hidden;
    }
    .print-area, .print-area * {
        visibility: visible;
    }
    .print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .no-print {
        display: none !important;
    }
    .print-header {
        display: block !important;
    }
    /* Mejorar apariencia de tablas en impresión */
    table {
        page-break-inside: auto;
    }
    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }
    thead {
        display: table-header-group;
    }
    tfoot {
        display: table-footer-group;
    }
    /* Ajustar tamaño de gráficas */
    canvas {
        max-height: 300px !important;
    }
}

/* Estilos para exportación */
.export-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.export-btn {
    padding: 0.5rem 1rem;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.export-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.export-btn.pdf {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.export-btn.print {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

.export-btn.whatsapp {
    background: linear-gradient(135deg, #25D366, #128C7E);
    color: white;
}

.export-btn.telegram {
    background: linear-gradient(135deg, #0088cc, #006699);
    color: white;
}
</style>
@endpush