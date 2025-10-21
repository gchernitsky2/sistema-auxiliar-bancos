@extends('layouts.app-gray')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold" style="color: var(--text-primary);">
                    <i class="fas fa-exclamation-circle mr-3" style="color: #ef4444;"></i>
                    Adeudos Consolidados
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">
                    Sistema integral de gestión de adeudos por categoría (Rentas, Agua, Servicios)
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('adeudos.sincronizar') }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    <i class="fas fa-sync mr-2"></i>
                    Sincronizar
                </a>
                <a href="{{ route('adeudos.exportar') }}" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                    <i class="fas fa-file-excel mr-2"></i>
                    Exportar
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas Principales -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="gray-card" style="border-left: 4px solid #ef4444;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Total Adeudos</p>
                    <p style="color: var(--text-primary); font-size: 2rem; font-weight: 700;">{{ $estadisticas['total_adeudos'] }}</p>
                </div>
                <i class="fas fa-exclamation-triangle" style="color: #ef4444; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid #f59e0b;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Monto Total Pendiente</p>
                    <p style="color: var(--text-primary); font-size: 1.75rem; font-weight: 700;">${{ number_format($estadisticas['monto_total_pendiente'], 2) }}</p>
                </div>
                <i class="fas fa-dollar-sign" style="color: #f59e0b; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid #dc2626;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Adeudos Vencidos</p>
                    <p style="color: var(--text-primary); font-size: 2rem; font-weight: 700;">{{ $estadisticas['adeudos_vencidos'] }}</p>
                </div>
                <i class="fas fa-calendar-times" style="color: #dc2626; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="gray-card" style="border-left: 4px solid #b91c1c;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Monto Vencido</p>
                    <p style="color: var(--text-primary); font-size: 1.75rem; font-weight: 700;">${{ number_format($estadisticas['monto_vencido'], 2) }}</p>
                </div>
                <i class="fas fa-exclamation-circle" style="color: #b91c1c; font-size: 2.5rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Adeudos por Categoría -->
    <div class="gray-card mb-6">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-chart-pie mr-2" style="color: var(--accent);"></i>
            Adeudos por Categoría
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            @foreach($porCategoria as $cat)
            <div class="p-4 rounded-lg" style="background: var(--bg-tertiary); border-left: 3px solid var(--accent);">
                <div class="flex items-center justify-between mb-2">
                    <span style="font-weight: 600; text-transform: capitalize; color: var(--text-primary);">
                        @if($cat->categoria == 'renta')
                            <i class="fas fa-home mr-1"></i> Rentas
                        @elseif($cat->categoria == 'agua')
                            <i class="fas fa-tint mr-1"></i> Agua
                        @elseif($cat->categoria == 'servicio')
                            <i class="fas fa-concierge-bell mr-1"></i> Servicios
                        @elseif($cat->categoria == 'mantenimiento')
                            <i class="fas fa-tools mr-1"></i> Mantenimiento
                        @else
                            <i class="fas fa-file-invoice mr-1"></i> Otros
                        @endif
                    </span>
                    <span class="badge-gray">{{ $cat->cantidad }}</span>
                </div>
                <p style="font-size: 1.5rem; font-weight: 700; color: var(--accent);">
                    ${{ number_format($cat->monto, 2) }}
                </p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Top 10 Deudores -->
    <div class="gray-card mb-6">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-users mr-2" style="color: #ef4444;"></i>
            Top 10 Deudores
        </h3>
        <div class="overflow-x-auto">
            <table class="gray-table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Cantidad Adeudos</th>
                        <th>Deuda Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topDeudores as $deudor)
                    <tr>
                        <td style="font-weight: 600;">{{ $deudor->cliente_nombre }}</td>
                        <td><span class="badge-gray">{{ $deudor->cantidad_adeudos }}</span></td>
                        <td style="font-weight: 700; color: #ef4444;">${{ number_format($deudor->deuda_total, 2) }}</td>
                        <td>
                            <a href="{{ route('adeudos.por-cliente', $deudor->inquilino_id) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye mr-1"></i> Ver Detalle
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Filtros -->
    <div class="gray-card mb-6">
        <h3 class="text-lg font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-filter mr-2"></i>
            Filtros
        </h3>
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Categoría</label>
                <select name="categoria" class="input-gray">
                    <option value="">Todas</option>
                    <option value="renta" {{ $categoria == 'renta' ? 'selected' : '' }}>Rentas</option>
                    <option value="agua" {{ $categoria == 'agua' ? 'selected' : '' }}>Agua</option>
                    <option value="servicio" {{ $categoria == 'servicio' ? 'selected' : '' }}>Servicios</option>
                    <option value="mantenimiento" {{ $categoria == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                    <option value="otro" {{ $categoria == 'otro' ? 'selected' : '' }}>Otros</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Estado</label>
                <select name="estado" class="input-gray">
                    <option value="">Todos</option>
                    <option value="pendiente" {{ $estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="parcial" {{ $estado == 'parcial' ? 'selected' : '' }}>Pago Parcial</option>
                    <option value="vencido" {{ $estado == 'vencido' ? 'selected' : '' }}>Vencido</option>
                    <option value="pagado" {{ $estado == 'pagado' ? 'selected' : '' }}>Pagado</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">Cliente</label>
                <select name="cliente_id" class="input-gray">
                    <option value="">Todos</option>
                    @foreach($clientes as $cli)
                    <option value="{{ $cli->id }}" {{ $clienteId == $cli->id ? 'selected' : '' }}>{{ $cli->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-gray w-full">
                    <i class="fas fa-search mr-2"></i>
                    Aplicar Filtros
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla de Adeudos -->
    <div class="gray-card">
        <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
            <i class="fas fa-list mr-2"></i>
            Listado de Adeudos
        </h3>
        <div class="overflow-x-auto">
            <table class="gray-table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Categoría</th>
                        <th>Descripción</th>
                        <th>Propiedad</th>
                        <th>Monto Original</th>
                        <th>Pagado</th>
                        <th>Pendiente</th>
                        <th>Vencimiento</th>
                        <th>Días Atraso</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($adeudos as $adeudo)
                    <tr>
                        <td style="font-weight: 600;">{{ $adeudo->cliente_nombre }}</td>
                        <td>
                            @if($adeudo->categoria == 'renta')
                                <span class="badge-gray" style="background: #3b82f6; color: white;"><i class="fas fa-home mr-1"></i> Renta</span>
                            @elseif($adeudo->categoria == 'agua')
                                <span class="badge-gray" style="background: #06b6d4; color: white;"><i class="fas fa-tint mr-1"></i> Agua</span>
                            @elseif($adeudo->categoria == 'servicio')
                                <span class="badge-gray" style="background: #8b5cf6; color: white;"><i class="fas fa-concierge-bell mr-1"></i> Servicio</span>
                            @else
                                <span class="badge-gray"><i class="fas fa-file-invoice mr-1"></i> {{ ucfirst($adeudo->categoria) }}</span>
                            @endif
                        </td>
                        <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">{{ $adeudo->descripcion }}</td>
                        <td>{{ $adeudo->propiedad_nombre ?? '-' }}</td>
                        <td>${{ number_format($adeudo->monto_original, 2) }}</td>
                        <td style="color: #10b981; font-weight: 600;">${{ number_format($adeudo->monto_pagado, 2) }}</td>
                        <td style="color: #ef4444; font-weight: 700;">${{ number_format($adeudo->monto_pendiente, 2) }}</td>
                        <td>{{ $adeudo->fecha_vencimiento ? $adeudo->fecha_vencimiento->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if($adeudo->dias_atraso > 0)
                                <span class="badge-gray" style="background: #dc2626; color: white;">{{ $adeudo->dias_atraso }} días</span>
                            @else
                                <span class="badge-gray">Al día</span>
                            @endif
                        </td>
                        <td>
                            @if($adeudo->estado == 'vencido')
                                <span class="badge-gray" style="background: #dc2626; color: white;">Vencido</span>
                            @elseif($adeudo->estado == 'parcial')
                                <span class="badge-gray" style="background: #f59e0b; color: white;">Parcial</span>
                            @elseif($adeudo->estado == 'pendiente')
                                <span class="badge-gray" style="background: #3b82f6; color: white;">Pendiente</span>
                            @else
                                <span class="badge-gray" style="background: #10b981; color: white;">Pagado</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('adeudos.pagar', $adeudo->id) }}" class="text-green-600 hover:text-green-800 mr-2">
                                <i class="fas fa-dollar-sign mr-1"></i> Pagar
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div class="mt-4">
            {{ $adeudos->links() }}
        </div>
    </div>
</div>
@endsection
