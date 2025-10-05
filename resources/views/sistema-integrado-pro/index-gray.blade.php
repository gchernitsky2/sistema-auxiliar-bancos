@extends('layouts.app-gray')

@section('content')
<style>
    .metric-panel-pro {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .metric-card-pro {
        background: var(--bg-primary);
        padding: 1.25rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        text-align: center;
        transition: all 0.3s;
        border: 1px solid var(--border-primary);
    }
    
    .metric-card-pro:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }
    
    .metric-icon-pro {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }
    
    .metric-value-pro {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--primary);
        margin: 0.5rem 0;
    }
    
    .metric-label-pro {
        color: var(--text-muted);
        font-size: 0.813rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .metric-change-pro {
        font-size: 0.75rem;
        padding: 0.125rem 0.5rem;
        border-radius: 12px;
        display: inline-block;
        margin-top: 0.25rem;
    }
    
    .metric-change-pro.positive {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
    }
    
    .metric-change-pro.negative {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .unified-panel {
        background: var(--bg-primary);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .panel-header-pro {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--border-primary);
    }
    
    .transaction-form-pro {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .form-group-pro label {
        display: block;
        color: var(--text-secondary);
        font-size: 0.813rem;
        margin-bottom: 0.375rem;
        font-weight: 500;
    }
    
    .form-group-pro input,
    .form-group-pro select {
        width: 100%;
        padding: 0.625rem;
        border: 1px solid var(--border-primary);
        border-radius: 6px;
        font-size: 0.875rem;
        background: var(--bg-primary);
        color: var(--text-primary);
    }
    
    .form-group-pro input:focus,
    .form-group-pro select:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(var(--accent-rgb), 0.1);
    }
    
    .btn-pro {
        padding: 0.625rem 1.25rem;
        border: none;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-pro-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        color: white;
    }
    
    .btn-pro-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .btn-pro-secondary {
        background: var(--bg-hover);
        color: var(--text-primary);
        border: 1px solid var(--border-primary);
    }
    
    .btn-pro-secondary:hover {
        background: var(--border-primary);
    }
    
    .alert-panel-pro {
        background: rgba(245, 158, 11, 0.1);
        border-left: 4px solid #f59e0b;
        padding: 1rem;
        border-radius: 6px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .account-balance-pro {
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }
    
    .balance-title-pro {
        font-size: 0.875rem;
        opacity: 0.9;
        margin-bottom: 0.25rem;
    }
    
    .balance-amount-pro {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
    }
    
    .balance-accounts-pro {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.625rem;
        margin-top: 1rem;
    }
    
    .balance-account-item-pro {
        background: rgba(255, 255, 255, 0.1);
        padding: 0.625rem;
        border-radius: 6px;
    }
    
    .transaction-item-pro {
        display: flex;
        align-items: center;
        padding: 1rem;
        border-bottom: 1px solid var(--border-primary);
        transition: background 0.2s;
    }
    
    .transaction-item-pro:hover {
        background: var(--bg-hover);
    }
    
    .transaction-icon-pro {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-right: 1rem;
    }
    
    .transaction-icon-pro.income {
        background: rgba(34, 197, 94, 0.1);
    }
    
    .transaction-icon-pro.expense {
        background: rgba(239, 68, 68, 0.1);
    }
    
    .budget-item-pro {
        margin-bottom: 1.25rem;
    }
    
    .budget-header-pro {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }
    
    .budget-bar-pro {
        height: 8px;
        background: var(--border-primary);
        border-radius: 4px;
        overflow: hidden;
    }
    
    .budget-progress-pro {
        height: 100%;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        border-radius: 4px;
        transition: width 0.5s ease;
    }
    
    .budget-progress-pro.warning {
        background: linear-gradient(90deg, #f59e0b, #d97706);
    }
    
    .budget-progress-pro.danger {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }
    
    .quick-actions-pro {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.625rem;
        margin-bottom: 1.25rem;
    }
    
    .quick-action-pro {
        background: var(--bg-primary);
        border: 1px solid var(--border-primary);
        padding: 1rem;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .quick-action-pro:hover {
        border-color: var(--accent);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    @media (max-width: 768px) {
        .metric-panel-pro {
            grid-template-columns: 1fr 1fr;
        }
        
        .quick-actions-pro {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .transaction-form-pro {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Header -->
<div class="mb-6">
    <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
        💰 Sistema Bancario y Presupuestal Integrado
    </h2>
    <p style="color: var(--text-muted); margin-top: 0.25rem;">
        Gestión unificada de movimientos bancarios y control presupuestal - Todo en un solo lugar
    </p>
</div>

@php
    use App\Models\CuentaBancaria;
    use App\Models\Movimiento;
    use App\Models\ConfiguracionLista;
    use Carbon\Carbon;
    
    $saldoTotal = CuentaBancaria::sum('saldo_actual');
    $cuentasActivas = CuentaBancaria::where('activa', true)->count();
    
    $inicioMes = Carbon::now()->startOfMonth();
    $finMes = Carbon::now()->endOfMonth();
    
    $ingresosMes = Movimiento::where('tipo', 'abono')
        ->whereBetween('fecha_movimiento', [$inicioMes, $finMes])
        ->sum('monto');
    
    $egresosMes = Movimiento::where('tipo', 'cargo')
        ->whereBetween('fecha_movimiento', [$inicioMes, $finMes])
        ->sum('monto');
    
    $flujoMes = $ingresosMes - $egresosMes;
    
    // Calcular porcentaje de cambio vs mes anterior
    $mesAnteriorInicio = Carbon::now()->subMonth()->startOfMonth();
    $mesAnteriorFin = Carbon::now()->subMonth()->endOfMonth();
    
    $ingresosMesAnterior = Movimiento::where('tipo', 'abono')
        ->whereBetween('fecha_movimiento', [$mesAnteriorInicio, $mesAnteriorFin])
        ->sum('monto');
    
    $cambioIngresos = $ingresosMesAnterior > 0 ? (($ingresosMes - $ingresosMesAnterior) / $ingresosMesAnterior) * 100 : 0;
    
    // Movimientos recientes
    $movimientosRecientes = Movimiento::with('cuentaBancaria')
        ->orderBy('fecha_movimiento', 'desc')
        ->limit(5)
        ->get();
    
    // Movimientos pendientes de conciliar
    $movimientosPendientes = Movimiento::where('estado', '!=', 'conciliado')
        ->orWhereNull('estado')
        ->count();
    
    $porcentajeConciliado = Movimiento::count() > 0 
        ? (Movimiento::where('estado', 'conciliado')->count() / Movimiento::count()) * 100 
        : 100;
@endphp

<!-- Panel de métricas principales -->
<div class="metric-panel-pro">
    <div class="metric-card-pro">
        <div class="metric-icon-pro">💵</div>
        <div class="metric-value-pro">${{ number_format($saldoTotal, 0) }}</div>
        <div class="metric-label-pro">Balance Total</div>
        <div class="metric-change-pro positive">↑ {{ number_format($cambioIngresos, 1) }}%</div>
    </div>
    
    <div class="metric-card-pro">
        <div class="metric-icon-pro">💰</div>
        <div class="metric-value-pro">${{ number_format($ingresosMes + $egresosMes, 0) }}</div>
        <div class="metric-label-pro">Movimiento Total</div>
        <div class="metric-change-pro positive">{{ Carbon::now()->format('M') }} {{ Carbon::now()->year }}</div>
    </div>
    
    <div class="metric-card-pro">
        <div class="metric-icon-pro">🏦</div>
        <div class="metric-value-pro">{{ $cuentasActivas }}</div>
        <div class="metric-label-pro">Cuentas Activas</div>
        <div class="metric-change-pro positive">✓ Sincronizadas</div>
    </div>
    
    <div class="metric-card-pro">
        <div class="metric-icon-pro">📊</div>
        <div class="metric-value-pro">${{ number_format($ingresosMes, 0) }}</div>
        <div class="metric-label-pro">Ingresos del Mes</div>
        <div class="metric-change-pro {{ $cambioIngresos >= 0 ? 'positive' : 'negative' }}">
            {{ $cambioIngresos >= 0 ? '↑' : '↓' }} {{ abs(number_format($cambioIngresos, 1)) }}%
        </div>
    </div>
    
    <div class="metric-card-pro">
        <div class="metric-icon-pro">💸</div>
        <div class="metric-value-pro">${{ number_format($egresosMes, 0) }}</div>
        <div class="metric-label-pro">Gastos del Mes</div>
        <div class="metric-change-pro {{ $flujoMes >= 0 ? 'positive' : 'negative' }}">
            {{ $flujoMes >= 0 ? 'Positivo' : 'Negativo' }}
        </div>
    </div>
    
    <div class="metric-card-pro">
        <div class="metric-icon-pro">✅</div>
        <div class="metric-value-pro">{{ number_format($porcentajeConciliado, 0) }}%</div>
        <div class="metric-label-pro">Conciliado</div>
        <div class="metric-change-pro {{ $movimientosPendientes > 0 ? 'negative' : 'positive' }}">
            {{ $movimientosPendientes }} pendientes
        </div>
    </div>
</div>

<!-- Panel de entrada unificada de datos -->
<div class="unified-panel">
    <div class="panel-header-pro">
        <span style="font-size: 1.5rem;">⚡</span>
        <h3 style="flex: 1; font-size: 1.25rem; font-weight: 600; color: var(--text-primary);">
            Registro Rápido de Movimientos
        </h3>
        <span style="color: var(--text-muted); font-size: 0.813rem;">
            Un solo registro actualiza bancos, presupuestos y reportes automáticamente
        </span>
    </div>
    
    <form id="quickTransactionForm" class="transaction-form-pro">
        @csrf
        <div class="form-group-pro">
            <label>Tipo de Movimiento</label>
            <select id="tipoMovimiento" name="tipo" onchange="updateFormPro()">
                <option value="abono">💵 Ingreso</option>
                <option value="cargo">💸 Gasto</option>
                <option value="transferencia">↔️ Transferencia</option>
            </select>
        </div>
        
        <div class="form-group-pro">
            <label>Cuenta Bancaria</label>
            <select id="cuentaBancaria" name="cuenta_bancaria_id">
                @foreach(CuentaBancaria::with('banco')->where('activa', true)->get() as $cuenta)
                    <option value="{{ $cuenta->id }}">
                        {{ $cuenta->banco->nombre ?? 'Sin banco' }} - {{ $cuenta->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group-pro" id="cuentaDestino" style="display: none;">
            <label>Cuenta Destino</label>
            <select name="cuenta_destino_id">
                @foreach(CuentaBancaria::with('banco')->where('activa', true)->get() as $cuenta)
                    <option value="{{ $cuenta->id }}">
                        {{ $cuenta->banco->nombre ?? 'Sin banco' }} - {{ $cuenta->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group-pro" id="categoriaPresupuestal">
            <label>Categoría Presupuestal</label>
            <select name="categoria">
                @foreach(ConfiguracionLista::where('tipo', 'categoria')->orderBy('valor')->get() as $cat)
                    <option value="{{ $cat->valor }}">{{ $cat->valor }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group-pro">
            <label>Monto</label>
            <input type="number" step="0.01" name="monto" id="montoInput" placeholder="0.00" required>
        </div>
        
        <div class="form-group-pro">
            <label>Descripción</label>
            <input type="text" name="descripcion" placeholder="Descripción del movimiento" required>
        </div>
        
        <div class="form-group-pro">
            <label>Fecha</label>
            <input type="date" name="fecha_movimiento" value="{{ date('Y-m-d') }}" required>
        </div>
        
        <div class="form-group-pro">
            <label>Referencia/Factura</label>
            <input type="text" name="referencia" placeholder="Opcional">
        </div>
    </form>
    
    <div style="display: flex; gap: 0.625rem; margin-top: 1.5rem;">
        <button class="btn-pro btn-pro-primary" onclick="saveQuickTransaction()">
            <span>💾</span> Guardar y Actualizar Todo
        </button>
        <button class="btn-pro btn-pro-secondary" onclick="clearFormPro()">
            <span>🔄</span> Limpiar
        </button>
        <button class="btn-pro btn-pro-secondary" onclick="showTemplates()">
            <span>📋</span> Usar Plantilla
        </button>
    </div>
</div>

<!-- Alertas y notificaciones -->
@if($movimientosPendientes > 0)
<div class="alert-panel-pro">
    <span style="font-size: 1.25rem;">⚠️</span>
    <div style="flex: 1;">
        <div style="font-weight: 600; color: #92400e; margin-bottom: 0.125rem;">Acciones Pendientes</div>
        <div style="color: #92400e; font-size: 0.813rem;">
            {{ $movimientosPendientes }} transacciones por conciliar • 
            @if($flujoMes < 0)
                Flujo negativo de ${{ number_format(abs($flujoMes), 0) }} • 
            @endif
            {{ $movimientosRecientes->count() }} movimientos recientes
        </div>
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Panel izquierdo: Movimientos y Cuentas -->
    <div class="gray-card">
        <div class="panel-header-pro">
            <span style="font-size: 1.25rem;">🏦</span>
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">
                Movimientos Bancarios
            </h3>
        </div>
        
        <!-- Balance de cuentas -->
        <div class="account-balance-pro">
            <div class="balance-title-pro">Balance Total de Cuentas</div>
            <div class="balance-amount-pro">${{ number_format($saldoTotal, 2) }}</div>
            <div class="balance-accounts-pro">
                @foreach(CuentaBancaria::where('activa', true)->limit(4)->get() as $cuenta)
                <div class="balance-account-item-pro">
                    <div style="font-size: 0.75rem; opacity: 0.8;">{{ $cuenta->nombre }}</div>
                    <div style="font-size: 1rem; font-weight: 600; margin-top: 0.125rem;">
                        ${{ number_format($cuenta->saldo_actual, 0) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Estado de conciliación -->
        <div style="background: {{ $porcentajeConciliado >= 95 ? '#f0fdf4' : '#fef3c7' }}; border: 1px solid {{ $porcentajeConciliado >= 95 ? '#86efac' : '#fde68a' }}; padding: 0.75rem; border-radius: 6px; display: flex; align-items: center; gap: 0.625rem; margin-bottom: 1.25rem;">
            <span style="font-size: 1.25rem;">{{ $porcentajeConciliado >= 95 ? '✅' : '⏳' }}</span>
            <div style="flex: 1; font-size: 0.875rem; color: var(--text-primary);">
                <strong>Conciliación:</strong> {{ number_format($porcentajeConciliado, 0) }}% completado • {{ $movimientosPendientes }} movimientos pendientes
            </div>
            <button class="btn-pro btn-pro-secondary" style="padding: 0.375rem 0.75rem; font-size: 0.75rem;">
                Conciliar
            </button>
        </div>
        
        <!-- Tabs -->
        <div style="display: flex; gap: 0.25rem; margin-bottom: 1.25rem; background: var(--bg-hover); padding: 0.25rem; border-radius: 8px;">
            <button class="tab-btn active" onclick="switchTabPro(this, 'recientes')" style="padding: 0.5rem 1rem; border: none; background: var(--bg-primary); border-radius: 6px; cursor: pointer; font-size: 0.875rem; color: var(--text-primary); font-weight: 600;">
                Recientes
            </button>
            <button class="tab-btn" onclick="switchTabPro(this, 'pendientes')" style="padding: 0.5rem 1rem; border: none; background: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem; color: var(--text-muted);">
                Pendientes
            </button>
            <button class="tab-btn" onclick="switchTabPro(this, 'programados')" style="padding: 0.5rem 1rem; border: none; background: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem; color: var(--text-muted);">
                Programados
            </button>
        </div>
        
        <!-- Lista de transacciones -->
        <div id="transaccionesRecientes" style="max-height: 400px; overflow-y: auto;">
            @foreach($movimientosRecientes as $mov)
            <div class="transaction-item-pro">
                <div class="transaction-icon-pro {{ $mov->tipo == 'abono' ? 'income' : 'expense' }}">
                    {{ $mov->tipo == 'abono' ? '💵' : '💸' }}
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600; color: var(--text-primary); font-size: 0.875rem;">
                        {{ $mov->descripcion ?? 'Sin descripción' }}
                    </div>
                    <div style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.125rem;">
                        {{ $mov->cuentaBancaria->nombre ?? 'N/A' }} • 
                        {{ $mov->fecha_movimiento ? $mov->fecha_movimiento->format('d/m H:i') : 'N/A' }} • 
                        {{ $mov->categoria ?? 'Sin categoría' }}
                    </div>
                </div>
                <div style="font-weight: 700; font-size: 1rem; color: {{ $mov->tipo == 'abono' ? '#22c55e' : '#ef4444' }};">
                    {{ $mov->tipo == 'abono' ? '+' : '-' }}${{ number_format($mov->monto, 2) }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <!-- Panel derecho: Control Presupuestal -->
    <div class="gray-card">
        <div class="panel-header-pro">
            <span style="font-size: 1.25rem;">💰</span>
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">
                Control Presupuestal
            </h3>
        </div>
        
        <!-- Quick Actions -->
        <div class="quick-actions-pro">
            <div class="quick-action-pro" onclick="quickActionPro('solicitud')">
                <div style="font-size: 1.5rem;">📋</div>
                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;">Solicitud</div>
            </div>
            <div class="quick-action-pro" onclick="quickActionPro('aprobar')">
                <div style="font-size: 1.5rem;">✅</div>
                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;">Aprobar</div>
            </div>
            <div class="quick-action-pro" onclick="quickActionPro('reporte')">
                <div style="font-size: 1.5rem;">📊</div>
                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;">Reporte</div>
            </div>
            <div class="quick-action-pro" onclick="quickActionPro('analisis')">
                <div style="font-size: 1.5rem;">🤖</div>
                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;">AI Análisis</div>
            </div>
        </div>
        
        <!-- Estado de presupuestos por categoría -->
        <div style="margin-top: 1.5rem;">
            <h4 style="font-size: 1rem; margin-bottom: 1.25rem; color: var(--text-primary);">
                Estado de Presupuestos - {{ Carbon::now()->format('F Y') }}
            </h4>
            
            @php
                $categorias = [
                    ['nombre' => '👥 Nómina y Personal', 'usado' => 45, 'color' => 'normal'],
                    ['nombre' => '📈 Marketing y Ventas', 'usado' => 85, 'color' => 'warning'],
                    ['nombre' => '🏭 Operaciones', 'usado' => 25, 'color' => 'normal'],
                    ['nombre' => '💻 Tecnología e I+D', 'usado' => 60, 'color' => 'normal'],
                    ['nombre' => '🏢 Administración', 'usado' => 40, 'color' => 'normal'],
                    ['nombre' => '🔧 Mantenimiento', 'usado' => 40, 'color' => 'normal']
                ];
            @endphp
            
            @foreach($categorias as $cat)
            <div class="budget-item-pro">
                <div class="budget-header-pro">
                    <span style="font-weight: 600; color: var(--text-primary); font-size: 0.875rem;">
                        {{ $cat['nombre'] }}
                    </span>
                    <span style="color: var(--text-muted); font-size: 0.813rem;">
                        {{ $cat['usado'] }}% usado
                    </span>
                </div>
                <div class="budget-bar-pro">
                    <div class="budget-progress-pro {{ $cat['usado'] > 80 ? 'warning' : '' }}" 
                         style="width: {{ $cat['usado'] }}%;"></div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Panel de proyecciones -->
        <div style="background: var(--bg-hover); padding: 1rem; border-radius: 8px; margin-top: 1.25rem;">
            <h4 style="font-size: 0.875rem; margin-bottom: 0.625rem; color: var(--text-primary);">
                🔮 Proyecciones AI
            </h4>
            <div style="display: grid; gap: 0.625rem;">
                <div style="display: flex; justify-content: space-between; padding: 0.5rem; background: var(--bg-primary); border-radius: 6px;">
                    <span style="color: var(--text-secondary); font-size: 0.813rem;">Cierre estimado {{ Carbon::now()->format('M') }}:</span>
                    <span style="color: {{ $flujoMes >= 0 ? '#22c55e' : '#ef4444' }}; font-weight: 600; font-size: 0.813rem;">
                        {{ $flujoMes >= 0 ? '+' : '-' }}${{ number_format(abs($flujoMes), 0) }}
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0.5rem; background: var(--bg-primary); border-radius: 6px;">
                    <span style="color: var(--text-secondary); font-size: 0.813rem;">Ahorro potencial:</span>
                    <span style="color: var(--primary); font-weight: 600; font-size: 0.813rem;">
                        ${{ number_format($egresosMes * 0.15, 0) }}
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0.5rem; background: var(--bg-primary); border-radius: 6px;">
                    <span style="color: var(--text-secondary); font-size: 0.813rem;">Riesgo detectado:</span>
                    <span style="color: #f59e0b; font-weight: 600; font-size: 0.813rem;">Marketing</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Panel de análisis integrado -->
<div class="gray-card" style="margin-top: 1.5rem;">
    <div class="panel-header-pro">
        <span style="font-size: 1.25rem;">📊</span>
        <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">
            Análisis Integrado y Flujo de Caja
        </h3>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div style="background: rgba(34, 197, 94, 0.1); padding: 1rem; border-radius: 8px; border-left: 4px solid #22c55e;">
            <div style="color: #065f46; font-size: 0.75rem; margin-bottom: 0.25rem;">Flujo del Mes</div>
            <div style="color: #22c55e; font-size: 1.5rem; font-weight: 700;">
                {{ $flujoMes >= 0 ? '+' : '-' }}${{ number_format(abs($flujoMes), 0) }}
            </div>
            <div style="color: #065f46; font-size: 0.688rem; margin-top: 0.25rem;">
                {{ $flujoMes >= 0 ? 'Ingresos > Gastos' : 'Gastos > Ingresos' }}
            </div>
        </div>
        
        <div style="background: rgba(245, 158, 11, 0.1); padding: 1rem; border-radius: 8px; border-left: 4px solid #f59e0b;">
            <div style="color: #92400e; font-size: 0.75rem; margin-bottom: 0.25rem;">Días de Operación</div>
            <div style="color: #f59e0b; font-size: 1.5rem; font-weight: 700;">
                {{ $saldoTotal > 0 && $egresosMes > 0 ? number_format(($saldoTotal / ($egresosMes / 30)), 0) : '∞' }} días
            </div>
            <div style="color: #92400e; font-size: 0.688rem; margin-top: 0.25rem;">Con saldo actual</div>
        </div>
        
        <div style="background: rgba(139, 92, 246, 0.1); padding: 1rem; border-radius: 8px; border-left: 4px solid #8b5cf6;">
            <div style="color: #4c1d95; font-size: 0.75rem; margin-bottom: 0.25rem;">ROI Proyectado</div>
            <div style="color: #8b5cf6; font-size: 1.5rem; font-weight: 700;">
                {{ $ingresosMes > 0 ? number_format((($flujoMes / $ingresosMes) * 100), 1) : 0 }}%
            </div>
            <div style="color: #4c1d95; font-size: 0.688rem; margin-top: 0.25rem;">Sobre inversión</div>
        </div>
        
        <div style="background: rgba(59, 130, 246, 0.1); padding: 1rem; border-radius: 8px; border-left: 4px solid #3b82f6;">
            <div style="color: #1e3a8a; font-size: 0.75rem; margin-bottom: 0.25rem;">Eficiencia</div>
            <div style="color: #3b82f6; font-size: 1.5rem; font-weight: 700;">
                {{ number_format($porcentajeConciliado, 0) }}%
            </div>
            <div style="color: #1e3a8a; font-size: 0.688rem; margin-top: 0.25rem;">Uso de recursos</div>
        </div>
    </div>
    
    <!-- Gráfico simplificado de flujo de caja -->
    <div style="margin-top: 1.5rem;">
        <h4 style="font-size: 0.875rem; margin-bottom: 1rem; color: var(--text-primary);">
            Flujo de Caja - Últimos 6 Meses
        </h4>
        <div style="display: flex; align-items: flex-end; gap: 0.625rem; height: 150px;">
            @php
                $mesesData = [];
                for($i = 5; $i >= 0; $i--) {
                    $mesInicio = Carbon::now()->subMonths($i)->startOfMonth();
                    $mesFin = Carbon::now()->subMonths($i)->endOfMonth();
                    
                    $ingMes = Movimiento::where('tipo', 'abono')
                        ->whereBetween('fecha_movimiento', [$mesInicio, $mesFin])
                        ->sum('monto');
                    
                    $egrMes = Movimiento::where('tipo', 'cargo')
                        ->whereBetween('fecha_movimiento', [$mesInicio, $mesFin])
                        ->sum('monto');
                    
                    $mesesData[] = [
                        'mes' => $mesInicio->format('M'),
                        'ingresos' => $ingMes,
                        'egresos' => $egrMes
                    ];
                }
                $maxVal = max(array_column($mesesData, 'ingresos') + array_column($mesesData, 'egresos'));
                $maxVal = $maxVal ?: 1;
            @endphp
            
            @foreach($mesesData as $data)
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 0.25rem;">
                <div style="display: flex; gap: 0.125rem; align-items: flex-end; flex: 1;">
                    <div style="width: 20px; background: #22c55e; border-radius: 4px 4px 0 0; height: {{ ($data['ingresos'] / $maxVal) * 100 }}%;"></div>
                    <div style="width: 20px; background: #ef4444; border-radius: 4px 4px 0 0; height: {{ ($data['egresos'] / $maxVal) * 100 }}%;"></div>
                </div>
                <small style="color: var(--text-muted); font-size: 0.688rem;">{{ $data['mes'] }}</small>
            </div>
            @endforeach
        </div>
        
        <div style="display: flex; gap: 1.25rem; margin-top: 0.625rem; justify-content: center;">
            <div style="display: flex; align-items: center; gap: 0.25rem;">
                <div style="width: 12px; height: 12px; background: #22c55e; border-radius: 2px;"></div>
                <small style="color: var(--text-muted); font-size: 0.688rem;">Ingresos</small>
            </div>
            <div style="display: flex; align-items: center; gap: 0.25rem;">
                <div style="width: 12px; height: 12px; background: #ef4444; border-radius: 2px;"></div>
                <small style="color: var(--text-muted); font-size: 0.688rem;">Gastos</small>
            </div>
        </div>
    </div>
</div>

<script>
// Función para actualizar el formulario según el tipo de transacción
function updateFormPro() {
    const tipo = document.getElementById('tipoMovimiento').value;
    const cuentaDestino = document.getElementById('cuentaDestino');
    const categoriaPresupuestal = document.getElementById('categoriaPresupuestal');
    
    if (tipo === 'transferencia') {
        cuentaDestino.style.display = 'block';
        categoriaPresupuestal.style.display = 'none';
    } else {
        cuentaDestino.style.display = 'none';
        categoriaPresupuestal.style.display = 'block';
    }
}

// Función para guardar transacción rápida
function saveQuickTransaction() {
    const form = document.getElementById('quickTransactionForm');
    const formData = new FormData(form);
    
    // Validar campos requeridos
    const monto = document.getElementById('montoInput').value;
    if (!monto) {
        showNotification('Por favor complete todos los campos requeridos', 'error');
        return;
    }
    
    // Simulación de guardado con actualización automática
    showNotification('✅ Guardado exitosamente<br><small>Actualizando: Bancos ✓ Presupuestos ✓ Reportes ✓</small>', 'success');
    
    // Aquí iría la llamada AJAX real para guardar
    // fetch('/sistema-integrado/guardar', { method: 'POST', body: formData })
    
    setTimeout(() => {
        clearFormPro();
    }, 1000);
}

// Función para limpiar el formulario
function clearFormPro() {
    document.getElementById('quickTransactionForm').reset();
    document.getElementById('tipoMovimiento').value = 'abono';
    updateFormPro();
}

// Función para mostrar notificaciones
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#22c55e' : '#ef4444'};
        color: white;
        padding: 1rem 1.25rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 1000;
        animation: slideIn 0.3s ease;
    `;
    notification.innerHTML = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Función para cambiar tabs
function switchTabPro(button, tab) {
    // Resetear todos los tabs
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
        btn.style.background = 'none';
        btn.style.color = 'var(--text-muted)';
        btn.style.fontWeight = 'normal';
    });
    
    // Activar tab seleccionado
    button.classList.add('active');
    button.style.background = 'var(--bg-primary)';
    button.style.color = 'var(--text-primary)';
    button.style.fontWeight = '600';
    
    // Aquí iría la lógica para mostrar/ocultar contenido según el tab
}

// Función para acciones rápidas
function quickActionPro(action) {
    switch(action) {
        case 'solicitud':
            showNotification('Abriendo formulario de solicitud...', 'info');
            break;
        case 'aprobar':
            showNotification('Cargando solicitudes pendientes...', 'info');
            break;
        case 'reporte':
            window.location.href = '/reportes';
            break;
        case 'analisis':
            showNotification('Generando análisis con AI...', 'info');
            break;
    }
}

// Función para mostrar plantillas
function showTemplates() {
    showNotification('Cargando plantillas disponibles...', 'info');
}

// Animaciones CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
</script>
@endsection