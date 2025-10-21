@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Nuevo Servicio';
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-4 mb-2">
            <a href="{{ route('services.index') }}" class="btn-icon" style="width: 2.5rem; height: 2.5rem;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-wrench mr-2" style="color: var(--accent);"></i>
                Nuevo Servicio
            </h2>
        </div>
        <p style="color: var(--text-muted); margin-left: 4rem;">
            Registra un nuevo servicio o utilidad para una propiedad
        </p>
    </div>

    <!-- Form Card -->
    <div class="gray-card">
        <form action="{{ route('services.store') }}" method="POST">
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

                <!-- Service Type -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Tipo de Servicio <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="service_type" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                        <option value="">Seleccionar tipo</option>
                        <option value="water" {{ old('service_type') == 'water' ? 'selected' : '' }}>💧 Agua</option>
                        <option value="electricity" {{ old('service_type') == 'electricity' ? 'selected' : '' }}>⚡ Electricidad</option>
                        <option value="gas" {{ old('service_type') == 'gas' ? 'selected' : '' }}>🔥 Gas</option>
                        <option value="internet" {{ old('service_type') == 'internet' ? 'selected' : '' }}>📶 Internet</option>
                        <option value="phone" {{ old('service_type') == 'phone' ? 'selected' : '' }}>📞 Teléfono</option>
                        <option value="cable_tv" {{ old('service_type') == 'cable_tv' ? 'selected' : '' }}>📺 TV por Cable</option>
                        <option value="security" {{ old('service_type') == 'security' ? 'selected' : '' }}>🔒 Seguridad</option>
                        <option value="waste" {{ old('service_type') == 'waste' ? 'selected' : '' }}>🗑️ Basura</option>
                        <option value="other" {{ old('service_type') == 'other' ? 'selected' : '' }}>Otro</option>
                    </select>
                    @error('service_type')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Provider Name -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Proveedor <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="provider_name" value="{{ old('provider_name') }}" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('provider_name')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Account Number -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Número de Cuenta <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="account_number" value="{{ old('account_number') }}" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('account_number')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contract Number -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Número de Contrato
                    </label>
                    <input type="text" name="contract_number" value="{{ old('contract_number') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('contract_number')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Monthly Base Cost -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Costo Base Mensual
                    </label>
                    <input type="number" step="0.01" name="monthly_base_cost" value="{{ old('monthly_base_cost') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('monthly_base_cost')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Billing Cycle -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Ciclo de Facturación <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="billing_cycle" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                        <option value="">Seleccionar ciclo</option>
                        <option value="monthly" {{ old('billing_cycle') == 'monthly' ? 'selected' : '' }}>Mensual</option>
                        <option value="bi-monthly" {{ old('billing_cycle') == 'bi-monthly' ? 'selected' : '' }}>Bimestral</option>
                        <option value="quarterly" {{ old('billing_cycle') == 'quarterly' ? 'selected' : '' }}>Trimestral</option>
                    </select>
                    @error('billing_cycle')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Payment Method -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Método de Pago
                    </label>
                    <select name="payment_method" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                        <option value="">Seleccionar método</option>
                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Efectivo</option>
                        <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Cheque</option>
                        <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transferencia</option>
                        <option value="debit" {{ old('payment_method') == 'debit' ? 'selected' : '' }}>Débito</option>
                        <option value="credit" {{ old('payment_method') == 'credit' ? 'selected' : '' }}>Crédito</option>
                        <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Otro</option>
                    </select>
                    @error('payment_method')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact Phone -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Teléfono de Contacto
                    </label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('contact_phone')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact Email -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Email de Contacto
                    </label>
                    <input type="email" name="contact_email" value="{{ old('contact_email') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('contact_email')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contract Start Date -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Fecha de Inicio del Contrato
                    </label>
                    <input type="date" name="contract_start_date" value="{{ old('contract_start_date') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('contract_start_date')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contract End Date -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Fecha de Fin del Contrato
                    </label>
                    <input type="date" name="contract_end_date" value="{{ old('contract_end_date') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('contract_end_date')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Estado <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="status" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Activo</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspendido</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                    @error('status')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Auto Pay -->
                <div>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="auto_pay" value="1" {{ old('auto_pay') ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem;">
                        <span style="color: var(--text-secondary); font-weight: 500;">Pago Automático</span>
                    </label>
                </div>

                <!-- Service Address -->
                <div class="md:col-span-2">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                        Dirección del Servicio
                    </label>
                    <input type="text" name="service_address" value="{{ old('service_address') }}" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    @error('service_address')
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
                <a href="{{ route('services.index') }}" class="btn-gray" style="background: var(--bg-secondary);">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn-gray" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none;">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Servicio
                </button>
            </div>
        </form>
    </div>
@endsection
