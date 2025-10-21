@extends('layouts.app-modern')

@section('header', 'Registrar Pago por Realizar')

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
                <i class="fas fa-file-invoice-dollar mr-3"></i>
                Nuevo Pago por Realizar
            </h3>
        </div>

        <form method="POST" action="{{ route('pagos-por-realizar.store') }}" class="p-6 space-y-6">
            @csrf

            <!-- Información Principal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Concepto -->
                <div class="md:col-span-2">
                    <label for="concepto" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-file-alt mr-2 text-blue-600"></i>
                        Concepto *
                    </label>
                    <input type="text" name="concepto" id="concepto" value="{{ old('concepto') }}" required maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('concepto') border-red-500 @enderror"
                        placeholder="Descripción breve del pago a realizar">
                    @error('concepto')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Beneficiario -->
                <div>
                    <label for="beneficiario" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-purple-600"></i>
                        Beneficiario *
                    </label>
                    <input type="text" name="beneficiario" id="beneficiario" value="{{ old('beneficiario') }}" required maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('beneficiario') border-red-500 @enderror"
                        placeholder="Nombre del beneficiario">
                    @error('beneficiario')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Monto -->
                <div>
                    <label for="monto" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-dollar-sign mr-2 text-indigo-600"></i>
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

                <!-- Fecha de Vencimiento -->
                <div>
                    <label for="fecha_vencimiento" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-2 text-indigo-600"></i>
                        Fecha de Vencimiento *
                    </label>
                    <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" value="{{ old('fecha_vencimiento', date('Y-m-d')) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('fecha_vencimiento') border-red-500 @enderror">
                    @error('fecha_vencimiento')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Referencia -->
                <div>
                    <label for="referencia" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-hashtag mr-2 text-indigo-600"></i>
                        Referencia
                    </label>
                    <input type="text" name="referencia" id="referencia" value="{{ old('referencia') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('referencia') border-red-500 @enderror"
                        placeholder="Número de referencia o folio">
                    @error('referencia')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cuenta Bancaria Origen -->
                <div>
                    <label for="cuenta_bancaria_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-university mr-2 text-indigo-600"></i>
                        Cuenta Bancaria Origen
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

                <!-- Cuenta Origen (Texto) -->
                <div>
                    <label for="cuenta_origen" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-credit-card mr-2 text-indigo-600"></i>
                        Cuenta Origen (Alternativa)
                    </label>
                    <input type="text" name="cuenta_origen" id="cuenta_origen" value="{{ old('cuenta_origen') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('cuenta_origen') border-red-500 @enderror"
                        placeholder="Número de cuenta de origen">
                    @error('cuenta_origen')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cuenta Destino -->
                <div>
                    <label for="cuenta_destino" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-wallet mr-2 text-indigo-600"></i>
                        Cuenta Destino
                    </label>
                    <input type="text" name="cuenta_destino" id="cuenta_destino" value="{{ old('cuenta_destino') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('cuenta_destino') border-red-500 @enderror"
                        placeholder="Cuenta donde se realizará el pago">
                    @error('cuenta_destino')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Categoría -->
                <div>
                    <label for="categoria" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2 text-indigo-600"></i>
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
                        <i class="fas fa-folder mr-2 text-indigo-600"></i>
                        Clase
                    </label>
                    <input type="text" name="clase" id="clase" value="{{ old('clase') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('clase') border-red-500 @enderror"
                        placeholder="Clase del pago">
                    @error('clase')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipo de Gasto -->
                <div>
                    <label for="tipo_gasto" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-list mr-2 text-indigo-600"></i>
                        Tipo de Gasto
                    </label>
                    <input type="text" name="tipo_gasto" id="tipo_gasto" value="{{ old('tipo_gasto') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('tipo_gasto') border-red-500 @enderror"
                        placeholder="Tipo de gasto">
                    @error('tipo_gasto')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Método de Pago -->
                <div>
                    <label for="metodo_pago" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-money-check mr-2 text-indigo-600"></i>
                        Método de Pago
                    </label>
                    <input type="text" name="metodo_pago" id="metodo_pago" value="{{ old('metodo_pago') }}" maxlength="255"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('metodo_pago') border-red-500 @enderror"
                        placeholder="Ej: Transferencia, Cheque">
                    @error('metodo_pago')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prioridad -->
                <div>
                    <label for="prioridad" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-exclamation-circle mr-2 text-indigo-600"></i>
                        Prioridad (1-4)
                    </label>
                    <select name="prioridad" id="prioridad"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('prioridad') border-red-500 @enderror">
                        <option value="">Seleccione...</option>
                        <option value="1" {{ old('prioridad') == '1' ? 'selected' : '' }}>1 - Baja</option>
                        <option value="2" {{ old('prioridad') == '2' ? 'selected' : '' }}>2 - Media</option>
                        <option value="3" {{ old('prioridad') == '3' ? 'selected' : '' }}>3 - Alta</option>
                        <option value="4" {{ old('prioridad') == '4' ? 'selected' : '' }}>4 - Urgente</option>
                    </select>
                    @error('prioridad')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Descripción -->
            <div>
                <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left mr-2 text-indigo-600"></i>
                    Descripción
                </label>
                <textarea name="descripcion" id="descripcion" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('descripcion') border-red-500 @enderror"
                    placeholder="Descripción detallada del pago a realizar...">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Opciones Adicionales -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Es Recurrente -->
                <div>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="es_recurrente" id="es_recurrente" value="1" {{ old('es_recurrente') ? 'checked' : '' }}
                            onchange="toggleRecurrencia()"
                            class="mr-2 rounded text-primary focus:ring-primary">
                        <span class="text-sm font-semibold text-gray-700">
                            <i class="fas fa-sync-alt mr-2 text-indigo-600"></i>
                            Es Recurrente
                        </span>
                    </label>
                    @error('es_recurrente')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Requiere Autorización -->
                <div>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="requiere_autorizacion" id="requiere_autorizacion" value="1" {{ old('requiere_autorizacion') ? 'checked' : '' }}
                            class="mr-2 rounded text-primary focus:ring-primary">
                        <span class="text-sm font-semibold text-gray-700">
                            <i class="fas fa-shield-alt mr-2 text-indigo-600"></i>
                            Requiere Autorización
                        </span>
                    </label>
                    @error('requiere_autorizacion')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Campos de Recurrencia (ocultos por defecto) -->
            <div id="campos-recurrencia" class="hidden grid grid-cols-1 md:grid-cols-2 gap-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <!-- Frecuencia -->
                <div>
                    <label for="frecuencia" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt mr-2 text-indigo-600"></i>
                        Frecuencia
                    </label>
                    <select name="frecuencia" id="frecuencia"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('frecuencia') border-red-500 @enderror">
                        <option value="">Seleccione...</option>
                        <option value="semanal" {{ old('frecuencia') == 'semanal' ? 'selected' : '' }}>Semanal</option>
                        <option value="quincenal" {{ old('frecuencia') == 'quincenal' ? 'selected' : '' }}>Quincenal</option>
                        <option value="mensual" {{ old('frecuencia') == 'mensual' ? 'selected' : '' }}>Mensual</option>
                        <option value="bimestral" {{ old('frecuencia') == 'bimestral' ? 'selected' : '' }}>Bimestral</option>
                        <option value="trimestral" {{ old('frecuencia') == 'trimestral' ? 'selected' : '' }}>Trimestral</option>
                        <option value="semestral" {{ old('frecuencia') == 'semestral' ? 'selected' : '' }}>Semestral</option>
                        <option value="anual" {{ old('frecuencia') == 'anual' ? 'selected' : '' }}>Anual</option>
                    </select>
                    @error('frecuencia')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Próxima Fecha -->
                <div>
                    <label for="proxima_fecha" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-clock mr-2 text-indigo-600"></i>
                        Próxima Fecha
                    </label>
                    <input type="date" name="proxima_fecha" id="proxima_fecha" value="{{ old('proxima_fecha') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('proxima_fecha') border-red-500 @enderror">
                    @error('proxima_fecha')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Notas -->
            <div>
                <label for="notas" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-sticky-note mr-2 text-indigo-600"></i>
                    Notas
                </label>
                <textarea name="notas" id="notas" rows="2"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('notas') border-red-500 @enderror"
                    placeholder="Notas adicionales...">{{ old('notas') }}</textarea>
                @error('notas')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Instrucciones de Pago -->
            <div>
                <label for="instrucciones_pago" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-clipboard-list mr-2 text-indigo-600"></i>
                    Instrucciones de Pago
                </label>
                <textarea name="instrucciones_pago" id="instrucciones_pago" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('instrucciones_pago') border-red-500 @enderror"
                    placeholder="Instrucciones específicas para realizar el pago...">{{ old('instrucciones_pago') }}</textarea>
                @error('instrucciones_pago')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('pagos-por-realizar.index') }}"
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

<script>
function toggleRecurrencia() {
    const checkbox = document.getElementById('es_recurrente');
    const camposRecurrencia = document.getElementById('campos-recurrencia');

    if (checkbox.checked) {
        camposRecurrencia.classList.remove('hidden');
    } else {
        camposRecurrencia.classList.add('hidden');
    }
}

// Inicializar al cargar la página si ya está marcado
document.addEventListener('DOMContentLoaded', function() {
    toggleRecurrencia();
});
</script>
@endsection
