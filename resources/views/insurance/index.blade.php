@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Gestión de Seguros';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-shield-alt mr-2" style="color: var(--accent);"></i>
                Pólizas de Seguro
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Administra todas las pólizas de seguro y reclamos
            </p>
        </div>
        <div>
            <a href="{{ route('insurance.create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nueva Póliza
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="gray-card mb-6" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
                <p style="margin: 0;">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Pólizas</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: var(--text-primary);">
                        {{ $estadisticas['total'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #6366f1, #4f46e5); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-shield-alt" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Activas</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #10b981;">
                        {{ $estadisticas['active'] }}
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
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Por Vencer</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #f59e0b;">
                        {{ $estadisticas['expiring'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exclamation-triangle" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Vencidas</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #ef4444;">
                        {{ $estadisticas['expired'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #ef4444, #dc2626); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-times-circle" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Cobertura Total</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">
                        ${{ number_format($estadisticas['total_coverage'], 2) }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-dollar-sign" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Prima Total</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">
                        ${{ number_format($estadisticas['total_premium'], 2) }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #06b6d4, #0891b2); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-money-bill-wave" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pólizas Table -->
    <div class="gray-card">
        @if($insurances->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>Póliza #</th>
                            <th>Propiedad</th>
                            <th>Compañía</th>
                            <th>Tipo</th>
                            <th>Cobertura</th>
                            <th>Prima</th>
                            <th>Frecuencia</th>
                            <th>Vencimiento</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($insurances as $insurance)
                            <tr>
                                <td style="font-weight: 600; color: var(--text-primary);">
                                    {{ $insurance->policy_number }}
                                </td>
                                <td>{{ $insurance->propiedad->nombre ?? 'N/A' }}</td>
                                <td>{{ $insurance->insurance_company }}</td>
                                <td>
                                    <span class="badge-gray">
                                        {{ ucfirst(str_replace('_', ' ', $insurance->policy_type)) }}
                                    </span>
                                </td>
                                <td style="font-weight: 600; color: var(--text-primary);">
                                    ${{ number_format($insurance->coverage_amount, 2) }}
                                </td>
                                <td style="font-weight: 500;">
                                    ${{ number_format($insurance->premium_amount, 2) }}
                                </td>
                                <td>
                                    <span class="badge-info">
                                        {{ ucfirst($insurance->payment_frequency) }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                        <span style="font-weight: 500;">
                                            {{ $insurance->expiry_date->format('d/m/Y') }}
                                        </span>
                                        @if($insurance->is_expired)
                                            <span class="badge-danger" style="font-size: 0.75rem;">
                                                Vencida
                                            </span>
                                        @elseif($insurance->is_expiring)
                                            <span class="badge-warning" style="font-size: 0.75rem;">
                                                {{ abs($insurance->days_until_expiry) }} días
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($insurance->status == 'active')
                                        <span class="badge-success">Activa</span>
                                    @elseif($insurance->status == 'expired')
                                        <span class="badge-danger">Vencida</span>
                                    @elseif($insurance->status == 'cancelled')
                                        <span class="badge-gray">Cancelada</span>
                                    @else
                                        <span class="badge-gray">{{ ucfirst($insurance->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('insurance.show', $insurance->id) }}" class="btn-icon" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('insurance.edit', $insurance->id) }}" class="btn-icon" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('insurance.destroy', $insurance->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar esta póliza?')">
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
                <i class="fas fa-shield-alt" style="font-size: 4rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted); font-size: 1.125rem;">No hay pólizas de seguro registradas</p>
                <a href="{{ route('insurance.create') }}" class="btn-gray mt-4" style="display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primera Póliza
                </a>
            </div>
        @endif
    </div>
@endsection
