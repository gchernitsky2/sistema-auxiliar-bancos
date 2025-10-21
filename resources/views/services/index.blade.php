@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Gestión de Servicios';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-wrench mr-2" style="color: var(--accent);"></i>
                Servicios y Utilidades
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Administra agua, electricidad, gas, internet y otros servicios
            </p>
        </div>
        <div>
            <a href="{{ route('services.create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nuevo Servicio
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
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Servicios</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: var(--text-primary);">
                        {{ $estadisticas['total'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #6366f1, #4f46e5); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-wrench" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Activos</p>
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
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Costo Mensual</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">
                        ${{ number_format($estadisticas['total_monthly_cost'], 2) }}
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
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Facturas Pendientes</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #f59e0b;">
                        {{ $estadisticas['unpaid_bills'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-file-invoice-dollar" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Monto Pendiente</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #ef4444;">
                        ${{ number_format($estadisticas['unpaid_amount'], 2) }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #ef4444, #dc2626); width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exclamation-triangle" style="color: white; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Type Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="gray-card">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="background: linear-gradient(135deg, #06b6d4, #0891b2); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tint" style="color: white; font-size: 1.25rem;"></i>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Agua</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">
                        {{ $estadisticas['water'] }}
                    </p>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-bolt" style="color: white; font-size: 1.25rem;"></i>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Electricidad</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">
                        {{ $estadisticas['electricity'] }}
                    </p>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="background: linear-gradient(135deg, #ef4444, #dc2626); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-fire" style="color: white; font-size: 1.25rem;"></i>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Gas</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">
                        {{ $estadisticas['gas'] }}
                    </p>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-wifi" style="color: white; font-size: 1.25rem;"></i>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Internet</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">
                        {{ $estadisticas['internet'] }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Table -->
    <div class="gray-card">
        @if($services->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Propiedad</th>
                            <th>Proveedor</th>
                            <th>Cuenta #</th>
                            <th>Costo Base</th>
                            <th>Ciclo Facturación</th>
                            <th>Última Lectura</th>
                            <th>Facturas Pendientes</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $service)
                            <tr>
                                <td>
                                    @if($service->service_type == 'water')
                                        <span style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-tint" style="color: #06b6d4;"></i>
                                            <span style="font-weight: 500;">Agua</span>
                                        </span>
                                    @elseif($service->service_type == 'electricity')
                                        <span style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-bolt" style="color: #f59e0b;"></i>
                                            <span style="font-weight: 500;">Electricidad</span>
                                        </span>
                                    @elseif($service->service_type == 'gas')
                                        <span style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-fire" style="color: #ef4444;"></i>
                                            <span style="font-weight: 500;">Gas</span>
                                        </span>
                                    @elseif($service->service_type == 'internet')
                                        <span style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-wifi" style="color: #8b5cf6;"></i>
                                            <span style="font-weight: 500;">Internet</span>
                                        </span>
                                    @else
                                        <span class="badge-gray">{{ ucfirst($service->service_type) }}</span>
                                    @endif
                                </td>
                                <td>{{ $service->propiedad->nombre ?? 'N/A' }}</td>
                                <td style="font-weight: 500;">{{ $service->provider_name }}</td>
                                <td style="font-family: monospace;">{{ $service->account_number }}</td>
                                <td style="font-weight: 600; color: var(--text-primary);">
                                    ${{ number_format($service->monthly_base_cost ?? 0, 2) }}
                                </td>
                                <td>
                                    <span class="badge-info">
                                        {{ ucfirst($service->billing_cycle) }}
                                    </span>
                                </td>
                                <td>
                                    @if($service->last_reading)
                                        <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                            <span style="font-weight: 500;">{{ $service->last_reading->current_reading }} {{ $service->last_reading->unit }}</span>
                                            <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $service->last_reading->reading_date->format('d/m/Y') }}</span>
                                        </div>
                                    @else
                                        <span style="color: var(--text-muted);">Sin lecturas</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $unpaidCount = $service->bills->where('status', 'unpaid')->count();
                                        $unpaidAmount = $service->bills->where('status', 'unpaid')->sum('total_amount');
                                    @endphp
                                    @if($unpaidCount > 0)
                                        <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                            <span class="badge-warning">{{ $unpaidCount }} factura(s)</span>
                                            <span style="font-size: 0.875rem; font-weight: 600; color: #ef4444;">${{ number_format($unpaidAmount, 2) }}</span>
                                        </div>
                                    @else
                                        <span class="badge-success">Al día</span>
                                    @endif
                                </td>
                                <td>
                                    @if($service->status == 'active')
                                        <span class="badge-success">Activo</span>
                                    @elseif($service->status == 'suspended')
                                        <span class="badge-warning">Suspendido</span>
                                    @elseif($service->status == 'cancelled')
                                        <span class="badge-danger">Cancelado</span>
                                    @else
                                        <span class="badge-gray">{{ ucfirst($service->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('services.show', $service->id) }}" class="btn-icon" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('services.edit', $service->id) }}" class="btn-icon" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('services.destroy', $service->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar este servicio?')">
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
                <i class="fas fa-wrench" style="font-size: 4rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted); font-size: 1.125rem;">No hay servicios registrados</p>
                <a href="{{ route('services.create') }}" class="btn-gray mt-4" style="display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primer Servicio
                </a>
            </div>
        @endif
    </div>
@endsection
