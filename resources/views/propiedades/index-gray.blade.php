@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Gestión de Propiedades';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-building mr-2" style="color: var(--accent);"></i>
                Propiedades
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Administra todas las propiedades del sistema
            </p>
        </div>
        <div>
            <a href="{{ route('propiedades.create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nueva Propiedad
            </a>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Propiedades</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: var(--text-primary);">
                        {{ $estadisticas['total'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, var(--accent), var(--accent-dark)); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-building" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Disponibles</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #10b981;">
                        {{ $estadisticas['disponibles'] }}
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
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Ocupadas</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #3b82f6;">
                        {{ $estadisticas['ocupadas'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-home" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Mantenimiento</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #f59e0b;">
                        {{ $estadisticas['mantenimiento'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tools" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="gray-card">
        @if($propiedades->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Habitaciones</th>
                            <th>Precio Renta</th>
                            <th>Inquilino Actual</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($propiedades as $propiedad)
                            <tr>
                                <td>{{ $propiedad->id }}</td>
                                <td style="font-weight: 500;">{{ $propiedad->nombre }}</td>
                                <td>{{ $propiedad->direccion }}</td>
                                <td>
                                    <span class="badge-gray">
                                        {{ ucfirst(str_replace('_', ' ', $propiedad->tipo)) }}
                                    </span>
                                </td>
                                <td>
                                    @if($propiedad->estado_ocupacion == 'disponible')
                                        <span class="badge-success">Disponible</span>
                                    @elseif($propiedad->estado_ocupacion == 'ocupada')
                                        <span class="badge-info">Ocupada</span>
                                    @elseif($propiedad->estado_ocupacion == 'mantenimiento')
                                        <span class="badge-warning">Mantenimiento</span>
                                    @else
                                        <span class="badge-gray">{{ ucfirst($propiedad->estado_ocupacion) }}</span>
                                    @endif
                                </td>
                                <td>{{ $propiedad->habitaciones ?? 'N/A' }}</td>
                                <td style="font-weight: 600; color: var(--text-primary);">
                                    ${{ number_format($propiedad->precio_renta ?? 0, 2) }}
                                </td>
                                <td>
                                    @if($propiedad->inquilinoActual)
                                        <span class="text-sm" style="color: var(--text-secondary);">
                                            {{ $propiedad->inquilinoActual->nombre_completo }}
                                        </span>
                                    @else
                                        <span class="text-sm" style="color: var(--text-muted);">Sin inquilino</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('propiedades.show', $propiedad->id) }}" class="btn-icon" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('propiedades.edit', $propiedad->id) }}" class="btn-icon" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('propiedades.destroy', $propiedad->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar esta propiedad?')">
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
                <i class="fas fa-building" style="font-size: 4rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted); font-size: 1.125rem;">No hay propiedades registradas</p>
                <a href="{{ route('propiedades.create') }}" class="btn-gray mt-4" style="display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primera Propiedad
                </a>
            </div>
        @endif
    </div>
@endsection
