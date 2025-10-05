@extends('layouts.app-gray')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
            <i class="fas fa-chart-line mr-2" style="color: var(--accent);"></i>
            Flujo y Proyecciones Financieras
        </h2>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">
            Análisis de flujo de efectivo y proyecciones mensuales y anuales
        </p>
    </div>

    @php
        use App\Models\Movimiento;
        use App\Models\CuentaBancaria;
        use Carbon\Carbon;
        
        $saldoActual = CuentaBancaria::sum('saldo_actual');
        $hoy = Carbon::now();
        
        // Datos para proyección mensual
        $mesActual = $hoy->month;
        $anioActual = $hoy->year;
        
        // Calcular promedio de ingresos y egresos de los últimos 3 meses
        $inicioAnalisis = $hoy->copy()->subMonths(3)->startOfMonth();
        
        $ingresosPromedio = Movimiento::where('tipo', 'abono')
            ->where('fecha_movimiento', '>=', $inicioAnalisis)
            ->avg('monto') ?? 0;
            
        $egresosPromedio = Movimiento::where('tipo', 'cargo')
            ->where('fecha_movimiento', '>=', $inicioAnalisis)
            ->avg('monto') ?? 0;
    @endphp

    <!-- Tabs -->
    <div class="mb-6">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button onclick="switchTab('mensual')" id="tab-mensual" 
                        class="tab-active py-2 px-1 border-b-2 font-medium text-sm"
                        style="border-color: var(--accent); color: var(--text-primary);">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Proyección Mensual
                </button>
                <button onclick="switchTab('anual')" id="tab-anual" 
                        class="py-2 px-1 border-b-2 border-transparent font-medium text-sm hover:border-gray-300"
                        style="color: var(--text-muted);">
                    <i class="fas fa-calendar mr-2"></i>
                    Proyección Anual
                </button>
            </nav>
        </div>
    </div>

    <!-- Proyección Mensual Tab -->
    <div id="content-mensual" class="tab-content">
        <!-- Resumen del Mes Actual -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            @php
                $inicioMes = $hoy->copy()->startOfMonth();
                $finMes = $hoy->copy()->endOfMonth();
                
                $ingresosMes = Movimiento::where('tipo', 'abono')
                    ->whereBetween('fecha_movimiento', [$inicioMes, $finMes])
                    ->sum('monto') ?? 0;
                    
                $egresosMes = Movimiento::where('tipo', 'cargo')
                    ->whereBetween('fecha_movimiento', [$inicioMes, $finMes])
                    ->sum('monto') ?? 0;
                    
                $flujoNetoMes = $ingresosMes - $egresosMes;
                $saldoProyectadoMes = $saldoActual + $flujoNetoMes;
            @endphp
            
            <div class="gray-card" style="border-left: 4px solid var(--primary);">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                        Mes Actual
                    </p>
                    <p style="color: var(--text-primary); font-size: 1.5rem; font-weight: 600;">
                        {{ $hoy->format('F Y') }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                        Día {{ $hoy->day }} de {{ $finMes->day }}
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid #22c55e;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                        Ingresos del Mes
                    </p>
                    <p style="color: #22c55e; font-size: 1.5rem; font-weight: 600;">
                        ${{ number_format($ingresosMes, 2) }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                        Promedio: ${{ number_format($ingresosPromedio, 0) }}
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid #ef4444;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                        Egresos del Mes
                    </p>
                    <p style="color: #ef4444; font-size: 1.5rem; font-weight: 600;">
                        ${{ number_format($egresosMes, 2) }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                        Promedio: ${{ number_format($egresosPromedio, 0) }}
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid {{ $flujoNetoMes >= 0 ? '#3b82f6' : '#f59e0b' }};">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                        Flujo Neto
                    </p>
                    <p style="color: {{ $flujoNetoMes >= 0 ? '#3b82f6' : '#f59e0b' }}; font-size: 1.5rem; font-weight: 600;">
                        ${{ number_format(abs($flujoNetoMes), 2) }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                        {{ $flujoNetoMes >= 0 ? 'Positivo' : 'Negativo' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Proyección Próximos 6 Meses -->
        <div class="gray-card mb-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-forward mr-2" style="color: var(--accent);"></i>
                Proyección Próximos 6 Meses
            </h3>
            
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>Mes</th>
                            <th>Ingresos Proyectados</th>
                            <th>Egresos Proyectados</th>
                            <th>Flujo Neto</th>
                            <th>Saldo Proyectado</th>
                            <th>Variación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $saldoProyectado = $saldoActual;
                            $meses = [];
                            
                            // Calcular promedios históricos por mes
                            for ($i = 1; $i <= 6; $i++) {
                                $mes = $hoy->copy()->addMonths($i);
                                
                                // Usar datos históricos del mismo mes del año anterior
                                $mesAnterior = $mes->copy()->subYear();
                                $ingresosHistoricos = Movimiento::where('tipo', 'abono')
                                    ->whereMonth('fecha_movimiento', $mes->month)
                                    ->whereYear('fecha_movimiento', $mesAnterior->year)
                                    ->sum('monto');
                                    
                                $egresosHistoricos = Movimiento::where('tipo', 'cargo')
                                    ->whereMonth('fecha_movimiento', $mes->month)
                                    ->whereYear('fecha_movimiento', $mesAnterior->year)
                                    ->sum('monto');
                                
                                // Si no hay datos históricos, usar promedio general
                                $ingresosProyectados = $ingresosHistoricos ?: ($ingresosPromedio * 30);
                                $egresosProyectados = $egresosHistoricos ?: ($egresosPromedio * 30);
                                
                                // Aplicar factor de crecimiento del 3%
                                $ingresosProyectados *= 1.03;
                                $egresosProyectados *= 1.02;
                                
                                $flujoNeto = $ingresosProyectados - $egresosProyectados;
                                $saldoProyectado += $flujoNeto;
                                
                                $meses[] = [
                                    'mes' => $mes,
                                    'ingresos' => $ingresosProyectados,
                                    'egresos' => $egresosProyectados,
                                    'flujo' => $flujoNeto,
                                    'saldo' => $saldoProyectado
                                ];
                            }
                        @endphp
                        
                        @foreach($meses as $index => $proyeccion)
                            <tr>
                                <td style="font-weight: 600;">
                                    {{ $proyeccion['mes']->format('M Y') }}
                                </td>
                                <td style="color: #22c55e;">
                                    ${{ number_format($proyeccion['ingresos'], 2) }}
                                </td>
                                <td style="color: #ef4444;">
                                    ${{ number_format($proyeccion['egresos'], 2) }}
                                </td>
                                <td style="color: {{ $proyeccion['flujo'] >= 0 ? '#3b82f6' : '#f59e0b' }}; font-weight: 600;">
                                    {{ $proyeccion['flujo'] >= 0 ? '+' : '-' }}${{ number_format(abs($proyeccion['flujo']), 2) }}
                                </td>
                                <td style="font-weight: 600;">
                                    ${{ number_format($proyeccion['saldo'], 2) }}
                                </td>
                                <td>
                                    @php
                                        $variacion = $index == 0 
                                            ? (($proyeccion['saldo'] - $saldoActual) / $saldoActual) * 100
                                            : (($proyeccion['saldo'] - $meses[$index-1]['saldo']) / $meses[$index-1]['saldo']) * 100;
                                    @endphp
                                    <span style="color: {{ $variacion >= 0 ? '#22c55e' : '#ef4444' }};">
                                        <i class="fas fa-{{ $variacion >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                                        {{ number_format(abs($variacion), 1) }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Gráfico de Proyección Mensual -->
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-chart-area mr-2" style="color: var(--accent);"></i>
                Gráfico de Proyección Mensual
            </h3>
            <div style="position: relative; height: 300px;">
                <canvas id="chartMensual"></canvas>
            </div>
        </div>
    </div>

    <!-- Proyección Anual Tab -->
    <div id="content-anual" class="tab-content hidden">
        <!-- Resumen Anual -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            @php
                $inicioAnio = Carbon::now()->startOfYear();
                $finAnio = Carbon::now()->endOfYear();
                
                $ingresosAnio = Movimiento::where('tipo', 'abono')
                    ->whereBetween('fecha_movimiento', [$inicioAnio, $finAnio])
                    ->sum('monto') ?? 0;
                    
                $egresosAnio = Movimiento::where('tipo', 'cargo')
                    ->whereBetween('fecha_movimiento', [$inicioAnio, $finAnio])
                    ->sum('monto') ?? 0;
                    
                $flujoNetoAnio = $ingresosAnio - $egresosAnio;
            @endphp
            
            <div class="gray-card" style="border-left: 4px solid var(--primary);">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                        Año Actual
                    </p>
                    <p style="color: var(--text-primary); font-size: 1.5rem; font-weight: 600;">
                        {{ $anioActual }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                        {{ $hoy->format('d M') }}
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid #22c55e;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                        Ingresos Acumulados
                    </p>
                    <p style="color: #22c55e; font-size: 1.5rem; font-weight: 600;">
                        ${{ number_format($ingresosAnio, 0) }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                        {{ $hoy->format('M') }} YTD
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid #ef4444;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                        Egresos Acumulados
                    </p>
                    <p style="color: #ef4444; font-size: 1.5rem; font-weight: 600;">
                        ${{ number_format($egresosAnio, 0) }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                        {{ $hoy->format('M') }} YTD
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid {{ $flujoNetoAnio >= 0 ? '#3b82f6' : '#f59e0b' }};">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                        Balance Anual
                    </p>
                    <p style="color: {{ $flujoNetoAnio >= 0 ? '#3b82f6' : '#f59e0b' }}; font-size: 1.5rem; font-weight: 600;">
                        ${{ number_format(abs($flujoNetoAnio), 0) }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                        {{ $flujoNetoAnio >= 0 ? 'Positivo' : 'Negativo' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Proyección por Trimestre -->
        <div class="gray-card mb-6">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-calendar-check mr-2" style="color: var(--accent);"></i>
                Proyección por Trimestre - Año {{ $anioActual + 1 }}
            </h3>
            
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>Trimestre</th>
                            <th>Meses</th>
                            <th>Ingresos Proyectados</th>
                            <th>Egresos Proyectados</th>
                            <th>Flujo Neto</th>
                            <th>% Margen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $trimestres = [
                                'Q1' => ['meses' => 'Ene-Feb-Mar', 'factor' => 1.0],
                                'Q2' => ['meses' => 'Abr-May-Jun', 'factor' => 1.05],
                                'Q3' => ['meses' => 'Jul-Ago-Sep', 'factor' => 0.95],
                                'Q4' => ['meses' => 'Oct-Nov-Dic', 'factor' => 1.10]
                            ];
                            
                            $ingresosTrimestralBase = $ingresosPromedio * 90;
                            $egresosTrimestralBase = $egresosPromedio * 90;
                        @endphp
                        
                        @foreach($trimestres as $q => $data)
                            @php
                                $ingresosQ = $ingresosTrimestralBase * $data['factor'] * 1.05;
                                $egresosQ = $egresosTrimestralBase * $data['factor'] * 1.03;
                                $flujoQ = $ingresosQ - $egresosQ;
                                $margen = ($flujoQ / $ingresosQ) * 100;
                            @endphp
                            <tr>
                                <td style="font-weight: 600;">
                                    {{ $q }} {{ $anioActual + 1 }}
                                </td>
                                <td>
                                    {{ $data['meses'] }}
                                </td>
                                <td style="color: #22c55e;">
                                    ${{ number_format($ingresosQ, 0) }}
                                </td>
                                <td style="color: #ef4444;">
                                    ${{ number_format($egresosQ, 0) }}
                                </td>
                                <td style="color: {{ $flujoQ >= 0 ? '#3b82f6' : '#f59e0b' }}; font-weight: 600;">
                                    {{ $flujoQ >= 0 ? '+' : '-' }}${{ number_format(abs($flujoQ), 0) }}
                                </td>
                                <td>
                                    <span style="color: {{ $margen >= 0 ? '#22c55e' : '#ef4444' }};">
                                        {{ number_format($margen, 1) }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot style="background: var(--bg-hover);">
                        <tr>
                            <td colspan="2" style="font-weight: 700;">TOTAL PROYECTADO</td>
                            <td style="color: #22c55e; font-weight: 700;">
                                ${{ number_format($ingresosTrimestralBase * 4 * 1.05, 0) }}
                            </td>
                            <td style="color: #ef4444; font-weight: 700;">
                                ${{ number_format($egresosTrimestralBase * 4 * 1.03, 0) }}
                            </td>
                            <td style="color: #3b82f6; font-weight: 700;">
                                ${{ number_format(($ingresosTrimestralBase * 4 * 1.05) - ($egresosTrimestralBase * 4 * 1.03), 0) }}
                            </td>
                            <td style="font-weight: 700;">
                                @php
                                    $totalIngresos = $ingresosTrimestralBase * 4 * 1.05;
                                    $totalEgresos = $egresosTrimestralBase * 4 * 1.03;
                                    $margenTotal = (($totalIngresos - $totalEgresos) / $totalIngresos) * 100;
                                @endphp
                                <span style="color: {{ $margenTotal >= 0 ? '#22c55e' : '#ef4444' }};">
                                    {{ number_format($margenTotal, 1) }}%
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Comparación Anual -->
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-chart-bar mr-2" style="color: var(--accent);"></i>
                Comparación Últimos 3 Años y Proyección
            </h3>
            <div style="position: relative; height: 300px;">
                <canvas id="chartAnual"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Switch tabs
        function switchTab(tab) {
            // Hide all content
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Reset all tabs
            document.querySelectorAll('[id^="tab-"]').forEach(tabEl => {
                tabEl.classList.remove('tab-active');
                tabEl.style.borderColor = 'transparent';
                tabEl.style.color = 'var(--text-muted)';
            });
            
            // Show selected content
            document.getElementById('content-' + tab).classList.remove('hidden');
            
            // Activate selected tab
            const activeTab = document.getElementById('tab-' + tab);
            activeTab.classList.add('tab-active');
            activeTab.style.borderColor = 'var(--accent)';
            activeTab.style.color = 'var(--text-primary)';
        }

        // Chart Mensual
        const ctxMensual = document.getElementById('chartMensual');
        if (ctxMensual) {
            @php
                $labelsMeses = array_map(function($m) { return $m['mes']->format('M Y'); }, $meses);
                $dataIngresos = array_column($meses, 'ingresos');
                $dataEgresos = array_column($meses, 'egresos');
                $dataSaldos = array_column($meses, 'saldo');
            @endphp
            
            new Chart(ctxMensual, {
                type: 'line',
                data: {
                    labels: {!! json_encode($labelsMeses) !!},
                    datasets: [{
                        label: 'Ingresos',
                        data: {!! json_encode($dataIngresos) !!},
                        borderColor: '#22c55e',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        tension: 0.3
                    }, {
                        label: 'Egresos',
                        data: {!! json_encode($dataEgresos) !!},
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        tension: 0.3
                    }, {
                        label: 'Saldo Proyectado',
                        data: {!! json_encode($dataSaldos) !!},
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.3,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 10,
                                font: { size: 11 }
                            }
                        }
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            grid: {
                                drawBorder: false,
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false
                            },
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        // Chart Anual
        const ctxAnual = document.getElementById('chartAnual');
        if (ctxAnual) {
            @php
                $anios = [];
                for ($i = 2; $i >= 0; $i--) {
                    $year = $anioActual - $i;
                    $ingresosYear = Movimiento::where('tipo', 'abono')
                        ->whereYear('fecha_movimiento', $year)
                        ->sum('monto');
                    $egresosYear = Movimiento::where('tipo', 'cargo')
                        ->whereYear('fecha_movimiento', $year)
                        ->sum('monto');
                    
                    $anios[] = [
                        'year' => $year,
                        'ingresos' => $ingresosYear,
                        'egresos' => $egresosYear
                    ];
                }
                
                // Agregar proyección
                $anios[] = [
                    'year' => $anioActual + 1,
                    'ingresos' => $ingresosTrimestralBase * 4 * 1.05,
                    'egresos' => $egresosTrimestralBase * 4 * 1.03
                ];
            @endphp
            
            new Chart(ctxAnual, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(collect($anios)->pluck('year')) !!},
                    datasets: [{
                        label: 'Ingresos',
                        data: {!! json_encode(collect($anios)->pluck('ingresos')) !!},
                        backgroundColor: '#22c55e',
                        borderRadius: 4
                    }, {
                        label: 'Egresos',
                        data: {!! json_encode(collect($anios)->pluck('egresos')) !!},
                        backgroundColor: '#ef4444',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 10,
                                font: { size: 11 }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false,
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return '$' + (value/1000000).toFixed(1) + 'M';
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
@endsection