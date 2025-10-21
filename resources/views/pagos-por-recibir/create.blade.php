@extends('layouts.app-modern')

@section('header', 'Registrar Pago por Recibir')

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
                <i class="fas fa-money-bill-wave mr-3"></i>
                Nuevo Pago por Recibir
            </h3>
        </div>

        <form method="POST" action="{{ route('pagos-por-recibir.store') }}" class="p-6 space-y-6">
            @csrf

            <!-- Información Principal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Concepto -->
                <div class="md:col-span-2">
                    <label for="concepto" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-file-alt mr-1 text-primary"></i>
                        Concepto *
                    </label>
                    <input type="text" name="concepto" id="concepto" value="{{ old('concepto') }}" required maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('concepto') border-red-500 @enderror"
                        placeholder="Descripción breve del pago a recibir">
                    @error('concepto')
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

                <!-- Fecha Esperada -->
                <div>
                    <label for="fecha_esperada" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-1 text-primary"></i>
                        Fecha Esperada *
                    </label>
                    <input type="date" name="fecha_esperada" id="fecha_esperada" value="{{ old('fecha_esperada', date('Y-m-d')) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('fecha_esperada') border-red-500 @enderror">
                    @error('fecha_esperada')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cliente -->
                <div>
                    <label for="cliente" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-1 text-primary"></i>
                        Cliente
                    </label>
                    <input type="text" name="cliente" id="cliente" value="{{ old('cliente') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('cliente') border-red-500 @enderror"
                        placeholder="Nombre del cliente">
                    @error('cliente')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Propiedad -->
                <div>
                    <label for="propiedad" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-building mr-1 text-primary"></i>
                        Propiedad
                    </label>
                    <input type="text" name="propiedad" id="propiedad" value="{{ old('propiedad') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('propiedad') border-red-500 @enderror"
                        placeholder="Nombre o dirección de la propiedad">
                    @error('propiedad')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Referencia -->
                <div>
                    <label for="referencia" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-hashtag mr-1 text-primary"></i>
                        Referencia
                    </label>
                    <input type="text" name="referencia" id="referencia" value="{{ old('referencia') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('referencia') border-red-500 @enderror"
                        placeholder="Número de referencia o folio">
                    @error('referencia')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cuenta Bancaria -->
                <div>
                    <label for="cuenta_bancaria_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-university mr-1 text-primary"></i>
                        Cuenta Bancaria
                    </label>
                    <select name="cuenta_bancaria_id" id="cuenta_bancaria_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('cuenta_bancaria_id') border-red-500 @enderror">
                        <option value="">Seleccione una cuenta</option>
                        @foreach($cuentasBancarias as $cuenta)
                            <option value="{{ $cuenta->id }}" {{ old('cuenta_bancaria_id') == $cuenta->id ? 'selected' : '' }}>
                                {{ $cuenta->banco->nombre ?? 'Sin banco' }} - {{ $cuenta->numero_cuenta }}
                            </option>
                        @endforeach
                    </select>
                    @error('cuenta_bancaria_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cuenta Destino -->
                <div>
                    <label for="cuenta_destino" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-credit-card mr-1 text-primary"></i>
                        Cuenta Destino
                    </label>
                    <input type="text" name="cuenta_destino" id="cuenta_destino" value="{{ old('cuenta_destino') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('cuenta_destino') border-red-500 @enderror"
                        placeholder="Cuenta donde se recibirá el pago">
                    @error('cuenta_destino')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Categoría -->
                <div>
                    <label for="categoria" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-tag mr-1 text-primary"></i>
                        Categoría
                    </label>
                    <input type="text" name="categoria" id="categoria" value="{{ old('categoria') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('categoria') border-red-500 @enderror"
                        placeholder="Categoría del pago">
                    @error('categoria')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Clase -->
                <div>
                    <label for="clase" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-folder mr-1 text-primary"></i>
                        Clase
                    </label>
                    <input type="text" name="clase" id="clase" value="{{ old('clase') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('clase') border-red-500 @enderror"
                        placeholder="Clase del pago">
                    @error('clase')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prioridad -->
                <div>
                    <label for="prioridad" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-exclamation-circle mr-1 text-primary"></i>
                        Prioridad (1-5)
                    </label>
                    <select name="prioridad" id="prioridad"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('prioridad') border-red-500 @enderror">
                        <option value="">Seleccione...</option>
                        <option value="1" {{ old('prioridad') == '1' ? 'selected' : '' }}>1 - Muy Baja</option>
                        <option value="2" {{ old('prioridad') == '2' ? 'selected' : '' }}>2 - Baja</option>
                        <option value="3" {{ old('prioridad') == '3' ? 'selected' : '' }}>3 - Media</option>
                        <option value="4" {{ old('prioridad') == '4' ? 'selected' : '' }}>4 - Alta</option>
                        <option value="5" {{ old('prioridad') == '5' ? 'selected' : '' }}>5 - Muy Alta</option>
                    </select>
                    @error('prioridad')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Descripción -->
            <div>
                <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left mr-1 text-primary"></i>
                    Descripción
                </label>
                <textarea name="descripcion" id="descripcion" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('descripcion') border-red-500 @enderror"
                    placeholder="Descripción detallada del pago a recibir...">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Notas -->
            <div>
                <label for="notas" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-sticky-note mr-1 text-primary"></i>
                    Notas
                </label>
                <textarea name="notas" id="notas" rows="2"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('notas') border-red-500 @enderror"
                    placeholder="Notas adicionales...">{{ old('notas') }}</textarea>
                @error('notas')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Instrucciones de Depósito -->
            <div>
                <label for="instrucciones_deposito" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-clipboard-list mr-1 text-primary"></i>
                    Instrucciones de Depósito
                </label>
                <textarea name="instrucciones_deposito" id="instrucciones_deposito" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('instrucciones_deposito') border-red-500 @enderror"
                    placeholder="Instrucciones específicas para el depósito...">{{ old('instrucciones_deposito') }}</textarea>
                @error('instrucciones_deposito')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('pagos-por-recibir.index') }}"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition flex items-center">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                <button type="submit"
                    class="btn-primary flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Pago
                </button>
            </div>
        </form>
    </div>

    <!-- Información Adicional -->
    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
        <p class="text-sm text-blue-700">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Nota:</strong> El pago se registrará con estado "Pendiente" y el monto pendiente será igual al monto total.
        </p>
    </div>
</div>
@endsection
