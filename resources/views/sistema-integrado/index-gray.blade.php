@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Sistema Integrado';
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
            <i class="fas fa-cogs mr-2" style="color: var(--accent);"></i>
            Sistema Integrado de Gestión Bancaria
        </h2>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">
            Centro de control unificado para todas las operaciones bancarias
        </p>
    </div>

    <!-- Quick Actions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="gray-card" style="cursor: pointer; transition: all 0.3s;" onclick="window.location.href='{{ url('/movimientos/create') }}'">
            <div class="text-center py-4">
                <i class="fas fa-plus-circle" style="font-size: 3rem; color: #22c55e; margin-bottom: 1rem;"></i>
                <h4 style="color: var(--text-primary); font-weight: 600;">Nuevo Movimiento</h4>
                <p style="color: var(--text-muted); font-size: 0.875rem;">Registrar transacción</p>
            </div>
        </div>
        
        <div class="gray-card" style="cursor: pointer; transition: all 0.3s;" onclick="window.location.href='{{ url('/conciliaciones/create') }}'">
            <div class="text-center py-4">
                <i class="fas fa-balance-scale" style="font-size: 3rem; color: #3b82f6; margin-bottom: 1rem;"></i>
                <h4 style="color: var(--text-primary); font-weight: 600;">Conciliar</h4>
                <p style="color: var(--text-muted); font-size: 0.875rem;">Nueva conciliación</p>
            </div>
        </div>
        
        <div class="gray-card" style="cursor: pointer; transition: all 0.3s;" onclick="window.location.href='{{ url('/auxiliar-gray') }}'">
            <div class="text-center py-4">
                <i class="fas fa-file-alt" style="font-size: 3rem; color: #f59e0b; margin-bottom: 1rem;"></i>
                <h4 style="color: var(--text-primary); font-weight: 600;">Generar Auxiliar</h4>
                <p style="color: var(--text-muted); font-size: 0.875rem;">Crear reporte</p>
            </div>
        </div>
        
        <div class="gray-card" style="cursor: pointer; transition: all 0.3s;" onclick="window.location.href='{{ url('/cuentas/create') }}'">
            <div class="text-center py-4">
                <i class="fas fa-university" style="font-size: 3rem; color: #8b5cf6; margin-bottom: 1rem;"></i>
                <h4 style="color: var(--text-primary); font-weight: 600;">Nueva Cuenta</h4>
                <p style="color: var(--text-muted); font-size: 0.875rem;">Agregar cuenta</p>
            </div>
        </div>
    </div>

    <!-- System Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Real-time Activity -->
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-chart-line mr-2" style="color: var(--accent);"></i>
                Actividad en Tiempo Real
            </h3>
            
            @php
                $movimientosRecientes = \App\Models\Movimiento::with(['cuentaBancaria', 'tipoMovimiento'])
                    ->latest()
                    ->limit(5)
                    ->get();
            @endphp
            
            <div class="space-y-3">
                @foreach($movimientosRecientes as $mov)
                    <div style="padding: 0.75rem; background: var(--bg-hover); border-radius: 6px; border-left: 3px solid {{ optional($mov->tipoMovimiento)->tipo == 'ingreso' ? '#22c55e' : '#ef4444' }};">
                        <div class="flex justify-between items-start">
                            <div>
                                <p style="font-weight: 500; color: var(--text-primary); font-size: 0.925rem;">
                                    {{ $mov->tipoMovimiento->nombre ?? 'N/A' }}
                                </p>
                                <p style="font-size: 0.813rem; color: var(--text-muted); margin-top: 0.25rem;">
                                    {{ $mov->cuentaBancaria->nombre ?? 'Sin cuenta' }} • 
                                    {{ $mov->fecha ? \Carbon\Carbon::parse($mov->fecha)->format('d/m H:i') : 'N/A' }}
                                </p>
                            </div>
                            <div style="text-align: right;">
                                <p style="font-weight: 600; color: {{ optional($mov->tipoMovimiento)->tipo == 'ingreso' ? '#22c55e' : '#ef4444' }};">
                                    {{ optional($mov->tipoMovimiento)->tipo == 'ingreso' ? '+' : '-' }}${{ number_format($mov->monto ?? 0, 2) }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- System Status -->
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-server mr-2" style="color: var(--accent);"></i>
                Estado del Sistema
            </h3>
            
            <div class="space-y-3">
                <div style="padding: 1rem; background: var(--bg-hover); border-radius: 6px;">
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-secondary);">
                            <i class="fas fa-database mr-2"></i>
                            Base de Datos
                        </span>
                        <span style="color: #22c55e; font-weight: 500;">
                            <i class="fas fa-check-circle mr-1"></i>
                            Operativo
                        </span>
                    </div>
                </div>
                
                <div style="padding: 1rem; background: var(--bg-hover); border-radius: 6px;">
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-secondary);">
                            <i class="fas fa-sync mr-2"></i>
                            Sincronización
                        </span>
                        <span style="color: #22c55e; font-weight: 500;">
                            <i class="fas fa-check-circle mr-1"></i>
                            Actualizado
                        </span>
                    </div>
                </div>
                
                <div style="padding: 1rem; background: var(--bg-hover); border-radius: 6px;">
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-secondary);">
                            <i class="fas fa-shield-alt mr-2"></i>
                            Seguridad
                        </span>
                        <span style="color: #22c55e; font-weight: 500;">
                            <i class="fas fa-lock mr-1"></i>
                            Protegido
                        </span>
                    </div>
                </div>
                
                <div style="padding: 1rem; background: var(--bg-hover); border-radius: 6px;">
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-secondary);">
                            <i class="fas fa-hdd mr-2"></i>
                            Respaldos
                        </span>
                        <span style="color: #f59e0b; font-weight: 500;">
                            <i class="fas fa-clock mr-1"></i>
                            Hace 6 horas
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        @php
            $totalCuentas = \App\Models\CuentaBancaria::count();
            $totalBancos = \App\Models\Banco::count();
            $movimientosHoy = \App\Models\Movimiento::whereDate('fecha', today())->count();
            $conciliacionesPendientes = \App\Models\Conciliacion::where('estado', 'pendiente')->count();
            $saldoTotal = \App\Models\CuentaBancaria::sum('saldo_inicial');
        @endphp
        
        <div class="gray-card">
            <p style="color: var(--text-muted); font-size: 0.813rem; margin-bottom: 0.5rem;">CUENTAS</p>
            <p style="color: var(--text-primary); font-size: 1.875rem; font-weight: 700;">{{ $totalCuentas }}</p>
            <p style="color: #22c55e; font-size: 0.75rem;">
                <i class="fas fa-arrow-up mr-1"></i>Activas
            </p>
        </div>
        
        <div class="gray-card">
            <p style="color: var(--text-muted); font-size: 0.813rem; margin-bottom: 0.5rem;">BANCOS</p>
            <p style="color: var(--text-primary); font-size: 1.875rem; font-weight: 700;">{{ $totalBancos }}</p>
            <p style="color: var(--text-secondary); font-size: 0.75rem;">Registrados</p>
        </div>
        
        <div class="gray-card">
            <p style="color: var(--text-muted); font-size: 0.813rem; margin-bottom: 0.5rem;">MOV. HOY</p>
            <p style="color: var(--text-primary); font-size: 1.875rem; font-weight: 700;">{{ $movimientosHoy }}</p>
            <p style="color: #3b82f6; font-size: 0.75rem;">
                <i class="fas fa-sync mr-1"></i>Procesados
            </p>
        </div>
        
        <div class="gray-card">
            <p style="color: var(--text-muted); font-size: 0.813rem; margin-bottom: 0.5rem;">PENDIENTES</p>
            <p style="color: #f59e0b; font-size: 1.875rem; font-weight: 700;">{{ $conciliacionesPendientes }}</p>
            <p style="color: var(--text-secondary); font-size: 0.75rem;">Conciliaciones</p>
        </div>
        
        <div class="gray-card">
            <p style="color: var(--text-muted); font-size: 0.813rem; margin-bottom: 0.5rem;">SALDO TOTAL</p>
            <p style="color: var(--primary); font-size: 1.25rem; font-weight: 700;">${{ number_format($saldoTotal, 0) }}</p>
            <p style="color: var(--text-secondary); font-size: 0.75rem;">En sistema</p>
        </div>
    </div>

    <!-- Alerts and Notifications -->
    <div class="gray-card" style="background: var(--bg-tertiary); border-left: 4px solid #f59e0b;">
        <h4 class="text-lg font-semibold mb-3" style="color: var(--text-primary);">
            <i class="fas fa-bell mr-2" style="color: #f59e0b;"></i>
            Notificaciones del Sistema
        </h4>
        
        <div class="space-y-2">
            @if($conciliacionesPendientes > 0)
                <div style="padding: 0.75rem; background: var(--bg-hover); border-radius: 4px; display: flex; align-items: center; justify-content: between;">
                    <div class="flex-1">
                        <i class="fas fa-exclamation-triangle mr-2" style="color: #f59e0b;"></i>
                        <span style="color: var(--text-secondary);">Tienes {{ $conciliacionesPendientes }} conciliaciones pendientes de completar</span>
                    </div>
                    <a href="{{ url('/conciliaciones-gray') }}" class="text-blue-600 hover:text-blue-800" style="font-size: 0.875rem;">
                        Ver todas →
                    </a>
                </div>
            @endif
            
            <div style="padding: 0.75rem; background: var(--bg-hover); border-radius: 4px; display: flex; align-items: center; justify-content: between;">
                <div class="flex-1">
                    <i class="fas fa-info-circle mr-2" style="color: #3b82f6;"></i>
                    <span style="color: var(--text-secondary);">Último respaldo automático: Hoy 02:00 AM</span>
                </div>
                <button class="text-blue-600 hover:text-blue-800" style="font-size: 0.875rem;">
                    Respaldar ahora →
                </button>
            </div>
            
            <div style="padding: 0.75rem; background: var(--bg-hover); border-radius: 4px; display: flex; align-items: center; justify-content: between;">
                <div class="flex-1">
                    <i class="fas fa-check-circle mr-2" style="color: #22c55e;"></i>
                    <span style="color: var(--text-secondary);">Sistema actualizado a la última versión</span>
                </div>
                <span style="color: var(--text-muted); font-size: 0.875rem;">v2.0.1</span>
            </div>
        </div>
    </div>
@endsection