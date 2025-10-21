@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Nuevo Sistema de Rentas';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-home mr-2" style="color: #10b981;"></i>
                Nuevo Sistema de Rentas
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Gestión completa de rentas generadas
            </p>
        </div>
        <div class="flex gap-2">
            <button onclick="generarRentasManual()" class="btn-gray" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
                <i class="fas fa-bolt mr-2"></i>
                Generar Rentas del Mes
            </button>
            <a href="{{ url('/rentas/configuracion') }}" class="btn-gray">
                <i class="fas fa-cog mr-2"></i>
                Configuración
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="gray-card" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: rgba(255,255,255,0.9); font-size: 0.875rem;">Total Rentas</p>
                    <p style="color: white; font-size: 2rem; font-weight: 600;">{{ $totalRentas }}</p>
                </div>
                <i class="fas fa-file-invoice" style="color: rgba(255,255,255,0.5); font-size: 2rem;"></i>
            </div>
        </div>

        <div class="gray-card" style="background: linear-gradient(135deg, #10b981, #059669);">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: rgba(255,255,255,0.9); font-size: 0.875rem;">Pagadas</p>
                    <p style="color: white; font-size: 2rem; font-weight: 600;">{{ $rentasPagadas }}</p>
                </div>
                <i class="fas fa-check-circle" style="color: rgba(255,255,255,0.5); font-size: 2rem;"></i>
            </div>
        </div>

        <div class="gray-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: rgba(255,255,255,0.9); font-size: 0.875rem;">Pendientes</p>
                    <p style="color: white; font-size: 2rem; font-weight: 600;">{{ $rentasPendientes }}</p>
                </div>
                <i class="fas fa-clock" style="color: rgba(255,255,255,0.5); font-size: 2rem;"></i>
            </div>
        </div>

        <div class="gray-card" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: rgba(255,255,255,0.9); font-size: 0.875rem;">Atrasadas</p>
                    <p style="color: white; font-size: 2rem; font-weight: 600;">{{ $rentasAtrasadas }}</p>
                </div>
                <i class="fas fa-exclamation-triangle" style="color: rgba(255,255,255,0.5); font-size: 2rem;"></i>
            </div>
        </div>

        <div class="gray-card" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: rgba(255,255,255,0.9); font-size: 0.875rem;">Adeudo Total</p>
                    <p style="color: white; font-size: 1.5rem; font-weight: 600;">${{ number_format($adeudoTotal, 2) }}</p>
                </div>
                <i class="fas fa-dollar-sign" style="color: rgba(255,255,255,0.5); font-size: 2rem;"></i>
            </div>
        </div>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="gray-card mb-6">
        <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem;">
            <i class="fas fa-filter mr-2"></i>
            Filtros de Búsqueda
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="form-label">Mes</label>
                <select id="filtro_mes" class="form-control" onchange="filtrarRentas()">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ $i == date('n') ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="form-label">Año</label>
                <select id="filtro_anio" class="form-control" onchange="filtrarRentas()">
                    @for($i = date('Y') - 2; $i <= date('Y') + 1; $i++)
                        <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="form-label">Estado</label>
                <select id="filtro_estado" class="form-control" onchange="filtrarRentas()">
                    <option value="">Todos</option>
                    <option value="pendiente">Pendientes</option>
                    <option value="pagada">Pagadas</option>
                    <option value="atrasada">Atrasadas</option>
                </select>
            </div>
            <div>
                <label class="form-label">Cliente</label>
                <input type="text" id="filtro_cliente" class="form-control" placeholder="Buscar cliente..." onkeyup="filtrarRentas()">
            </div>
        </div>
    </div>

    <!-- Tabla de Rentas Generadas -->
    <div class="gray-card">
        <div class="flex justify-between items-center mb-4">
            <h3 style="font-size: 1.125rem; font-weight: 600;">
                <i class="fas fa-list mr-2"></i>
                Rentas Generadas ({{ $rentasGeneradas->count() }})
            </h3>
            <div class="flex gap-2">
                <button onclick="actualizarEstados()" class="btn-gray" style="font-size: 0.875rem;">
                    <i class="fas fa-sync mr-1"></i>
                    Actualizar Estados
                </button>
            </div>
        </div>

        @if($rentasGeneradas->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table" id="tablaRentas">
                    <thead>
                        <tr>
                            <th>Periodo</th>
                            <th>Cliente</th>
                            <th>Inmueble</th>
                            <th>Interior</th>
                            <th>Importe Neto</th>
                            <th>IVA</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Adeudo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="bodyRentas">
                        @foreach($rentasGeneradas as $renta)
                            <tr data-estado="{{ $renta->estado }}" data-cliente="{{ strtolower($renta->cliente) }}"
                                data-mes="{{ \Carbon\Carbon::parse($renta->periodo)->month }}"
                                data-anio="{{ \Carbon\Carbon::parse($renta->periodo)->year }}">
                                <td>{{ \Carbon\Carbon::parse($renta->periodo)->translatedFormat('F Y') }}</td>
                                <td style="font-weight: 600;">{{ $renta->cliente }}</td>
                                <td>{{ $renta->inmueble }}</td>
                                <td>{{ $renta->interior ?? '-' }}</td>
                                <td style="text-align: right;">${{ number_format($renta->importe_neto, 2) }}</td>
                                <td style="text-align: right;">${{ number_format($renta->iva, 2) }}</td>
                                <td style="text-align: right; font-weight: 600;">${{ number_format($renta->total, 2) }}</td>
                                <td>
                                    @if($renta->estado === 'pagada')
                                        <span style="color: #10b981; font-weight: 500;">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Pagada
                                        </span>
                                    @elseif($renta->estado === 'atrasada')
                                        <span style="color: #ef4444; font-weight: 500;">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                            Atrasada
                                        </span>
                                    @else
                                        <span style="color: #f59e0b; font-weight: 500;">
                                            <i class="fas fa-clock mr-1"></i>
                                            Pendiente
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align: right; font-weight: 600; color: {{ $renta->estado === 'pagada' ? '#10b981' : '#ef4444' }};">
                                    @php
                                        $adeudo = $renta->estado === 'pagada' ? 0 : ($renta->total - ($renta->monto_pagado ?? 0));
                                    @endphp
                                    ${{ number_format($adeudo, 2) }}
                                </td>
                                <td class="actions">
                                    <div class="flex gap-2">
                                        @if($renta->estado !== 'pagada')
                                            <button onclick="marcarComoPagada({{ $renta->id }})"
                                                    class="text-green-600 hover:text-green-800"
                                                    title="Marcar como pagada">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        @endif
                                        <button onclick="verDetalleRenta({{ $renta->id }})"
                                                class="text-blue-600 hover:text-blue-800"
                                                title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="eliminarRentaGenerada({{ $renta->id }})"
                                                class="text-red-600 hover:text-red-800"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 4rem 0; color: var(--text-muted);">
                <i class="fas fa-inbox" style="font-size: 4rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.125rem;">No hay rentas generadas</p>
                <button onclick="generarRentasManual()" class="btn-gray" style="margin-top: 1rem;">
                    <i class="fas fa-bolt mr-2"></i>
                    Generar Rentas del Mes
                </button>
            </div>
        @endif
    </div>

    <!-- Tabla de Configuraciones de Rentas (Clientes) -->
    <div class="gray-card" style="margin-top: 1.5rem;">
        <div class="flex justify-between items-center mb-4">
            <h3 style="font-size: 1.125rem; font-weight: 600;">
                <i class="fas fa-users mr-2"></i>
                Configuraciones de Rentas Activas
            </h3>
            <a href="{{ url('/rentas/configuracion') }}" class="btn-gray" style="font-size: 0.875rem;">
                <i class="fas fa-cog mr-1"></i>
                Ir a Configuración
            </a>
        </div>

        @php
            $rentasConfiguracion = \App\Models\RentaConfiguracion::where('activo', true)->orderBy('cliente')->orderBy('inmueble')->get();
        @endphp

        @if($rentasConfiguracion->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table" id="tablaConfiguraciones">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Inmueble</th>
                            <th>Interior</th>
                            <th>Importe Neto</th>
                            <th>IVA</th>
                            <th>Total</th>
                            <th>Forma Pago</th>
                            <th>Fecha Inicio</th>
                            <th>Vencimiento</th>
                            <th>Vigencia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rentasConfiguracion as $config)
                            @php
                                // Calcular vigencia en meses
                                $vigenciaMeses = '-';
                                if ($config->fecha_contrato && $config->vencimiento_contrato) {
                                    $inicio = $config->fecha_contrato;
                                    $fin = $config->vencimiento_contrato;
                                    $diff = $inicio->diff($fin);
                                    $meses = ($diff->y * 12) + $diff->m;
                                    if ($meses > 0) {
                                        if ($meses == 12) {
                                            $vigenciaMeses = '1 año';
                                        } elseif ($meses > 12 && $meses % 12 == 0) {
                                            $vigenciaMeses = ($meses / 12) . ' años';
                                        } elseif ($meses > 12) {
                                            $anos = floor($meses / 12);
                                            $mesesRestantes = $meses % 12;
                                            $vigenciaMeses = $anos . ' año' . ($anos > 1 ? 's' : '') . ' ' . $mesesRestantes . ' mes' . ($mesesRestantes > 1 ? 'es' : '');
                                        } else {
                                            $vigenciaMeses = $meses . ' mes' . ($meses > 1 ? 'es' : '');
                                        }
                                    }
                                }
                            @endphp
                            <tr>
                                <td style="font-weight: 600;">
                                    {{ $config->cliente }}
                                    @if($config->forma_pago === 'Efectivo' && $config->sin_iva)
                                        <span style="display: inline-block; margin-left: 0.5rem; padding: 0.125rem 0.5rem; background: #fef3c7; border: 1px solid #f59e0b; border-radius: 4px; font-size: 0.65rem; font-weight: 700; color: #92400e;">
                                            <i class="fas fa-money-bill-wave"></i> EFECTIVO SIN IVA
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $config->inmueble }}</td>
                                <td>{{ $config->interior ?? '-' }}</td>
                                <td style="text-align: right;">${{ number_format($config->importe_neto, 2) }}</td>
                                <td style="text-align: right;">${{ number_format($config->iva, 2) }}</td>
                                <td style="text-align: right; font-weight: 600;">${{ number_format($config->total, 2) }}</td>
                                <td>
                                    @if($config->forma_pago === 'Efectivo')
                                        <span style="color: #059669; font-weight: 500;">
                                            <i class="fas fa-money-bill-wave mr-1"></i>
                                            Efectivo
                                        </span>
                                    @else
                                        <span style="color: #3b82f6; font-weight: 500;">
                                            <i class="fas fa-exchange-alt mr-1"></i>
                                            Transferencia
                                        </span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($config->fecha_contrato)->locale('es')->isoFormat('DD-MMM-YYYY') }}</td>
                                <td>{{ $config->vencimiento_contrato ? \Carbon\Carbon::parse($config->vencimiento_contrato)->locale('es')->isoFormat('DD-MMM-YYYY') : '-' }}</td>
                                <td>{{ $vigenciaMeses }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background: #f3f4f6; font-weight: 600;">
                            <td colspan="3" style="text-align: right;">TOTALES:</td>
                            <td style="text-align: right;">${{ number_format($rentasConfiguracion->sum('importe_neto'), 2) }}</td>
                            <td style="text-align: right;">${{ number_format($rentasConfiguracion->sum('iva'), 2) }}</td>
                            <td style="text-align: right; color: #059669;">${{ number_format($rentasConfiguracion->sum('total'), 2) }}</td>
                            <td colspan="4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 2rem 0; color: var(--text-muted);">
                <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p>No hay configuraciones de rentas activas</p>
                <a href="{{ url('/rentas/configuracion') }}" class="btn-gray" style="margin-top: 1rem;">
                    <i class="fas fa-plus mr-2"></i>
                    Crear Primera Configuración
                </a>
            </div>
        @endif
    </div>

    <!-- Modal para Marcar como Pagada -->
    <div id="modalPago" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 500px;">
            <div class="modal-header">
                <h3>Marcar Renta como Pagada</h3>
                <button onclick="cerrarModalPago()" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="formPago" onsubmit="guardarPago(event)">
                    <input type="hidden" id="renta_pago_id" name="renta_id">

                    <div style="margin-bottom: 1rem;">
                        <label class="form-label">Monto Pagado *</label>
                        <input type="number" id="monto_pagado" name="monto_pagado" class="form-control"
                               step="0.01" min="0" required>
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label class="form-label">Fecha de Pago</label>
                        <input type="date" id="fecha_pago" name="fecha_pago" class="form-control"
                               value="{{ date('Y-m-d') }}">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label class="form-label">Notas</label>
                        <textarea id="notas" name="notas" class="form-control" rows="3"></textarea>
                    </div>

                    <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                        <button type="button" onclick="cerrarModalPago()" class="btn-gray" style="background: #6b7280;">
                            Cancelar
                        </button>
                        <button type="submit" class="btn-gray" style="background: #10b981; color: white;">
                            <i class="fas fa-save mr-2"></i>
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function generarRentasManual() {
            const periodo = prompt('Ingrese el periodo (YYYY-MM):', '{{ date("Y-m") }}');
            if (!periodo) return;

            const confirmar = confirm(`¿Generar rentas para el periodo ${periodo}?`);
            if (!confirmar) return;

            fetch('/rentas/generar-manual', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ periodo: periodo + '-01' })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    let mensaje = data.message;
                    if (data.errores && data.errores.length > 0) {
                        mensaje += '\n\nAdvertencias:\n' + data.errores.join('\n');
                    }
                    alert(mensaje);
                    window.location.reload();
                } else {
                    alert(data.message || 'Error al generar rentas');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al generar rentas');
            });
        }

        function marcarComoPagada(id) {
            document.getElementById('renta_pago_id').value = id;

            // Obtener el total de la renta
            fetch(`/rentas/gestion/${id}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('monto_pagado').value = data.renta.total;
                    }
                });

            document.getElementById('modalPago').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function guardarPago(event) {
            event.preventDefault();

            const id = document.getElementById('renta_pago_id').value;
            const formData = new FormData(event.target);
            const data = Object.fromEntries(formData);

            fetch(`/rentas/gestion/${id}/pagar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    cerrarModalPago();
                    window.location.reload();
                } else {
                    alert(data.message || 'Error al marcar como pagada');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al marcar como pagada');
            });
        }

        function cerrarModalPago() {
            document.getElementById('modalPago').style.display = 'none';
            document.body.style.overflow = '';
        }

        function verDetalleRenta(id) {
            fetch(`/rentas/gestion/${id}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const renta = data.renta;
                        alert(`Detalle de Renta\n\nCliente: ${renta.cliente}\nInmueble: ${renta.inmueble}\nTotal: $${renta.total}\nEstado: ${renta.estado}`);
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Error al cargar detalles');
                });
        }

        function eliminarRentaGenerada(id) {
            if (!confirm('¿Está seguro de eliminar esta renta generada?')) return;

            fetch(`/rentas/gestion/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert(data.message || 'Error al eliminar renta');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al eliminar renta');
            });
        }

        function actualizarEstados() {
            if (!confirm('¿Actualizar estados de rentas atrasadas?')) return;

            fetch('/rentas/actualizar-estados', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert('Error al actualizar estados');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al actualizar estados');
            });
        }

        function filtrarRentas() {
            const estado = document.getElementById('filtro_estado').value.toLowerCase();
            const cliente = document.getElementById('filtro_cliente').value.toLowerCase();
            const mes = document.getElementById('filtro_mes').value;
            const anio = document.getElementById('filtro_anio').value;

            const filas = document.querySelectorAll('#bodyRentas tr');

            filas.forEach(fila => {
                const estadoFila = fila.getAttribute('data-estado');
                const clienteFila = fila.getAttribute('data-cliente');
                const mesFila = fila.getAttribute('data-mes');
                const anioFila = fila.getAttribute('data-anio');

                const cumpleEstado = !estado || estadoFila === estado;
                const cumpleCliente = !cliente || clienteFila.includes(cliente);
                const cumpleMes = !mes || mesFila === mes;
                const cumpleAnio = !anio || anioFila === anio;

                if (cumpleEstado && cumpleCliente && cumpleMes && cumpleAnio) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        }
    </script>
    @endpush
@endsection
