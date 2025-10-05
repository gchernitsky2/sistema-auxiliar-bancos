@extends('layouts.app-modern')

@section('header', 'Editar Movimiento')

@section('content')
<div class="max-w-4xl mx-auto">
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">
            <p class="font-bold">Por favor corrija los siguientes errores:</p>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($movimiento->estado === 'conciliado')
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded-lg">
            <p class="font-bold"><i class="fas fa-exclamation-triangle mr-2"></i>Movimiento Conciliado</p>
            <p class="text-sm mt-1">Este movimiento está conciliado y tiene restricciones de edición.</p>
        </div>
    @endif

    <div class="bg-surface card-shadow rounded-xl overflow-hidden">
        <div class="gradient-header p-6">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-edit mr-3"></i>
                Editar Movimiento Bancario
            </h3>
        </div>
        
        <form method="POST" action="{{ route('movimientos.update', $movimiento) }}" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Información de la Cuenta (No editable) -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-700 font-semibold">Cuenta Bancaria</p>
                        <p class="text-lg font-bold text-gray-800">
                            {{ $movimiento->cuentaBancaria->banco->nombre }} - {{ $movimiento->cuentaBancaria->numero_cuenta }}
                        </p>
                        <p class="text-sm text-gray-600">{{ $movimiento->cuentaBancaria->nombre_cuenta }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-blue-700 font-semibold">Saldo Actual</p>
                        <p class="text-2xl font-bold {{ $movimiento->cuentaBancaria->saldo_actual >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            ${{ number_format($movimiento->cuentaBancaria->saldo_actual, 2) }}
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Fecha -->
                <div>
                    <label for="fecha_movimiento" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-1 text-primary"></i>
                        Fecha del Movimiento *
                    </label>
                    <input type="date" name="fecha_movimiento" id="fecha_movimiento" 
                        value="{{ old('fecha_movimiento', $movimiento->fecha_movimiento->format('Y-m-d')) }}" required
                        {{ $movimiento->estado === 'conciliado' ? 'readonly' : '' }}
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('fecha_movimiento') border-red-500 @enderror {{ $movimiento->estado === 'conciliado' ? 'bg-gray-100' : '' }}">
                    @error('fecha_movimiento')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipo (No editable) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-exchange-alt mr-1 text-primary"></i>
                        Tipo de Transacción
                    </label>
                    <div class="px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                        @if($movimiento->tipo === 'cargo')
                            <span class="text-red-600 font-medium">
                                <i class="fas fa-arrow-up mr-1"></i>Cargo
                            </span>
                        @else
                            <span class="text-green-600 font-medium">
                                <i class="fas fa-arrow-down mr-1"></i>Abono
                            </span>
                        @endif
                        <p class="text-xs text-gray-500 mt-1">El tipo no puede ser modificado</p>
                    </div>
                </div>

                <!-- Monto (No editable) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-dollar-sign mr-1 text-primary"></i>
                        Monto
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">$</span>
                        <input type="text" value="{{ number_format($movimiento->monto, 2) }}" 
                            class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg bg-gray-100" 
                            readonly>
                        <p class="text-xs text-gray-500 mt-1">El monto no puede ser modificado</p>
                    </div>
                </div>
            </div>

            <!-- Concepto -->
            <div>
                <label for="concepto" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-file-alt mr-1 text-primary"></i>
                    Concepto *
                </label>
                <textarea name="concepto" id="concepto" rows="2" required
                    {{ $movimiento->estado === 'conciliado' ? 'readonly' : '' }}
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('concepto') border-red-500 @enderror {{ $movimiento->estado === 'conciliado' ? 'bg-gray-100' : '' }}"
                    placeholder="Descripción del movimiento...">{{ old('concepto', $movimiento->concepto) }}</textarea>
                @error('concepto')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Número de Documento -->
                <div>
                    <label for="numero_documento" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-hashtag mr-1 text-primary"></i>
                        Número de Documento
                    </label>
                    <input type="text" name="numero_documento" id="numero_documento" 
                        value="{{ old('numero_documento', $movimiento->numero_documento) }}" maxlength="50"
                        {{ $movimiento->estado === 'conciliado' ? 'readonly' : '' }}
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('numero_documento') border-red-500 @enderror {{ $movimiento->estado === 'conciliado' ? 'bg-gray-100' : '' }}"
                        placeholder="Ej: CHQ-001234">
                    @error('numero_documento')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Referencia -->
                <div>
                    <label for="referencia" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-link mr-1 text-primary"></i>
                        Referencia
                    </label>
                    <input type="text" name="referencia" id="referencia" 
                        value="{{ old('referencia', $movimiento->referencia) }}" maxlength="100"
                        {{ $movimiento->estado === 'conciliado' ? 'readonly' : '' }}
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('referencia') border-red-500 @enderror {{ $movimiento->estado === 'conciliado' ? 'bg-gray-100' : '' }}"
                        placeholder="Referencia bancaria">
                    @error('referencia')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Beneficiario -->
            <div>
                <label for="beneficiario" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user mr-1 text-primary"></i>
                    Beneficiario / Emisor
                </label>
                <input type="text" name="beneficiario" id="beneficiario" 
                    value="{{ old('beneficiario', $movimiento->beneficiario) }}" maxlength="255"
                    {{ $movimiento->estado === 'conciliado' ? 'readonly' : '' }}
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('beneficiario') border-red-500 @enderror {{ $movimiento->estado === 'conciliado' ? 'bg-gray-100' : '' }}"
                    placeholder="Nombre del beneficiario o emisor">
                @error('beneficiario')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Observaciones -->
            <div>
                <label for="observaciones" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-comment mr-1 text-primary"></i>
                    Observaciones
                </label>
                <textarea name="observaciones" id="observaciones" rows="2"
                    {{ $movimiento->estado === 'conciliado' ? 'readonly' : '' }}
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('observaciones') border-red-500 @enderror {{ $movimiento->estado === 'conciliado' ? 'bg-gray-100' : '' }}"
                    placeholder="Notas adicionales...">{{ old('observaciones', $movimiento->observaciones) }}</textarea>
                @error('observaciones')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Estado -->
            <div class="bg-gray-50 rounded-lg p-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-flag mr-1 text-primary"></i>
                    Estado del Movimiento
                </label>
                <div class="flex items-center space-x-6">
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
                @if($movimiento->estado === 'conciliado')
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Los movimientos conciliados tienen restricciones de edición para mantener la integridad de los datos.
                    </p>
                @endif
            </div>

            <!-- Información de Auditoría -->
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-600">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="font-semibold">Creado:</p>
                        <p>{{ $movimiento->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="font-semibold">Última actualización:</p>
                        <p>{{ $movimiento->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('movimientos.index') }}"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition flex items-center">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                @if($movimiento->estado !== 'conciliado')
                <button type="submit"
                    class="btn-primary flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Actualizar Movimiento
                </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Información Adicional -->
    @if($movimiento->estado !== 'conciliado')
    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
        <p class="text-sm text-blue-700">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Nota:</strong> El tipo de movimiento (cargo/abono) y el monto no pueden ser modificados para mantener la integridad del saldo de la cuenta. Si necesita cambiar estos valores, debe eliminar el movimiento y crear uno nuevo.
        </p>
    </div>
    @endif
</div>
@endsection