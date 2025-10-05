@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Gestión de Tareas';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-tasks mr-2" style="color: var(--accent);"></i>
                Tareas
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Administra todas las tareas y mantenimientos
            </p>
        </div>
        <div>
            <a href="{{ route('tareas.create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nueva Tarea
            </a>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Tareas</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: var(--text-primary);">
                        {{ $estadisticas['total'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, var(--accent), var(--accent-dark)); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tasks" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Pendientes</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #f59e0b;">
                        {{ $estadisticas['pendientes'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-clock" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">En Progreso</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #3b82f6;">
                        {{ $estadisticas['en_progreso'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-spinner" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Completadas</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #10b981;">
                        {{ $estadisticas['completadas'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #10b981, #059669); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-check-circle" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Urgentes</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #ef4444;">
                        {{ $estadisticas['urgentes'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #ef4444, #dc2626); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exclamation-triangle" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="gray-card">
        @if($tareas->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Propiedad</th>
                            <th>Tipo</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Asignado a</th>
                            <th>Fecha Vencimiento</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tareas as $tarea)
                            <tr>
                                <td>{{ $tarea->id }}</td>
                                <td style="font-weight: 500;">{{ $tarea->titulo }}</td>
                                <td>
                                    @if($tarea->propiedad)
                                        <span class="badge-gray">{{ $tarea->propiedad->nombre }}</span>
                                    @else
                                        <span style="color: var(--text-muted);">General</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-gray">
                                        {{ ucfirst(str_replace('_', ' ', $tarea->tipo)) }}
                                    </span>
                                </td>
                                <td>
                                    @if($tarea->prioridad == 'urgente')
                                        <span class="badge-danger">Urgente</span>
                                    @elseif($tarea->prioridad == 'alta')
                                        <span class="badge-warning">Alta</span>
                                    @elseif($tarea->prioridad == 'media')
                                        <span class="badge-info">Media</span>
                                    @else
                                        <span class="badge-gray">Baja</span>
                                    @endif
                                </td>
                                <td>
                                    @if($tarea->estado == 'completada')
                                        <span class="badge-success">Completada</span>
                                    @elseif($tarea->estado == 'en_progreso')
                                        <span class="badge-info">En Progreso</span>
                                    @elseif($tarea->estado == 'pendiente')
                                        <span class="badge-warning">Pendiente</span>
                                    @else
                                        <span class="badge-gray">Cancelada</span>
                                    @endif
                                </td>
                                <td>{{ $tarea->asignado_a ?? 'Sin asignar' }}</td>
                                <td>
                                    @if($tarea->fecha_vencimiento)
                                        {{ $tarea->fecha_vencimiento->format('d/m/Y') }}
                                    @else
                                        <span style="color: var(--text-muted);">Sin fecha</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        @if($tarea->estado != 'completada')
                                            <form action="{{ route('tareas.marcar-completada', $tarea->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn-icon" title="Marcar como completada">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('tareas.show', $tarea->id) }}" class="btn-icon" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('tareas.edit', $tarea->id) }}" class="btn-icon" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('tareas.destroy', $tarea->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar esta tarea?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-tasks" style="font-size: 4rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted); font-size: 1.125rem;">No hay tareas registradas</p>
                <a href="{{ route('tareas.create') }}" class="btn-gray mt-4" style="display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primera Tarea
                </a>
            </div>
        @endif
    </div>
@endsection
