@extends('layouts.app-gray')

@section('content')
    <div class="mb-4">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold" style="color: var(--text-primary);">
                <i class="fab fa-cc-mercadopago mr-2" style="color: #00B0FF;"></i>
                Mercado Pago - Pagos en Línea
            </h2>
            <button id="btnCrearLink" class="btn-primary" style="padding: 0.6rem 1.5rem; background: #00B0FF;">
                <i class="fas fa-link mr-2"></i>
                Crear Link de Pago
            </button>
        </div>
    </div>

    @php
        $totalPagos = \App\Models\MercadoPagoPago::count();
        $pagosAprobados = \App\Models\MercadoPagoPago::where('estado', 'approved')->count();
        $pagosPendientes = \App\Models\MercadoPagoPago::where('estado', 'pending')->count();
        $totalMonto = \App\Models\MercadoPagoPago::where('estado', 'approved')->sum('monto');
    @endphp

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="gray-card" style="padding: 1rem; border-left: 4px solid #00B0FF;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">TOTAL PAGOS</p>
                    <p style="color: #00B0FF; font-size: 2rem; font-weight: 700;">{{ $totalPagos }}</p>
                </div>
                <div style="background: rgba(0, 176, 255, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fab fa-cc-mercadopago" style="color: #00B0FF; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card" style="padding: 1rem; border-left: 4px solid #22c55e;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">APROBADOS</p>
                    <p style="color: #22c55e; font-size: 2rem; font-weight: 700;">{{ $pagosAprobados }}</p>
                </div>
                <div style="background: rgba(34, 197, 94, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-check-circle" style="color: #22c55e; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card" style="padding: 1rem; border-left: 4px solid #f59e0b;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">PENDIENTES</p>
                    <p style="color: #f59e0b; font-size: 2rem; font-weight: 700;">{{ $pagosPendientes }}</p>
                </div>
                <div style="background: rgba(245, 158, 11, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-clock" style="color: #f59e0b; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card" style="padding: 1rem; border-left: 4px solid #10b981;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">MONTO TOTAL</p>
                    <p style="color: #10b981; font-size: 1.5rem; font-weight: 700;">${{ number_format($totalMonto, 2) }}</p>
                </div>
                <div style="background: rgba(16, 185, 129, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-dollar-sign" style="color: #10b981; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Crear Link de Pago Rápido -->
    <div class="gray-card mb-4" style="padding: 1.5rem; background: linear-gradient(135deg, rgba(0, 176, 255, 0.05) 0%, rgba(var(--card-bg-rgb), 1) 100%);">
        <h3 style="color: var(--text-primary); font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem;">
            <i class="fas fa-rocket mr-2" style="color: #00B0FF;"></i>
            Crear Link de Pago Rápido
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Concepto</label>
                <input type="text" id="concepto" placeholder="Ej: Pago de renta" class="form-input" style="width: 100%;">
            </div>
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Monto</label>
                <input type="number" id="monto" placeholder="0.00" class="form-input" style="width: 100%;">
            </div>
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Email</label>
                <input type="email" id="email" placeholder="cliente@ejemplo.com" class="form-input" style="width: 100%;">
            </div>
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Referencia</label>
                <input type="text" id="referencia" placeholder="REF-001" class="form-input" style="width: 100%;">
            </div>
            <div class="flex items-end">
                <button onclick="generarLinkPago()" class="btn-primary" style="width: 100%; padding: 0.7rem; background: #00B0FF;">
                    <i class="fas fa-magic mr-2"></i>
                    Generar Link
                </button>
            </div>
        </div>
    </div>

    <!-- Tabla de Pagos -->
    <div class="gray-card" style="padding: 0; overflow: hidden;">
        <div style="padding: 1rem; background: var(--card-bg); border-bottom: 2px solid var(--border-color);">
            <h3 style="color: var(--text-primary); font-size: 1.1rem; font-weight: 600;">
                <i class="fas fa-list mr-2"></i>
                Historial de Pagos
            </h3>
        </div>
        <div style="overflow-x: auto;">
            <table class="w-full" style="border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--card-bg); border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">ID PAGO</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">CONCEPTO</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">PAGADOR</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">MÉTODO</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">FECHA</th>
                        <th style="padding: 0.8rem; text-align: right; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">MONTO</th>
                        <th style="padding: 0.8rem; text-align: center; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">ESTADO</th>
                        <th style="padding: 0.8rem; text-align: center; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $pagos = \App\Models\MercadoPagoPago::orderBy('created_at', 'desc')->limit(20)->get();
                    @endphp

                    @forelse($pagos as $pago)
                        <tr style="border-bottom: 1px solid var(--border-color);" class="hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td style="padding: 0.8rem; color: var(--accent); font-family: monospace; font-weight: 600;">
                                #{{ $pago->payment_id }}
                            </td>
                            <td style="padding: 0.8rem; color: var(--text-primary);">
                                {{ $pago->concepto ?? 'Sin concepto' }}
                            </td>
                            <td style="padding: 0.8rem; color: var(--text-muted);">
                                {{ $pago->email_pagador ?? 'N/A' }}
                            </td>
                            <td style="padding: 0.8rem;">
                                <span class="badge" style="background: rgba(0, 176, 255, 0.1); color: #00B0FF; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">
                                    {{ strtoupper($pago->metodo_pago ?? 'N/A') }}
                                </span>
                            </td>
                            <td style="padding: 0.8rem; color: var(--text-muted); font-size: 0.85rem;">
                                {{ \Carbon\Carbon::parse($pago->created_at)->format('d/m/Y H:i') }}
                            </td>
                            <td style="padding: 0.8rem; text-align: right; color: var(--text-primary); font-weight: 600;">
                                ${{ number_format($pago->monto, 2) }}
                            </td>
                            <td style="padding: 0.8rem; text-align: center;">
                                @php
                                    $estadoColors = [
                                        'approved' => '#22c55e',
                                        'pending' => '#f59e0b',
                                        'rejected' => '#ef4444',
                                        'refunded' => '#6b7280'
                                    ];
                                    $color = $estadoColors[$pago->estado] ?? '#6b7280';
                                    $estadoNombres = [
                                        'approved' => 'Aprobado',
                                        'pending' => 'Pendiente',
                                        'rejected' => 'Rechazado',
                                        'refunded' => 'Reembolsado'
                                    ];
                                @endphp
                                <span style="background: {{ $color }}33; color: {{ $color }}; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                    {{ $estadoNombres[$pago->estado] ?? ucfirst($pago->estado) }}
                                </span>
                            </td>
                            <td style="padding: 0.8rem; text-align: center;">
                                @if($pago->estado === 'approved')
                                    <button class="btn-icon" onclick="reembolsar({{ $pago->id }})" title="Reembolsar">
                                        <i class="fas fa-undo" style="color: #f59e0b;"></i>
                                    </button>
                                @endif
                                <button class="btn-icon" onclick="verDetalles({{ $pago->id }})" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($pago->preference_url)
                                    <button class="btn-icon" onclick="copiarLink('{{ $pago->preference_url }}')" title="Copiar link">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                                <i class="fab fa-cc-mercadopago fa-4x mb-3" style="color: #00B0FF; opacity: 0.3;"></i>
                                <p style="font-size: 1.1rem; margin-bottom: 1rem;">No hay pagos registrados</p>
                                <button onclick="document.getElementById('btnCrearLink').click()" class="btn-primary" style="padding: 0.8rem 1.5rem; background: #00B0FF;">
                                    <i class="fas fa-plus mr-2"></i>
                                    Crear Primer Link de Pago
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .btn-icon {
            background: none;
            border: none;
            color: var(--accent);
            cursor: pointer;
            padding: 0.4rem;
            margin: 0 0.2rem;
            transition: all 0.2s;
        }
        .btn-icon:hover {
            transform: scale(1.2);
        }
    </style>

    <script>
        function generarLinkPago() {
            const concepto = document.getElementById('concepto').value;
            const monto = document.getElementById('monto').value;
            const email = document.getElementById('email').value;
            const referencia = document.getElementById('referencia').value;

            if(!concepto || !monto) {
                alert('Por favor complete concepto y monto');
                return;
            }

            fetch('/mercadopago/preferencia', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    concepto,
                    monto: parseFloat(monto),
                    email,
                    referencia
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.preference_url) {
                    alert('Link de pago creado correctamente');
                    location.reload();
                } else {
                    alert('Error al crear link de pago');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al crear link de pago');
            });
        }

        function reembolsar(id) {
            if(confirm('¿Estás seguro de reembolsar este pago?')) {
                fetch(`/mercadopago/pagos/${id}/reembolsar`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message || 'Reembolso procesado');
                    location.reload();
                });
            }
        }

        function verDetalles(id) {
            alert('Ver detalles del pago ' + id);
        }

        function copiarLink(url) {
            navigator.clipboard.writeText(url);
            alert('Link copiado al portapapeles');
        }

        document.getElementById('btnCrearLink').addEventListener('click', function() {
            document.getElementById('concepto').focus();
        });
    </script>
@endsection
