@extends('layouts.app-gray')

@section('title', 'Gestión de Pagos de Honorarios')

@section('content')
<style>
    .card-modern {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .honorario-item {
        display: grid;
        grid-template-columns: 1fr 150px 150px 150px 200px;
        gap: 1rem;
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
        align-items: center;
    }

    .honorario-item:last-child {
        border-bottom: none;
    }

    .honorario-item:hover {
        background: #f8fafc;
    }

    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-pendiente {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-parcial {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-pagado {
        background: #dcfce7;
        color: #166534;
    }

    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .btn-pagar {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .btn-pagar:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
    }

    .btn-historial {
        background: #f3f4f6;
        color: #6b7280;
    }

    .btn-historial:hover {
        background: #e5e7eb;
    }

    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #374151;
    }

    .form-input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.95rem;
    }

    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .progress-bar {
        width: 100%;
        height: 8px;
        background: #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
        margin-top: 0.5rem;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #059669);
        transition: width 0.3s;
    }
</style>

<div style="padding: 2rem;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 700; color: #1e293b; margin: 0;">
                <i class="fas fa-money-check-alt"></i> Gestión de Pagos
            </h1>
            <p style="color: #64748b; margin-top: 0.5rem;">Administra y registra pagos de honorarios por administración</p>
        </div>
        <a href="/dashboard-honorarios" style="padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border-radius: 8px; text-decoration: none; font-weight: 600;">
            <i class="fas fa-chart-pie"></i> Ver Dashboard
        </a>
    </div>

    <!-- Resumen -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div style="background: linear-gradient(135deg, #fef3c7, #fde68a); padding: 1.5rem; border-radius: 12px;">
            <div style="font-size: 0.85rem; color: #92400e; margin-bottom: 0.5rem; font-weight: 600;">Total Pendiente</div>
            <div style="font-size: 2rem; font-weight: 700; color: #d97706;" id="totalPendiente">$0</div>
            <div style="font-size: 0.85rem; color: #92400e; margin-top: 0.5rem;"><span id="cantidadPendiente">0</span> honorarios</div>
        </div>
        <div style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); padding: 1.5rem; border-radius: 12px;">
            <div style="font-size: 0.85rem; color: #1e40af; margin-bottom: 0.5rem; font-weight: 600;">Pagos Parciales</div>
            <div style="font-size: 2rem; font-weight: 700; color: #3b82f6;" id="totalParcial">$0</div>
            <div style="font-size: 0.85rem; color: #1e40af; margin-top: 0.5rem;"><span id="cantidadParcial">0</span> honorarios</div>
        </div>
        <div style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); padding: 1.5rem; border-radius: 12px;">
            <div style="font-size: 0.85rem; color: #166534; margin-bottom: 0.5rem; font-weight: 600;">Cobrado Este Mes</div>
            <div style="font-size: 2rem; font-weight: 700; color: #10b981;" id="cobradoMes">$0</div>
            <div style="font-size: 0.85rem; color: #166534; margin-top: 0.5rem;">Mes actual</div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card-modern">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <select id="filtroEstado" class="form-input" onchange="cargarHonorarios()">
                <option value="">Todos los estados</option>
                <option value="pendiente" selected>Pendientes</option>
                <option value="pagado_parcial">Pagos Parciales</option>
                <option value="pagado_completo">Pagados</option>
            </select>
            <input type="text" id="filtroCliente" class="form-input" placeholder="Buscar cliente..." onkeyup="filtrarLocal()">
            <select id="filtroMes" class="form-input" onchange="cargarHonorarios()">
                <option value="">Todos los meses</option>
                <option value="1">Enero</option>
                <option value="2">Febrero</option>
                <option value="3">Marzo</option>
                <option value="4">Abril</option>
                <option value="5">Mayo</option>
                <option value="6">Junio</option>
                <option value="7">Julio</option>
                <option value="8">Agosto</option>
                <option value="9">Septiembre</option>
                <option value="10">Octubre</option>
                <option value="11">Noviembre</option>
                <option value="12">Diciembre</option>
            </select>
            <input type="number" id="filtroAnio" class="form-input" placeholder="Año" onchange="cargarHonorarios()">
        </div>
    </div>

    <!-- Lista de Honorarios -->
    <div class="card-modern">
        <h3 style="margin-top: 0; margin-bottom: 1.5rem; font-weight: 700;">Honorarios</h3>
        <div id="listaHonorarios">
            <div style="text-align: center; padding: 3rem; color: #94a3b8;">
                <i class="fas fa-spinner fa-spin" style="font-size: 2rem;"></i>
                <p style="margin-top: 1rem;">Cargando...</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Registrar Pago -->
<div id="modalPago" class="modal-overlay">
    <div class="modal-content">
        <h2 style="margin-top: 0; margin-bottom: 1.5rem; font-weight: 700;">
            <i class="fas fa-dollar-sign"></i> Registrar Pago
        </h2>

        <div id="infoPago" style="background: #f8fafc; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <!-- Info del honorario -->
        </div>

        <form id="formPago" onsubmit="registrarPago(event)">
            <div class="form-group">
                <label class="form-label">Fecha de Pago</label>
                <input type="date" id="fechaPago" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Monto</label>
                <input type="number" id="montoPago" class="form-input" step="0.01" min="0.01" required>
            </div>

            <div class="form-group">
                <label class="form-label">Método de Pago</label>
                <select id="metodoPago" class="form-input">
                    <option value="Efectivo">Efectivo</option>
                    <option value="Transferencia">Transferencia</option>
                    <option value="Cheque">Cheque</option>
                    <option value="Tarjeta">Tarjeta</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Referencia / No. Cheque</label>
                <input type="text" id="referenciaPago" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Notas</label>
                <textarea id="notasPago" class="form-input" rows="3"></textarea>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn-action btn-pagar" style="flex: 1;">
                    <i class="fas fa-check"></i> Registrar Pago
                </button>
                <button type="button" class="btn-action btn-historial" onclick="cerrarModal()">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Historial -->
<div id="modalHistorial" class="modal-overlay">
    <div class="modal-content">
        <h2 style="margin-top: 0; margin-bottom: 1.5rem; font-weight: 700;">
            <i class="fas fa-history"></i> Historial de Pagos
        </h2>

        <div id="listaHistorial"></div>

        <div style="margin-top: 2rem;">
            <button class="btn-action btn-historial" onclick="cerrarModalHistorial()" style="width: 100%;">
                <i class="fas fa-times"></i> Cerrar
            </button>
        </div>
    </div>
</div>

<script>
let todosHonorarios = [];
let honorarioSeleccionado = null;

function formatoMoneda(numero) {
    return '$' + parseFloat(numero).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

async function cargarHonorarios() {
    try {
        const estado = document.getElementById('filtroEstado').value;
        const mes = document.getElementById('filtroMes').value;
        const anio = document.getElementById('filtroAnio').value;

        const params = new URLSearchParams();
        if (estado) params.append('estado', estado);
        if (mes) params.append('mes', mes);
        if (anio) params.append('anio', anio);

        const response = await fetch(`/honorarios-administracion/obtener-tracking?${params}`);
        const data = await response.json();

        if (!data.success) {
            alert('Error: ' + data.message);
            return;
        }

        todosHonorarios = data.honorarios;
        renderizarHonorarios();
        calcularResumen();

    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar honorarios');
    }
}

function renderizarHonorarios() {
    const container = document.getElementById('listaHonorarios');

    if (todosHonorarios.length === 0) {
        container.innerHTML = '<div style="text-align: center; padding: 3rem; color: #94a3b8;">No hay honorarios para mostrar</div>';
        return;
    }

    container.innerHTML = todosHonorarios.map(h => {
        const progreso = h.monto_honorario > 0 ? (h.monto_pagado / h.monto_honorario * 100) : 0;
        const badgeClass = h.estado === 'pendiente' ? 'badge-pendiente' :
                          h.estado === 'pagado_parcial' ? 'badge-parcial' : 'badge-pagado';
        const badgeText = h.estado === 'pendiente' ? 'Pendiente' :
                         h.estado === 'pagado_parcial' ? 'Pago Parcial' : 'Pagado';

        return `
            <div class="honorario-item">
                <div>
                    <div style="font-weight: 700; font-size: 1.05rem; margin-bottom: 0.25rem;">${h.cliente || 'Sin cliente'}</div>
                    <div style="font-size: 0.85rem; color: #64748b;">${h.inmueble || '-'} · ${h.mes}/${h.anio}</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: ${progreso}%"></div>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 0.75rem; color: #64748b; margin-bottom: 0.25rem;">Total</div>
                    <div style="font-weight: 700; color: #1e293b;">${formatoMoneda(h.monto_honorario)}</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 0.75rem; color: #64748b; margin-bottom: 0.25rem;">Pagado</div>
                    <div style="font-weight: 700; color: #10b981;">${formatoMoneda(h.monto_pagado)}</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 0.75rem; color: #64748b; margin-bottom: 0.25rem;">Saldo</div>
                    <div style="font-weight: 700; color: #f59e0b;">${formatoMoneda(h.saldo_pendiente)}</div>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <span class="badge ${badgeClass}">${badgeText}</span>
                    ${h.estado !== 'pagado_completo' ? `
                        <button class="btn-action btn-pagar" onclick="abrirModalPago(${h.id})" style="flex: 1;">
                            <i class="fas fa-dollar-sign"></i> Pagar
                        </button>
                    ` : ''}
                    <button class="btn-action btn-historial" onclick="verHistorial(${h.id})">
                        <i class="fas fa-history"></i>
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

function calcularResumen() {
    const pendientes = todosHonorarios.filter(h => h.estado === 'pendiente');
    const parciales = todosHonorarios.filter(h => h.estado === 'pagado_parcial');

    const totalPendiente = pendientes.reduce((sum, h) => sum + parseFloat(h.saldo_pendiente), 0);
    const totalParcial = parciales.reduce((sum, h) => sum + parseFloat(h.saldo_pendiente), 0);

    // Cobrado este mes
    const mesActual = new Date().getMonth() + 1;
    const cobradoMes = todosHonorarios
        .filter(h => h.mes === mesActual)
        .reduce((sum, h) => sum + parseFloat(h.monto_pagado), 0);

    document.getElementById('totalPendiente').textContent = formatoMoneda(totalPendiente);
    document.getElementById('cantidadPendiente').textContent = pendientes.length;
    document.getElementById('totalParcial').textContent = formatoMoneda(totalParcial);
    document.getElementById('cantidadParcial').textContent = parciales.length;
    document.getElementById('cobradoMes').textContent = formatoMoneda(cobradoMes);
}

function filtrarLocal() {
    const busqueda = document.getElementById('filtroCliente').value.toLowerCase();
    const filtrados = todosHonorarios.filter(h =>
        (h.cliente || '').toLowerCase().includes(busqueda) ||
        (h.inmueble || '').toLowerCase().includes(busqueda)
    );

    const temp = todosHonorarios;
    todosHonorarios = filtrados;
    renderizarHonorarios();
    todosHonorarios = temp;
}

async function abrirModalPago(id) {
    const honorario = todosHonorarios.find(h => h.id === id);
    if (!honorario) return;

    honorarioSeleccionado = honorario;

    document.getElementById('infoPago').innerHTML = `
        <div style="margin-bottom: 0.5rem;"><strong>Cliente:</strong> ${honorario.cliente}</div>
        <div style="margin-bottom: 0.5rem;"><strong>Periodo:</strong> ${honorario.mes}/${honorario.anio}</div>
        <div style="margin-bottom: 0.5rem;"><strong>Total Honorario:</strong> ${formatoMoneda(honorario.monto_honorario)}</div>
        <div style="margin-bottom: 0.5rem;"><strong>Ya Pagado:</strong> ${formatoMoneda(honorario.monto_pagado)}</div>
        <div style="font-weight: 700; font-size: 1.1rem; color: #f59e0b;"><strong>Saldo Pendiente:</strong> ${formatoMoneda(honorario.saldo_pendiente)}</div>
    `;

    document.getElementById('fechaPago').value = new Date().toISOString().split('T')[0];
    document.getElementById('montoPago').value = honorario.saldo_pendiente;
    document.getElementById('montoPago').max = honorario.saldo_pendiente;
    document.getElementById('metodoPago').value = 'Transferencia';
    document.getElementById('referenciaPago').value = '';
    document.getElementById('notasPago').value = '';

    document.getElementById('modalPago').style.display = 'flex';
}

function cerrarModal() {
    document.getElementById('modalPago').style.display = 'none';
    honorarioSeleccionado = null;
}

async function registrarPago(event) {
    event.preventDefault();

    if (!honorarioSeleccionado) return;

    try {
        const formData = {
            fecha_pago: document.getElementById('fechaPago').value,
            monto: parseFloat(document.getElementById('montoPago').value),
            metodo_pago: document.getElementById('metodoPago').value,
            referencia: document.getElementById('referenciaPago').value,
            notas: document.getElementById('notasPago').value
        };

        const response = await fetch(`/honorarios-administracion/${honorarioSeleccionado.id}/registrar-pago`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        });

        const data = await response.json();

        if (data.success) {
            alert('Pago registrado exitosamente');
            cerrarModal();
            cargarHonorarios();
        } else {
            alert('Error: ' + data.message);
        }

    } catch (error) {
        console.error('Error:', error);
        alert('Error al registrar el pago');
    }
}

async function verHistorial(id) {
    try {
        const response = await fetch(`/honorarios-administracion/${id}/pagos`);
        const data = await response.json();

        if (!data.success) {
            alert('Error: ' + data.message);
            return;
        }

        const honorario = data.honorario;
        const pagos = data.pagos;

        let html = `
            <div style="background: #f8fafc; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <div><strong>Cliente:</strong> ${honorario.cliente}</div>
                <div><strong>Periodo:</strong> ${honorario.mes}/${honorario.anio}</div>
                <div style="margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px solid #e2e8f0;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Total:</span>
                        <strong>${formatoMoneda(honorario.monto_honorario)}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Pagado:</span>
                        <strong style="color: #10b981;">${formatoMoneda(honorario.monto_pagado)}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.1rem;">
                        <span>Pendiente:</span>
                        <strong style="color: #f59e0b;">${formatoMoneda(honorario.saldo_pendiente)}</strong>
                    </div>
                </div>
            </div>
        `;

        if (pagos.length === 0) {
            html += '<p style="text-align: center; color: #94a3b8; padding: 2rem;">No hay pagos registrados</p>';
        } else {
            html += pagos.map(p => `
                <div style="border-bottom: 1px solid #e2e8f0; padding: 1rem 0;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <div>
                            <div style="font-weight: 700;">${formatoMoneda(p.monto)}</div>
                            <div style="font-size: 0.85rem; color: #64748b;">${new Date(p.fecha_pago).toLocaleDateString('es-MX')}</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 0.85rem; color: #64748b;">${p.metodo_pago || 'No especificado'}</div>
                            ${p.referencia ? `<div style="font-size: 0.85rem; color: #64748b;">Ref: ${p.referencia}</div>` : ''}
                        </div>
                    </div>
                    ${p.notas ? `<div style="font-size: 0.85rem; color: #64748b; font-style: italic;">${p.notas}</div>` : ''}
                </div>
            `).join('');
        }

        document.getElementById('listaHistorial').innerHTML = html;
        document.getElementById('modalHistorial').style.display = 'flex';

    } catch (error) {
        console.error('Error:', error);
        alert('Error al obtener historial');
    }
}

function cerrarModalHistorial() {
    document.getElementById('modalHistorial').style.display = 'none';
}

// Cerrar modales al hacer click fuera
document.getElementById('modalPago').addEventListener('click', function(e) {
    if (e.target === this) cerrarModal();
});

document.getElementById('modalHistorial').addEventListener('click', function(e) {
    if (e.target === this) cerrarModalHistorial();
});

// Cargar al iniciar
window.addEventListener('DOMContentLoaded', cargarHonorarios);
</script>

@endsection
