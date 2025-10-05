@extends('layouts.app-gray')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-building mr-2" style="color: var(--accent);"></i>
                Nueva Propiedad
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Registra una nueva propiedad en el sistema
            </p>
        </div>
        <div>
            <a href="{{ route('propiedades.index') }}" class="btn-gray-outline">
                <i class="fas fa-arrow-left mr-2"></i>
                Volver
            </a>
        </div>
    </div>

    <div class="gray-card">
        <form action="{{ route('propiedades.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nombre -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Nombre de la Propiedad <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nombre" required class="input-gray" placeholder="Ej: Departamento Centro #123">
                </div>

                <!-- Dirección -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Dirección <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="direccion" required class="input-gray" placeholder="Calle, número, colonia">
                </div>

                <!-- Ciudad -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Ciudad
                    </label>
                    <input type="text" name="ciudad" class="input-gray" placeholder="Ciudad">
                </div>

                <!-- Estado -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Estado
                    </label>
                    <input type="text" name="estado" class="input-gray" placeholder="Estado">
                </div>

                <!-- Código Postal -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Código Postal
                    </label>
                    <input type="text" name="codigo_postal" class="input-gray" placeholder="00000">
                </div>

                <!-- Tipo -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Tipo de Propiedad <span class="text-red-500">*</span>
                    </label>
                    <select name="tipo" required class="input-gray">
                        <option value="departamento">Departamento</option>
                        <option value="casa">Casa</option>
                        <option value="oficina">Oficina</option>
                        <option value="local_comercial">Local Comercial</option>
                        <option value="terreno">Terreno</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>

                <!-- Estado de Ocupación -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Estado de Ocupación <span class="text-red-500">*</span>
                    </label>
                    <select name="estado_ocupacion" required class="input-gray">
                        <option value="disponible">Disponible</option>
                        <option value="ocupada">Ocupada</option>
                        <option value="mantenimiento">Mantenimiento</option>
                        <option value="reservada">Reservada</option>
                    </select>
                </div>

                <!-- Habitaciones -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Habitaciones
                    </label>
                    <input type="number" name="habitaciones" min="0" class="input-gray" placeholder="Número de habitaciones">
                </div>

                <!-- Baños -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Baños
                    </label>
                    <input type="number" name="banos" min="0" class="input-gray" placeholder="Número de baños">
                </div>

                <!-- Metros Cuadrados -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Metros Cuadrados
                    </label>
                    <input type="number" name="metros_cuadrados" step="0.01" class="input-gray" placeholder="0.00">
                </div>

                <!-- Precio Renta -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Precio de Renta Mensual
                    </label>
                    <input type="number" name="precio_renta" step="0.01" class="input-gray" placeholder="0.00">
                </div>

                <!-- Precio Venta -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Precio de Venta
                    </label>
                    <input type="number" name="precio_venta" step="0.01" class="input-gray" placeholder="0.00">
                </div>

                <!-- Fecha Adquisición -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Fecha de Adquisición
                    </label>
                    <input type="date" name="fecha_adquisicion" class="input-gray">
                </div>

                <!-- Valor Catastral -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Valor Catastral
                    </label>
                    <input type="number" name="valor_catastral" step="0.01" class="input-gray" placeholder="0.00">
                </div>

                <!-- Descripción -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Descripción
                    </label>
                    <textarea name="descripcion" rows="3" class="input-gray" placeholder="Descripción detallada de la propiedad..."></textarea>
                </div>

                <!-- Notas -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Notas
                    </label>
                    <textarea name="notas" rows="3" class="input-gray" placeholder="Notas adicionales..."></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('propiedades.index') }}" class="btn-gray-outline">
                    Cancelar
                </a>
                <button type="submit" class="btn-gray">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Propiedad
                </button>
            </div>
        </form>
    </div>
@endsection
