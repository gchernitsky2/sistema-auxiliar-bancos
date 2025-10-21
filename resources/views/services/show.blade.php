@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Detalle de Servicio';
        $serviceTypeIcons = [
            'water' => ['icon' => 'fa-tint', 'color' => '#06b6d4', 'name' => 'Agua'],
            'electricity' => ['icon' => 'fa-bolt', 'color' => '#f59e0b', 'name' => 'Electricidad'],
            'gas' => ['icon' => 'fa-fire', 'color' => '#ef4444', 'name' => 'Gas'],
            'internet' => ['icon' => 'fa-wifi', 'color' => '#8b5cf6', 'name' => 'Internet'],
            'phone' => ['icon' => 'fa-phone', 'color' => '#10b981', 'name' => 'Teléfono'],
            'cable_tv' => ['icon' => 'fa-tv', 'color' => '#3b82f6', 'name' => 'TV por Cable'],
            'security' => ['icon' => 'fa-shield-alt', 'color' => '#ef4444', 'name' => 'Seguridad'],
            'waste' => ['icon' => 'fa-trash-alt', 'color' => '#6b7280', 'name' => 'Basura'],
            'other' => ['icon' => 'fa-cog', 'color' => '#9ca3af', 'name' => 'Otro']
        ];
        $serviceInfo = $serviceTypeIcons[$service->service_type] ?? $serviceTypeIcons['other'];
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('services.index') }}" class="btn-icon" style="width: 2.5rem; height: 2.5rem;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                        <i class="fas {{ $serviceInfo['icon'] }} mr-2" style="color: {{ $serviceInfo['color'] }};"></i>
                        {{ $serviceInfo['name'] }} - {{ $service->provider_name }}
                    </h2>
                    <p style="color: var(--text-muted); margin-top: 0.25rem;">
                        Cuenta: {{ $service->account_number }}
                    </p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('services.edit', $service->id) }}" class="btn-gray">
                    <i class="fas fa-edit mr-2"></i>
                    Editar
                </a>
                <button onclick="document.getElementById('reading-modal').style.display='flex'" class="btn-gray" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none;">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Nueva Lectura
                </button>
                <button onclick="document.getElementById('bill-modal').style.display='flex'" class="btn-gray" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none;">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    Nueva Factura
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

    <!-- Service Details -->
    <div class="gray-card mb-6">
        <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--border);">
            <i class="fas fa-info-circle mr-2" style="color: var(--accent);"></i>
            Información del Servicio
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Propiedad</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $service->propiedad->nombre ?? 'N/A' }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Número de Contrato</p>
                <p style="color: var(--text-primary); font-weight: 600; font-family: monospace;">{{ $service->contract_number ?? 'N/A' }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Estado</p>
                @if($service->status == 'active')
                    <span class="badge-success">Activo</span>
                @elseif($service->status == 'suspended')
                    <span class="badge-warning">Suspendido</span>
                @elseif($service->status == 'cancelled')
                    <span class="badge-danger">Cancelado</span>
                @else
                    <span class="badge-gray">{{ ucfirst($service->status) }}</span>
                @endif
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Costo Base Mensual</p>
                <p style="color: #10b981; font-weight: 700; font-size: 1.25rem;">${{ number_format($service->monthly_base_cost ?? 0, 2) }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Ciclo de Facturación</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ ucfirst($service->billing_cycle) }}</p>
            </div>

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Método de Pago</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $service->payment_method ? ucfirst($service->payment_method) : 'N/A' }}</p>
            </div>

            @if($service->contract_start_date)
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Inicio del Contrato</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $service->contract_start_date->format('d/m/Y') }}</p>
            </div>
            @endif

            @if($service->contract_end_date)
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Fin del Contrato</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $service->contract_end_date->format('d/m/Y') }}</p>
            </div>
            @endif

            @if($service->contact_phone)
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Teléfono</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $service->contact_phone }}</p>
            </div>
            @endif

            @if($service->contact_email)
            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Email</p>
                <p style="color: var(--text-primary); font-weight: 600;">{{ $service->contact_email }}</p>
            </div>
            @endif

            <div>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Pago Automático</p>
                <p style="color: var(--text-primary); font-weight: 600;">
                    @if($service->auto_pay)
                        <i class="fas fa-check-circle" style="color: #10b981;"></i> Sí
                    @else
                        <i class="fas fa-times-circle" style="color: #ef4444;"></i> No
                    @endif
                </p>
            </div>
        </div>

        @if($service->service_address)
        <div class="mt-6" style="padding-top: 1.5rem; border-top: 1px solid var(--border);">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Dirección del Servicio</p>
            <p style="color: var(--text-secondary); line-height: 1.6;">{{ $service->service_address }}</p>
        </div>
        @endif

        @if($service->notes)
        <div class="mt-4">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Notas</p>
            <p style="color: var(--text-secondary); line-height: 1.6;">{{ $service->notes }}</p>
        </div>
        @endif
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Reading Stats -->
        <div class="gray-card">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem;">
                <i class="fas fa-tachometer-alt mr-2" style="color: #10b981;"></i>
                Estadísticas de Lecturas
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Lecturas</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">{{ $readingStats['total_readings'] }}</p>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Consumo Promedio</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #10b981;">{{ number_format($readingStats['average_consumption'] ?? 0, 2) }}</p>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Mayor Consumo</p>
                    <p style="font-size: 1.25rem; font-weight: 600; color: #ef4444;">{{ number_format($readingStats['highest_consumption'] ?? 0, 2) }}</p>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Menor Consumo</p>
                    <p style="font-size: 1.25rem; font-weight: 600; color: #10b981;">{{ number_format($readingStats['lowest_consumption'] ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Bill Stats -->
        <div class="gray-card">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem;">
                <i class="fas fa-file-invoice-dollar mr-2" style="color: #6366f1;"></i>
                Estadísticas de Facturas
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Facturas</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">{{ $billStats['total_bills'] }}</p>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Pendientes</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #f59e0b;">{{ $billStats['unpaid_bills'] }}</p>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Pendiente</p>
                    <p style="font-size: 1.25rem; font-weight: 700; color: #ef4444;">${{ number_format($billStats['total_unpaid'], 2) }}</p>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Pagado</p>
                    <p style="font-size: 1.25rem; font-weight: 700; color: #10b981;">${{ number_format($billStats['total_paid'], 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Readings -->
    <div class="gray-card mb-6">
        <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1.5rem;">
            <i class="fas fa-history mr-2" style="color: var(--accent);"></i>
            Historial de Lecturas
        </h3>

        @if($service->readings->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Lectura Anterior</th>
                            <th>Lectura Actual</th>
                            <th>Consumo</th>
                            <th>Unidad</th>
                            <th>Tipo</th>
                            <th>Notas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($service->readings->sortByDesc('reading_date')->take(10) as $reading)
                            <tr>
                                <td style="font-weight: 500;">{{ $reading->reading_date->format('d/m/Y') }}</td>
                                <td style="font-family: monospace;">{{ number_format($reading->previous_reading, 2) }}</td>
                                <td style="font-family: monospace; font-weight: 600;">{{ number_format($reading->current_reading, 2) }}</td>
                                <td style="font-weight: 700; color: #6366f1; font-size: 1.125rem;">{{ number_format($reading->consumption, 2) }}</td>
                                <td><span class="badge-info">{{ $reading->unit }}</span></td>
                                <td>
                                    @if($reading->reading_type == 'manual')
                                        <span class="badge-gray">Manual</span>
                                    @elseif($reading->reading_type == 'automatic')
                                        <span class="badge-success">Automático</span>
                                    @else
                                        <span class="badge-warning">Estimado</span>
                                    @endif
                                </td>
                                <td>{{ $reading->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-tachometer-alt" style="font-size: 3rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted); font-size: 1.125rem;">No hay lecturas registradas</p>
                <button onclick="document.getElementById('reading-modal').style.display='flex'" class="btn-gray mt-4" style="display: inline-block; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none;">
                    <i class="fas fa-plus mr-2"></i>
                    Registrar Primera Lectura
                </button>
            </div>
        @endif
    </div>

    <!-- Bills -->
    <div class="gray-card">
        <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1.5rem;">
            <i class="fas fa-file-invoice mr-2" style="color: var(--accent);"></i>
            Facturas
        </h3>

        @if($service->bills->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>Factura #</th>
                            <th>Fecha</th>
                            <th>Vencimiento</th>
                            <th>Consumo</th>
                            <th>Monto</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Fecha Pago</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($service->bills->sortByDesc('bill_date') as $bill)
                            <tr style="{{ $bill->is_overdue ? 'background: rgba(239, 68, 68, 0.05);' : '' }}">
                                <td style="font-weight: 600;">{{ $bill->bill_number }}</td>
                                <td>{{ $bill->bill_date->format('d/m/Y') }}</td>
                                <td>
                                    {{ $bill->due_date->format('d/m/Y') }}
                                    @if($bill->is_overdue)
                                        <span class="badge-danger" style="font-size: 0.75rem; margin-left: 0.5rem;">
                                            {{ $bill->days_overdue }} días vencido
                                        </span>
                                    @endif
                                </td>
                                <td style="font-family: monospace;">{{ number_format($bill->consumption ?? 0, 2) }}</td>
                                <td style="font-weight: 600;">${{ number_format($bill->amount ?? 0, 2) }}</td>
                                <td style="font-weight: 700; font-size: 1.125rem; color: var(--text-primary);">${{ number_format($bill->total_amount, 2) }}</td>
                                <td>
                                    @if($bill->status == 'paid')
                                        <span class="badge-success">Pagada</span>
                                    @elseif($bill->is_overdue)
                                        <span class="badge-danger">Vencida</span>
                                    @elseif($bill->status == 'unpaid')
                                        <span class="badge-warning">Pendiente</span>
                                    @else
                                        <span class="badge-gray">{{ ucfirst($bill->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $bill->payment_date ? $bill->payment_date->format('d/m/Y') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-file-invoice-dollar" style="font-size: 3rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted); font-size: 1.125rem;">No hay facturas registradas</p>
                <button onclick="document.getElementById('bill-modal').style.display='flex'" class="btn-gray mt-4" style="display: inline-block; background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none;">
                    <i class="fas fa-plus mr-2"></i>
                    Registrar Primera Factura
                </button>
            </div>
        @endif
    </div>

    <!-- New Reading Modal -->
    <div id="reading-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div class="gray-card" style="max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--border);">
                <h3 style="font-size: 1.5rem; font-weight: 600; color: var(--text-primary); margin: 0;">
                    <i class="fas fa-tachometer-alt mr-2" style="color: var(--accent);"></i>
                    Nueva Lectura
                </h3>
                <button onclick="document.getElementById('reading-modal').style.display='none'" class="btn-icon">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('services.readings.store', $service) }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Fecha de Lectura <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" name="reading_date" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Tipo de Lectura <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="reading_type" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                            <option value="manual">Manual</option>
                            <option value="automatic">Automático</option>
                            <option value="estimated">Estimado</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Lectura Anterior <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="number" step="0.01" name="previous_reading" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Lectura Actual <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="number" step="0.01" name="current_reading" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div class="md:col-span-2">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Unidad <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="unit" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                            <option value="m3">m³ (metros cúbicos)</option>
                            <option value="kWh">kWh (kilowatt-hora)</option>
                            <option value="liters">Litros</option>
                            <option value="GB">GB (Gigabytes)</option>
                            <option value="minutes">Minutos</option>
                            <option value="other">Otro</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Notas
                        </label>
                        <textarea name="notes" rows="3" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-4 mt-6" style="padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <button type="button" onclick="document.getElementById('reading-modal').style.display='none'" class="btn-gray" style="background: var(--bg-secondary);">
                        <i class="fas fa-times mr-2"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn-gray" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none;">
                        <i class="fas fa-save mr-2"></i>
                        Guardar Lectura
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- New Bill Modal -->
    <div id="bill-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div class="gray-card" style="max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--border);">
                <h3 style="font-size: 1.5rem; font-weight: 600; color: var(--text-primary); margin: 0;">
                    <i class="fas fa-file-invoice-dollar mr-2" style="color: var(--accent);"></i>
                    Nueva Factura
                </h3>
                <button onclick="document.getElementById('bill-modal').style.display='none'" class="btn-icon">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('services.bills.store', $service) }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Número de Factura <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" name="bill_number" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Estado <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="status" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                            <option value="unpaid">Pendiente</option>
                            <option value="paid">Pagada</option>
                            <option value="overdue">Vencida</option>
                            <option value="cancelled">Cancelada</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Fecha de Factura <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" name="bill_date" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Fecha de Vencimiento <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" name="due_date" required class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Consumo
                        </label>
                        <input type="number" step="0.01" name="consumption" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Costo por Consumo
                        </label>
                        <input type="number" step="0.01" name="consumption_cost" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Cargos Fijos
                        </label>
                        <input type="number" step="0.01" name="fixed_charges" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Impuestos
                        </label>
                        <input type="number" step="0.01" name="taxes" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Recargos por Mora
                        </label>
                        <input type="number" step="0.01" name="late_fees" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Saldo Anterior
                        </label>
                        <input type="number" step="0.01" name="previous_balance" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;">
                    </div>

                    <div class="md:col-span-2">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-weight: 500;">
                            Notas
                        </label>
                        <textarea name="notes" rows="3" class="w-full" style="padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border); color: var(--text-primary); border-radius: 8px;"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-4 mt-6" style="padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <button type="button" onclick="document.getElementById('bill-modal').style.display='none'" class="btn-gray" style="background: var(--bg-secondary);">
                        <i class="fas fa-times mr-2"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn-gray" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none;">
                        <i class="fas fa-save mr-2"></i>
                        Guardar Factura
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
