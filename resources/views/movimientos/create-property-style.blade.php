@extends('layouts.app-modern')

@section('header', 'Registrar Pago')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header Property Sync Style -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Registrar Nuevo Pago</h1>
            <p class="text-gray-600">Complete la información del movimiento bancario</p>
        </div>

        <!-- Formulario con diseño Property Sync -->
        <form action="{{ route('movimientos.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Tarjeta Principal - Información Básica -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-l-4 border-blue-500">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-info-circle mr-3"></i>
                        Información Básica
                    </h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Tipo de Movimiento -->
                    <div class="col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tipo de Movimiento
                        </label>
                        <div class="grid grid-cols-3 gap-4">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="tipo" value="ingreso" class="peer sr-only" required>
                                <div class="bg-white border-2 border-gray-200 rounded-xl p-4 text-center peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-green-300 transition-all">
                                    <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-green-100 flex items-center justify-center peer-checked:bg-green-500">
                                        <i class="fas fa-arrow-down text-green-600 text-xl peer-checked:text-white"></i>
                                    </div>
                                    <span class="font-semibold text-gray-700">Ingreso</span>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="tipo" value="egreso" class="peer sr-only">
                                <div class="bg-white border-2 border-gray-200 rounded-xl p-4 text-center peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300 transition-all">
                                    <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-red-100 flex items-center justify-center peer-checked:bg-red-500">
                                        <i class="fas fa-arrow-up text-red-600 text-xl peer-checked:text-white"></i>
                                    </div>
                                    <span class="font-semibold text-gray-700">Egreso</span>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="tipo" value="transferencia" class="peer sr-only">
                                <div class="bg-white border-2 border-gray-200 rounded-xl p-4 text-center peer-checked:border-purple-500 peer-checked:bg-purple-50 hover:border-purple-300 transition-all">
                                    <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-purple-100 flex items-center justify-center peer-checked:bg-purple-500">
                                        <i class="fas fa-exchange-alt text-purple-600 text-xl peer-checked:text-white"></i>
                                    </div>
                                    <span class="font-semibold text-gray-700">Transferencia</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Cuenta Bancaria -->
                    <div>
                        <label for="cuenta_bancaria_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-university mr-2 text-blue-500"></i>
                            Cuenta Bancaria
                        </label>
                        <select id="cuenta_bancaria_id" name="cuenta_bancaria_id" required
                            class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
                            <option value="">Seleccionar cuenta...</option>
                            @foreach($cuentas as $cuenta)
                                <option value="{{ $cuenta->id }}">
                                    {{ $cuenta->banco->nombre }} - {{ $cuenta->numero_cuenta }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Fecha -->
                    <div>
                        <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-2 text-blue-500"></i>
                            Fecha
                        </label>
                        <input type="date" id="fecha" name="fecha" value="{{ date('Y-m-d') }}" required
                            class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
                    </div>

                    <!-- Monto -->
                    <div>
                        <label for="monto" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-dollar-sign mr-2 text-blue-500"></i>
                            Monto
                        </label>
                        <input type="number" id="monto" name="monto" step="0.01" placeholder="0.00" required
                            class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
                    </div>

                    <!-- Referencia -->
                    <div>
                        <label for="referencia" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-hashtag mr-2 text-blue-500"></i>
                            Referencia
                        </label>
                        <input type="text" id="referencia" name="referencia" placeholder="Ej: REF-001"
                            class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Detalles -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-l-4 border-orange-500">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-file-alt mr-3"></i>
                        Detalles del Movimiento
                    </h2>
                </div>
                <div class="p-6 space-y-6">
                    <!-- Concepto -->
                    <div>
                        <label for="concepto" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag mr-2 text-orange-500"></i>
                            Concepto
                        </label>
                        <input type="text" id="concepto" name="concepto" placeholder="Ej: Pago de renta" required
                            class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all">
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-2 text-orange-500"></i>
                            Descripción (Opcional)
                        </label>
                        <textarea id="descripcion" name="descripcion" rows="4" placeholder="Detalles adicionales..."
                            class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all"></textarea>
                    </div>

                    <!-- Categoría -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="categoria" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-folder mr-2 text-orange-500"></i>
                                Categoría
                            </label>
                            <select id="categoria" name="categoria"
                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all">
                                <option value="">Seleccionar...</option>
                                <option value="renta">Renta</option>
                                <option value="mantenimiento">Mantenimiento</option>
                                <option value="servicios">Servicios</option>
                                <option value="otros">Otros</option>
                            </select>
                        </div>

                        <div>
                            <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-check-circle mr-2 text-orange-500"></i>
                                Estado
                            </label>
                            <select id="estado" name="estado"
                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all">
                                <option value="completado">Completado</option>
                                <option value="pendiente">Pendiente</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botones de Acción - Estilo Property Sync -->
            <div class="flex gap-4 justify-end">
                <a href="{{ route('dashboard') }}"
                    class="px-8 py-4 rounded-xl border-2 border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    Cancelar
                </a>
                <button type="submit"
                    class="px-8 py-4 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold hover:from-blue-600 hover:to-blue-700 shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    Guardar Pago
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Animaciones Property Sync */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .bg-white {
        animation: fadeIn 0.5s ease-out;
    }

    /* Efectos hover Property Sync */
    input:focus, select:focus, textarea:focus {
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
</style>
@endsection
