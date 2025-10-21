@extends('layouts.app-gray')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold" style="color: var(--text-primary);">
                    <i class="fas fa-hand-holding-usd mr-3" style="color: #10b981;"></i>
                    Ingresos por Recibir
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">
                    Rentas y otros ingresos pendientes de cobro - {{ $mesActual }} {{ $anioActual }}
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('rentas.configuracion.index') }}" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                    <i class="fas fa-cog mr-2"></i>
                    Configurar Rentas
                </a>
                <a href="{{ route('auxiliar-mejorado.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    <i class="fas fa-hand-holding-usd mr-2"></i>
                    Registrar Cobro
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="gray-card" style="border-left: 4px solid #10b981;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Total Esperado</p>
                    <p style="color: #10b981; font-size: 1.75rem; font-weight: 700;">${{ number_format($totalEsperado, 2) }}</p>
                </div>
                <i class="fas fa-clock" style="color: #10b981; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid #3b82f6;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Total Cobrado</p>
                    <p style="color: #3b82f6; font-size: 1.75rem; font-weight: 700;">${{ number_format($totalCobrado, 2) }}</p>
                </div>
                <i class="fas fa-check-circle" style="color: #3b82f6; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid #f59e0b;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Pendiente</p>
                    <p style="color: #f59e0b; font-size: 1.75rem; font-weight: 700;">${{ number_format($totalEsperado, 2) }}</p>
                </div>
                <i class="fas fa-hourglass-half" style="color: #f59e0b; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Lista de Rentas Pendientes -->
    <div class="gray-card">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-list mr-2"></i>
            Rentas del Mes Actual
        </h3>

        @if($ingresosEsperados->count() > 0)
        <div class="overflow-x-auto">
            <table class="table-gray w-full">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Inmueble</th>
                        <th>Interior</th>
                        <th>Monto Esperado</th>
                        <th>IVA Desglosado</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ingresosEsperados as $ingreso)
                    <tr style="{{ $ingreso['ya_cobrado'] ? 'opacity: 0.6;' : '' }}">
                        <td>
                            <span style="color: var(--text-primary); font-weight: 600;">{{ $ingreso['renta']->cliente }}</span>
                        </td>
                        <td>{{ $ingreso['renta']->inmueble }}</td>
                        <td>{{ $ingreso['renta']->interior ?? 'N/A' }}</td>
                        <td>
                            <span style="color: #10b981; font-weight: 700; font-size: 1.1rem;">
                                ${{ number_format($ingreso['monto_esperado'], 2) }}
                            </span>
                            @if(!$ingreso['renta']->sin_iva)
                            <br>
                            <span style="color: var(--text-muted); font-size: 0.875rem;">
                                (Neto: ${{ number_format($ingreso['renta']->importe_neto, 2) }} + IVA: ${{ number_format($ingreso['renta']->iva, 2) }})
                            </span>
                            @endif
                        </td>
                        <td>
                            @if($ingreso['renta']->sin_iva)
                            <span class="px-2 py-1 rounded text-sm" style="background: var(--bg-tertiary); color: var(--text-muted);">
                                Sin IVA
                            </span>
                            @else
                            <span class="px-2 py-1 rounded text-sm" style="background: rgba(59, 130, 246, 0.2); color: #3b82f6;">
                                Con IVA
                            </span>
                            @endif
                        </td>
                        <td>
                            @if($ingreso['ya_cobrado'])
                            <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background: rgba(16, 185, 129, 0.2); color: #10b981;">
                                <i class="fas fa-check mr-1"></i>
                                Cobrado
                            </span>
                            @else
                            <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b;">
                                <i class="fas fa-clock mr-1"></i>
                                Pendiente
                            </span>
                            @endif
                        </td>
                        <td>
                            @if(!$ingreso['ya_cobrado'])
                            <a href="{{ route('auxiliar-mejorado.create', [
                                'configuracion_renta_id' => $ingreso['renta']->id,
                                'es_renta' => 1
                            ]) }}" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition text-sm">
                                <i class="fas fa-hand-holding-usd mr-1"></i>
                                Registrar Cobro
                            </a>
                            @else
                            <button disabled class="px-3 py-1 bg-gray-500 text-white rounded opacity-50 cursor-not-allowed text-sm">
                                Ya Cobrado
                            </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Resumen Total -->
        <div class="mt-6 p-4 rounded-lg" style="background: var(--bg-tertiary); border: 2px solid var(--accent);">
            <div class="flex justify-between items-center">
                <div>
                    <p style="color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">Resumen del Mes</p>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">
                        {{ $ingresosEsperados->where('ya_cobrado', true)->count() }} de {{ $ingresosEsperados->count() }} rentas cobradas
                    </p>
                </div>
                <div class="text-right">
                    <p style="color: var(--text-secondary); font-size: 0.875rem;">Pendiente de Cobro</p>
                    <p style="color: #f59e0b; font-size: 1.5rem; font-weight: 700;">
                        ${{ number_format($totalEsperado, 2) }}
                    </p>
                </div>
            </div>

            @php
                $porcentajeCobrado = $ingresosEsperados->count() > 0
                    ? ($ingresosEsperados->where('ya_cobrado', true)->count() / $ingresosEsperados->count()) * 100
                    : 0;
            @endphp
            <div class="mt-4 w-full bg-gray-700 rounded-full h-3">
                <div class="bg-green-500 h-3 rounded-full transition-all duration-500" style="width: {{ $porcentajeCobrado }}%"></div>
            </div>
            <p class="text-center mt-2" style="color: var(--text-muted); font-size: 0.875rem;">
                {{ number_format($porcentajeCobrado, 1) }}% completado
            </p>
        </div>

        @else
        <div class="text-center py-12">
            <i class="fas fa-inbox fa-4x mb-4" style="color: var(--text-muted); opacity: 0.3;"></i>
            <p style="color: var(--text-muted); font-size: 1.125rem;">
                No hay rentas configuradas para cobro
            </p>
            <a href="{{ route('rentas.configuracion.index') }}" class="inline-block mt-4 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                <i class="fas fa-cog mr-2"></i>
                Configurar Primera Renta
            </a>
        </div>
        @endif
    </div>

    <!-- Información Adicional -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
        <!-- Acceso Rápido -->
        <div class="gray-card">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-bolt mr-2" style="color: #f59e0b;"></i>
                Acceso Rápido
            </h3>
            <div class="space-y-2">
                <a href="{{ route('rentas.configuracion.index') }}" class="block p-3 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary);">
                    <i class="fas fa-cog mr-2" style="color: #6b7280;"></i>
                    <span style="color: var(--text-primary);">Configuración de Rentas</span>
                </a>
                <a href="{{ route('auxiliar-mejorado.index', ['es_renta' => 1]) }}" class="block p-3 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary);">
                    <i class="fas fa-history mr-2" style="color: #6b7280;"></i>
                    <span style="color: var(--text-primary);">Historial de Cobros</span>
                </a>
                <a href="{{ route('depositos-gastos.resumen') }}" class="block p-3 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary);">
                    <i class="fas fa-chart-line mr-2" style="color: #6b7280;"></i>
                    <span style="color: var(--text-primary);">Ver Resumen General</span>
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
                    Esta vista muestra las rentas configuradas para cobro del mes actual.
                </p>
                <p>
                    <i class="fas fa-check-circle mr-2" style="color: #10b981;"></i>
                    Haz clic en "Registrar Cobro" para registrar el ingreso automáticamente.
                </p>
                <p>
                    <i class="fas fa-check-circle mr-2" style="color: #10b981;"></i>
                    Los datos se cargan desde la configuración de rentas activas.
                </p>
                <p>
                    <i class="fas fa-check-circle mr-2" style="color: #10b981;"></i>
                    El sistema detecta automáticamente si una renta ya fue cobrada este mes.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
