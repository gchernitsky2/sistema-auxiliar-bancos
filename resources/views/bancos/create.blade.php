@extends('layouts.app-modern')

@section('header', 'Crear Nuevo Banco')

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
                Registrar Nueva Institución Bancaria
            </h3>
        </div>
        
        <form method="POST" action="{{ route('bancos.store') }}" class="p-6 space-y-6">
            @csrf
            
            <!-- Nombre del Banco -->
            <div>
                <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-university mr-1 text-primary"></i>
                    Nombre del Banco *
                </label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('nombre') border-red-500 @enderror"
                    placeholder="Ej: BBVA México">
                @error('nombre')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Código -->
                <div>
                    <label for="codigo" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-barcode mr-1 text-primary"></i>
                        Código
                    </label>
                    <input type="text" name="codigo" id="codigo" value="{{ old('codigo') }}" maxlength="20"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('codigo') border-red-500 @enderror"
                        placeholder="Código del banco">
                    @error('codigo')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- SWIFT -->
                <div>
                    <label for="swift" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-globe mr-1 text-primary"></i>
                        Código SWIFT
                    </label>
                    <input type="text" name="swift" id="swift" value="{{ old('swift') }}" maxlength="20"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('swift') border-red-500 @enderror"
                        placeholder="Ej: BCMRMXMM">
                    @error('swift')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Dirección -->
            <div>
                <label for="direccion" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-map-marker-alt mr-1 text-primary"></i>
                    Dirección
                </label>
                <input type="text" name="direccion" id="direccion" value="{{ old('direccion') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('direccion') border-red-500 @enderror"
                    placeholder="Dirección de la sucursal principal">
                @error('direccion')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Teléfono -->
                <div>
                    <label for="telefono" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-phone mr-1 text-primary"></i>
                        Teléfono
                    </label>
                    <input type="text" name="telefono" id="telefono" value="{{ old('telefono') }}" maxlength="30"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('telefono') border-red-500 @enderror"
                        placeholder="Ej: 55-1234-5678">
                    @error('telefono')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-1 text-primary"></i>
                        Email
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('email') border-red-500 @enderror"
                        placeholder="contacto@banco.com">
                    @error('email')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Sitio Web -->
            <div>
                <label for="sitio_web" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-link mr-1 text-primary"></i>
                    Sitio Web
                </label>
                <input type="url" name="sitio_web" id="sitio_web" value="{{ old('sitio_web') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition @error('sitio_web') border-red-500 @enderror"
                    placeholder="https://www.banco.com">
                @error('sitio_web')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Estado -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-toggle-on mr-1 text-primary"></i>
                    Estado
                </label>
                <div class="flex space-x-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="activo" value="1" {{ old('activo', '1') == '1' ? 'checked' : '' }}
                            class="mr-2 text-green-600 focus:ring-green-500">
                        <span class="text-green-600 font-medium">
                            <i class="fas fa-check-circle mr-1"></i>Activo
                        </span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="activo" value="0" {{ old('activo') == '0' ? 'checked' : '' }}
                            class="mr-2 text-red-600 focus:ring-red-500">
                        <span class="text-red-600 font-medium">
                            <i class="fas fa-times-circle mr-1"></i>Inactivo
                        </span>
                    </label>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('bancos.index') }}"
                    class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition flex items-center text-base font-medium">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                <button type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-gray-900 rounded-lg hover:from-blue-600 hover:to-blue-700 transition flex items-center text-base font-medium shadow-lg">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Banco
                </button>
            </div>
        </form>
    </div>

    <!-- Información Adicional -->
    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
        <p class="text-sm text-blue-700">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Nota:</strong> Los campos marcados con (*) son obligatorios. La información del banco podrá ser editada posteriormente.
        </p>
    </div>
</div>
@endsection