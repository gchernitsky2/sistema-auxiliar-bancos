@extends('layouts.app-gray')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold" style="color: var(--text-primary);">
                    <i class="fas fa-chart-line mr-3" style="color: #f59e0b;"></i>
                    Resumen General
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">
                    Vista general de ingresos, egresos y estado financiero
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('auxiliar-mejorado.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    <i class="fas fa-plus mr-2"></i>
                    Nuevo Movimiento
                </a>
            </div>
        </div>
    </div>

    <!-- Filtros de Fecha -->
    <div class="gray-card mb-6">
        <form method="GET" action="{{ route('depositos-gastos.resumen') }}" class="flex gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Fecha Inicio</label>
                <input type="date" name="fecha_inicio" value="{{ $fechaInicio }}" class="input-gray">
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Fecha Fin</label>
                <input type="date" name="fecha_fin" value="{{ $fechaFin }}" class="input-gray">
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                <i class="fas fa-filter mr-2"></i>
                Filtrar
            </button>
        </form>
    </div>

    <!-- Estadísticas Principales -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="gray-card" style="border-left: 4px solid #10b981;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Total Ingresos</p>
                    <p style="color: #10b981; font-size: 1.75rem; font-weight: 700;">${{ number_format($totalIngresos, 2) }}</p>
                </div>
                <i class="fas fa-arrow-down" style="color: #10b981; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid #ef4444;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Total Egresos</p>
                    <p style="color: #ef4444; font-size: 1.75rem; font-weight: 700;">${{ number_format($totalEgresos, 2) }}</p>
                </div>
                <i class="fas fa-arrow-up" style="color: #ef4444; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid {{ $saldo >= 0 ? '#10b981' : '#ef4444' }};">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Saldo del Período</p>
                    <p style="color: {{ $saldo >= 0 ? '#10b981' : '#ef4444' }}; font-size: 1.75rem; font-weight: 700;">${{ number_format($saldo, 2) }}</p>
                </div>
                <i class="fas fa-balance-scale" style="color: {{ $saldo >= 0 ? '#10b981' : '#ef4444' }}; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid #3b82f6;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Saldo Total en Bancos</p>
                    <p style="color: #3b82f6; font-size: 1.75rem; font-weight: 700;">${{ number_format($saldoTotal, 2) }}</p>
                </div>
                <i class="fas fa-university" style="color: #3b82f6; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Saldos por Cuenta -->
    <div class="gray-card mb-6">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-wallet mr-2"></i>
            Saldos por Cuenta Bancaria
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($cuentas as $cuenta)
            <div class="p-4 rounded-lg" style="background: var(--bg-tertiary); border: 1px solid var(--border-color);">
                <div class="flex justify-between items-center">
                    <div>
                        <p style="color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">{{ $cuenta->banco->nombre ?? 'Banco' }}</p>
                        <p style="color: var(--text-primary); font-size: 1rem; font-weight: 600;">{{ $cuenta->numero_cuenta }}</p>
                    </div>
                    <div class="text-right">
                        <p style="color: {{ $cuenta->saldo_actual >= 0 ? '#10b981' : '#ef4444' }}; font-size: 1.25rem; font-weight: 700;">
                            ${{ number_format($cuenta->saldo_actual, 2) }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Ingresos por Clase -->
        <div class="gray-card">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-chart-pie mr-2" style="color: #10b981;"></i>
                Ingresos por Clase
            </h3>
            @if($ingresosPorClase->count() > 0)
            <div class="space-y-3">
                @foreach($ingresosPorClase as $item)
                <div class="p-3 rounded-lg" style="background: var(--bg-tertiary);">
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-primary); font-weight: 500;">{{ $item->clase ?? 'Sin clasificar' }}</span>
                        <span style="color: #10b981; font-weight: 700;">${{ number_format($item->total, 2) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p style="color: var(--text-muted);">No hay ingresos en este período</p>
            @endif
        </div>

        <!-- Egresos por Clase -->
        <div class="gray-card">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-chart-pie mr-2" style="color: #ef4444;"></i>
                Egresos por Clase
            </h3>
            @if($egresosPorClase->count() > 0)
            <div class="space-y-3">
                @foreach($egresosPorClase as $item)
                <div class="p-3 rounded-lg" style="background: var(--bg-tertiary);">
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-primary); font-weight: 500;">{{ $item->clase ?? 'Sin clasificar' }}</span>
                        <span style="color: #ef4444; font-weight: 700;">${{ number_format($item->total, 2) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p style="color: var(--text-muted);">No hay egresos en este período</p>
            @endif
        </div>
    </div>

    <!-- Top 10 Categorías de Egresos -->
    <div class="gray-card mb-6">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-list mr-2" style="color: #f59e0b;"></i>
            Top 10 Categorías de Egresos
        </h3>
        @if($egresosPorCategoria->count() > 0)
        <div class="space-y-3">
            @foreach($egresosPorCategoria as $item)
            <div class="p-3 rounded-lg" style="background: var(--bg-tertiary);">
                <div class="flex justify-between items-center">
                    <span style="color: var(--text-primary); font-weight: 500;">{{ $item->categoria ?? 'Sin categoría' }}</span>
                    <span style="color: #ef4444; font-weight: 700;">${{ number_format($item->total, 2) }}</span>
                </div>
                <div class="mt-2 w-full bg-gray-700 rounded-full h-2">
                    @php
                        $porcentaje = $totalEgresos > 0 ? ($item->total / $totalEgresos) * 100 : 0;
                    @endphp
                    <div class="bg-red-500 h-2 rounded-full" style="width: {{ $porcentaje }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p style="color: var(--text-muted);">No hay egresos por categoría en este período</p>
        @endif
    </div>

    <!-- Movimientos Recientes -->
    <div class="gray-card">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-history mr-2"></i>
            Movimientos Recientes
        </h3>
        @if($movimientosRecientes->count() > 0)
        <div class="overflow-x-auto">
            <table class="table-gray w-full">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Cuenta</th>
                        <th>Concepto</th>
                        <th>Clase</th>
                        <th>Ingreso</th>
                        <th>Egreso</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movimientosRecientes as $mov)
                    <tr>
                        <td>{{ $mov->fecha->format('d/m/Y') }}</td>
                        <td>{{ $mov->cuentaBancaria->numero_cuenta ?? 'N/A' }}</td>
                        <td>{{ $mov->concepto }}</td>
                        <td>{{ $mov->clase ?? 'N/A' }}</td>
                        <td style="color: #10b981; font-weight: 600;">${{ number_format($mov->ingreso, 2) }}</td>
                        <td style="color: #ef4444; font-weight: 600;">${{ number_format($mov->egreso, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-center">
            <a href="{{ route('auxiliar-mejorado.index') }}" class="text-blue-500 hover:text-blue-600">
                Ver todos los movimientos →
            </a>
        </div>
        @else
        <p style="color: var(--text-muted);">No hay movimientos en este período</p>
        @endif
    </div>
</div>
@endsection
