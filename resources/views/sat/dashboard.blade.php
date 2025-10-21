@extends('layouts.app-gray')

@section('content')
    <div class="mb-4">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold" style="color: var(--text-primary);">
                <i class="fas fa-file-invoice mr-2" style="color: var(--accent);"></i>
                Facturación Electrónica CFDI 4.0
            </h2>
            <button id="btnNuevaFactura" class="btn-primary" style="padding: 0.6rem 1.5rem;">
                <i class="fas fa-plus mr-2"></i>
                Nueva Factura
            </button>
        </div>
    </div>

    @php
        $totalFacturas = \App\Models\CfdiFactura::count();
        $facturasTimbradas = \App\Models\CfdiFactura::where('estado', 'timbrada')->count();
        $facturasCanceladas = \App\Models\CfdiFactura::where('estado', 'cancelada')->count();
        $totalMonto = \App\Models\CfdiFactura::where('estado', 'timbrada')->sum('total');
    @endphp

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="gray-card" style="padding: 1rem; border-left: 4px solid #3b82f6;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">TOTAL FACTURAS</p>
                    <p style="color: #3b82f6; font-size: 2rem; font-weight: 700;">{{ $totalFacturas }}</p>
                </div>
                <div style="background: rgba(59, 130, 246, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-file-invoice" style="color: #3b82f6; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card" style="padding: 1rem; border-left: 4px solid #22c55e;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">TIMBRADAS</p>
                    <p style="color: #22c55e; font-size: 2rem; font-weight: 700;">{{ $facturasTimbradas }}</p>
                </div>
                <div style="background: rgba(34, 197, 94, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-check-circle" style="color: #22c55e; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card" style="padding: 1rem; border-left: 4px solid #ef4444;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">CANCELADAS</p>
                    <p style="color: #ef4444; font-size: 2rem; font-weight: 700;">{{ $facturasCanceladas }}</p>
                </div>
                <div style="background: rgba(239, 68, 68, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-times-circle" style="color: #ef4444; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <div class="gray-card" style="padding: 1rem; border-left: 4px solid var(--accent);">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">MONTO TOTAL</p>
                    <p style="color: var(--accent); font-size: 1.5rem; font-weight: 700;">${{ number_format($totalMonto, 2) }}</p>
                </div>
                <div style="background: rgba(var(--accent-rgb), 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-dollar-sign" style="color: var(--accent); font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="gray-card mb-4" style="padding: 1rem;">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Buscar por RFC</label>
                <input type="text" id="searchRFC" placeholder="RFC del receptor..." class="form-input" style="width: 100%;">
            </div>
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Estado</label>
                <select id="filterEstado" class="form-input" style="width: 100%;">
                    <option value="">Todos</option>
                    <option value="borrador">Borrador</option>
                    <option value="timbrada">Timbrada</option>
                    <option value="cancelada">Cancelada</option>
                </select>
            </div>
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Fecha Desde</label>
                <input type="date" id="fechaDesde" class="form-input" style="width: 100%;">
            </div>
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Fecha Hasta</label>
                <input type="date" id="fechaHasta" class="form-input" style="width: 100%;">
            </div>
        </div>
    </div>

    <!-- Tabla de Facturas -->
    <div class="gray-card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="w-full" style="border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--card-bg); border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">FOLIO</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">UUID</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">RECEPTOR</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">RFC</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">FECHA</th>
                        <th style="padding: 0.8rem; text-align: right; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">TOTAL</th>
                        <th style="padding: 0.8rem; text-align: center; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">ESTADO</th>
                        <th style="padding: 0.8rem; text-align: center; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $facturas = \App\Models\CfdiFactura::orderBy('fecha_emision', 'desc')->limit(20)->get();
                    @endphp

                    @forelse($facturas as $factura)
                        <tr style="border-bottom: 1px solid var(--border-color);" class="hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td style="padding: 0.8rem; color: var(--accent); font-family: monospace; font-weight: 600;">
                                {{ $factura->folio ?? 'N/A' }}
                            </td>
                            <td style="padding: 0.8rem; color: var(--text-muted); font-family: monospace; font-size: 0.75rem;">
                                {{ $factura->uuid ? substr($factura->uuid, 0, 16) . '...' : 'Pendiente' }}
                            </td>
                            <td style="padding: 0.8rem; color: var(--text-primary);">
                                {{ $factura->nombre_receptor }}
                            </td>
                            <td style="padding: 0.8rem; color: var(--text-muted); font-family: monospace;">
                                {{ $factura->rfc_receptor }}
                            </td>
                            <td style="padding: 0.8rem; color: var(--text-muted);">
                                {{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y H:i') }}
                            </td>
                            <td style="padding: 0.8rem; text-align: right; color: var(--text-primary); font-weight: 600;">
                                ${{ number_format($factura->total, 2) }}
                            </td>
                            <td style="padding: 0.8rem; text-align: center;">
                                @php
                                    $estadoColors = [
                                        'timbrada' => '#22c55e',
                                        'cancelada' => '#ef4444',
                                        'borrador' => '#f59e0b'
                                    ];
                                    $color = $estadoColors[$factura->estado] ?? '#6b7280';
                                @endphp
                                <span style="background: {{ $color }}33; color: {{ $color }}; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                    {{ ucfirst($factura->estado) }}
                                </span>
                            </td>
                            <td style="padding: 0.8rem; text-align: center;">
                                @if($factura->estado === 'timbrada')
                                    <button class="btn-icon" onclick="descargarXML('{{ $factura->uuid }}')" title="Descargar XML">
                                        <i class="fas fa-file-code"></i>
                                    </button>
                                    <button class="btn-icon" onclick="descargarPDF('{{ $factura->uuid }}')" title="Descargar PDF">
                                        <i class="fas fa-file-pdf" style="color: #ef4444;"></i>
                                    </button>
                                    <button class="btn-icon" onclick="cancelarFactura('{{ $factura->uuid }}')" title="Cancelar">
                                        <i class="fas fa-times-circle" style="color: #ef4444;"></i>
                                    </button>
                                @elseif($factura->estado === 'borrador')
                                    <button class="btn-icon" onclick="timbrarFactura({{ $factura->id }})" title="Timbrar">
                                        <i class="fas fa-stamp" style="color: #22c55e;"></i>
                                    </button>
                                    <button class="btn-icon" onclick="editarFactura({{ $factura->id }})" title="Editar">
                                        <i class="fas fa-edit" style="color: #3b82f6;"></i>
                                    </button>
                                @endif
                                <button class="btn-icon" onclick="verDetalles({{ $factura->id }})" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                                <i class="fas fa-file-invoice fa-4x mb-3" style="color: var(--text-muted); opacity: 0.3;"></i>
                                <p style="font-size: 1.1rem; margin-bottom: 1rem;">No hay facturas registradas</p>
                                <button onclick="document.getElementById('btnNuevaFactura').click()" class="btn-primary" style="padding: 0.8rem 1.5rem;">
                                    <i class="fas fa-plus mr-2"></i>
                                    Crear Primera Factura
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Información Importante -->
    <div class="gray-card mt-4" style="padding: 1.5rem; border-left: 4px solid #3b82f6;">
        <h3 style="color: var(--text-primary); font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem;">
            <i class="fas fa-info-circle mr-2" style="color: #3b82f6;"></i>
            Información Importante
        </h3>
        <ul style="color: var(--text-muted); padding-left: 1.5rem; list-style: disc;">
            <li class="mb-2">Las facturas CFDI 4.0 se timbran automáticamente con el PAC autorizado</li>
            <li class="mb-2">Los archivos XML y PDF se generan automáticamente después del timbrado</li>
            <li class="mb-2">Las facturas pueden cancelarse dentro del plazo establecido por el SAT</li>
            <li class="mb-2">Asegúrate de tener tu certificado (.cer) y llave privada (.key) configurados</li>
        </ul>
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
        function descargarXML(uuid) {
            window.location.href = `/sat/facturas/${uuid}/xml`;
        }

        function descargarPDF(uuid) {
            window.location.href = `/sat/facturas/${uuid}/pdf`;
        }

        function cancelarFactura(uuid) {
            if(confirm('¿Estás seguro de cancelar esta factura? Esta acción no se puede deshacer.')) {
                fetch(`/sat/facturas/${uuid}/cancelar`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                }).then(response => response.json())
                  .then(data => {
                      alert(data.message);
                      location.reload();
                  });
            }
        }

        function timbrarFactura(id) {
            alert('Timbrar factura ' + id + ' (próximamente)');
        }

        function editarFactura(id) {
            alert('Editar factura ' + id + ' (próximamente)');
        }

        function verDetalles(id) {
            alert('Ver detalles de factura ' + id + ' (próximamente)');
        }

        document.getElementById('btnNuevaFactura').addEventListener('click', function() {
            window.location.href = '/sat/facturas/create';
        });
    </script>
@endsection
