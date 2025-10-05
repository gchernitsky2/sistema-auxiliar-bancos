@extends('layouts.app-gray')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
                <!-- Page Header -->
                <div class="content-header">
                    <h1>Dashboard Ejecutivo</h1>
                    <p style="color: var(--text-muted); margin-top: 0.5rem;">
                        Resumen del estado financiero y operacional
                    </p>
                </div>

                <!-- Key Metrics -->
                <div class="metrics-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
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
                    @endphp
                    
                    <div class="gray-card" style="border-left: 4px solid var(--accent-color); padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Saldo Global</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${{ number_format($saldoTotal, 2) }}</div>
                                <div style="font-size: 0.75rem; color: #10b981;">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>+12.5% vs mes anterior</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(255, 255, 255, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: var(--accent-color);">
                                <i class="fas fa-wallet" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="gray-card" style="border-left: 4px solid #10b981; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Ingresos del Mes</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${{ number_format($ingresos, 2) }}</div>
                                <div style="font-size: 0.75rem; color: #10b981;">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>+8.3% crecimiento</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #10b981;">
                                <i class="fas fa-arrow-down" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="gray-card" style="border-left: 4px solid #ef4444; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Egresos del Mes</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${{ number_format($egresos, 2) }}</div>
                                <div style="font-size: 0.75rem; color: #ef4444;">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>+3.2% incremento</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(239, 68, 68, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #ef4444;">
                                <i class="fas fa-arrow-up" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="gray-card" style="border-left: 4px solid {{ $flujoNeto >= 0 ? '#10b981' : '#f59e0b' }}; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Flujo Neto</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${{ number_format(abs($flujoNeto), 2) }}</div>
                                <div style="font-size: 0.75rem; color: {{ $flujoNeto >= 0 ? '#10b981' : '#f59e0b' }};">
                                    <i class="fas fa-{{ $flujoNeto >= 0 ? 'check' : 'exclamation' }}"></i>
                                    <span>{{ $flujoNeto >= 0 ? 'Positivo' : 'Negativo' }}</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(37, 99, 235, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #2563eb;">
                                <i class="fas fa-chart-line" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                    <!-- Cash Flow Chart -->
                    <div class="gray-card" style="padding: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">Flujo de Efectivo</h3>
                            <div style="display: flex; gap: 0.5rem;">
                                <button style="padding: 0.25rem 0.75rem; font-size: 0.75rem; background: var(--accent-color); color: white; border: none; border-radius: 0.25rem;">Mes</button>
                                <button style="padding: 0.25rem 0.75rem; font-size: 0.75rem; background: rgba(255,255,255,0.1); color: var(--text-muted); border: none; border-radius: 0.25rem;">Trimestre</button>
                                <button style="padding: 0.25rem 0.75rem; font-size: 0.75rem; background: rgba(255,255,255,0.1); color: var(--text-muted); border: none; border-radius: 0.25rem;">Año</button>
                            </div>
                        </div>
                        <div style="position: relative; height: 250px;">
                            <canvas id="cashFlowChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Account Distribution -->
                    <div class="gray-card" style="padding: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">Distribución por Cuenta</h3>
                            <button style="padding: 0.5rem; background: rgba(255,255,255,0.1); color: var(--text-muted); border: none; border-radius: 0.25rem;">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                        <div style="position: relative; height: 250px;">
                            <canvas id="accountChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions Table -->
                <div class="gray-card" style="padding: 0; overflow: hidden;">
                    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">
                                Movimientos Recientes
                            </h3>
                            <a href="/movimientos-gray" style="padding: 0.5rem 1rem; background: var(--accent-color); color: white; text-decoration: none; border-radius: 0.25rem; font-size: 0.875rem;">
                                <i class="fas fa-external-link-alt"></i>
                                Ver todos
                            </a>
                        </div>
                    </div>
                    <div class="table-container">
                        <table class="gray-table">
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
                                    <td>{{ $mov->fecha_movimiento->format('d/m/Y') }}</td>
                                    <td>{{ $mov->descripcion }}</td>
                                    <td>{{ $mov->cuentaBancaria->nombre ?? 'N/A' }}</td>
                                    <td>
                                        <span class="status-badge {{ $mov->tipo == 'abono' ? 'success' : 'danger' }}">
                                            {{ $mov->tipo }}
                                        </span>
                                    </td>
                                    <td style="font-weight: 600;">${{ number_format($mov->monto, 2) }}</td>
                                    <td>
                                        <span class="status-badge {{ $mov->estado == 'conciliado' ? 'success' : 'warning' }}">
                                            {{ $mov->estado ?? 'Pendiente' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
@endsection

@push('scripts')

    <script>

        // Cash Flow Chart
        const cashFlowCtx = document.getElementById('cashFlowChart').getContext('2d');
        new Chart(cashFlowCtx, {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [{
                    label: 'Ingresos',
                    data: [65000, 72000, 68000, 81000, 76000, 89000],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }, {
                    label: 'Egresos',
                    data: [45000, 52000, 48000, 61000, 56000, 59000],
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
                                label += new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(context.parsed.y);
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

        // Account Distribution Chart
        const accountCtx = document.getElementById('accountChart').getContext('2d');
        new Chart(accountCtx, {
            type: 'doughnut',
            data: {
                labels: @json($cuentas->pluck('nombre')),
                datasets: [{
                    data: @json($cuentas->pluck('saldo_actual')),
                    backgroundColor: [
                        '#2563eb',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6'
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
                                        const percentage = ((value / total) * 100).toFixed(1);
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
                                label += new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(context.parsed);
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                label += ` (${percentage}%)`;
                                return label;
                            }
                        }
                    }
                }
            }
        });
    </script>
@endpush