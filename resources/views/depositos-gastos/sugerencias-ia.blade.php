@extends('layouts.app-gray')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold" style="color: var(--text-primary);">
                    <i class="fas fa-brain mr-3" style="color: #8b5cf6;"></i>
                    Sugerencias con IA
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">
                    Análisis inteligente y recomendaciones para tu situación financiera
                </p>
            </div>
            <div class="flex gap-3">
                <button onclick="window.location.reload()" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition">
                    <i class="fas fa-sync mr-2"></i>
                    Actualizar Análisis
                </button>
            </div>
        </div>
    </div>

    <!-- Sugerencias Principales -->
    <div class="space-y-4 mb-6">
        @foreach($sugerencias as $sugerencia)
        <div class="gray-card" style="border-left: 4px solid {{
            $sugerencia['tipo'] === 'danger' ? '#ef4444' :
            ($sugerencia['tipo'] === 'warning' ? '#f59e0b' :
            ($sugerencia['tipo'] === 'success' ? '#10b981' : '#3b82f6'))
        }};">
            <div class="flex items-start">
                <div class="flex-shrink-0 mr-4">
                    <i class="{{ $sugerencia['icono'] }} fa-3x" style="color: {{
                        $sugerencia['tipo'] === 'danger' ? '#ef4444' :
                        ($sugerencia['tipo'] === 'warning' ? '#f59e0b' :
                        ($sugerencia['tipo'] === 'success' ? '#10b981' : '#3b82f6'))
                    }}; opacity: 0.7;"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold mb-2" style="color: var(--text-primary);">
                        {{ $sugerencia['titulo'] }}
                    </h3>
                    <p style="color: var(--text-secondary); margin-bottom: 1rem;">
                        {{ $sugerencia['descripcion'] }}
                    </p>
                    <div class="inline-block px-4 py-2 rounded-lg" style="background: var(--bg-tertiary);">
                        <i class="fas fa-lightbulb mr-2" style="color: #f59e0b;"></i>
                        <span style="color: var(--text-primary); font-weight: 500;">{{ $sugerencia['accion'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Análisis Comparativo -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Comparación de Ingresos -->
        <div class="gray-card">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-chart-line mr-2" style="color: #10b981;"></i>
                Análisis de Ingresos
            </h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span style="color: var(--text-secondary);">Mes Actual:</span>
                    <span style="color: #10b981; font-weight: 700; font-size: 1.25rem;">${{ number_format($ingresosEsteMes, 2) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span style="color: var(--text-secondary);">Mes Anterior:</span>
                    <span style="color: var(--text-muted); font-weight: 700; font-size: 1.25rem;">${{ number_format($ingresosMesAnterior, 2) }}</span>
                </div>
                <div class="h-px" style="background: var(--border-color);"></div>
                <div class="flex justify-between items-center">
                    <span style="color: var(--text-primary); font-weight: 600;">Variación:</span>
                    <div class="text-right">
                        <span style="color: {{ $porcentajeVariacionIngresos >= 0 ? '#10b981' : '#ef4444' }}; font-weight: 700; font-size: 1.25rem;">
                            {{ $porcentajeVariacionIngresos >= 0 ? '+' : '' }}{{ number_format($porcentajeVariacionIngresos, 1) }}%
                        </span>
                        <div style="color: {{ $porcentajeVariacionIngresos >= 0 ? '#10b981' : '#ef4444' }}; font-size: 0.875rem;">
                            ({{ $variacionIngresos >= 0 ? '+' : '' }}${{ number_format($variacionIngresos, 2) }})
                        </div>
                    </div>
                </div>
                <div class="mt-4 w-full bg-gray-700 rounded-full h-3">
                    @php
                        $porcentajeBarraIngresos = $ingresosMesAnterior > 0
                            ? min(($ingresosEsteMes / $ingresosMesAnterior) * 100, 150)
                            : 100;
                    @endphp
                    <div class="h-3 rounded-full transition-all duration-500"
                         style="width: {{ $porcentajeBarraIngresos }}%; background: {{ $porcentajeVariacionIngresos >= 0 ? '#10b981' : '#ef4444' }};">
                    </div>
                </div>
            </div>
        </div>

        <!-- Comparación de Egresos -->
        <div class="gray-card">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-chart-line mr-2" style="color: #ef4444;"></i>
                Análisis de Egresos
            </h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span style="color: var(--text-secondary);">Mes Actual:</span>
                    <span style="color: #ef4444; font-weight: 700; font-size: 1.25rem;">${{ number_format($egresosEsteMes, 2) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span style="color: var(--text-secondary);">Mes Anterior:</span>
                    <span style="color: var(--text-muted); font-weight: 700; font-size: 1.25rem;">${{ number_format($egresosMesAnterior, 2) }}</span>
                </div>
                <div class="h-px" style="background: var(--border-color);"></div>
                <div class="flex justify-between items-center">
                    <span style="color: var(--text-primary); font-weight: 600;">Variación:</span>
                    <div class="text-right">
                        <span style="color: {{ $porcentajeVariacionEgresos >= 0 ? '#ef4444' : '#10b981' }}; font-weight: 700; font-size: 1.25rem;">
                            {{ $porcentajeVariacionEgresos >= 0 ? '+' : '' }}{{ number_format($porcentajeVariacionEgresos, 1) }}%
                        </span>
                        <div style="color: {{ $porcentajeVariacionEgresos >= 0 ? '#ef4444' : '#10b981' }}; font-size: 0.875rem;">
                            ({{ $variacionEgresos >= 0 ? '+' : '' }}${{ number_format($variacionEgresos, 2) }})
                        </div>
                    </div>
                </div>
                <div class="mt-4 w-full bg-gray-700 rounded-full h-3">
                    @php
                        $porcentajeBarraEgresos = $egresosMesAnterior > 0
                            ? min(($egresosEsteMes / $egresosMesAnterior) * 100, 150)
                            : 100;
                    @endphp
                    <div class="bg-red-500 h-3 rounded-full transition-all duration-500" style="width: {{ $porcentajeBarraEgresos }}%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 5 Categorías de Gasto -->
    <div class="gray-card mb-6">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-list mr-2" style="color: #f59e0b;"></i>
            Top 5 Categorías de Gasto Este Mes
        </h3>
        @if($topCategorias->count() > 0)
        <div class="space-y-3">
            @php
                $maxCategoria = $topCategorias->first()->total ?? 1;
            @endphp
            @foreach($topCategorias as $index => $categoria)
            <div>
                <div class="flex justify-between items-center mb-1">
                    <span style="color: var(--text-primary); font-weight: 500;">
                        {{ $index + 1 }}. {{ $categoria->categoria ?? 'Sin categoría' }}
                    </span>
                    <span style="color: #ef4444; font-weight: 700;">${{ number_format($categoria->total, 2) }}</span>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2">
                    @php
                        $porcentajeBarra = ($categoria->total / $maxCategoria) * 100;
                    @endphp
                    <div class="h-2 rounded-full transition-all duration-500"
                         style="width: {{ $porcentajeBarra }}%;
                                background: linear-gradient(90deg,
                                    {{ $index === 0 ? '#ef4444' : ($index === 1 ? '#f59e0b' : ($index === 2 ? '#f59e0b' : '#6b7280')) }},
                                    {{ $index === 0 ? '#dc2626' : ($index === 1 ? '#d97706' : ($index === 2 ? '#d97706' : '#4b5563')) }});">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p style="color: var(--text-muted);">No hay datos de categorías para este mes</p>
        @endif
    </div>

    <!-- Rentas Pendientes de Cobro -->
    @if($rentasPendientes->count() > 0)
    <div class="gray-card mb-6">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-exclamation-triangle mr-2" style="color: #f59e0b;"></i>
            Rentas Pendientes de Cobro
        </h3>
        <div class="p-4 rounded-lg mb-4" style="background: rgba(245, 158, 11, 0.1); border: 1px solid #f59e0b;">
            <div class="flex justify-between items-center">
                <div>
                    <p style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem;">
                        {{ $rentasPendientes->count() }} Renta(s) Pendiente(s)
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">
                        Total pendiente de cobro este mes
                    </p>
                </div>
                <div class="text-right">
                    <p style="color: #f59e0b; font-weight: 700; font-size: 1.5rem;">
                        ${{ number_format($totalRentasPendientes, 2) }}
                    </p>
                </div>
            </div>
        </div>
        <div class="flex justify-center">
            <a href="{{ route('depositos-gastos.ingresos-por-recibir') }}" class="px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition inline-flex items-center">
                <i class="fas fa-hand-holding-usd mr-2"></i>
                Ver Ingresos por Recibir
            </a>
        </div>
    </div>
    @endif

    <!-- Acciones Recomendadas -->
    <div class="gray-card">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-tasks mr-2" style="color: #3b82f6;"></i>
            Acciones Recomendadas
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('depositos-gastos.ingresos-por-recibir') }}" class="p-4 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary); border: 1px solid var(--border-color);">
                <i class="fas fa-hand-holding-usd mr-2" style="color: #10b981;"></i>
                <span style="color: var(--text-primary); font-weight: 500;">Revisar Ingresos por Recibir</span>
            </a>
            <a href="{{ route('depositos-gastos.pagos-por-realizar') }}" class="p-4 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary); border: 1px solid var(--border-color);">
                <i class="fas fa-file-invoice-dollar mr-2" style="color: #ef4444;"></i>
                <span style="color: var(--text-primary); font-weight: 500;">Revisar Pagos por Realizar</span>
            </a>
            <a href="{{ route('auxiliar-mejorado.index') }}" class="p-4 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary); border: 1px solid var(--border-color);">
                <i class="fas fa-history mr-2" style="color: #6b7280;"></i>
                <span style="color: var(--text-primary); font-weight: 500;">Ver Historial Completo</span>
            </a>
            <a href="{{ route('depositos-gastos.resumen') }}" class="p-4 rounded-lg hover:bg-opacity-80 transition" style="background: var(--bg-tertiary); border: 1px solid var(--border-color);">
                <i class="fas fa-chart-line mr-2" style="color: #6b7280;"></i>
                <span style="color: var(--text-primary); font-weight: 500;">Ver Resumen General</span>
            </a>
        </div>
    </div>

    <!-- Nota sobre IA -->
    <div class="mt-6 p-4 rounded-lg" style="background: rgba(139, 92, 246, 0.1); border-left: 4px solid #8b5cf6;">
        <div class="flex items-start">
            <i class="fas fa-robot mr-3 mt-1" style="color: #8b5cf6; font-size: 1.25rem;"></i>
            <div>
                <p style="color: var(--text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                    Análisis Automatizado
                </p>
                <p style="color: var(--text-secondary); font-size: 0.875rem;">
                    Estas sugerencias se generan automáticamente basándose en tus movimientos financieros, comparando el mes actual con el mes anterior,
                    detectando rentas pendientes de cobro y analizando patrones de gasto. El análisis se actualiza en tiempo real conforme registras nuevos movimientos.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
