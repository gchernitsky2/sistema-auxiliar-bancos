@extends('layouts.app-gray')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-user-plus mr-2" style="color: var(--accent);"></i>
                Nuevo Inquilino
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Registra un nuevo inquilino en el sistema
            </p>
        </div>
        <div>
            <a href="{{ route('inquilinos.index') }}" class="btn-gray-outline">
                <i class="fas fa-arrow-left mr-2"></i>
                Volver
            </a>
        </div>
    </div>

    <div class="gray-card">
        <form action="{{ route('inquilinos.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Propiedad -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Propiedad <span class="text-red-500">*</span>
                    </label>
                    <select name="propiedad_id" required class="input-gray">
                        <option value="">Seleccione una propiedad</option>
                        @foreach($propiedades as $propiedad)
                            <option value="{{ $propiedad->id }}">{{ $propiedad->nombre }} - {{ $propiedad->direccion }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Nombre -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Nombre <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nombre" required class="input-gray" placeholder="Nombre del inquilino">
                </div>

                <!-- Apellido -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Apellido <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="apellido" required class="input-gray" placeholder="Apellido del inquilino">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Email
                    </label>
                    <input type="email" name="email" class="input-gray" placeholder="correo@ejemplo.com">
                </div>

                <!-- Teléfono -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Teléfono
                    </label>
                    <input type="text" name="telefono" class="input-gray" placeholder="555-123-4567">
                </div>

                <!-- Teléfono de Emergencia -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Teléfono de Emergencia
                    </label>
                    <input type="text" name="telefono_emergencia" class="input-gray" placeholder="555-987-6543">
                </div>

                <!-- Estado -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Estado <span class="text-red-500">*</span>
                    </label>
                    <select name="estado" required class="input-gray">
                        <option value="activo">Activo</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>

                <!-- Estado de Pago -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Estado de Pago <span class="text-red-500">*</span>
                    </label>
                    <select name="estado_pago" required class="input-gray">
                        <option value="al_corriente">Al Corriente</option>
                        <option value="atrasado">Atrasado</option>
                        <option value="pendiente">Pendiente</option>
                    </select>
                </div>

                <!-- Fecha Inicio -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Fecha de Inicio <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="fecha_inicio" required class="input-gray">
                </div>

                <!-- Fecha Fin -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Fecha de Fin
                    </label>
                    <input type="date" name="fecha_fin" class="input-gray">
                </div>

                <!-- Renta Mensual -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Renta Mensual <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="renta_mensual" required step="0.01" class="input-gray" placeholder="0.00">
                </div>

                <!-- Depósito -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Depósito
                    </label>
                    <input type="number" name="deposito" step="0.01" class="input-gray" placeholder="0.00">
                </div>

                <!-- Día de Pago -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Día de Pago del Mes
                    </label>
                    <input type="number" name="dia_pago" min="1" max="31" value="1" class="input-gray" placeholder="1-31">
                </div>

                <!-- Referencia 1 -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Referencia Personal 1
                    </label>
                    <input type="text" name="referencia_1" class="input-gray" placeholder="Nombre y teléfono">
                </div>

                <!-- Referencia 2 -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Referencia Personal 2
                    </label>
                    <input type="text" name="referencia_2" class="input-gray" placeholder="Nombre y teléfono">
                </div>

                <!-- Notas -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Notas
                    </label>
                    <textarea name="notas" rows="3" class="input-gray" placeholder="Notas adicionales sobre el inquilino..."></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('inquilinos.index') }}" class="btn-gray-outline">
                    Cancelar
                </a>
                <button type="submit" class="btn-gray">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Inquilino
                </button>
            </div>
        </form>
    </div>
@endsection
