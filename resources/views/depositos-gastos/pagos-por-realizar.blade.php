@extends('layouts.app-gray')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold" style="color: var(--text-primary);">
                    <i class="fas fa-file-invoice-dollar mr-3" style="color: #ef4444;"></i>
                    Pagos por Realizar
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">
                    Control de pagos pendientes y egresos programados
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('auxiliar-mejorado.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    <i class="fas fa-plus mr-2"></i>
                    Registrar Pago
                </a>
            </div>
        </div>
    </div>

    <!-- Estadística de Saldo Disponible -->
    <div class="gray-card mb-6" style="border-left: 4px solid #3b82f6;">
        <div class="flex items-center justify-between">
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Saldo Total Disponible</p>
                <p style="color: #3b82f6; font-size: 2rem; font-weight: 700;">${{ number_format($saldoDisponible, 2) }}</p>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-top: 0.5rem;">
                    Distribuido en {{ $cuentas->count() }} cuenta(s) bancaria(s)
                </p>
            </div>
            <i class="fas fa-wallet" style="color: #3b82f6; font-size: 3rem; opacity: 0.3;"></i>
        </div>
    </div>

    <!-- Saldos por Cuenta -->
    <div class="gray-card mb-6">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-university mr-2"></i>
            Saldos por Cuenta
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

    <!-- Egresos del Mes Actual -->
    <div class="gray-card mb-6">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-calendar-check mr-2" style="color: #10b981;"></i>
            Egresos Realizados Este Mes
        </h3>

        @if($egresosDelMes->count() > 0)
        <div class="overflow-x-auto">
            <table class="table-gray w-full">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th>Beneficiario</th>
                        <th>Categoría</th>
                        <th>Monto Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalEgresosDelMes = 0;
                    @endphp
                    @foreach($egresosDelMes as $egreso)
                    @php
                        $totalEgresosDelMes += $egreso->total;
                    @endphp
                    <tr>
                        <td>
                            <span style="color: var(--text-primary); font-weight: 600;">{{ $egreso->concepto }}</span>
                        </td>
                        <td>{{ $egreso->beneficiario ?? 'N/A' }}</td>
                        <td>
                            <span class="px-2 py-1 rounded text-sm" style="background: var(--bg-tertiary); color: var(--text-secondary);">
                                {{ $egreso->categoria ?? 'Sin categoría' }}
                            </span>
                        </td>
                        <td>
                            <span style="color: #ef4444; font-weight: 700; font-size: 1.1rem;">
                                ${{ number_format($egreso->total, 2) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="border-top: 2px solid var(--border-color);">
                        <td colspan="3" class="text-right font-bold" style="color: var(--text-primary);">
                            Total Egresos del Mes:
                        </td>
                        <td>
                            <span style="color: #ef4444; font-weight: 700; font-size: 1.25rem;">
                                ${{ number_format($totalEgresosDelMes, 2) }}
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="text-center py-8">
            <i class="fas fa-check-circle fa-3x mb-3" style="color: #10b981; opacity: 0.3;"></i>
            <p style="color: var(--text-muted);">No se han registrado egresos este mes</p>
        </div>
        @endif
    </div>

    <!-- Pagos Recurrentes (si existen) -->
    @if($pagosRecurrentes->count() > 0)
    <div class="gray-card mb-6">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-redo mr-2" style="color: #f59e0b;"></i>
            Pagos Recurrentes Configurados
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($pagosRecurrentes as $pago)
            <div class="p-4 rounded-lg" style="background: var(--bg-tertiary); border: 1px solid var(--border-color);">
                <div class="flex justify-between items-start">
                    <div>
                        <p style="color: var(--text-primary); font-weight: 600;">{{ $pago->valor }}</p>
                        <p style="color: var(--text-muted); font-size: 0.875rem; margin-top: 0.25rem;">
                            Pago Recurrente
                        </p>
                    </div>
                    <span class="px-2 py-1 rounded text-xs" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b;">
                        Recurrente
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Sección de Ayuda y Próximos Pasos -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Acciones Rápidas -->
        <div class="gray-card">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-bolt mr-2" style="color: #f59e0b;"></i>
                Acciones Rápidas
            </h3>
            <div class="space-y-2">
                <a href="{{ route('auxiliar-mejorado.create') }}" class="block p-3 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary);">
                    <i class="fas fa-plus mr-2" style="color: #3b82f6;"></i>
                    <span style="color: var(--text-primary);">Registrar Nuevo Pago</span>
                </a>
                <a href="{{ route('auxiliar-mejorado.index', ['tipo_movimiento' => 'egreso']) }}" class="block p-3 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary);">
                    <i class="fas fa-history mr-2" style="color: #6b7280;"></i>
                    <span style="color: var(--text-primary);">Ver Historial de Pagos</span>
                </a>
                <a href="{{ route('depositos-gastos.resumen') }}" class="block p-3 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary);">
                    <i class="fas fa-chart-line mr-2" style="color: #6b7280;"></i>
                    <span style="color: var(--text-primary);">Ver Resumen General</span>
                </a>
                <a href="{{ route('configuracion.index') }}" class="block p-3 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary);">
                    <i class="fas fa-cog mr-2" style="color: #6b7280;"></i>
                    <span style="color: var(--text-primary);">Ir a Configuración</span>
                </a>
            </div>
        </div>

        <!-- Información -->
        <div class="gray-card">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-info-circle mr-2" style="color: #3b82f6;"></i>
                Información
            </h3>
            <div class="space-y-3" style="color: var(--text-secondary);">
                <p>
                    <i class="fas fa-check-circle mr-2" style="color: #10b981;"></i>
                    Esta vista muestra el saldo disponible y los egresos del mes actual.
                </p>
                <p>
                    <i class="fas fa-check-circle mr-2" style="color: #10b981;"></i>
                    Puedes registrar nuevos pagos desde el botón "Registrar Pago".
                </p>
                <p>
                    <i class="fas fa-check-circle mr-2" style="color: #10b981;"></i>
                    Los pagos recurrentes se configuran desde Configuración > Listas.
                </p>
                <p>
                    <i class="fas fa-lightbulb mr-2" style="color: #f59e0b;"></i>
                    Consulta la sección "Sugerencias IA" para recomendaciones automáticas.
                </p>
            </div>
        </div>
    </div>

    <!-- Nota Informativa -->
    <div class="mt-6 p-4 rounded-lg" style="background: rgba(59, 130, 246, 0.1); border-left: 4px solid #3b82f6;">
        <div class="flex items-start">
            <i class="fas fa-info-circle mr-3 mt-1" style="color: #3b82f6; font-size: 1.25rem;"></i>
            <div>
                <p style="color: var(--text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                    Sistema Simplificado
                </p>
                <p style="color: var(--text-secondary); font-size: 0.875rem;">
                    Esta vista está diseñada para darte un control sencillo de tus pagos. Para una gestión más detallada de adeudos con fechas de vencimiento,
                    puedes usar el módulo completo de "Adeudos Consolidados". Este módulo se enfoca en mostrarte los egresos realizados y tu saldo disponible.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
