@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Dashboard Ejecutivo';
        
        // Calcular datos financieros
        $saldoInicial = \App\Models\CuentaBancaria::sum('saldo_inicial') ?? 0;
        
        $totalIngresos = \App\Models\Movimiento::whereHas('tipoMovimiento', function($q) {
            $q->where('tipo', 'ingreso');
        })->sum('monto') ?? 0;
        
        $totalEgresos = \App\Models\Movimiento::whereHas('tipoMovimiento', function($q) {
            $q->where('tipo', 'egreso');
        })->sum('monto') ?? 0;
        
        $saldoActual = $saldoInicial + $totalIngresos - $totalEgresos;
        $saldoFinal = $saldoActual; // Mismo que actual
        
        $cantidadIngresos = \App\Models\Movimiento::whereHas('tipoMovimiento', function($q) {
            $q->where('tipo', 'ingreso');
        })->count();
        
        $cantidadEgresos = \App\Models\Movimiento::whereHas('tipoMovimiento', function($q) {
            $q->where('tipo', 'egreso');
        })->count();
        
        // Transferencias por cuenta
        $transferencias = \App\Models\Movimiento::whereHas('tipoMovimiento', function($q) {
            $q->where('nombre', 'LIKE', '%transferencia%')
              ->orWhere('nombre', 'LIKE', '%transf%');
        })->with('cuentaBancaria')
        ->selectRaw('cuenta_bancaria_id, SUM(monto) as total, COUNT(*) as cantidad')
        ->groupBy('cuenta_bancaria_id')
        ->get();
        
        // Categorías especiales usando los campos nuevos
        $movimientosWWW = \App\Models\Movimiento::where('es_www', true)->get();
        $sumaWWW = $movimientosWWW->sum('monto') ?? 0;
        $cantidadWWW = $movimientosWWW->count();
        
        $movimientosIVA = \App\Models\Movimiento::where('tiene_iva', true)->get();
        $sumaIVA = $movimientosIVA->sum('monto') ?? 0;
        $cantidadIVA = $movimientosIVA->count();
        
        $movimientosPrestamos = \App\Models\Movimiento::where('es_prestamo_socio', true)->get();
        $sumaPrestamos = $movimientosPrestamos->sum('monto') ?? 0;
        $cantidadPrestamos = $movimientosPrestamos->count();
    @endphp

    <!-- Resumen Financiero Principal -->
    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-chart-line mr-2" style="color: var(--accent);"></i>
            Resumen Financiero Completo
        </h2>
        
        <!-- Saldos Principales -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
            <div class="gray-card" style="border-left: 4px solid #3b82f6; padding: 0.75rem; min-height: 70px;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; margin-bottom: 0.25rem;">SALDO ACTUAL</p>
                    <p style="color: #3b82f6; font-size: 1.125rem; font-weight: 600;">
                        ${{ number_format($saldoActual, 0) }}
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid var(--primary); padding: 0.75rem; min-height: 70px;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; margin-bottom: 0.25rem;">SALDO INICIAL</p>
                    <p style="color: var(--text-primary); font-size: 1.125rem; font-weight: 600;">
                        ${{ number_format($saldoInicial, 2, '.', ',') }}
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid #22c55e; padding: 0.75rem; min-height: 70px;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; margin-bottom: 0.25rem;">INGRESOS</p>
                    <p style="color: #22c55e; font-size: 1.125rem; font-weight: 600;">
                        ${{ number_format($totalIngresos, 0) }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.625rem;">
                        {{ $cantidadIngresos }} transacciones
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid #ef4444; padding: 0.75rem; min-height: 70px;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; margin-bottom: 0.25rem;">EGRESOS</p>
                    <p style="color: #ef4444; font-size: 1.125rem; font-weight: 600;">
                        ${{ number_format($totalEgresos, 0) }}
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.625rem;">
                        {{ $cantidadEgresos }} transacciones
                    </p>
                </div>
            </div>
            
            <div class="gray-card" style="border-left: 4px solid var(--accent); padding: 0.75rem; min-height: 70px;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; margin-bottom: 0.25rem;">SALDO FINAL</p>
                    <p style="color: var(--text-primary); font-size: 1.125rem; font-weight: 600;">
                        ${{ number_format($saldoFinal, 0) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reportes Especiales y Alertas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Reportes de Checkboxes -->
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-check-square mr-2" style="color: var(--accent);"></i>
                Reportes Especiales
            </h3>
            
            <!-- WWW Report -->
            <div class="mb-4">
                <button onclick="toggleReport('www')" class="w-full text-left p-3 rounded-lg border-2 border-purple-200 hover:border-purple-400 transition-colors" style="background: rgba(139, 92, 246, 0.1);">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-globe mr-3" style="color: #8b5cf6;"></i>
                            <div>
                                <p style="color: var(--text-primary); font-weight: 600;">Transacciones WWW</p>
                                <p style="color: var(--text-muted); font-size: 0.875rem;">{{ $cantidadWWW }} movimientos</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p style="color: #8b5cf6; font-weight: 700; font-size: 1.125rem;">
                                ${{ number_format($sumaWWW, 0) }}
                            </p>
                            <i class="fas fa-chevron-down" id="www-icon" style="color: #8b5cf6;"></i>
                        </div>
                    </div>
                </button>
                <div id="www-detail" class="hidden mt-3 space-y-2">
                    @foreach($movimientosWWW->take(10) as $mov)
                        <div class="p-2 rounded" style="background: rgba(139, 92, 246, 0.05); border-left: 3px solid #8b5cf6;">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">{{ $mov->concepto }}</p>
                                    <p style="color: var(--text-muted); font-size: 0.75rem;">{{ $mov->fecha_movimiento ? \Carbon\Carbon::parse($mov->fecha_movimiento)->format('d/m/Y') : 'N/A' }}</p>
                                </div>
                                <p style="color: #8b5cf6; font-weight: 600; font-size: 0.875rem;">
                                    ${{ number_format($mov->monto, 2) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Prestamo Socios Report -->
            <div class="mb-4">
                <button onclick="toggleReport('prestamos')" class="w-full text-left p-3 rounded-lg border-2 border-orange-200 hover:border-orange-400 transition-colors" style="background: rgba(249, 115, 22, 0.1);">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-handshake mr-3" style="color: #f97316;"></i>
                            <div>
                                <p style="color: var(--text-primary); font-weight: 600;">Préstamos a Socios</p>
                                <p style="color: var(--text-muted); font-size: 0.875rem;">{{ $cantidadPrestamos }} préstamos</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p style="color: #f97316; font-weight: 700; font-size: 1.125rem;">
                                ${{ number_format($sumaPrestamos, 0) }}
                            </p>
                            <i class="fas fa-chevron-down" id="prestamos-icon" style="color: #f97316;"></i>
                        </div>
                    </div>
                </button>
                <div id="prestamos-detail" class="hidden mt-3 space-y-2">
                    @foreach($movimientosPrestamos->take(10) as $mov)
                        <div class="p-2 rounded" style="background: rgba(249, 115, 22, 0.05); border-left: 3px solid #f97316;">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">{{ $mov->concepto }}</p>
                                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                                        {{ $mov->fecha_movimiento ? \Carbon\Carbon::parse($mov->fecha_movimiento)->format('d/m/Y') : 'N/A' }}
                                        @if($mov->cliente) - {{ $mov->cliente }}@endif
                                    </p>
                                </div>
                                <p style="color: #f97316; font-weight: 600; font-size: 0.875rem;">
                                    ${{ number_format($mov->monto, 2) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- IVA Report -->
            <div>
                <button onclick="toggleReport('iva')" class="w-full text-left p-3 rounded-lg border-2 border-yellow-200 hover:border-yellow-400 transition-colors" style="background: rgba(245, 158, 11, 0.1);">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-receipt mr-3" style="color: #f59e0b;"></i>
                            <div>
                                <p style="color: var(--text-primary); font-weight: 600;">IVA Desglosado</p>
                                <p style="color: var(--text-muted); font-size: 0.875rem;">{{ $cantidadIVA }} con IVA</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p style="color: #f59e0b; font-weight: 700; font-size: 1.125rem;">
                                ${{ number_format($sumaIVA, 0) }}
                            </p>
                            <i class="fas fa-chevron-down" id="iva-icon" style="color: #f59e0b;"></i>
                        </div>
                    </div>
                </button>
                <div id="iva-detail" class="hidden mt-3 space-y-2">
                    @foreach($movimientosIVA->take(10) as $mov)
                        <div class="p-2 rounded" style="background: rgba(245, 158, 11, 0.05); border-left: 3px solid #f59e0b;">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p style="color: var(--text-primary); font-size: 0.875rem; font-weight: 500;">{{ $mov->concepto }}</p>
                                    <p style="color: var(--text-muted); font-size: 0.75rem;">
                                        {{ $mov->fecha_movimiento ? \Carbon\Carbon::parse($mov->fecha_movimiento)->format('d/m/Y') : 'N/A' }}
                                        @if($mov->cliente) - {{ $mov->cliente }}@endif
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p style="color: #f59e0b; font-weight: 600; font-size: 0.875rem;">
                                        Total: ${{ number_format($mov->monto, 2) }}
                                    </p>
                                    @if($mov->monto_neto && $mov->monto_iva)
                                        <p style="color: var(--text-muted); font-size: 0.75rem;">
                                            Neto: ${{ number_format($mov->monto_neto, 2) }} | IVA: ${{ number_format($mov->monto_iva, 2) }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Alertas de Adeudos (Compactas) -->
        @if(\App\Models\Adeudo::whereIn('estado', ['vencido', 'pendiente'])->exists())
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-3" style="color: #ef4444;">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Alertas de Adeudos
            </h3>
            
            @php
                $adeudosVencidos = \App\Models\Adeudo::where('estado', 'vencido')->orderBy('fecha_vencimiento', 'asc')->get();
                $hoy = \Carbon\Carbon::now();
                $adeudosProximos = \App\Models\Adeudo::where('estado', 'pendiente')
                    ->where('fecha_vencimiento', '>=', $hoy)
                    ->where('fecha_vencimiento', '<=', $hoy->copy()->addDays(7))
                    ->orderBy('fecha_vencimiento', 'asc')
                    ->get();
                $totalAdeudos = \App\Models\Adeudo::whereIn('estado', ['pendiente', 'vencido', 'parcial'])->sum('monto');
            @endphp
            
            <!-- Resumen compacto -->
            <div class="grid grid-cols-3 gap-2 mb-3">
                <div class="p-2 rounded" style="background: rgba(239, 68, 68, 0.1); border-left: 3px solid #ef4444;">
                    <p style="color: #ef4444; font-size: 0.688rem; font-weight: 600;">VENCIDOS</p>
                    <p style="color: #ef4444; font-size: 1rem; font-weight: 700;">{{ $adeudosVencidos->count() }}</p>
                </div>
                <div class="p-2 rounded" style="background: rgba(245, 158, 11, 0.1); border-left: 3px solid #f59e0b;">
                    <p style="color: #f59e0b; font-size: 0.688rem; font-weight: 600;">PRÓXIMOS</p>
                    <p style="color: #f59e0b; font-size: 1rem; font-weight: 700;">{{ $adeudosProximos->count() }}</p>
                </div>
                <div class="p-2 rounded" style="background: rgba(239, 68, 68, 0.1); border-left: 3px solid #dc2626;">
                    <p style="color: #dc2626; font-size: 0.688rem; font-weight: 600;">TOTAL</p>
                    <p style="color: #dc2626; font-size: 0.875rem; font-weight: 700;">${{ number_format($totalAdeudos, 0) }}</p>
                </div>
            </div>

            <!-- Lista de adeudos visible -->
            <div class="space-y-1 max-h-64 overflow-y-auto" style="border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 6px; padding: 0.5rem; background: rgba(239, 68, 68, 0.02);">
                @if($adeudosVencidos->count() > 0)
                    <p style="color: #ef4444; font-size: 0.688rem; font-weight: 600; margin-bottom: 0.25rem;">ADEUDOS VENCIDOS:</p>
                    @foreach($adeudosVencidos->take(3) as $adeudo)
                        <div class="p-1.5 rounded text-sm" style="background: rgba(239, 68, 68, 0.08); border-left: 2px solid #ef4444; margin-bottom: 0.25rem;">
                            <div class="flex justify-between items-start">
                                <div style="flex: 1;">
                                    <p style="color: var(--text-primary); font-weight: 500; font-size: 0.75rem; line-height: 1.2;">{{ Str::limit($adeudo->descripcion, 30) }}</p>
                                    <p style="color: var(--text-muted); font-size: 0.625rem;">
                                        {{ $adeudo->fecha_vencimiento ? $adeudo->fecha_vencimiento->format('d/m') : 'N/A' }}
                                        @if($adeudo->proveedor) • {{ Str::limit($adeudo->proveedor, 15) }}@endif
                                    </p>
                                </div>
                                <p style="color: #ef4444; font-weight: 600; font-size: 0.75rem; white-space: nowrap; margin-left: 0.5rem;">
                                    ${{ number_format($adeudo->monto, 0) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                @endif
                
                @if($adeudosProximos->count() > 0)
                    <p style="color: #f59e0b; font-size: 0.688rem; font-weight: 600; margin-top: 0.5rem; margin-bottom: 0.25rem;">PRÓXIMOS VENCIMIENTOS:</p>
                    @foreach($adeudosProximos->take(2) as $adeudo)
                        <div class="p-1.5 rounded text-sm" style="background: rgba(245, 158, 11, 0.08); border-left: 2px solid #f59e0b; margin-bottom: 0.25rem;">
                            <div class="flex justify-between items-start">
                                <div style="flex: 1;">
                                    <p style="color: var(--text-primary); font-weight: 500; font-size: 0.75rem; line-height: 1.2;">{{ Str::limit($adeudo->descripcion, 30) }}</p>
                                    <p style="color: var(--text-muted); font-size: 0.625rem;">
                                        {{ $adeudo->fecha_vencimiento ? $adeudo->fecha_vencimiento->format('d/m') : 'N/A' }}
                                        @if($adeudo->proveedor) • {{ Str::limit($adeudo->proveedor, 15) }}@endif
                                    </p>
                                </div>
                                <p style="color: #f59e0b; font-weight: 600; font-size: 0.75rem; white-space: nowrap; margin-left: 0.5rem;">
                                    ${{ number_format($adeudo->monto, 0) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                @endif
                
                @if($adeudosVencidos->count() == 0 && $adeudosProximos->count() == 0)
                    <p style="color: #22c55e; font-size: 0.75rem; text-align: center; padding: 1rem;">
                        <i class="fas fa-check-circle mr-1"></i>
                        No hay adeudos pendientes
                    </p>
                @endif
            </div>

            <!-- Botón para ver todos (opcional) -->
            @if($adeudosVencidos->count() > 3 || $adeudosProximos->count() > 2)
            <button onclick="toggleReport('adeudos')" class="w-full text-left p-1.5 rounded border mt-2" style="background: rgba(239, 68, 68, 0.05); border-color: rgba(239, 68, 68, 0.2);">
                <div class="flex justify-between items-center">
                    <span style="color: #ef4444; font-weight: 600; font-size: 0.75rem;">Ver todos los adeudos ({{ $adeudosVencidos->count() + $adeudosProximos->count() }})</span>
                    <i class="fas fa-chevron-down" id="adeudos-icon" style="color: #ef4444; font-size: 0.75rem;"></i>
                </div>
            </button>
            @endif
            
            <div id="adeudos-detail" class="hidden mt-2 space-y-1 max-h-64 overflow-y-auto" style="border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 6px; padding: 0.5rem; background: rgba(239, 68, 68, 0.02);">
                @foreach(\App\Models\Adeudo::whereIn('estado', ['vencido', 'pendiente', 'parcial'])->orderBy('fecha_vencimiento', 'asc')->get() as $adeudo)
                    <div class="p-2 rounded text-sm" style="background: rgba(239, 68, 68, 0.05); border-left: 2px solid {{ $adeudo->estado == 'vencido' ? '#ef4444' : '#f59e0b' }};">
                        <div class="flex justify-between items-start">
                            <div>
                                <p style="color: var(--text-primary); font-weight: 500; font-size: 0.813rem;">{{ $adeudo->descripcion }}</p>
                                <p style="color: var(--text-muted); font-size: 0.75rem;">
                                    {{ $adeudo->tipo }} @if($adeudo->proveedor)- {{ $adeudo->proveedor }}@endif
                                </p>
                            </div>
                            <div class="text-right">
                                <p style="color: {{ $adeudo->estado == 'vencido' ? '#ef4444' : '#f59e0b' }}; font-weight: 600; font-size: 0.813rem;">
                                    ${{ number_format($adeudo->monto, 0) }}
                                </p>
                                <p style="color: var(--text-muted); font-size: 0.688rem;">
                                    {{ $adeudo->fecha_vencimiento ? $adeudo->fecha_vencimiento->format('d/m') : 'N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>


    <!-- Desglose de Transferencias por Cuenta -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-exchange-alt mr-2" style="color: var(--accent);"></i>
                Desglose de Transferencias por Cuenta
            </h3>
            
            @if($transferencias->count() > 0)
                <div class="space-y-3">
                    @foreach($transferencias as $trans)
                        <div style="padding: 0.875rem; background: var(--bg-hover); border-radius: 8px; border-left: 4px solid var(--accent);">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p style="font-weight: 600; color: var(--text-primary);">
                                        {{ $trans->cuentaBancaria->nombre ?? 'Cuenta Sin Nombre' }}
                                    </p>
                                    <p style="font-size: 0.813rem; color: var(--text-muted);">
                                        {{ $trans->cantidad }} transferencias realizadas
                                    </p>
                                </div>
                                <div style="text-align: right;">
                                    <p style="font-size: 1.125rem; font-weight: 600; color: var(--primary);">
                                        ${{ number_format($trans->total, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-primary);">
                    <div class="flex justify-between items-center">
                        <span style="font-weight: 600; color: var(--text-primary);">Total Transferencias:</span>
                        <span style="font-size: 1.25rem; font-weight: 700; color: var(--accent);">
                            ${{ number_format($transferencias->sum('total'), 2) }}
                        </span>
                    </div>
                </div>
            @else
                <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">
                    No hay transferencias registradas
                </p>
            @endif
        </div>

        <!-- Categorías Especiales -->
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-tags mr-2" style="color: var(--accent);"></i>
                Categorías Especiales
            </h3>
            
            <div class="space-y-3">
                <!-- WWW -->
                <div style="padding: 0.75rem; background: var(--bg-hover); border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                    <div class="flex items-center">
                        <i class="fas fa-globe" style="color: #3b82f6; font-size: 1.25rem; margin-right: 0.75rem;"></i>
                        <div>
                            <p style="font-weight: 500; color: var(--text-primary); font-size: 0.875rem;">WWW / Web</p>
                            <p style="font-size: 0.75rem; color: var(--text-muted);">Servicios digitales</p>
                        </div>
                    </div>
                    <div>
                        <p style="font-size: 1rem; font-weight: 600; color: #3b82f6;">
                            ${{ number_format($sumaWWW, 0) }}
                        </p>
                    </div>
                </div>

                <!-- IVA -->
                <div style="padding: 0.75rem; background: var(--bg-hover); border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                    <div class="flex items-center">
                        <i class="fas fa-percentage" style="color: #f59e0b; font-size: 1.25rem; margin-right: 0.75rem;"></i>
                        <div>
                            <p style="font-weight: 500; color: var(--text-primary); font-size: 0.875rem;">IVA</p>
                            <p style="font-size: 0.75rem; color: var(--text-muted);">Impuestos</p>
                        </div>
                    </div>
                    <div>
                        <p style="font-size: 1rem; font-weight: 600; color: #f59e0b;">
                            ${{ number_format($sumaIVA, 0) }}
                        </p>
                    </div>
                </div>

                <!-- Préstamo Socios -->
                <div style="padding: 0.75rem; background: var(--bg-hover); border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                    <div class="flex items-center">
                        <i class="fas fa-handshake" style="color: #8b5cf6; font-size: 1.25rem; margin-right: 0.75rem;"></i>
                        <div>
                            <p style="font-weight: 500; color: var(--text-primary); font-size: 0.875rem;">Préstamo Socios</p>
                            <p style="font-size: 0.75rem; color: var(--text-muted);">Préstamos</p>
                        </div>
                    </div>
                    <div>
                        <p style="font-size: 1rem; font-weight: 600; color: #8b5cf6;">
                            ${{ number_format($sumaPrestamos, 0) }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Total Categorías Especiales -->
            <div style="margin-top: 1rem; padding: 1rem; background: var(--bg-tertiary); border-radius: 8px;">
                <div class="flex justify-between items-center">
                    <span style="font-weight: 600; color: var(--text-primary);">Total Categorías Especiales:</span>
                    <span style="font-size: 1.25rem; font-weight: 700; color: var(--primary);">
                        ${{ number_format($sumaWWW + $sumaIVA + $sumaPrestamos, 2) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Adicionales -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="gray-card" style="padding: 1rem; min-height: 70px;">
            <div class="flex items-center justify-between">
                <div style="flex: 1;">
                    <p style="color: var(--text-muted); font-size: 0.75rem;">Total Cuentas</p>
                    <p style="color: var(--text-primary); font-size: 1.5rem; font-weight: 600;">
                        {{ \App\Models\CuentaBancaria::count() ?? 0 }}
                    </p>
                </div>
                <i class="fas fa-wallet" style="color: var(--accent); font-size: 1.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="padding: 1rem; min-height: 70px;">
            <div class="flex items-center justify-between">
                <div style="flex: 1;">
                    <p style="color: var(--text-muted); font-size: 0.75rem;">Movimientos Hoy</p>
                    <p style="color: var(--text-primary); font-size: 1.5rem; font-weight: 600;">
                        {{ \App\Models\Movimiento::whereDate('fecha', today())->count() ?? 0 }}
                    </p>
                </div>
                <i class="fas fa-calendar-day" style="color: var(--accent); font-size: 1.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="padding: 1rem; min-height: 70px;">
            <div class="flex items-center justify-between">
                <div style="flex: 1;">
                    <p style="color: var(--text-muted); font-size: 0.75rem;">Balance Neto</p>
                    <p style="color: {{ ($totalIngresos - $totalEgresos) >= 0 ? '#22c55e' : '#ef4444' }}; font-size: 1.125rem; font-weight: 600; word-break: break-all;">
                        ${{ number_format($totalIngresos - $totalEgresos, 0) }}
                    </p>
                </div>
                <i class="fas fa-balance-scale" style="color: var(--accent); font-size: 1.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="padding: 1rem; min-height: 70px;">
            <div class="flex items-center justify-between">
                <div style="flex: 1;">
                    <p style="color: var(--text-muted); font-size: 0.75rem;">Total Bancos</p>
                    <p style="color: var(--text-primary); font-size: 1.5rem; font-weight: 600;">
                        {{ \App\Models\Banco::count() ?? 0 }}
                    </p>
                </div>
                <i class="fas fa-building" style="color: var(--accent); font-size: 1.5rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="gray-card">
        <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-clock mr-2" style="color: var(--accent);"></i>
            Actividad Reciente
        </h3>
        
        @php
            $recentMovimientos = \App\Models\Movimiento::with(['cuentaBancaria', 'tipoMovimiento'])
                ->latest()
                ->limit(10)
                ->get();
        @endphp

        @if($recentMovimientos->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cuenta</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Monto</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentMovimientos as $movimiento)
                            <tr class="clickable-row" onclick="crudManager.showDetails('movimiento', '{{ $movimiento->id }}')">
                                <td>{{ $movimiento->fecha ? \Carbon\Carbon::parse($movimiento->fecha)->format('d/m/Y') : 'N/A' }}</td>
                                <td>{{ $movimiento->cuentaBancaria->nombre ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge-gray">
                                        {{ $movimiento->tipoMovimiento->nombre ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($movimiento->descripcion ?? 'Sin descripción', 30) }}</td>
                                <td style="font-weight: 600; color: {{ optional($movimiento->tipoMovimiento)->tipo == 'ingreso' ? '#22c55e' : '#ef4444' }};">
                                    {{ optional($movimiento->tipoMovimiento)->tipo == 'ingreso' ? '+' : '-' }}${{ number_format($movimiento->monto ?? 0, 2) }}
                                </td>
                                <td>
                                    <span class="badge-gray">
                                        Completado
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
                <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p>No hay movimientos recientes</p>
            </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="gray-card mt-6">
        <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-bolt mr-2" style="color: var(--accent);"></i>
            Acciones Rápidas
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ url('/cuentas/create') }}" class="btn-gray text-center" style="display: block; text-decoration: none;">
                <i class="fas fa-plus mr-2"></i>
                Nueva Cuenta
            </a>
            <a href="{{ url('/movimientos/create') }}" class="btn-gray-outline text-center" style="display: block; text-decoration: none;">
                <i class="fas fa-plus mr-2"></i>
                Nuevo Movimiento
            </a>
            <a href="{{ url('/conciliaciones/create') }}" class="btn-gray-outline text-center" style="display: block; text-decoration: none;">
                <i class="fas fa-check mr-2"></i>
                Nueva Conciliación
            </a>
            <a href="{{ url('/auxiliar-gray') }}" class="btn-gray-outline text-center" style="display: block; text-decoration: none;">
                <i class="fas fa-file-export mr-2"></i>
                Generar Auxiliar
            </a>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function toggleReport(type) {
    const detail = document.getElementById(type + '-detail');
    const icon = document.getElementById(type + '-icon');
    
    if (detail && icon) {
        if (detail.classList.contains('hidden')) {
            detail.classList.remove('hidden');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            detail.classList.add('hidden');
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }
}

// Close all dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const isDropdownButton = event.target.closest('button[onclick*="toggleReport"]');
    
    if (!isDropdownButton) {
        // Close all open dropdowns
        ['www', 'prestamos', 'iva', 'adeudos'].forEach(type => {
            const detail = document.getElementById(type + '-detail');
            const icon = document.getElementById(type + '-icon');
            
            if (detail && !detail.classList.contains('hidden')) {
                detail.classList.add('hidden');
                if (icon) {
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                }
            }
        });
    }
});
</script>

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.clickable-row {
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.clickable-row:hover {
    background-color: var(--bg-hover);
}

.badge-gray {
    padding: 0.25rem 0.5rem;
    background-color: var(--bg-tertiary);
    color: var(--text-primary);
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 500;
}

.gray-table {
    width: 100%;
    border-collapse: collapse;
}

.gray-table th,
.gray-table td {
    padding: 0.75rem;
    text-align: left;
    border-bottom: 1px solid var(--border-primary);
    color: var(--text-primary);
}

.gray-table th {
    background-color: var(--bg-tertiary);
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.gray-table td {
    font-size: 0.875rem;
}
</style>
@endpush