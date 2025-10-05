@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Gestión de Inquilinos';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-users mr-2" style="color: var(--accent);"></i>
                Inquilinos
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Administra todos los inquilinos del sistema
            </p>
        </div>
        <div>
            <a href="{{ route('inquilinos.create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nuevo Inquilino
            </a>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Inquilinos</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: var(--text-primary);">
                        {{ $estadisticas['total'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, var(--accent), var(--accent-dark)); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-users" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Activos</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #10b981;">
                        {{ $estadisticas['activos'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #10b981, #059669); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user-check" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Al Corriente</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #3b82f6;">
                        {{ $estadisticas['al_corriente'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-check-circle" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Atrasados</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #ef4444;">
                        {{ $estadisticas['atrasados'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #ef4444, #dc2626); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exclamation-circle" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="gray-card">
        @if($inquilinos->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Propiedad</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Renta Mensual</th>
                            <th>Estado</th>
                            <th>Estado de Pago</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inquilinos as $inquilino)
                            <tr>
                                <td>{{ $inquilino->id }}</td>
                                <td style="font-weight: 500;">{{ $inquilino->nombre_completo }}</td>
                                <td>
                                    @if($inquilino->propiedad)
                                        <span class="badge-gray">{{ $inquilino->propiedad->nombre }}</span>
                                    @else
                                        <span style="color: var(--text-muted);">Sin propiedad</span>
                                    @endif
                                </td>
                                <td>{{ $inquilino->email ?? 'N/A' }}</td>
                                <td>{{ $inquilino->telefono ?? 'N/A' }}</td>
                                <td style="font-weight: 600; color: var(--text-primary);">
                                    ${{ number_format($inquilino->renta_mensual, 2) }}
                                </td>
                                <td>
                                    @if($inquilino->estado == 'activo')
                                        <span class="badge-success">Activo</span>
                                    @elseif($inquilino->estado == 'pendiente')
                                        <span class="badge-warning">Pendiente</span>
                                    @else
                                        <span class="badge-gray">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    @if($inquilino->estado_pago == 'al_corriente')
                                        <span class="badge-success">Al corriente</span>
                                    @elseif($inquilino->estado_pago == 'atrasado')
                                        <span class="badge-danger">Atrasado</span>
                                    @else
                                        <span class="badge-warning">Pendiente</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('inquilinos.show', $inquilino->id) }}" class="btn-icon" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('inquilinos.edit', $inquilino->id) }}" class="btn-icon" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('inquilinos.destroy', $inquilino->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar este inquilino?')">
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
                <i class="fas fa-users" style="font-size: 4rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted); font-size: 1.125rem;">No hay inquilinos registrados</p>
                <a href="{{ route('inquilinos.create') }}" class="btn-gray mt-4" style="display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primer Inquilino
                </a>
            </div>
        @endif
    </div>
@endsection
