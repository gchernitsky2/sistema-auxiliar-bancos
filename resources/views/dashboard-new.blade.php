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
                        use App\Models\Adeudo;
                        use App\Models\Pago;
                        use Carbon\Carbon;

                        $cuentas = CuentaBancaria::all();
                        $saldoTotal = $cuentas->sum('saldo_actual');

                        $inicioMes = Carbon::now()->startOfMonth();
                        $finMes = Carbon::now()->endOfMonth();
                        $hoy = Carbon::today();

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

                        // Adeudos Metrics
                        $adeudosTotal = Adeudo::whereIn('estado', ['pendiente', 'vencido', 'parcial'])->sum('monto');
                        $adeudosVencidos = Adeudo::where('estado', 'vencido')->count();
                        $adeudosUrgentes = Adeudo::where('estado', '!=', 'pagado')
                            ->where('fecha_vencimiento', '<=', $hoy->copy()->addDays(7))
                            ->count();

                        // Adeudos por tipo - totales
                        $rentasAdeudo = Adeudo::where('tipo', 'renta')->whereIn('estado', ['pendiente', 'vencido', 'parcial'])->sum('monto');
                        $aguaAdeudo = Adeudo::where('tipo', 'agua')->whereIn('estado', ['pendiente', 'vencido', 'parcial'])->sum('monto');
                        $luzAdeudo = Adeudo::whereIn('tipo', ['luz', 'electricidad', 'cfe'])->whereIn('estado', ['pendiente', 'vencido', 'parcial'])->sum('monto');
                        $segurosAdeudo = Adeudo::where('tipo', 'seguro')->whereIn('estado', ['pendiente', 'vencido', 'parcial'])->sum('monto');

                        // Listas de adeudos por tipo
                        $listaRentas = Adeudo::where('tipo', 'renta')->whereIn('estado', ['pendiente', 'vencido', 'parcial'])->orderBy('fecha_vencimiento', 'asc')->get();
                        $listaAgua = Adeudo::where('tipo', 'agua')->whereIn('estado', ['pendiente', 'vencido', 'parcial'])->orderBy('fecha_vencimiento', 'asc')->get();
                        $listaLuz = Adeudo::whereIn('tipo', ['luz', 'electricidad', 'cfe'])->whereIn('estado', ['pendiente', 'vencido', 'parcial'])->orderBy('fecha_vencimiento', 'asc')->get();
                        $listaSeguros = Adeudo::where('tipo', 'seguro')->whereIn('estado', ['pendiente', 'vencido', 'parcial'])->orderBy('fecha_vencimiento', 'asc')->get();
                        $listaOtrosAdeudos = Adeudo::whereNotIn('tipo', ['renta', 'agua', 'luz', 'electricidad', 'cfe', 'seguro'])->whereIn('estado', ['pendiente', 'vencido', 'parcial'])->orderBy('fecha_vencimiento', 'asc')->get();

                        // Lista de adeudos urgentes detallados
                        $listaAdeudosUrgentes = Adeudo::where('estado', '!=', 'pagado')
                            ->where('fecha_vencimiento', '<=', $hoy->copy()->addDays(7))
                            ->orderBy('fecha_vencimiento', 'asc')
                            ->get();

                        // Rentas: Generadas vs Pagadas
                        $rentasGeneradas = Adeudo::where('tipo', 'renta')
                            ->whereBetween('fecha_vencimiento', [$inicioMes, $finMes])
                            ->sum('monto');
                        $rentasPagadas = Adeudo::where('tipo', 'renta')
                            ->where('estado', 'pagado')
                            ->whereBetween('fecha_pago', [$inicioMes, $finMes])
                            ->sum('monto');
                        $rentasPorPagar = $rentasGeneradas - $rentasPagadas;

                        // Tareas de hoy
                        $tareasHoy = Tarea::where('estado', 'pendiente')
                            ->whereDate('fecha_vencimiento', $hoy)
                            ->orderBy('prioridad', 'desc')
                            ->limit(5)
                            ->get();

                        // Adeudos próximos a vencer
                        $adeudosProximos = Adeudo::where('estado', '!=', 'pagado')
                            ->whereBetween('fecha_vencimiento', [$hoy, $hoy->copy()->addDays(7)])
                            ->orderBy('fecha_vencimiento', 'asc')
                            ->limit(5)
                            ->get();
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

                    <!-- Adeudos Metrics -->
                    <div class="gray-card" style="border-left: 4px solid #ef4444; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Total Adeudos</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${{ number_format($adeudosTotal, 2) }}</div>
                                <div style="font-size: 0.75rem; color: #ef4444;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $adeudosVencidos }} vencidos</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(239, 68, 68, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #ef4444;">
                                <i class="fas fa-file-invoice-dollar" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Rentas Generadas vs Pagadas -->
                    <div class="gray-card" style="border-left: 4px solid #10b981; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Rentas del Mes</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${{ number_format($rentasPagadas, 2) }} / ${{ number_format($rentasGeneradas, 2) }}</div>
                                <div style="font-size: 0.75rem; color: {{ $rentasPorPagar > 0 ? '#f59e0b' : '#10b981' }};">
                                    <i class="fas fa-home"></i>
                                    <span>{{ $rentasPorPagar > 0 ? 'Por cobrar: $' . number_format($rentasPorPagar, 2) : 'Todo cobrado' }}</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #10b981;">
                                <i class="fas fa-money-check-alt" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Adeudos Urgentes (próximos 7 días) -->
                    <div class="gray-card" style="border-left: 4px solid #f59e0b; padding: 1rem; min-height: 80px;">
                        <div style="display: flex; justify-content: between; align-items: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; margin-bottom: 0.25rem;">Adeudos Urgentes</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">{{ $adeudosUrgentes }}</div>
                                <div style="font-size: 0.75rem; color: #f59e0b;">
                                    <i class="fas fa-clock"></i>
                                    <span>Próximos 7 días</span>
                                </div>
                            </div>
                            <div style="width: 3rem; height: 3rem; background: rgba(245, 158, 11, 0.1); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #f59e0b;">
                                <i class="fas fa-bell" style="font-size: 1.25rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resumen Financiero Compacto -->
                <div class="gray-card" style="padding: 1rem; margin-bottom: 1.5rem; background: linear-gradient(135deg, rgba(37, 99, 235, 0.05), rgba(16, 185, 129, 0.05));">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                        <div style="text-align: center; padding: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 0.5rem; border: 1px solid rgba(255,255,255,0.1);">
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem; text-transform: uppercase;">💰 Saldo</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: #2563eb;">${{ number_format($saldoTotal, 2) }}</div>
                        </div>
                        <div style="text-align: center; padding: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 0.5rem; border: 1px solid rgba(255,255,255,0.1);">
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem; text-transform: uppercase;">⬇️ Ingresos</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: #10b981;">${{ number_format($ingresos, 2) }}</div>
                        </div>
                        <div style="text-align: center; padding: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 0.5rem; border: 1px solid rgba(255,255,255,0.1);">
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem; text-transform: uppercase;">⬆️ Egresos</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: #ef4444;">${{ number_format($egresos, 2) }}</div>
                        </div>
                        <div style="text-align: center; padding: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 0.5rem; border: 1px solid rgba(255,255,255,0.1);">
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem; text-transform: uppercase;">📊 Flujo Neto</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: {{ $flujoNeto >= 0 ? '#10b981' : '#ef4444' }};">${{ number_format(abs($flujoNeto), 2) }}</div>
                        </div>
                    </div>
                </div>

                <!-- Módulo de Rentas Generadas -->
                <div class="gray-card" style="padding: 0; overflow: hidden; margin-bottom: 1.5rem; border: 2px solid #10b981;">
                    <div style="padding: 1.5rem; background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05)); border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">
                                    <i class="fas fa-home-lg-alt" style="color: #10b981;"></i> Rentas Generadas del Mes
                                </h3>
                                <p style="font-size: 0.875rem; color: var(--text-muted);">Gestión y control de rentas mensuales</p>
                            </div>
                            <a href="/rentas-generadas" class="quick-action-btn" style="background: #10b981;">
                                <i class="fas fa-file-invoice-dollar"></i> Ver Módulo Completo
                            </a>
                        </div>
                    </div>
                    <div style="padding: 1.5rem;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div style="text-align: center; padding: 1.5rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.75rem;">
                                <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Generadas</div>
                                <div style="font-size: 2rem; font-weight: 800; color: #10b981; margin-bottom: 0.25rem;">${{ number_format($rentasGeneradas, 2) }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">Este mes</div>
                            </div>
                            <div style="text-align: center; padding: 1.5rem; background: rgba(37, 99, 235, 0.1); border-radius: 0.75rem;">
                                <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Pagadas</div>
                                <div style="font-size: 2rem; font-weight: 800; color: #2563eb; margin-bottom: 0.25rem;">${{ number_format($rentasPagadas, 2) }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">Cobradas</div>
                            </div>
                            <div style="text-align: center; padding: 1.5rem; background: rgba(245, 158, 11, 0.1); border-radius: 0.75rem;">
                                <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Por Cobrar</div>
                                <div style="font-size: 2rem; font-weight: 800; color: #f59e0b; margin-bottom: 0.25rem;">${{ number_format($rentasPorPagar, 2) }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">Pendiente</div>
                            </div>
                        </div>
                        <!-- Barra de progreso -->
                        <div style="margin-bottom: 1rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">Progreso de Cobro</span>
                                <span style="font-size: 0.875rem; font-weight: 600; color: #10b981;">{{ $rentasGeneradas > 0 ? round(($rentasPagadas / $rentasGeneradas) * 100, 1) : 0 }}%</span>
                            </div>
                            <div style="width: 100%; height: 1rem; background: rgba(255,255,255,0.1); border-radius: 0.5rem; overflow: hidden;">
                                <div style="width: {{ $rentasGeneradas > 0 ? ($rentasPagadas / $rentasGeneradas) * 100 : 0 }}%; height: 100%; background: linear-gradient(90deg, #10b981, #059669); transition: width 0.5s ease;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Adeudos Detallados por Tipo Section -->
                <div class="gray-card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem;">
                        <i class="fas fa-file-invoice"></i> Adeudos Detallados por Tipo
                    </h3>

                    <!-- Rentas -->
                    <details style="margin-bottom: 1rem; background: rgba(139, 92, 246, 0.05); border-radius: 0.5rem; border-left: 4px solid #8b5cf6; overflow: hidden;">
                        <summary style="padding: 1rem; cursor: pointer; font-weight: 600; color: var(--text-primary); user-select: none; display: flex; justify-content: space-between; align-items: center;">
                            <span><i class="fas fa-home" style="color: #8b5cf6; margin-right: 0.5rem;"></i> Rentas ({{ $listaRentas->count() }})</span>
                            <span style="font-size: 1.125rem; font-weight: 700; color: #8b5cf6;">${{ number_format($rentasAdeudo, 2) }}</span>
                        </summary>
                        <div style="padding: 0 1rem 1rem 1rem;">
                            @if($listaRentas->count() > 0)
                                @foreach($listaRentas as $adeudo)
                                <div style="padding: 0.75rem; margin-bottom: 0.5rem; background: rgba(255,255,255,0.05); border-radius: 0.375rem; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">{{ $adeudo->descripcion }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">Vence: {{ $adeudo->fecha_vencimiento->format('d/m/Y') }} @if($adeudo->proveedor) - {{ $adeudo->proveedor }}@endif</div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 1rem; font-weight: 700; color: var(--text-primary);">${{ number_format($adeudo->monto, 2) }}</div>
                                        <span class="status-badge {{ $adeudo->estado == 'vencido' ? 'danger' : ($adeudo->estado == 'parcial' ? 'warning' : 'info') }}" style="font-size: 0.75rem;">{{ ucfirst($adeudo->estado) }}</span>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div style="text-align: center; padding: 1rem; color: var(--text-muted);">Sin adeudos de renta</div>
                            @endif
                        </div>
                    </details>

                    <!-- Agua -->
                    <details style="margin-bottom: 1rem; background: rgba(6, 182, 212, 0.05); border-radius: 0.5rem; border-left: 4px solid #06b6d4; overflow: hidden;">
                        <summary style="padding: 1rem; cursor: pointer; font-weight: 600; color: var(--text-primary); user-select: none; display: flex; justify-content: space-between; align-items: center;">
                            <span><i class="fas fa-tint" style="color: #06b6d4; margin-right: 0.5rem;"></i> Agua ({{ $listaAgua->count() }})</span>
                            <span style="font-size: 1.125rem; font-weight: 700; color: #06b6d4;">${{ number_format($aguaAdeudo, 2) }}</span>
                        </summary>
                        <div style="padding: 0 1rem 1rem 1rem;">
                            @if($listaAgua->count() > 0)
                                @foreach($listaAgua as $adeudo)
                                <div style="padding: 0.75rem; margin-bottom: 0.5rem; background: rgba(255,255,255,0.05); border-radius: 0.375rem; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">{{ $adeudo->descripcion }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">Vence: {{ $adeudo->fecha_vencimiento->format('d/m/Y') }} @if($adeudo->proveedor) - {{ $adeudo->proveedor }}@endif</div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 1rem; font-weight: 700; color: var(--text-primary);">${{ number_format($adeudo->monto, 2) }}</div>
                                        <span class="status-badge {{ $adeudo->estado == 'vencido' ? 'danger' : ($adeudo->estado == 'parcial' ? 'warning' : 'info') }}" style="font-size: 0.75rem;">{{ ucfirst($adeudo->estado) }}</span>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div style="text-align: center; padding: 1rem; color: var(--text-muted);">Sin adeudos de agua</div>
                            @endif
                        </div>
                    </details>

                    <!-- Luz -->
                    <details style="margin-bottom: 1rem; background: rgba(245, 158, 11, 0.05); border-radius: 0.5rem; border-left: 4px solid #f59e0b; overflow: hidden;">
                        <summary style="padding: 1rem; cursor: pointer; font-weight: 600; color: var(--text-primary); user-select: none; display: flex; justify-content: space-between; align-items: center;">
                            <span><i class="fas fa-bolt" style="color: #f59e0b; margin-right: 0.5rem;"></i> Luz/Electricidad ({{ $listaLuz->count() }})</span>
                            <span style="font-size: 1.125rem; font-weight: 700; color: #f59e0b;">${{ number_format($luzAdeudo, 2) }}</span>
                        </summary>
                        <div style="padding: 0 1rem 1rem 1rem;">
                            @if($listaLuz->count() > 0)
                                @foreach($listaLuz as $adeudo)
                                <div style="padding: 0.75rem; margin-bottom: 0.5rem; background: rgba(255,255,255,0.05); border-radius: 0.375rem; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">{{ $adeudo->descripcion }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">Vence: {{ $adeudo->fecha_vencimiento->format('d/m/Y') }} @if($adeudo->proveedor) - {{ $adeudo->proveedor }}@endif</div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 1rem; font-weight: 700; color: var(--text-primary);">${{ number_format($adeudo->monto, 2) }}</div>
                                        <span class="status-badge {{ $adeudo->estado == 'vencido' ? 'danger' : ($adeudo->estado == 'parcial' ? 'warning' : 'info') }}" style="font-size: 0.75rem;">{{ ucfirst($adeudo->estado) }}</span>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div style="text-align: center; padding: 1rem; color: var(--text-muted);">Sin adeudos de luz</div>
                            @endif
                        </div>
                    </details>

                    <!-- Seguros -->
                    <details style="margin-bottom: 1rem; background: rgba(16, 185, 129, 0.05); border-radius: 0.5rem; border-left: 4px solid #10b981; overflow: hidden;">
                        <summary style="padding: 1rem; cursor: pointer; font-weight: 600; color: var(--text-primary); user-select: none; display: flex; justify-content: space-between; align-items: center;">
                            <span><i class="fas fa-shield-alt" style="color: #10b981; margin-right: 0.5rem;"></i> Seguros ({{ $listaSeguros->count() }})</span>
                            <span style="font-size: 1.125rem; font-weight: 700; color: #10b981;">${{ number_format($segurosAdeudo, 2) }}</span>
                        </summary>
                        <div style="padding: 0 1rem 1rem 1rem;">
                            @if($listaSeguros->count() > 0)
                                @foreach($listaSeguros as $adeudo)
                                <div style="padding: 0.75rem; margin-bottom: 0.5rem; background: rgba(255,255,255,0.05); border-radius: 0.375rem; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">{{ $adeudo->descripcion }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">Vence: {{ $adeudo->fecha_vencimiento->format('d/m/Y') }} @if($adeudo->proveedor) - {{ $adeudo->proveedor }}@endif</div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 1rem; font-weight: 700; color: var(--text-primary);">${{ number_format($adeudo->monto, 2) }}</div>
                                        <span class="status-badge {{ $adeudo->estado == 'vencido' ? 'danger' : ($adeudo->estado == 'parcial' ? 'warning' : 'info') }}" style="font-size: 0.75rem;">{{ ucfirst($adeudo->estado) }}</span>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div style="text-align: center; padding: 1rem; color: var(--text-muted);">Sin adeudos de seguros</div>
                            @endif
                        </div>
                    </details>

                    <!-- Otros Adeudos -->
                    @if($listaOtrosAdeudos->count() > 0)
                    <details style="margin-bottom: 1rem; background: rgba(107, 114, 128, 0.05); border-radius: 0.5rem; border-left: 4px solid #6b7280; overflow: hidden;">
                        <summary style="padding: 1rem; cursor: pointer; font-weight: 600; color: var(--text-primary); user-select: none; display: flex; justify-content: space-between; align-items: center;">
                            <span><i class="fas fa-ellipsis-h" style="color: #6b7280; margin-right: 0.5rem;"></i> Otros Adeudos ({{ $listaOtrosAdeudos->count() }})</span>
                            <span style="font-size: 1.125rem; font-weight: 700; color: #6b7280;">${{ number_format($listaOtrosAdeudos->sum('monto'), 2) }}</span>
                        </summary>
                        <div style="padding: 0 1rem 1rem 1rem;">
                            @foreach($listaOtrosAdeudos as $adeudo)
                            <div style="padding: 0.75rem; margin-bottom: 0.5rem; background: rgba(255,255,255,0.05); border-radius: 0.375rem; display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">{{ $adeudo->tipo }} - {{ $adeudo->descripcion }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">Vence: {{ $adeudo->fecha_vencimiento->format('d/m/Y') }} @if($adeudo->proveedor) - {{ $adeudo->proveedor }}@endif</div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1rem; font-weight: 700; color: var(--text-primary);">${{ number_format($adeudo->monto, 2) }}</div>
                                    <span class="status-badge {{ $adeudo->estado == 'vencido' ? 'danger' : ($adeudo->estado == 'parcial' ? 'warning' : 'info') }}" style="font-size: 0.75rem;">{{ ucfirst($adeudo->estado) }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </details>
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

                <!-- Tareas Importantes de Hoy y Adeudos Próximos -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                    <!-- Tareas Importantes de Hoy -->
                    <div class="gray-card" style="padding: 0; overflow: hidden;">
                        <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">
                                    <i class="fas fa-calendar-day"></i> Tareas de Hoy
                                </h3>
                                <a href="/tareas" style="padding: 0.5rem 1rem; background: var(--accent-color); color: white; text-decoration: none; border-radius: 0.25rem; font-size: 0.875rem;">
                                    Ver todas
                                </a>
                            </div>
                        </div>
                        <div style="padding: 1rem;">
                            @if($tareasHoy->count() > 0)
                                @foreach($tareasHoy as $tarea)
                                <div style="padding: 1rem; margin-bottom: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 0.5rem; border-left: 3px solid {{ $tarea->prioridad == 'alta' ? '#ef4444' : ($tarea->prioridad == 'media' ? '#f59e0b' : '#6b7280') }};">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                        <div style="flex: 1;">
                                            <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.25rem;">{{ $tarea->titulo }}</div>
                                            <div style="font-size: 0.875rem; color: var(--text-muted);">{{ Str::limit($tarea->descripcion, 60) }}</div>
                                        </div>
                                        <span style="padding: 0.25rem 0.75rem; background: {{ $tarea->prioridad == 'alta' ? 'rgba(239, 68, 68, 0.2)' : ($tarea->prioridad == 'media' ? 'rgba(245, 158, 11, 0.2)' : 'rgba(107, 114, 128, 0.2)') }}; color: {{ $tarea->prioridad == 'alta' ? '#ef4444' : ($tarea->prioridad == 'media' ? '#f59e0b' : '#6b7280') }}; border-radius: 0.25rem; font-size: 0.75rem; text-transform: uppercase;">
                                            {{ $tarea->prioridad }}
                                        </span>
                                    </div>
                                    <div style="display: flex; gap: 1rem; font-size: 0.75rem; color: var(--text-muted);">
                                        <span><i class="fas fa-tag"></i> {{ ucfirst($tarea->tipo) }}</span>
                                        @if($tarea->propiedad)
                                        <span><i class="fas fa-building"></i> {{ $tarea->propiedad->nombre }}</span>
                                        @endif
                                        @if($tarea->asignado_a)
                                        <span><i class="fas fa-user"></i> {{ $tarea->asignado_a }}</span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                    <i class="fas fa-check-circle" style="font-size: 2rem; margin-bottom: 0.5rem; opacity: 0.5;"></i>
                                    <p>No hay tareas pendientes para hoy</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Adeudos Próximos a Vencer -->
                    <div class="gray-card" style="padding: 0; overflow: hidden;">
                        <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">
                                    <i class="fas fa-exclamation-triangle"></i> Adeudos Próximos (7 días)
                                </h3>
                                <a href="/pagos-gray" style="padding: 0.5rem 1rem; background: var(--accent-color); color: white; text-decoration: none; border-radius: 0.25rem; font-size: 0.875rem;">
                                    Ver todos
                                </a>
                            </div>
                        </div>
                        <div style="padding: 1rem;">
                            @if($adeudosProximos->count() > 0)
                                @foreach($adeudosProximos as $adeudo)
                                @php
                                    $diasRestantes = now()->diffInDays($adeudo->fecha_vencimiento, false);
                                    $esUrgente = $diasRestantes <= 2;
                                @endphp
                                <div style="padding: 1rem; margin-bottom: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 0.5rem; border-left: 3px solid {{ $esUrgente ? '#ef4444' : '#f59e0b' }};">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                        <div style="flex: 1;">
                                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                                                <i class="fas {{ $adeudo->getIcono() }}" style="color: var(--accent-color);"></i>
                                                <div style="font-weight: 600; color: var(--text-primary);">{{ $adeudo->tipo }} - {{ $adeudo->descripcion }}</div>
                                            </div>
                                            <div style="font-size: 0.875rem; color: var(--text-muted);">Vence: {{ $adeudo->fecha_vencimiento->format('d/m/Y') }}</div>
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-size: 1.125rem; font-weight: 700; color: var(--text-primary);">${{ number_format($adeudo->monto, 2) }}</div>
                                            <div style="font-size: 0.75rem; color: {{ $esUrgente ? '#ef4444' : '#f59e0b' }};">
                                                {{ $diasRestantes == 0 ? 'Hoy' : ($diasRestantes == 1 ? 'Mañana' : "En {$diasRestantes} días") }}
                                            </div>
                                        </div>
                                    </div>
                                    <div style="display: flex; gap: 1rem; font-size: 0.75rem; color: var(--text-muted);">
                                        @if($adeudo->proveedor)
                                        <span><i class="fas fa-user"></i> {{ $adeudo->proveedor }}</span>
                                        @endif
                                        <span class="status-badge {{ $adeudo->estado == 'vencido' ? 'danger' : ($adeudo->estado == 'parcial' ? 'warning' : 'info') }}">
                                            {{ ucfirst($adeudo->estado) }}
                                        </span>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                    <i class="fas fa-check-circle" style="font-size: 2rem; margin-bottom: 0.5rem; opacity: 0.5;"></i>
                                    <p>No hay adeudos próximos a vencer</p>
                                </div>
                            @endif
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
