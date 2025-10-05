@extends('layouts.app-modern')

@section('header', 'Detalle del Banco')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('bancos.index') }}" class="text-gray-600 hover:text-gray-800 transition">
            <i class="fas fa-arrow-left mr-2"></i>
            Volver al listado
        </a>
        <div class="space-x-2">
            <a href="{{ route('bancos.edit', $banco) }}" 
               class="btn-primary inline-flex items-center">
                <i class="fas fa-edit mr-2"></i>
                Editar
            </a>
            <form action="{{ route('bancos.destroy', $banco) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        onclick="return confirm('¿Está seguro de eliminar este banco?')"
                        class="px-4 py-2 bg-red-500 text-gray-900 rounded-lg hover:bg-red-600 transition">
                    <i class="fas fa-trash mr-2"></i>
                    Eliminar
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Información Principal -->
        <div class="lg:col-span-2">
            <div class="bg-surface card-shadow rounded-xl overflow-hidden">
                <div class="gradient-header p-6">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-university text-gray-900 text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $banco->nombre }}</h2>
                            <p class="text-gray-800">Información detallada</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="border-l-4 border-primary pl-4">
                            <dt class="text-sm font-medium text-gray-500 mb-1">
                                <i class="fas fa-barcode mr-1"></i> Código
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                {{ $banco->codigo ?? 'No especificado' }}
                            </dd>
                        </div>

                        <div class="border-l-4 border-primary pl-4">
                            <dt class="text-sm font-medium text-gray-500 mb-1">
                                <i class="fas fa-globe mr-1"></i> Código SWIFT
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded font-mono">
                                    {{ $banco->swift ?? 'N/A' }}
                                </span>
                            </dd>
                        </div>

                        <div class="border-l-4 border-primary pl-4">
                            <dt class="text-sm font-medium text-gray-500 mb-1">
                                <i class="fas fa-phone mr-1"></i> Teléfono
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                @if($banco->telefono)
                                    <a href="tel:{{ $banco->telefono }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $banco->telefono }}
                                    </a>
                                @else
                                    <span class="text-gray-400">No especificado</span>
                                @endif
                            </dd>
                        </div>

                        <div class="border-l-4 border-primary pl-4">
                            <dt class="text-sm font-medium text-gray-500 mb-1">
                                <i class="fas fa-envelope mr-1"></i> Email
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                @if($banco->email)
                                    <a href="mailto:{{ $banco->email }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $banco->email }}
                                    </a>
                                @else
                                    <span class="text-gray-400">No especificado</span>
                                @endif
                            </dd>
                        </div>

                        <div class="border-l-4 border-primary pl-4 md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 mb-1">
                                <i class="fas fa-map-marker-alt mr-1"></i> Dirección
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                {{ $banco->direccion ?? 'No especificada' }}
                            </dd>
                        </div>

                        <div class="border-l-4 border-primary pl-4 md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 mb-1">
                                <i class="fas fa-link mr-1"></i> Sitio Web
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                @if($banco->sitio_web)
                                    <a href="{{ $banco->sitio_web }}" target="_blank" class="text-blue-600 hover:text-blue-800 flex items-center">
                                        {{ $banco->sitio_web }}
                                        <i class="fas fa-external-link-alt ml-2 text-sm"></i>
                                    </a>
                                @else
                                    <span class="text-gray-400">No especificado</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Panel Lateral -->
        <div class="space-y-6">
            <!-- Estado -->
            <div class="bg-surface card-shadow rounded-xl overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-primary"></i>
                        Estado del Banco
                    </h3>
                    <div class="text-center">
                        @if($banco->activo)
                            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-green-100 mb-4">
                                <i class="fas fa-check-circle text-green-600 text-4xl"></i>
                            </div>
                            <p class="text-xl font-bold text-green-600">Activo</p>
                            <p class="text-sm text-gray-500 mt-2">El banco está operativo</p>
                        @else
                            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-red-100 mb-4">
                                <i class="fas fa-times-circle text-red-600 text-4xl"></i>
                            </div>
                            <p class="text-xl font-bold text-red-600">Inactivo</p>
                            <p class="text-sm text-gray-500 mt-2">El banco no está operativo</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="bg-surface card-shadow rounded-xl overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4 flex items-center">
                        <i class="fas fa-chart-bar mr-2 text-primary"></i>
                        Estadísticas
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Cuentas asociadas</span>
                            <span class="text-2xl font-bold text-primary">{{ $banco->cuentasBancarias->count() }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Cuentas activas</span>
                            <span class="text-2xl font-bold text-green-600">
                                {{ $banco->cuentasBancarias->where('activa', true)->count() }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Saldo total</span>
                            <span class="text-xl font-bold text-blue-600">
                                ${{ number_format($banco->cuentasBancarias->sum('saldo_actual'), 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fechas -->
            <div class="bg-surface card-shadow rounded-xl overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4 flex items-center">
                        <i class="fas fa-calendar mr-2 text-primary"></i>
                        Información Temporal
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Fecha de registro</p>
                            <p class="font-semibold">{{ $banco->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Última actualización</p>
                            <p class="font-semibold">{{ $banco->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cuentas Asociadas -->
    @if($banco->cuentasBancarias->count() > 0)
    <div class="mt-6 bg-surface card-shadow rounded-xl overflow-hidden">
        <div class="gradient-header p-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-credit-card mr-2"></i>
                Cuentas Bancarias Asociadas
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($banco->cuentasBancarias as $cuenta)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                <i class="fas fa-credit-card text-primary"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-sm">{{ $cuenta->nombre_cuenta }}</p>
                                <p class="text-xs text-gray-500">{{ $cuenta->numero_cuenta }}</p>
                            </div>
                        </div>
                        @if($cuenta->activa)
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Activa</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactiva</span>
                        @endif
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">{{ ucfirst($cuenta->tipo_cuenta) }}</span>
                        <span class="text-lg font-bold text-primary">${{ number_format($cuenta->saldo_actual, 2) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection