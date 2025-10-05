@extends('layouts.app-gray')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-plus-circle mr-2" style="color: var(--accent);"></i>
                Nueva Tarea
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Registra una nueva tarea o mantenimiento
            </p>
        </div>
        <div>
            <a href="{{ route('tareas.index') }}" class="btn-gray-outline">
                <i class="fas fa-arrow-left mr-2"></i>
                Volver
            </a>
        </div>
    </div>

    <div class="gray-card">
        <form action="{{ route('tareas.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Título -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Título de la Tarea <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="titulo" required class="input-gray" placeholder="Ej: Reparar tubería de la cocina">
                </div>

                <!-- Descripción -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Descripción
                    </label>
                    <textarea name="descripcion" rows="3" class="input-gray" placeholder="Descripción detallada de la tarea..."></textarea>
                </div>

                <!-- Propiedad -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Propiedad
                    </label>
                    <select name="propiedad_id" class="input-gray">
                        <option value="">Tarea General (sin propiedad)</option>
                        @foreach($propiedades as $propiedad)
                            <option value="{{ $propiedad->id }}">{{ $propiedad->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tipo -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Tipo de Tarea <span class="text-red-500">*</span>
                    </label>
                    <select name="tipo" required class="input-gray">
                        <option value="mantenimiento">Mantenimiento</option>
                        <option value="reparacion">Reparación</option>
                        <option value="inspeccion">Inspección</option>
                        <option value="limpieza">Limpieza</option>
                        <option value="administrativo">Administrativo</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>

                <!-- Prioridad -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Prioridad <span class="text-red-500">*</span>
                    </label>
                    <select name="prioridad" required class="input-gray">
                        <option value="baja">Baja</option>
                        <option value="media" selected>Media</option>
                        <option value="alta">Alta</option>
                        <option value="urgente">Urgente</option>
                    </select>
                </div>

                <!-- Estado -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Estado <span class="text-red-500">*</span>
                    </label>
                    <select name="estado" required class="input-gray">
                        <option value="pendiente" selected>Pendiente</option>
                        <option value="en_progreso">En Progreso</option>
                        <option value="completada">Completada</option>
                        <option value="cancelada">Cancelada</option>
                    </select>
                </div>

                <!-- Asignado a -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Asignado a
                    </label>
                    <input type="text" name="asignado_a" class="input-gray" placeholder="Nombre de la persona asignada">
                </div>

                <!-- Fecha Inicio -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Fecha de Inicio
                    </label>
                    <input type="date" name="fecha_inicio" class="input-gray">
                </div>

                <!-- Fecha Vencimiento -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Fecha de Vencimiento
                    </label>
                    <input type="date" name="fecha_vencimiento" class="input-gray">
                </div>

                <!-- Costo Estimado -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Costo Estimado
                    </label>
                    <input type="number" name="costo_estimado" step="0.01" class="input-gray" placeholder="0.00">
                </div>

                <!-- Costo Real -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Costo Real
                    </label>
                    <input type="number" name="costo_real" step="0.01" class="input-gray" placeholder="0.00">
                </div>

                <!-- Notas -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Notas Adicionales
                    </label>
                    <textarea name="notas" rows="3" class="input-gray" placeholder="Notas adicionales sobre la tarea..."></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('tareas.index') }}" class="btn-gray-outline">
                    Cancelar
                </a>
                <button type="submit" class="btn-gray">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Tarea
                </button>
            </div>
        </form>
    </div>
@endsection
