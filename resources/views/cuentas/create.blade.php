@extends('layouts.app-modern')

@section('header', 'Crear Nueva Cuenta Bancaria')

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

    <div class="bg-surface card-shadow rounded-xl overflow-hidden">
        <div class="gradient-header p-6">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-plus-circle mr-3"></i>
                Registrar Nueva Cuenta Bancaria
            </h3>
        </div>
        
        <form method="POST" action="{{ route('cuentas.store') }}" class="p-6 space-y-6">
            @csrf
            
            <!-- Banco -->
            <div>
                <label for="banco_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-university mr-1 text-primary"></i>
                    Banco *
                </label>
                <select name="banco_id" id="banco_id" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('banco_id') border-red-500 @enderror">
                    <option value="">Seleccione un banco</option>
                    @foreach($bancos as $banco)
                        <option value="{{ $banco->id }}" {{ old('banco_id') == $banco->id ? 'selected' : '' }}>
                            {{ $banco->nombre }} {{ $banco->codigo ? "({$banco->codigo})" : '' }}
                        </option>
                    @endforeach
                </select>
                @error('banco_id')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Número de Cuenta -->
                <div>
                    <label for="numero_cuenta" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-hashtag mr-1 text-primary"></i>
                        Número de Cuenta *
                    </label>
                    <input type="text" name="numero_cuenta" id="numero_cuenta" value="{{ old('numero_cuenta') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('numero_cuenta') border-red-500 @enderror"
                        placeholder="Ej: 1234567890">
                    @error('numero_cuenta')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nombre de la Cuenta -->
                <div>
                    <label for="nombre_cuenta" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-tag mr-1 text-primary"></i>
                        Nombre de la Cuenta *
                    </label>
                    <input type="text" name="nombre_cuenta" id="nombre_cuenta" value="{{ old('nombre_cuenta') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('nombre_cuenta') border-red-500 @enderror"
                        placeholder="Ej: Cuenta Corriente Principal">
                    @error('nombre_cuenta')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Tipo de Cuenta -->
                <div>
                    <label for="tipo_cuenta" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-list mr-1 text-primary"></i>
                        Tipo de Cuenta *
                    </label>
                    <select name="tipo_cuenta" id="tipo_cuenta" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('tipo_cuenta') border-red-500 @enderror">
                        <option value="">Seleccione un tipo</option>
                        <option value="corriente" {{ old('tipo_cuenta') == 'corriente' ? 'selected' : '' }}>
                            <i class="fas fa-money-check"></i> Corriente
                        </option>
                        <option value="ahorros" {{ old('tipo_cuenta') == 'ahorros' ? 'selected' : '' }}>
                            <i class="fas fa-piggy-bank"></i> Ahorros
                        </option>
                        <option value="inversion" {{ old('tipo_cuenta') == 'inversion' ? 'selected' : '' }}>
                            <i class="fas fa-chart-line"></i> Inversión
                        </option>
                        <option value="credito" {{ old('tipo_cuenta') == 'credito' ? 'selected' : '' }}>
                            <i class="fas fa-credit-card"></i> Crédito
                        </option>
                    </select>
                    @error('tipo_cuenta')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Moneda -->
                <div>
                    <label for="moneda" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-dollar-sign mr-1 text-primary"></i>
                        Moneda *
                    </label>
                    <select name="moneda" id="moneda" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('moneda') border-red-500 @enderror">
                        <option value="MXN" {{ old('moneda', 'MXN') == 'MXN' ? 'selected' : '' }}>MXN - Peso Mexicano</option>
                        <option value="USD" {{ old('moneda') == 'USD' ? 'selected' : '' }}>USD - Dólar Americano</option>
                        <option value="EUR" {{ old('moneda') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                    </select>
                    @error('moneda')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Saldo Inicial -->
                <div>
                    <label for="saldo_inicial" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-wallet mr-1 text-primary"></i>
                        Saldo Inicial *
                    </label>
                    <input type="number" name="saldo_inicial" id="saldo_inicial" value="{{ old('saldo_inicial', '0') }}" 
                        step="0.01" min="0" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('saldo_inicial') border-red-500 @enderror"
                        placeholder="0.00">
                    @error('saldo_inicial')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fecha de Apertura -->
                <div>
                    <label for="fecha_apertura" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-1 text-primary"></i>
                        Fecha de Apertura
                    </label>
                    <input type="date" name="fecha_apertura" id="fecha_apertura" value="{{ old('fecha_apertura', date('Y-m-d')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('fecha_apertura') border-red-500 @enderror">
                    @error('fecha_apertura')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Titular -->
            <div>
                <label for="titular" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user mr-1 text-primary"></i>
                    Titular de la Cuenta
                </label>
                <input type="text" name="titular" id="titular" value="{{ old('titular') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('titular') border-red-500 @enderror"
                    placeholder="Nombre del titular">
                @error('titular')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- CLABE -->
            <div>
                <label for="clabe" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-barcode mr-1 text-primary"></i>
                    CLABE Interbancaria
                </label>
                <input type="text" name="clabe" id="clabe" value="{{ old('clabe') }}" maxlength="20"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('clabe') border-red-500 @enderror"
                    placeholder="18 dígitos">
                @error('clabe')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Descripción -->
            <div>
                <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-comment mr-1 text-primary"></i>
                    Descripción / Notas
                </label>
                <textarea name="descripcion" id="descripcion" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('descripcion') border-red-500 @enderror"
                    placeholder="Información adicional sobre la cuenta">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Estado -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-toggle-on mr-1 text-primary"></i>
                    Estado de la Cuenta
                </label>
                <div class="flex items-center space-x-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="activa" value="1" {{ old('activa', true) ? 'checked' : '' }}
                            class="w-5 h-5 text-green-600 rounded focus:ring-green-500 mr-2">
                        <span class="text-green-600 font-medium">
                            <i class="fas fa-check-circle mr-1"></i>Cuenta Activa
                        </span>
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-1">Las cuentas activas aparecerán disponibles para movimientos</p>
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('cuentas.index') }}"
                    class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition flex items-center text-base font-medium">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                <button type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-gray-900 rounded-lg hover:from-blue-600 hover:to-blue-700 transition flex items-center text-base font-medium shadow-lg">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Cuenta
                </button>
            </div>
        </form>
    </div>

    <!-- Información Adicional -->
    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
        <p class="text-sm text-blue-700">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Nota:</strong> Los campos marcados con (*) son obligatorios. El saldo actual se actualizará automáticamente con los movimientos registrados.
        </p>
    </div>
</div>
@endsection