@extends('layouts.app-modern')

@section('header', 'Editar Cuenta Bancaria')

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
                <i class="fas fa-edit mr-3"></i>
                Editar Cuenta: {{ $cuenta->nombre_cuenta }}
            </h3>
        </div>
        
        <form method="POST" action="{{ route('cuentas.update', $cuenta) }}" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Información de Saldo Actual -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-700 font-semibold">Saldo Actual</p>
                        <p class="text-2xl font-bold {{ $cuenta->saldo_actual >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            ${{ number_format($cuenta->saldo_actual, 2) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-blue-700 font-semibold">Saldo Inicial</p>
                        <p class="text-xl font-bold text-gray-700">
                            ${{ number_format($cuenta->saldo_inicial, 2) }}
                        </p>
                    </div>
                </div>
            </div>
            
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
                        <option value="{{ $banco->id }}" {{ old('banco_id', $cuenta->banco_id) == $banco->id ? 'selected' : '' }}>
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
                    <input type="text" name="numero_cuenta" id="numero_cuenta" 
                        value="{{ old('numero_cuenta', $cuenta->numero_cuenta) }}" required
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
                    <input type="text" name="nombre_cuenta" id="nombre_cuenta" 
                        value="{{ old('nombre_cuenta', $cuenta->nombre_cuenta) }}" required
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
                        <option value="corriente" {{ old('tipo_cuenta', $cuenta->tipo_cuenta) == 'corriente' ? 'selected' : '' }}>
                            Corriente
                        </option>
                        <option value="ahorros" {{ old('tipo_cuenta', $cuenta->tipo_cuenta) == 'ahorros' ? 'selected' : '' }}>
                            Ahorros
                        </option>
                        <option value="inversion" {{ old('tipo_cuenta', $cuenta->tipo_cuenta) == 'inversion' ? 'selected' : '' }}>
                            Inversión
                        </option>
                        <option value="credito" {{ old('tipo_cuenta', $cuenta->tipo_cuenta) == 'credito' ? 'selected' : '' }}>
                            Crédito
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
                        <option value="MXN" {{ old('moneda', $cuenta->moneda) == 'MXN' ? 'selected' : '' }}>MXN - Peso Mexicano</option>
                        <option value="USD" {{ old('moneda', $cuenta->moneda) == 'USD' ? 'selected' : '' }}>USD - Dólar Americano</option>
                        <option value="EUR" {{ old('moneda', $cuenta->moneda) == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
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
                    <input type="number" name="saldo_inicial" id="saldo_inicial" 
                        value="{{ old('saldo_inicial', $cuenta->saldo_inicial) }}" 
                        step="0.01" min="0" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('saldo_inicial') border-red-500 @enderror"
                        placeholder="0.00">
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Modificar el saldo inicial ajustará el saldo actual proporcionalmente
                    </p>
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
                    <input type="date" name="fecha_apertura" id="fecha_apertura" 
                        value="{{ old('fecha_apertura', $cuenta->fecha_apertura ? $cuenta->fecha_apertura->format('Y-m-d') : '') }}"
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
                <input type="text" name="titular" id="titular" 
                    value="{{ old('titular', $cuenta->titular) }}"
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
                <input type="text" name="clabe" id="clabe" 
                    value="{{ old('clabe', $cuenta->clabe) }}" maxlength="20"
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
                    placeholder="Información adicional sobre la cuenta">{{ old('descripcion', $cuenta->descripcion) }}</textarea>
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
                        <input type="checkbox" name="activa" value="1" 
                            {{ old('activa', $cuenta->activa) ? 'checked' : '' }}
                            class="w-5 h-5 text-green-600 rounded focus:ring-green-500 mr-2">
                        <span class="{{ $cuenta->activa ? 'text-green-600' : 'text-gray-600' }} font-medium">
                            <i class="fas {{ $cuenta->activa ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                            {{ $cuenta->activa ? 'Cuenta Activa' : 'Cuenta Inactiva' }}
                        </span>
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-1">Las cuentas activas aparecerán disponibles para movimientos</p>
            </div>

            <!-- Información de Auditoría -->
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-600">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="font-semibold">Creada:</p>
                        <p>{{ $cuenta->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="font-semibold">Última actualización:</p>
                        <p>{{ $cuenta->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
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
                    Actualizar Cuenta
                </button>
            </div>
        </form>
    </div>
</div>
@endsection