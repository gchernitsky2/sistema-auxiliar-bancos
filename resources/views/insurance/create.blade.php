@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Nueva Póliza de Seguro';
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-4 mb-2">
            <a href="{{ route('insurance.index') }}" class="btn-icon" style="width: 2.5rem; height: 2.5rem;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-shield-alt mr-2" style="color: var(--accent);"></i>
                Nueva Póliza de Seguro
            </h2>
        </div>
        <p style="color: var(--text-muted); margin-left: 4rem;">
            Registra una nueva póliza de seguro para una propiedad
        </p>
    </div>

    <!-- Form Card -->
    <div class="gray-card">
        <form action="{{ route('insurance.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Propiedad -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Propiedad <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="propiedad_id" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                        <option value="">Seleccionar propiedad</option>
                        @foreach($propiedades as $propiedad)
                            <option value="{{ $propiedad->id }}" {{ old('propiedad_id') == $propiedad->id ? 'selected' : '' }}>
                                {{ $propiedad->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('propiedad_id')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Policy Number -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Número de Póliza <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="policy_number" value="{{ old('policy_number') }}" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('policy_number')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Insurance Company -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Compañía Aseguradora <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="insurance_company" value="{{ old('insurance_company') }}" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('insurance_company')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Policy Type -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Tipo de Póliza <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="policy_type" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                        <option value="">Seleccionar tipo</option>
                        <option value="property" {{ old('policy_type') == 'property' ? 'selected' : '' }}>Propiedad</option>
                        <option value="liability" {{ old('policy_type') == 'liability' ? 'selected' : '' }}>Responsabilidad Civil</option>
                        <option value="fire" {{ old('policy_type') == 'fire' ? 'selected' : '' }}>Incendio</option>
                        <option value="flood" {{ old('policy_type') == 'flood' ? 'selected' : '' }}>Inundación</option>
                        <option value="earthquake" {{ old('policy_type') == 'earthquake' ? 'selected' : '' }}>Terremoto</option>
                        <option value="comprehensive" {{ old('policy_type') == 'comprehensive' ? 'selected' : '' }}>Integral</option>
                        <option value="other" {{ old('policy_type') == 'other' ? 'selected' : '' }}>Otro</option>
                    </select>
                    @error('policy_type')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Coverage Amount -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Monto de Cobertura <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="number" step="0.01" name="coverage_amount" value="{{ old('coverage_amount') }}" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('coverage_amount')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Premium Amount -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Prima <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="number" step="0.01" name="premium_amount" value="{{ old('premium_amount') }}" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('premium_amount')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Payment Frequency -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Frecuencia de Pago <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="payment_frequency" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                        <option value="">Seleccionar frecuencia</option>
                        <option value="monthly" {{ old('payment_frequency') == 'monthly' ? 'selected' : '' }}>Mensual</option>
                        <option value="quarterly" {{ old('payment_frequency') == 'quarterly' ? 'selected' : '' }}>Trimestral</option>
                        <option value="semi-annual" {{ old('payment_frequency') == 'semi-annual' ? 'selected' : '' }}>Semestral</option>
                        <option value="annual" {{ old('payment_frequency') == 'annual' ? 'selected' : '' }}>Anual</option>
                    </select>
                    @error('payment_frequency')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deductible -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Deducible
                    </label>
                    <input type="number" step="0.01" name="deductible" value="{{ old('deductible') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('deductible')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Start Date -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Fecha de Inicio <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('start_date')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Expiry Date -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Fecha de Vencimiento <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" name="expiry_date" value="{{ old('expiry_date') }}" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('expiry_date')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Renewal Date -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Fecha de Renovación
                    </label>
                    <input type="date" name="renewal_date" value="{{ old('renewal_date') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('renewal_date')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Estado <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="status" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Activa</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactiva</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                        <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>Vencida</option>
                    </select>
                    @error('status')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Agent Name -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Nombre del Agente
                    </label>
                    <input type="text" name="agent_name" value="{{ old('agent_name') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('agent_name')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Agent Contact -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Contacto del Agente
                    </label>
                    <input type="text" name="agent_contact" value="{{ old('agent_contact') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('agent_contact')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notification Days -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Días de Notificación Anticipada
                    </label>
                    <input type="number" name="notification_days" value="{{ old('notification_days', 30) }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('notification_days')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Auto Renew -->
                <div>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="auto_renew" value="1" {{ old('auto_renew') ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem;">
                        <span style="color: var(--text-secondary); font-weight: 500;">Renovación Automática</span>
                    </label>
                </div>

                <!-- Coverage Details -->
                <div class="md:col-span-2">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Detalles de Cobertura
                    </label>
                    <textarea name="coverage_details" rows="3" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">{{ old('coverage_details') }}</textarea>
                    @error('coverage_details')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div class="md:col-span-2">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Notas
                    </label>
                    <textarea name="notes" rows="3" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end gap-4 mt-6" style="padding-top: 1.5rem; border-top: 1px solid var(--border);">
                <a href="{{ route('insurance.index') }}" class="btn-gray" style="background: var(--bg-secondary);">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn-gray" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none;">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Póliza
                </button>
            </div>
        </form>
    </div>
@endsection
