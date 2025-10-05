@extends('layouts.app-gray')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
.action-card {
    cursor: pointer;
    transition: all 0.3s ease;
}
.action-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.quick-action-btn {
    padding: 0.75rem 1.5rem;
    background: var(--accent-color);
    color: white;
    border: none;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}
.quick-action-btn:hover {
    background: #1d4ed8;
    transform: scale(1.05);
}
</style>
@endpush

@section('content')
                <!-- Page Header -->
                <div class="content-header">
                    <h1>Dashboard Integrado - Sistema Completo</h1>
                    <p style="color: var(--text-muted); margin-top: 0.5rem;">
                        Gestión centralizada de finanzas, propiedades y operaciones
                    </p>
                </div>

                <!-- Quick Actions -->
                <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
                    <a href="/movimientos/create" class="quick-action-btn">
                        <i class="fas fa-plus"></i> Nuevo Movimiento
                    </a>
                    <a href="/pagos-gray" class="quick-action-btn">
                        <i class="fas fa-money-bill"></i> Gestionar Pagos
                    </a>
                    <a href="/conciliaciones-gray" class="quick-action-btn">
                        <i class="fas fa-check-circle"></i> Conciliar
                    </a>
                    <a href="/auxiliar-gray" class="quick-action-btn">
                        <i class="fas fa-file-alt"></i> Auxiliar Contable
                    </a>
                </div>

                <!-- Key Metrics -->
                <div class="metrics-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                    @php
                        use App\Models\CuentaBancaria;
                        use App\Models\Movimiento;
                        use App\Models\Propiedad;
                        use App\Models\Inquilino;
                        use App\Models\Tarea;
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

                        // Property Management Metrics
                        $propiedadesTotal = Propiedad::count();
                        $propiedadesOcupadas = Propiedad::where('estado', 'ocupada')->count();
                        $inquilinosActivos = Inquilino::where('estado', 'activo')->count();
                        $tareasPendientes = Tarea::where('estado', 'pendiente')->count();
                    @endphp

                    <div class="gray-card action-card" onclick="window.location.href='/cuentas-gray'" style="border-left: 4px solid var(--accent-color); padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Saldo Global</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${{ number_format($saldoTotal, 2) }}</div>
                                <div style="font-size: 0.75rem; color: #10b981;">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>{{ $cuentas->count() }} cuentas activas</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(255, 255, 255, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: var(--accent-color);">
                                <i class="fas fa-wallet" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="gray-card action-card" onclick="window.location.href='/movimientos-gray'" style="border-left: 4px solid #10b981; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Ingresos del Mes</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${{ number_format($ingresos, 2) }}</div>
                                <div style="font-size: 0.75rem; color: #10b981;">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Click para detalles</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #10b981;">
                                <i class="fas fa-arrow-down" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="gray-card action-card" onclick="window.location.href='/movimientos-gray'" style="border-left: 4px solid #ef4444; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Egresos del Mes</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${{ number_format($egresos, 2) }}</div>
                                <div style="font-size: 0.75rem; color: #ef4444;">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Click para detalles</span>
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

                    <!-- Property Management Metrics -->
                    @if($propiedadesTotal > 0)
                    <div class="gray-card action-card" onclick="window.location.href='/propiedades'" style="border-left: 4px solid #8b5cf6; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Propiedades</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">{{ $propiedadesTotal }}</div>
                                <div style="font-size: 0.75rem; color: #8b5cf6;">
                                    <i class="fas fa-home"></i>
                                    <span>{{ $propiedadesOcupadas }} ocupadas</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(139, 92, 246, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #8b5cf6;">
                                <i class="fas fa-building" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="gray-card action-card" onclick="window.location.href='/inquilinos'" style="border-left: 4px solid #06b6d4; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Inquilinos</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">{{ $inquilinosActivos }}</div>
                                <div style="font-size: 0.75rem; color: #06b6d4;">
                                    <i class="fas fa-users"></i>
                                    <span>Activos</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(6, 182, 212, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #06b6d4;">
                                <i class="fas fa-user-friends" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="gray-card action-card" onclick="window.location.href='/tareas'" style="border-left: 4px solid #f59e0b; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Tareas Pendientes</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">{{ $tareasPendientes }}</div>
                                <div style="font-size: 0.75rem; color: #f59e0b;">
                                    <i class="fas fa-tasks"></i>
                                    <span>Por realizar</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(245, 158, 11, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #f59e0b;">
                                <i class="fas fa-clipboard-list" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Charts Section -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                    <!-- Cash Flow Chart -->
                    <div class="gray-card" style="padding: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">Flujo de Efectivo</h3>
                            <div style="display: flex; gap: 0.5rem;">
                                <button class="period-btn" data-period="month" style="padding: 0.25rem 0.75rem; font-size: 0.75rem; background: var(--accent-color); color: white; border: none; border-radius: 0.25rem; cursor: pointer;">Mes</button>
                                <button class="period-btn" data-period="quarter" style="padding: 0.25rem 0.75rem; font-size: 0.75rem; background: rgba(255,255,255,0.1); color: var(--text-muted); border: none; border-radius: 0.25rem; cursor: pointer;">Trimestre</button>
                                <button class="period-btn" data-period="year" style="padding: 0.25rem 0.75rem; font-size: 0.75rem; background: rgba(255,255,255,0.1); color: var(--text-muted); border: none; border-radius: 0.25rem; cursor: pointer;">Año</button>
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
                            <button onclick="exportChartData()" style="padding: 0.5rem; background: rgba(255,255,255,0.1); color: var(--text-muted); border: none; border-radius: 0.25rem; cursor: pointer;">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                        <div style="position: relative; height: 250px;">
                            <canvas id="accountChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions Table -->
                <div class="gray-card" style="padding: 0; overflow: hidden; margin-bottom: 1.5rem;">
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
                                    <th>Acciones</th>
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
                                    <td>
                                        <a href="/movimientos/{{ $mov->id }}" style="color: var(--accent-color); text-decoration: none; margin-right: 0.5rem;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Account Summary Cards -->
                <div class="gray-card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem;">
                        Resumen de Cuentas Bancarias
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem;">
                        @foreach($cuentas as $cuenta)
                        <div onclick="window.location.href='/cuentas/{{ $cuenta->id }}'" style="padding: 1rem; background: rgba(255,255,255,0.05); border-radius: 0.5rem; border-left: 3px solid {{ $cuenta->es_principal ? 'var(--accent-color)' : '#6b7280' }}; cursor: pointer; transition: all 0.3s;">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                <div style="flex: 1;">
                                    <div style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.25rem;">
                                        {{ $cuenta->nombre }}
                                        @if($cuenta->es_principal)
                                        <span style="font-size: 0.625rem; background: var(--accent-color); color: white; padding: 0.125rem 0.5rem; border-radius: 0.25rem; margin-left: 0.5rem;">Principal</span>
                                        @endif
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $cuenta->numero_cuenta }}</div>
                                </div>
                            </div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">
                                ${{ number_format($cuenta->saldo_actual, 2) }}
                            </div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">
                                {{ $cuenta->banco->nombre ?? 'Sin banco' }} - {{ $cuenta->moneda }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
@endsection

@push('scripts')
    <script>
        let cashFlowChart;

        // Cash Flow Chart
        function initCashFlowChart() {
            const ctx = document.getElementById('cashFlowChart').getContext('2d');
            cashFlowChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Ingresos',
                        data: [65000, 72000, 68000, 81000, 76000, {{ $ingresos }}],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        borderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5
                    }, {
                        label: 'Egresos',
                        data: [45000, 52000, 48000, 61000, 56000, {{ $egresos }}],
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
        }

        // Account Distribution Chart
        const accountCtx = document.getElementById('accountChart').getContext('2d');
        const cuentasData = @json($cuentas);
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
                        '#8b5cf6',
                        '#06b6d4',
                        '#ec4899'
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

        // Initialize chart on load
        initCashFlowChart();

        // Period buttons functionality
        document.querySelectorAll('.period-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Update button states
                document.querySelectorAll('.period-btn').forEach(b => {
                    b.style.background = 'rgba(255,255,255,0.1)';
                    b.style.color = 'var(--text-muted)';
                });
                this.style.background = 'var(--accent-color)';
                this.style.color = 'white';

                // Update chart data based on period
                const period = this.dataset.period;
                updateChartForPeriod(period);
            });
        });

        function updateChartForPeriod(period) {
            // This would typically fetch data from the server
            // For now, we'll just update with sample data
            const labels = {
                month: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'],
                quarter: ['Mes 1', 'Mes 2', 'Mes 3'],
                year: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']
            };

            cashFlowChart.data.labels = labels[period];
            cashFlowChart.update();
        }

        function exportChartData() {
            const data = cuentasData.map(c => ({
                Cuenta: c.nombre,
                Banco: c.banco?.nombre || 'N/A',
                Saldo: c.saldo_actual,
                Moneda: c.moneda
            }));

            const csv = [
                Object.keys(data[0]).join(','),
                ...data.map(row => Object.values(row).join(','))
            ].join('\n');

            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'distribucion-cuentas.csv';
            a.click();
        }
    </script>
@endpush
