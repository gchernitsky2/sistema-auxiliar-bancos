@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Detalle de Póliza';
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('insurance.index') }}" class="btn-icon" style="width: 2.5rem; height: 2.5rem;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-shield-alt mr-2" style="color: var(--accent);"></i>
                        Póliza #{{ $insurance->policy_number }}
                    </h2>
                    <p style="color: var(--text-muted); margin-top: 0.25rem;">
                        {{ $insurance->insurance_company }}
                    </p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('insurance.edit', $insurance->id) }}" class="btn-gray">
                    <i class="fas fa-edit mr-2"></i>
                    Editar
                </a>
                <button onclick="document.getElementById('claim-modal').style.display='flex'" class="btn-gray" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none;">
                    <i class="fas fa-file-medical mr-2"></i>
                    Nuevo Reclamo
                </button>
            </div>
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

    <!-- Status Alert -->
    @if($insurance->is_expired)
        <div class="gray-card mb-6" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-exclamation-circle" style="font-size: 1.5rem;"></i>
                <div>
                    <p style="margin: 0; font-weight: 600;">Póliza Vencida</p>
                    <p style="margin: 0; font-size: 0.875rem; opacity: 0.9;">Esta póliza venció el {{ $insurance->expiry_date->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
    @elseif($insurance->is_expiring)
        <div class="gray-card mb-6" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border: none;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-exclamation-triangle" style="font-size: 1.5rem;"></i>
                <div>
                    <p style="margin: 0; font-weight: 600;">Póliza por Vencer</p>
                    <p style="margin: 0; font-size: 0.875rem; opacity: 0.9;">Esta póliza vence en {{ $insurance->days_until_expiry }} días ({{ $insurance->expiry_date->format('d/m/Y') }})</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Policy Details -->
    <div class="gray-card mb-6">
        <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--border);">
            <i class="fas fa-info-circle mr-2" style="color: var(--accent);"></i>
            Información de la Póliza
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Propiedad</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $insurance->propiedad->nombre ?? 'N/A' }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Tipo de Póliza</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $insurance->policy_type)) }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Estado</p>
                @if($insurance->status == 'active')
                    <span class="badge-success">Activa</span>
                @elseif($insurance->status == 'expired')
                    <span class="badge-danger">Vencida</span>
                @elseif($insurance->status == 'cancelled')
                    <span class="badge-gray">Cancelada</span>
                @else
                    <span class="badge-gray">{{ ucfirst($insurance->status) }}</span>
                @endif
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Monto de Cobertura</p>
                <p style="color: #10b981; font-weight: 700; font-size: 1.25rem;">${{ number_format($insurance->coverage_amount, 2) }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Prima</p>
                <p style="color: var(--text-primary); font-weight: 600; font-size: 1.125rem;">${{ number_format($insurance->premium_amount, 2) }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Frecuencia de Pago</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ ucfirst($insurance->payment_frequency) }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Deducible</p>
                <p style="color: var(--text-primary); font-weight: 600;">${{ number_format($insurance->deductible ?? 0, 2) }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Fecha de Inicio</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $insurance->start_date->format('d/m/Y') }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Fecha de Vencimiento</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $insurance->expiry_date->format('d/m/Y') }}</p>
            </div>

            @if($insurance->renewal_date)
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Fecha de Renovación</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $insurance->renewal_date->format('d/m/Y') }}</p>
            </div>
            @endif

            @if($insurance->agent_name)
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Agente</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $insurance->agent_name }}</p>
            </div>
            @endif

            @if($insurance->agent_contact)
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Contacto del Agente</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $insurance->agent_contact }}</p>
            </div>
            @endif

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Renovación Automática</p>
                <p style="color: var(--text-primary); font-weight: 600;">
                    @if($insurance->auto_renew)
                        <i class="fas fa-check-circle" style="color: #10b981;"></i> Sí
                    @else
                        <i class="fas fa-times-circle" style="color: #ef4444;"></i> No
                    @endif
                </p>
            </div>
        </div>

        @if($insurance->coverage_details)
        <div class="mt-6" style="padding-top: 1.5rem; border-top: 1px solid var(--border);">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Detalles de Cobertura</p>
            <p style="color: var(--text-secondary); line-height: 1.6;">{{ $insurance->coverage_details }}</p>
        </div>
        @endif

        @if($insurance->notes)
        <div class="mt-4">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Notas</p>
            <p style="color: var(--text-secondary); line-height: 1.6;">{{ $insurance->notes }}</p>
        </div>
        @endif
    </div>

    <!-- Claims Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 mb-6">
        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Reclamos</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: var(--text-primary);">
                        {{ $claimStats['total'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #6366f1, #4f46e5); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-file-medical" style="color: white; font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Pendientes</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #f59e0b;">
                        {{ $claimStats['pending'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-clock" style="color: white; font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Aprobados</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #10b981;">
                        {{ $claimStats['approved'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #10b981, #059669); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-check-circle" style="color: white; font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Rechazados</p>
                    <p style="font-size: 1.875rem; font-weight: 700; color: #ef4444;">
                        {{ $claimStats['rejected'] }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #ef4444, #dc2626); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-times-circle" style="color: white; font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Monto Reclamado</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">
                        ${{ number_format($claimStats['total_claimed'], 2) }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-dollar-sign" style="color: white; font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Monto Aprobado</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #10b981;">
                        ${{ number_format($claimStats['total_approved'], 2) }}
                    </p>
                </div>
                <div style="background: linear-gradient(135deg, #10b981, #059669); width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-money-bill-wave" style="color: white; font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Claims History -->
    <div class="gray-card">
        <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1.5rem;">
            <i class="fas fa-history mr-2" style="color: var(--accent);"></i>
            Historial de Reclamos
        </h3>

        @if($insurance->claims->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>Reclamo #</th>
                            <th>Fecha Reclamo</th>
                            <th>Fecha Incidente</th>
                            <th>Tipo</th>
                            <th>Monto Reclamado</th>
                            <th>Monto Aprobado</th>
                            <th>Estado</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($insurance->claims as $claim)
                            <tr>
                                <td style="font-weight: 600;">{{ $claim->claim_number }}</td>
                                <td>{{ $claim->claim_date->format('d/m/Y') }}</td>
                                <td>{{ $claim->incident_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge-gray">
                                        {{ ucfirst(str_replace('_', ' ', $claim->claim_type)) }}
                                    </span>
                                </td>
                                <td style="font-weight: 600; color: var(--text-primary);">
                                    ${{ number_format($claim->claim_amount, 2) }}
                                </td>
                                <td style="font-weight: 600; color: #10b981;">
                                    ${{ number_format($claim->approved_amount ?? 0, 2) }}
                                </td>
                                <td>
                                    @if($claim->status == 'approved')
                                        <span class="badge-success">Aprobado</span>
                                    @elseif($claim->status == 'pending')
                                        <span class="badge-warning">Pendiente</span>
                                    @elseif($claim->status == 'rejected')
                                        <span class="badge-danger">Rechazado</span>
                                    @else
                                        <span class="badge-info">En Revisión</span>
                                    @endif
                                </td>
                                <td>{{ Str::limit($claim->description, 50) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-file-medical" style="font-size: 3rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted); font-size: 1.125rem;">No hay reclamos registrados para esta póliza</p>
                <button onclick="document.getElementById('claim-modal').style.display='flex'" class="btn-gray mt-4" style="display: inline-block; background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none;">
                    <i class="fas fa-plus mr-2"></i>
                    Registrar Primer Reclamo
                </button>
            </div>
        @endif
    </div>

    <!-- New Claim Modal -->
    <div id="claim-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div class="gray-card" style="max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--border);">
                <h3 style="font-size: 1.5rem; font-weight: 600; color: var(--text-primary); margin: 0;">
                    <i class="fas fa-file-medical mr-2" style="color: var(--accent);"></i>
                    Nuevo Reclamo
                </h3>
                <button onclick="document.getElementById('claim-modal').style.display='none'" class="btn-icon">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('insurance.claims.store', $insurance) }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Número de Reclamo <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" name="claim_number" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Fecha del Reclamo <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" name="claim_date" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Fecha del Incidente <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" name="incident_date" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Tipo de Reclamo <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="claim_type" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                            <option value="">Seleccionar tipo</option>
                            <option value="property_damage">Daño a Propiedad</option>
                            <option value="theft">Robo</option>
                            <option value="fire">Incendio</option>
                            <option value="flood">Inundación</option>
                            <option value="liability">Responsabilidad Civil</option>
                            <option value="other">Otro</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Monto Reclamado <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="number" step="0.01" name="claim_amount" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Estado <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="status" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                            <option value="pending">Pendiente</option>
                            <option value="in_review">En Revisión</option>
                            <option value="approved">Aprobado</option>
                            <option value="rejected">Rechazado</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Descripción <span style="color: #ef4444;">*</span>
                        </label>
                        <textarea name="description" rows="4" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;"></textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Notas
                        </label>
                        <textarea name="notes" rows="3" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-4 mt-6" style="padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <button type="button" onclick="document.getElementById('claim-modal').style.display='none'" class="btn-gray" style="background: var(--bg-secondary);">
                        <i class="fas fa-times mr-2"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn-gray" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none;">
                        <i class="fas fa-save mr-2"></i>
                        Guardar Reclamo
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
