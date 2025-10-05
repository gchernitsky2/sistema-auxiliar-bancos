@extends('layouts.app-modern')

@section('header')
    Detalle del Movimiento #{{ $movimiento->id }}
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Botones de Acción -->
    <div class="flex justify-between items-center">
        <a href="{{ route('movimientos.index') }}" class="btn-secondary flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Volver a Movimientos
        </a>
        <div class="flex space-x-3">
            @if($movimiento->estado != 'conciliado')
            <a href="{{ route('movimientos.edit', $movimiento) }}" class="btn-primary flex items-center">
                <i class="fas fa-edit mr-2"></i>
                Editar Movimiento
            </a>
            <form action="{{ route('movimientos.destroy', $movimiento) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-6 py-3 bg-red-500 text-gray-900 rounded-lg hover:bg-red-600 transition flex items-center"
                        onclick="return confirm('¿Está seguro de eliminar este movimiento?')">
                    <i class="fas fa-trash mr-2"></i>
                    Eliminar
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Información Principal del Movimiento -->
    <div class="bg-surface card-shadow rounded-xl overflow-hidden">
        <div class="gradient-header p-6">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 flex items-center">
                        @if($movimiento->tipo == 'cargo')
                            <div class="w-12 h-12 bg-red-500/20 rounded-xl flex items-center justify-center mr-3">
                                <i class="fas fa-arrow-up text-red-300 text-xl"></i>
                            </div>
                        @else
                            <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center mr-3">
                                <i class="fas fa-arrow-down text-green-300 text-xl"></i>
                            </div>
                        @endif
                        {{ $movimiento->concepto }}
                    </h3>
                    <p class="text-gray-800 mt-2">
                        <i class="fas fa-calendar mr-2"></i>
                        {{ $movimiento->fecha_movimiento->format('d \d\e F \d\e Y') }}
                    </p>
                </div>
                <div class="text-right">
                    @if($movimiento->estado == 'pendiente')
                        <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock mr-2"></i> Pendiente
                        </span>
                    @elseif($movimiento->estado == 'conciliado')
                        <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-2"></i> Conciliado
                        </span>
                    @else
                        <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-2"></i> Cancelado
                        </span>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Monto y Tipo -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-blue-700 font-semibold">Monto del Movimiento</p>
                        <i class="fas fa-dollar-sign text-blue-500 text-2xl"></i>
                    </div>
                    <p class="text-3xl font-bold {{ $movimiento->tipo == 'cargo' ? 'text-red-600' : 'text-green-600' }}">
                        {{ $movimiento->tipo == 'cargo' ? '-' : '+' }}${{ number_format($movimiento->monto, 2) }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">{{ strtoupper($movimiento->tipo) }}</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-purple-700 font-semibold">Cuenta Bancaria</p>
                        <i class="fas fa-credit-card text-purple-500 text-2xl"></i>
                    </div>
                    <p class="text-lg font-bold text-gray-800">{{ $movimiento->cuentaBancaria->nombre_cuenta }}</p>
                    <p class="text-sm text-gray-600">{{ $movimiento->cuentaBancaria->numero_cuenta }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $movimiento->cuentaBancaria->banco->nombre }}</p>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-green-700 font-semibold">Saldo Después</p>
                        <i class="fas fa-wallet text-green-500 text-2xl"></i>
                    </div>
                    <p class="text-2xl font-bold text-gray-800">
                        ${{ number_format($movimiento->cuentaBancaria->saldo_actual, 2) }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">Saldo actual de la cuenta</p>
                </div>
            </div>
            
            <!-- Detalles del Movimiento -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">
                        <i class="fas fa-info-circle mr-2 text-primary"></i>
                        Información del Movimiento
                    </h4>
                    
                    <div class="space-y-3">
                        @if($movimiento->numero_documento)
                        <div class="flex items-start">
                            <i class="fas fa-hashtag text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Número de Documento</p>
                                <p class="font-semibold">{{ $movimiento->numero_documento }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($movimiento->referencia)
                        <div class="flex items-start">
                            <i class="fas fa-link text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Referencia</p>
                                <p class="font-mono font-semibold">{{ $movimiento->referencia }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($movimiento->beneficiario)
                        <div class="flex items-start">
                            <i class="fas fa-user text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">{{ $movimiento->tipo == 'cargo' ? 'Beneficiario' : 'Emisor' }}</p>
                                <p class="font-semibold">{{ $movimiento->beneficiario }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($movimiento->categoria)
                        <div class="flex items-start">
                            <i class="fas fa-tag text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Categoría</p>
                                <p class="font-semibold">{{ $movimiento->categoria }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($movimiento->tipo_movimiento_id)
                        <div class="flex items-start">
                            <i class="fas fa-list text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Tipo de Movimiento</p>
                                <p class="font-semibold">{{ $movimiento->tipoMovimiento->nombre ?? 'N/A' }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">
                        <i class="fas fa-clock mr-2 text-primary"></i>
                        Fechas y Estado
                    </h4>
                    
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-calendar-alt text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Fecha del Movimiento</p>
                                <p class="font-semibold">{{ $movimiento->fecha_movimiento->format('d/m/Y') }}</p>
                                <p class="text-xs text-gray-500">{{ $movimiento->fecha_movimiento->format('l') }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-clock text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Registrado</p>
                                <p class="font-semibold">{{ $movimiento->created_at->format('d/m/Y H:i') }}</p>
                                <p class="text-xs text-gray-500">{{ $movimiento->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        
                        @if($movimiento->updated_at != $movimiento->created_at)
                        <div class="flex items-start">
                            <i class="fas fa-edit text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Última Modificación</p>
                                <p class="font-semibold">{{ $movimiento->updated_at->format('d/m/Y H:i') }}</p>
                                <p class="text-xs text-gray-500">{{ $movimiento->updated_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($movimiento->fecha_conciliacion)
                        <div class="flex items-start">
                            <i class="fas fa-check-double text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Fecha de Conciliación</p>
                                <p class="font-semibold">{{ $movimiento->fecha_conciliacion->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            @if($movimiento->observaciones || $movimiento->descripcion)
            <div class="mt-6">
                <h4 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-3">
                    <i class="fas fa-comment mr-2 text-primary"></i>
                    Observaciones / Notas
                </h4>
                <div class="bg-gray-50 p-4 rounded-lg">
                    @if($movimiento->descripcion)
                    <p class="text-gray-700 mb-2">{{ $movimiento->descripcion }}</p>
                    @endif
                    @if($movimiento->observaciones)
                    <p class="text-gray-700">{{ $movimiento->observaciones }}</p>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
        <h4 class="font-semibold text-yellow-800 mb-2 flex items-center">
            <i class="fas fa-bolt mr-2"></i>
            Acciones Rápidas
        </h4>
        <div class="flex flex-wrap gap-3">
            @if($movimiento->estado == 'pendiente')
            <button class="px-4 py-2 bg-green-500 text-gray-900 rounded-lg hover:bg-green-600 transition flex items-center text-sm">
                <i class="fas fa-check mr-2"></i>
                Marcar como Conciliado
            </button>
            @endif
            
            <a href="{{ route('movimientos.create-multiple') }}?cuenta_id={{ $movimiento->cuenta_bancaria_id }}" 
               class="px-4 py-2 bg-blue-500 text-gray-900 rounded-lg hover:bg-blue-600 transition flex items-center text-sm">
                <i class="fas fa-copy mr-2"></i>
                Duplicar Movimiento
            </a>
            
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-gray-500 text-gray-900 rounded-lg hover:bg-gray-600 transition flex items-center text-sm">
                <i class="fas fa-print mr-2"></i>
                Imprimir
            </button>
        </div>
    </div>
</div>
@endsection