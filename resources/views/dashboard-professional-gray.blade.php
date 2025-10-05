@extends('layouts.app-gray')

@section('content')
<style>
    .metric-card-exec {
        background: var(--bg-primary);
        border-radius: 10px;
        padding: 1rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid var(--border-primary);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .metric-card-exec:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }
    
    .metric-card-exec::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--primary);
    }
    
    .metric-card-exec.gold::before {
        background: #d4af37;
    }
    
    .metric-card-exec.success::before {
        background: #22c55e;
    }
    
    .metric-card-exec.danger::before {
        background: #ef4444;
    }
    
    .metric-card-exec.info::before {
        background: #3b82f6;
    }
    
    .metric-header-exec {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    
    .metric-title-exec {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.025em;
        margin-bottom: 0.25rem;
    }
    
    .metric-value-exec {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1;
        margin-bottom: 0.375rem;
    }
    
    .metric-change-exec {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.75rem;
    }
    
    .metric-change-exec.positive {
        color: #22c55e;
    }
    
    .metric-change-exec.negative {
        color: #ef4444;
    }
    
    .metric-icon-exec {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
    }
    
    .chart-container-exec {
        background: var(--bg-primary);
        border-radius: 10px;
        padding: 1.25rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid var(--border-primary);
    }
    
    .chart-header-exec {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border-primary);
    }
    
    .chart-title-exec {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
    }
    
    .chart-controls-exec {
        display: flex;
        gap: 0.375rem;
    }
    
    .chart-control-exec {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        border: 1px solid var(--border-primary);
        background: var(--bg-primary);
        color: var(--text-secondary);
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .chart-control-exec:hover,
    .chart-control-exec.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }
    
    .table-exec {
        background: var(--bg-primary);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid var(--border-primary);
    }
    
    .table-exec table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .table-exec thead {
        background: var(--bg-hover);
        border-bottom: 2px solid var(--border-primary);
    }
    
    .table-exec th {
        padding: 0.75rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.75rem;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }
    
    .table-exec td {
        padding: 0.75rem;
        border-bottom: 1px solid var(--border-primary);
        color: var(--text-primary);
        font-size: 0.813rem;
    }
    
    .table-exec tbody tr:hover {
        background: var(--bg-hover);
    }
    
    .table-exec tbody tr:last-child td {
        border-bottom: none;
    }
    
    .status-badge-exec {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.625rem;
        border-radius: 999px;
        font-size: 0.688rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }
    
    .status-badge-exec.success {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
    }
    
    .status-badge-exec.warning {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }
    
    .status-badge-exec.danger {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .quick-stats-exec {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
        padding: 1rem;
        background: var(--bg-hover);
        border-radius: 8px;
        margin-bottom: 1.25rem;
    }
    
    .quick-stat-exec {
        text-align: center;
    }
    
    .quick-stat-label {
        font-size: 0.688rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }
    
    .quick-stat-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-top: 0.125rem;
    }
    
    @media (max-width: 768px) {
        .quick-stats-exec {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Header -->
<div class="mb-6">
    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">
        Dashboard Ejecutivo
    </h1>
    <p style="color: var(--text-muted); margin-top: 0.5rem;">
        Resumen del estado financiero y operacional del sistema bancario
    </p>
</div>

@php
    use App\Models\CuentaBancaria;
    use App\Models\Movimiento;
    use Carbon\Carbon;
    
    $cuentas = CuentaBancaria::all();
    $saldoTotal = $cuentas->sum('saldo_actual');
    
    $inicioMes = Carbon::now()->startOfMonth();
    $finMes = Carbon::now()->endOfMonth();
    
    $ingresos = Movimiento::where('tipo', 'abono')
        ->whereBetween('fecha_movimiento', [$inicioMes, $finMes])
        ->sum('monto');
        
    $egresos = Movimiento::where('tipo', 'cargo')
        ->whereBetween('fecha_movimiento', [$inicioMes, $finMes])
        ->sum('monto');
        
    $flujoNeto = $ingresos - $egresos;
    
    // Calcular cambios vs mes anterior
    $mesAnteriorInicio = Carbon::now()->subMonth()->startOfMonth();
    $mesAnteriorFin = Carbon::now()->subMonth()->endOfMonth();
    
    $saldoMesAnterior = Movimiento::where('fecha_movimiento', '<', $inicioMes)->sum('monto');
    $cambioSaldo = $saldoMesAnterior > 0 ? (($saldoTotal - $saldoMesAnterior) / $saldoMesAnterior) * 100 : 0;
    
    $ingresosMesAnterior = Movimiento::where('tipo', 'abono')
        ->whereBetween('fecha_movimiento', [$mesAnteriorInicio, $mesAnteriorFin])
        ->sum('monto');
    $cambioIngresos = $ingresosMesAnterior > 0 ? (($ingresos - $ingresosMesAnterior) / $ingresosMesAnterior) * 100 : 0;
    
    $egresosMesAnterior = Movimiento::where('tipo', 'cargo')
        ->whereBetween('fecha_movimiento', [$mesAnteriorInicio, $mesAnteriorFin])
        ->sum('monto');
    $cambioEgresos = $egresosMesAnterior > 0 ? (($egresos - $egresosMesAnterior) / $egresosMesAnterior) * 100 : 0;
    
    // Estadísticas adicionales
    $totalMovimientos = Movimiento::count();
    $movimientosHoy = Movimiento::whereDate('fecha_movimiento', Carbon::today())->count();
    $cuentasActivas = CuentaBancaria::where('activa', true)->count();
    $movimientosPendientes = Movimiento::where('estado', '!=', 'conciliado')->orWhereNull('estado')->count();
@endphp

<!-- Quick Stats Overview -->
<div class="quick-stats-exec">
    <div class="quick-stat-exec">
        <div class="quick-stat-label">Total Movimientos</div>
        <div class="quick-stat-value">{{ number_format($totalMovimientos) }}</div>
    </div>
    <div class="quick-stat-exec">
        <div class="quick-stat-label">Movimientos Hoy</div>
        <div class="quick-stat-value">{{ $movimientosHoy }}</div>
    </div>
    <div class="quick-stat-exec">
        <div class="quick-stat-label">Cuentas Activas</div>
        <div class="quick-stat-value">{{ $cuentasActivas }}</div>
    </div>
</div>

<!-- Key Metrics -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="metric-card-exec gold">
        <div class="metric-header-exec">
            <div>
                <div class="metric-title-exec">Saldo Global</div>
                <div class="metric-value-exec">${{ number_format($saldoTotal, 2) }}</div>
                <div class="metric-change-exec {{ $cambioSaldo >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $cambioSaldo >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ number_format(abs($cambioSaldo), 1) }}% vs mes anterior</span>
                </div>
            </div>
            <div class="metric-icon-exec" style="background: rgba(212, 175, 55, 0.1); color: #d4af37;">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>
    
    <div class="metric-card-exec success">
        <div class="metric-header-exec">
            <div>
                <div class="metric-title-exec">Ingresos del Mes</div>
                <div class="metric-value-exec">${{ number_format($ingresos, 2) }}</div>
                <div class="metric-change-exec {{ $cambioIngresos >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $cambioIngresos >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ number_format(abs($cambioIngresos), 1) }}% crecimiento</span>
                </div>
            </div>
            <div class="metric-icon-exec" style="background: rgba(34, 197, 94, 0.1); color: #22c55e;">
                <i class="fas fa-arrow-down"></i>
            </div>
        </div>
    </div>
    
    <div class="metric-card-exec danger">
        <div class="metric-header-exec">
            <div>
                <div class="metric-title-exec">Egresos del Mes</div>
                <div class="metric-value-exec">${{ number_format($egresos, 2) }}</div>
                <div class="metric-change-exec {{ $cambioEgresos <= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $cambioEgresos > 0 ? 'up' : 'down' }}"></i>
                    <span>{{ number_format(abs($cambioEgresos), 1) }}% {{ $cambioEgresos > 0 ? 'incremento' : 'reducción' }}</span>
                </div>
            </div>
            <div class="metric-icon-exec" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                <i class="fas fa-arrow-up"></i>
            </div>
        </div>
    </div>
    
    <div class="metric-card-exec {{ $flujoNeto >= 0 ? 'success' : 'danger' }}">
        <div class="metric-header-exec">
            <div>
                <div class="metric-title-exec">Flujo Neto</div>
                <div class="metric-value-exec">${{ number_format(abs($flujoNeto), 2) }}</div>
                <div class="metric-change-exec {{ $flujoNeto >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-{{ $flujoNeto >= 0 ? 'check' : 'exclamation' }}"></i>
                    <span>{{ $flujoNeto >= 0 ? 'Positivo' : 'Negativo' }}</span>
                </div>
            </div>
            <div class="metric-icon-exec" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alertas de Estado -->
@if($movimientosPendientes > 0)
<div style="background: rgba(245, 158, 11, 0.1); border-left: 4px solid #f59e0b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
    <div style="display: flex; align-items: center; gap: 0.75rem;">
        <i class="fas fa-exclamation-triangle" style="color: #f59e0b; font-size: 1.25rem;"></i>
        <div>
            <div style="font-weight: 600; color: #92400e;">Atención Requerida</div>
            <div style="color: #92400e; font-size: 0.875rem; margin-top: 0.25rem;">
                Hay {{ $movimientosPendientes }} movimientos pendientes de conciliación
            </div>
        </div>
    </div>
</div>
@endif

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Cash Flow Chart -->
    <div class="chart-container-exec">
        <div class="chart-header-exec">
            <h3 class="chart-title-exec">
                <i class="fas fa-chart-line mr-2" style="color: var(--accent);"></i>
                Flujo de Efectivo
            </h3>
            <div class="chart-controls-exec">
                <button class="chart-control-exec active">Mes</button>
                <button class="chart-control-exec">Trimestre</button>
                <button class="chart-control-exec">Año</button>
            </div>
        </div>
        <div style="position: relative; height: 250px;">
            <canvas id="cashFlowChart"></canvas>
        </div>
    </div>
    
    <!-- Account Distribution -->
    <div class="chart-container-exec">
        <div class="chart-header-exec">
            <h3 class="chart-title-exec">
                <i class="fas fa-chart-pie mr-2" style="color: var(--accent);"></i>
                Distribución por Cuenta
            </h3>
            <button class="chart-control-exec">
                <i class="fas fa-download"></i>
            </button>
        </div>
        <div style="position: relative; height: 250px;">
            <canvas id="accountChart"></canvas>
        </div>
    </div>
</div>

<!-- Comparative Analysis -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    @php
        $mesesComparacion = [];
        for($i = 2; $i >= 0; $i--) {
            $mesInicio = Carbon::now()->subMonths($i)->startOfMonth();
            $mesFin = Carbon::now()->subMonths($i)->endOfMonth();
            
            $ingMes = Movimiento::where('tipo', 'abono')
                ->whereBetween('fecha_movimiento', [$mesInicio, $mesFin])
                ->sum('monto');
            
            $egrMes = Movimiento::where('tipo', 'cargo')
                ->whereBetween('fecha_movimiento', [$mesInicio, $mesFin])
                ->sum('monto');
            
            $mesesComparacion[] = [
                'mes' => $mesInicio->format('F'),
                'ingresos' => $ingMes,
                'egresos' => $egrMes,
                'flujo' => $ingMes - $egrMes
            ];
        }
    @endphp
    
    @foreach($mesesComparacion as $mes)
    <div class="gray-card">
        <h4 style="font-size: 0.875rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 1rem;">
            {{ $mes['mes'] }}
        </h4>
        <div style="display: grid; gap: 0.75rem;">
            <div style="display: flex; justify-between; align-items: center;">
                <span style="color: var(--text-muted); font-size: 0.75rem;">Ingresos</span>
                <span style="color: #22c55e; font-weight: 600;">${{ number_format($mes['ingresos'], 0) }}</span>
            </div>
            <div style="display: flex; justify-between; align-items: center;">
                <span style="color: var(--text-muted); font-size: 0.75rem;">Egresos</span>
                <span style="color: #ef4444; font-weight: 600;">${{ number_format($mes['egresos'], 0) }}</span>
            </div>
            <div style="padding-top: 0.5rem; border-top: 1px solid var(--border-primary); display: flex; justify-between; align-items: center;">
                <span style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 600;">Flujo</span>
                <span style="color: {{ $mes['flujo'] >= 0 ? '#3b82f6' : '#f59e0b' }}; font-weight: 700;">
                    {{ $mes['flujo'] >= 0 ? '+' : '-' }}${{ number_format(abs($mes['flujo']), 0) }}
                </span>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Recent Transactions Table -->
<div class="table-exec">
    <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-primary);">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-list mr-2" style="color: var(--accent);"></i>
                Movimientos Recientes
            </h3>
            <a href="/movimientos-gray" class="btn-gray" style="padding: 0.5rem 1rem; font-size: 0.813rem;">
                <i class="fas fa-external-link-alt mr-1"></i>
                Ver todos
            </a>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Descripción</th>
                <th>Cuenta</th>
                <th>Tipo</th>
                <th>Monto</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @php
                $movimientosRecientes = Movimiento::with('cuentaBancaria')
                    ->orderBy('fecha_movimiento', 'desc')
                    ->limit(10)
                    ->get();
            @endphp
            @foreach($movimientosRecientes as $mov)
            <tr>
                <td>{{ $mov->fecha_movimiento ? $mov->fecha_movimiento->format('d/m/Y') : 'N/A' }}</td>
                <td>{{ Str::limit($mov->descripcion ?? 'Sin descripción', 30) }}</td>
                <td>{{ Str::limit($mov->cuentaBancaria->nombre ?? 'N/A', 20) }}</td>
                <td>
                    <span class="status-badge-exec {{ $mov->tipo == 'abono' ? 'success' : 'danger' }}">
                        {{ $mov->tipo }}
                    </span>
                </td>
                <td style="font-weight: 600; color: {{ $mov->tipo == 'abono' ? '#22c55e' : '#ef4444' }};">
                    {{ $mov->tipo == 'abono' ? '+' : '-' }}${{ number_format($mov->monto, 2) }}
                </td>
                <td>
                    <span class="status-badge-exec {{ $mov->estado == 'conciliado' ? 'success' : 'warning' }}">
                        {{ $mov->estado ?? 'Pendiente' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Update clock
    function updateClock() {
        const now = new Date();
        const time = now.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
        const clockEl = document.getElementById('clock');
        if (clockEl) {
            clockEl.textContent = time;
        }
    }
    
    if (document.getElementById('clock')) {
        setInterval(updateClock, 1000);
        updateClock();
    }

    // Cash Flow Chart
    const cashFlowCtx = document.getElementById('cashFlowChart');
    if (cashFlowCtx) {
        @php
            $labelsMeses = [];
            $dataIngresos = [];
            $dataEgresos = [];
            
            for($i = 5; $i >= 0; $i--) {
                $mesInicio = Carbon::now()->subMonths($i)->startOfMonth();
                $mesFin = Carbon::now()->subMonths($i)->endOfMonth();
                
                $labelsMeses[] = $mesInicio->format('M');
                
                $dataIngresos[] = Movimiento::where('tipo', 'abono')
                    ->whereBetween('fecha_movimiento', [$mesInicio, $mesFin])
                    ->sum('monto');
                
                $dataEgresos[] = Movimiento::where('tipo', 'cargo')
                    ->whereBetween('fecha_movimiento', [$mesInicio, $mesFin])
                    ->sum('monto');
            }
        @endphp
        
        new Chart(cashFlowCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: {!! json_encode($labelsMeses) !!},
                datasets: [{
                    label: 'Ingresos',
                    data: {!! json_encode($dataIngresos) !!},
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }, {
                    label: 'Egresos',
                    data: {!! json_encode($dataEgresos) !!},
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5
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
                            font: {
                                size: 11
                            },
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += new Intl.NumberFormat('es-MX', { 
                                    style: 'currency', 
                                    currency: 'MXN' 
                                }).format(context.parsed.y);
                                return label;
                            }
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
                            font: {
                                size: 10
                            },
                            callback: function(value) {
                                return '$' + value.toLocaleString('es-MX');
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    }

    // Account Distribution Chart
    const accountCtx = document.getElementById('accountChart');
    if (accountCtx) {
        new Chart(accountCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($cuentas->pluck('nombre')) !!},
                datasets: [{
                    data: {!! json_encode($cuentas->pluck('saldo_actual')) !!},
                    backgroundColor: [
                        '#3b82f6',
                        '#22c55e',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#06b6d4',
                        '#ec4899',
                        '#84cc16'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 10,
                            font: {
                                size: 11
                            },
                            generateLabels: function(chart) {
                                const data = chart.data;
                                if (data.labels.length && data.datasets.length) {
                                    const dataset = data.datasets[0];
                                    const total = dataset.data.reduce((a, b) => a + b, 0);
                                    return data.labels.map((label, i) => {
                                        const value = dataset.data[i];
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return {
                                            text: `${label}: ${percentage}%`,
                                            fillStyle: dataset.backgroundColor[i],
                                            hidden: false,
                                            index: i
                                        };
                                    });
                                }
                                return [];
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += new Intl.NumberFormat('es-MX', { 
                                    style: 'currency', 
                                    currency: 'MXN' 
                                }).format(context.parsed);
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                label += ` (${percentage}%)`;
                                return label;
                            }
                        }
                    }
                }
            }
        });
    }
</script>
@endsection