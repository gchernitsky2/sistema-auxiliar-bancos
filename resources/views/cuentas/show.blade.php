@extends('layouts.app-modern')

@section('header')
    Detalles de Cuenta: {{ $cuenta->nombre_cuenta }}
@endsection

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Botones de Acción -->
    <div class="flex justify-between items-center">
        <a href="{{ route('cuentas.index') }}" class="btn-secondary flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Volver a Cuentas
        </a>
        <div class="flex space-x-3">
            <a href="{{ route('movimientos.create') }}?cuenta_id={{ $cuenta->id }}" class="btn-success flex items-center">
                <i class="fas fa-plus-circle mr-2"></i>
                Nuevo Movimiento
            </a>
            <a href="{{ route('cuentas.edit', $cuenta) }}" class="btn-primary flex items-center">
                <i class="fas fa-edit mr-2"></i>
                Editar Cuenta
            </a>
        </div>
    </div>

    <!-- Información Principal de la Cuenta -->
    <div class="bg-surface card-shadow rounded-xl overflow-hidden">
        <div class="gradient-header p-6">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-credit-card mr-3"></i>
                        {{ $cuenta->nombre_cuenta }}
                    </h3>
                    <p class="text-gray-800 mt-2">
                        <i class="fas fa-university mr-2"></i>
                        {{ $cuenta->banco->nombre }}
                    </p>
                </div>
                <div class="text-right">
                    @if($cuenta->activa)
                        <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-2"></i> Cuenta Activa
                        </span>
                    @else
                        <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-2"></i> Cuenta Inactiva
                        </span>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Saldos -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-blue-700 font-semibold">Saldo Actual</p>
                        <i class="fas fa-wallet text-blue-500 text-2xl"></i>
                    </div>
                    <p class="text-3xl font-bold {{ $cuenta->saldo_actual >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        ${{ number_format($cuenta->saldo_actual, 2) }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">{{ $cuenta->moneda }}</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-purple-700 font-semibold">Saldo Inicial</p>
                        <i class="fas fa-flag text-purple-500 text-2xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-gray-800">
                        ${{ number_format($cuenta->saldo_inicial, 2) }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">Al {{ $cuenta->fecha_apertura ? $cuenta->fecha_apertura->format('d/m/Y') : 'N/A' }}</p>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-green-700 font-semibold">Diferencia</p>
                        <i class="fas fa-chart-line text-green-500 text-2xl"></i>
                    </div>
                    @php
                        $diferencia = $cuenta->saldo_actual - $cuenta->saldo_inicial;
                    @endphp
                    <p class="text-3xl font-bold {{ $diferencia >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $diferencia >= 0 ? '+' : '' }}${{ number_format($diferencia, 2) }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ $diferencia >= 0 ? 'Ganancia' : 'Pérdida' }}
                    </p>
                </div>
            </div>
            
            <!-- Detalles de la Cuenta -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">
                        <i class="fas fa-info-circle mr-2 text-primary"></i>
                        Información General
                    </h4>
                    
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-hashtag text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Número de Cuenta</p>
                                <p class="font-mono font-semibold bg-gray-100 px-2 py-1 rounded inline-block">
                                    {{ $cuenta->numero_cuenta }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-list text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Tipo de Cuenta</p>
                                <p class="font-semibold capitalize">{{ $cuenta->tipo_cuenta }}</p>
                            </div>
                        </div>
                        
                        @if($cuenta->clabe)
                        <div class="flex items-start">
                            <i class="fas fa-barcode text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">CLABE Interbancaria</p>
                                <p class="font-mono font-semibold">{{ $cuenta->clabe }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($cuenta->titular)
                        <div class="flex items-start">
                            <i class="fas fa-user text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Titular</p>
                                <p class="font-semibold">{{ $cuenta->titular }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">
                        <i class="fas fa-building-columns mr-2 text-primary"></i>
                        Información Bancaria
                    </h4>
                    
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-university text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Banco</p>
                                <p class="font-semibold">{{ $cuenta->banco->nombre }}</p>
                                @if($cuenta->banco->codigo)
                                    <p class="text-xs text-gray-500">Código: {{ $cuenta->banco->codigo }}</p>
                                @endif
                            </div>
                        </div>
                        
                        @if($cuenta->banco->swift)
                        <div class="flex items-start">
                            <i class="fas fa-globe text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">SWIFT</p>
                                <p class="font-mono font-semibold">{{ $cuenta->banco->swift }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($cuenta->banco->telefono)
                        <div class="flex items-start">
                            <i class="fas fa-phone text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Teléfono Banco</p>
                                <p class="font-semibold">{{ $cuenta->banco->telefono }}</p>
                            </div>
                        </div>
                        @endif
                        
                        <div class="flex items-start">
                            <i class="fas fa-calendar text-gray-400 mt-1 mr-3 w-5"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">Fecha de Apertura</p>
                                <p class="font-semibold">
                                    {{ $cuenta->fecha_apertura ? $cuenta->fecha_apertura->format('d/m/Y') : 'No especificada' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            @if($cuenta->descripcion)
            <div class="mt-6">
                <h4 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-3">
                    <i class="fas fa-comment mr-2 text-primary"></i>
                    Notas / Descripción
                </h4>
                <p class="text-gray-700 bg-gray-50 p-4 rounded-lg">
                    {{ $cuenta->descripcion }}
                </p>
            </div>
            @endif
        </div>
    </div>

    <!-- Últimos Movimientos -->
    <div class="bg-surface card-shadow rounded-xl overflow-hidden">
        <div class="gradient-header p-6">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-exchange-alt mr-3"></i>
                Últimos Movimientos
            </h3>
        </div>
        
        <div class="p-6">
            @if($cuenta->movimientos->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Fecha</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Concepto</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tipo</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Monto</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Estado</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($cuenta->movimientos->take(10) as $movimiento)
                            <tr class="hover:bg-gray-50 transition cursor-pointer" 
                                onclick="toggleMovimientoDetails('mov-{{ $movimiento->id }}')">
                                <td class="px-4 py-3 text-sm">
                                    {{ $movimiento->fecha_movimiento->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ Str::limit($movimiento->concepto, 40) }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if($movimiento->tipo == 'cargo')
                                        <span class="text-red-600 font-semibold">
                                            <i class="fas fa-arrow-up mr-1"></i> Cargo
                                        </span>
                                    @else
                                        <span class="text-green-600 font-semibold">
                                            <i class="fas fa-arrow-down mr-1"></i> Abono
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-right font-bold">
                                    <span class="{{ $movimiento->tipo == 'cargo' ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $movimiento->tipo == 'cargo' ? '-' : '+' }}${{ number_format($movimiento->monto, 2) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if($movimiento->estado == 'pendiente')
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                            Pendiente
                                        </span>
                                    @elseif($movimiento->estado == 'conciliado')
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                            Conciliado
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                            Cancelado
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('movimientos.show', $movimiento) }}" 
                                       class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <!-- Detalles expandibles del movimiento -->
                            <tr id="mov-{{ $movimiento->id }}" class="hidden bg-gray-50">
                                <td colspan="6" class="px-8 py-4">
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                        @if($movimiento->referencia)
                                        <div>
                                            <p class="text-gray-600">Referencia:</p>
                                            <p class="font-semibold">{{ $movimiento->referencia }}</p>
                                        </div>
                                        @endif
                                        @if($movimiento->beneficiario)
                                        <div>
                                            <p class="text-gray-600">Beneficiario:</p>
                                            <p class="font-semibold">{{ $movimiento->beneficiario }}</p>
                                        </div>
                                        @endif
                                        @if($movimiento->categoria)
                                        <div>
                                            <p class="text-gray-600">Categoría:</p>
                                            <p class="font-semibold">{{ $movimiento->categoria }}</p>
                                        </div>
                                        @endif
                                        <div>
                                            <p class="text-gray-600">Registrado:</p>
                                            <p class="font-semibold">{{ $movimiento->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                        @if($movimiento->descripcion)
                                        <div class="col-span-2 md:col-span-4">
                                            <p class="text-gray-600">Descripción:</p>
                                            <p class="font-semibold">{{ $movimiento->descripcion }}</p>
                                        </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($cuenta->movimientos->count() > 10)
                <div class="mt-4 text-center">
                    <a href="{{ route('movimientos.index', ['cuenta_id' => $cuenta->id]) }}" 
                       class="text-blue-600 hover:text-blue-800 font-semibold">
                        Ver todos los movimientos ({{ $cuenta->movimientos->count() }} total)
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
                @endif
            @else
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-gray-300 text-5xl mb-3"></i>
                    <p class="text-gray-500 text-lg">No hay movimientos registrados</p>
                    <a href="{{ route('movimientos.create', ['cuenta_id' => $cuenta->id]) }}" 
                       class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-semibold">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Registrar primer movimiento
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Información de Auditoría -->
    <div class="bg-gray-100 rounded-xl p-4 text-sm text-gray-600">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <p class="font-semibold">Creada:</p>
                <p>{{ $cuenta->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="font-semibold">Actualizada:</p>
                <p>{{ $cuenta->updated_at->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="font-semibold">Total Movimientos:</p>
                <p>{{ $cuenta->movimientos->count() }}</p>
            </div>
            <div>
                <p class="font-semibold">ID Cuenta:</p>
                <p class="font-mono">#{{ $cuenta->id }}</p>
            </div>
        </div>
    </div>
</div>

<script>
function toggleMovimientoDetails(id) {
    const element = document.getElementById(id);
    if (element) {
        element.classList.toggle('hidden');
    }
}
</script>
@endsection