@extends('layouts.app-modern')

@section('header', 'Registrar Nuevo Movimiento')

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
                Nuevo Movimiento Bancario (Opcion 1)
            </h3>
        </div>
        
        <form method="POST" action="{{ route('movimientos.store') }}" class="p-6 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Cuenta Bancaria -->
                <div>
                    <label for="cuenta_bancaria_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-credit-card mr-1 text-primary"></i>
                        Cuenta Bancaria *
                    </label>
                    <select name="cuenta_bancaria_id" id="cuenta_bancaria_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('cuenta_bancaria_id') border-red-500 @enderror">
                        <option value="">Seleccione una cuenta</option>
                        @foreach($cuentas as $cuenta)
                            <option value="{{ $cuenta->id }}" {{ old('cuenta_bancaria_id', $cuentaPrincipal ? $cuentaPrincipal->id : null) == $cuenta->id ? 'selected' : '' }}>
                                {{ $cuenta->banco->nombre }} - {{ $cuenta->numero_cuenta }} (Saldo: ${{ number_format($cuenta->saldo_actual, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('cuenta_bancaria_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipo de Movimiento -->
                <div>
                    <label for="tipo_movimiento_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-tags mr-1 text-primary"></i>
                        Tipo de Movimiento *
                    </label>
                    <select name="tipo_movimiento_id" id="tipo_movimiento_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('tipo_movimiento_id') border-red-500 @enderror">
                        <option value="">Seleccione un tipo</option>
                        @foreach($tiposMovimiento as $tipo)
                            <option value="{{ $tipo->id }}" {{ old('tipo_movimiento_id') == $tipo->id ? 'selected' : '' }}>
                                {{ $tipo->nombre }} ({{ ucfirst($tipo->naturaleza) }})
                            </option>
                        @endforeach
                    </select>
                    @error('tipo_movimiento_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Fecha -->
                <div>
                    <label for="fecha_movimiento" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-1 text-primary"></i>
                        Fecha del Movimiento *
                    </label>
                    <input type="date" name="fecha_movimiento" id="fecha_movimiento" value="{{ old('fecha_movimiento', date('Y-m-d')) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('fecha_movimiento') border-red-500 @enderror">
                    @error('fecha_movimiento')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipo (Cargo/Abono) -->
                <div>
                    <label for="tipo" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-exchange-alt mr-1 text-primary"></i>
                        Tipo de Transacción *
                    </label>
                    <div class="flex space-x-4 mt-3">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="tipo" value="cargo" {{ old('tipo') == 'cargo' ? 'checked' : '' }} required
                                class="mr-2 text-red-600 focus:ring-red-500">
                            <span class="text-red-600 font-medium">
                                <i class="fas fa-arrow-up mr-1"></i>Cargo
                            </span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="tipo" value="abono" {{ old('tipo') == 'abono' ? 'checked' : '' }} required
                                class="mr-2 text-green-600 focus:ring-green-500">
                            <span class="text-green-600 font-medium">
                                <i class="fas fa-arrow-down mr-1"></i>Abono
                            </span>
                        </label>
                    </div>
                    @error('tipo')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Monto -->
                <div>
                    <label for="monto" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-dollar-sign mr-1 text-primary"></i>
                        Monto *
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">$</span>
                        <input type="number" name="monto" id="monto" value="{{ old('monto') }}" step="0.01" min="0.01" required
                            class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('monto') border-red-500 @enderror"
                            placeholder="0.00">
                    </div>
                    @error('monto')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Concepto -->
            <div>
                <label for="concepto" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-file-alt mr-1 text-primary"></i>
                    Concepto *
                </label>
                <textarea name="concepto" id="concepto" rows="2" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('concepto') border-red-500 @enderror"
                    placeholder="Descripción del movimiento...">{{ old('concepto') }}</textarea>
                @error('concepto')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Línea separadora -->
            <div class="border-t border-gray-300"></div>

            <!-- Sección de Clasificación y Rentas en dos columnas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Columna Izquierda: Clasificación y Categorías -->
                <div class="space-y-4">
                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wide mb-4 flex items-center">
                        <i class="fas fa-tags mr-2 text-primary"></i>
                        Clasificación y Categorías
                    </h4>

                    <!-- Clase -->
                    <div>
                        <label for="clase" class="block text-sm font-semibold text-gray-700 mb-2">
                            Clase
                        </label>
                        <input type="text" name="clase" id="clase" value="{{ old('clase') }}" maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('clase') border-red-500 @enderror"
                            placeholder="Ej: Operacional, Administrativa">
                        @error('clase')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Categoría -->
                    <div>
                        <label for="categoria" class="block text-sm font-semibold text-gray-700 mb-2">
                            Categoría
                        </label>
                        <input type="text" name="categoria" id="categoria" value="{{ old('categoria') }}" maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('categoria') border-red-500 @enderror"
                            placeholder="Ej: Servicios, Compras">
                        @error('categoria')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Es WWW -->
                    <div>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="es_www" id="es_www" value="1" {{ old('es_www') ? 'checked' : '' }}
                                class="mr-2 rounded text-primary focus:ring-primary">
                            <span class="text-sm font-semibold text-gray-700">
                                <i class="fas fa-globe mr-1 text-primary"></i>
                                Es WWW (Web/Online)
                            </span>
                        </label>
                        @error('es_www')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Es Préstamo Socio -->
                    <div>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="es_prestamo_socio" id="es_prestamo_socio" value="1" {{ old('es_prestamo_socio') ? 'checked' : '' }}
                                class="mr-2 rounded text-primary focus:ring-primary">
                            <span class="text-sm font-semibold text-gray-700">
                                <i class="fas fa-handshake mr-1 text-primary"></i>
                                Es Préstamo a Socio
                            </span>
                        </label>
                        @error('es_prestamo_socio')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- IVA Desglosado -->
                    <div>
                        <label class="flex items-center cursor-pointer mb-2">
                            <input type="checkbox" name="iva_desglosado" id="iva_desglosado" value="1" {{ old('iva_desglosado') ? 'checked' : '' }}
                                class="mr-2 rounded text-primary focus:ring-primary">
                            <span class="text-sm font-semibold text-gray-700">
                                <i class="fas fa-receipt mr-1 text-primary"></i>
                                Tiene IVA Desglosado (16%)
                            </span>
                        </label>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            El monto incluye IVA. Se calculará automáticamente el monto neto y el IVA.
                        </p>
                        @error('iva_desglosado')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Columna Derecha: Cobro de Rentas -->
                <div class="space-y-4">
                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wide mb-4 flex items-center">
                        <i class="fas fa-building mr-2 text-primary"></i>
                        Cobro de Rentas
                    </h4>

                    <!-- Cliente -->
                    <div>
                        <label for="cliente" class="block text-sm font-semibold text-gray-700 mb-2">
                            Cliente
                        </label>
                        <input type="text" name="cliente" id="cliente" value="{{ old('cliente') }}" maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('cliente') border-red-500 @enderror"
                            placeholder="Nombre del cliente">
                        @error('cliente')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Inmueble -->
                    <div>
                        <label for="inmueble" class="block text-sm font-semibold text-gray-700 mb-2">
                            Inmueble
                        </label>
                        <input type="text" name="inmueble" id="inmueble" value="{{ old('inmueble') }}" maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('inmueble') border-red-500 @enderror"
                            placeholder="Nombre o dirección del inmueble">
                        @error('inmueble')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Oficina/Local -->
                    <div>
                        <label for="oficina_local" class="block text-sm font-semibold text-gray-700 mb-2">
                            Oficina / Local
                        </label>
                        <input type="text" name="oficina_local" id="oficina_local" value="{{ old('oficina_local') }}" maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('oficina_local') border-red-500 @enderror"
                            placeholder="Número de oficina o local">
                        @error('oficina_local')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Método de Pago -->
                    <div>
                        <label for="metodo_pago" class="block text-sm font-semibold text-gray-700 mb-2">
                            Método de Pago
                        </label>
                        <input type="text" name="metodo_pago" id="metodo_pago" value="{{ old('metodo_pago') }}" maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('metodo_pago') border-red-500 @enderror"
                            placeholder="Ej: Transferencia, Efectivo, Cheque">
                        @error('metodo_pago')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Número de Documento -->
                <div>
                    <label for="numero_documento" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-hashtag mr-1 text-primary"></i>
                        Número de Documento
                    </label>
                    <input type="text" name="numero_documento" id="numero_documento" value="{{ old('numero_documento') }}" maxlength="50"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('numero_documento') border-red-500 @enderror"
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
                    <input type="text" name="referencia" id="referencia" value="{{ old('referencia') }}" maxlength="100"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('referencia') border-red-500 @enderror"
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
                <input type="text" name="beneficiario" id="beneficiario" value="{{ old('beneficiario') }}" maxlength="255"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('beneficiario') border-red-500 @enderror"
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
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('observaciones') border-red-500 @enderror"
                    placeholder="Notas adicionales...">{{ old('observaciones') }}</textarea>
                @error('observaciones')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('movimientos.index') }}"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition flex items-center">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                <button type="submit"
                    class="btn-primary flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Movimiento
                </button>
            </div>
        </form>
    </div>

    <!-- Información Adicional -->
    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
        <p class="text-sm text-blue-700">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Nota:</strong> Los movimientos afectarán automáticamente el saldo de la cuenta seleccionada.
            Los cargos disminuyen el saldo y los abonos lo aumentan.
        </p>
    </div>
</div>
@endsection