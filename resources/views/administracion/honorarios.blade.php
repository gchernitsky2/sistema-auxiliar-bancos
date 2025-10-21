@extends('layouts.app-gray')

@section('title', 'Honorarios por Administración')

@section('content')
<style>
    .card-modern {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .filter-input {
        padding: 0.5rem;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
    }

    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    thead {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        position: sticky;
        top: 0;
    }

    th {
        padding: 1rem;
        text-align: left;
        font-weight: 700;
        color: #1e293b;
        border-bottom: 2px solid #cbd5e1;
    }

    td {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    tbody tr:hover {
        background-color: #f8fafc;
    }

    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-pendiente {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-cobrado {
        background: #dcfce7;
        color: #166534;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        padding: 1.5rem 1rem;
        border-radius: 12px;
        color: white;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .stat-value {
        font-size: 2.25rem;
        font-weight: 700;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-sm {
        padding: 0.35rem 0.75rem;
        font-size: 0.8rem;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-success {
        background: #10b981;
        color: white;
    }
</style>

<div style="padding: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 700; color: #1e293b; margin: 0;">
            <i class="fas fa-percent"></i> Honorarios por Administración
        </h1>
    </div>

    <!-- Estadísticas -->
    <div class="stats-grid">
        <div class="stat-card" style="border-left: 4px solid #f59e0b; background: linear-gradient(135deg, #fffbeb, #fef3c7);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <div class="stat-label">💰 A Cobrar</div>
                <i class="fas fa-clock" style="color: #f59e0b; font-size: 1.5rem;"></i>
            </div>
            <div class="stat-value" style="color: #d97706;" id="totalPendiente">$0.00</div>
            <small style="color: #92400e; font-weight: 600;" id="cantidadPendiente">0 honorarios</small>
        </div>
        <div class="stat-card" style="border-left: 4px solid #10b981; background: linear-gradient(135deg, #f0fdf4, #dcfce7);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <div class="stat-label">✅ Cobrados</div>
                <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.5rem;"></i>
            </div>
            <div class="stat-value" style="color: #059669;" id="totalCobrado">$0.00</div>
            <small style="color: #166534; font-weight: 600;" id="cantidadCobrado">0 honorarios</small>
        </div>
        <div class="stat-card" style="border-left: 4px solid #3b82f6; background: linear-gradient(135deg, #eff6ff, #dbeafe);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <div class="stat-label">📊 Rentas Pagadas</div>
                <i class="fas fa-dollar-sign" style="color: #3b82f6; font-size: 1.5rem;"></i>
            </div>
            <div class="stat-value" style="color: #1d4ed8;" id="totalRentasPagadas">$0.00</div>
            <small style="color: #1e40af; font-weight: 600;" id="cantidadRentasPagadas">0 rentas</small>
        </div>
        <div class="stat-card" style="border-left: 4px solid #8b5cf6; background: linear-gradient(135deg, #faf5ff, #f3e8ff);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <div class="stat-label">📈 % Promedio</div>
                <i class="fas fa-percent" style="color: #8b5cf6; font-size: 1.5rem;"></i>
            </div>
            <div class="stat-value" style="color: #7c3aed;" id="promedioPorcentaje">10.00%</div>
            <small style="color: #6d28d9; font-weight: 600;">Comisión</small>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card-modern">
        <h3 style="margin-top: 0; margin-bottom: 1rem; font-weight: 600;">
            <i class="fas fa-filter"></i> Filtros
        </h3>
        <div class="filters-grid">
            <select class="filter-input" id="filtroEstado">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendiente</option>
                <option value="cobrado">Cobrado</option>
            </select>

            <input type="text" class="filter-input" id="filtroCliente" placeholder="Buscar cliente...">

            <select class="filter-input" id="filtroMes">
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

            <input type="number" class="filter-input" id="filtroAnio" placeholder="Año">

            <button class="btn-primary" onclick="cargarHonorarios()">
                <i class="fas fa-search"></i> Buscar
            </button>
        </div>
    </div>

    <!-- Tabla de honorarios -->
    <div class="card-modern">
        <div class="table-container">
            <table id="tablaHonorarios">
                <thead>
                    <tr>
                        <th>Periodo</th>
                        <th>Cliente</th>
                        <th>Inmueble</th>
                        <th style="text-align: right;">Renta Base</th>
                        <th style="text-align: center;">% Honorarios</th>
                        <th style="text-align: right;">Monto Honorarios</th>
                        <th>Estado</th>
                        <th>Fecha Cobro</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="cuerpoTabla">
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 2rem; color: #64748b;">
                            <i class="fas fa-spinner fa-spin"></i> Cargando...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para Editar Porcentaje -->
<div id="modalEditarPorcentaje" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 2rem; width: 90%; max-width: 500px;">
        <h3 style="margin-top: 0;">Editar Porcentaje de Honorarios</h3>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Cliente</label>
            <input type="text" id="editCliente" readonly style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; background: #f8fafc;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Renta Base</label>
            <input type="text" id="editRentaBase" readonly style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; background: #f8fafc;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Porcentaje de Honorarios (%) *</label>
            <input type="number" id="editPorcentaje" step="0.01" min="0" max="100" style="width: 100%; padding: 0.5rem; border: 2px solid #8b5cf6; border-radius: 6px; font-size: 1.1rem; font-weight: 700;">
            <small style="color: #64748b;">Ingresa el porcentaje de comisión (ej: 10 para 10%)</small>
        </div>

        <div style="margin-bottom: 1.5rem; padding: 1rem; background: #f0f9ff; border-radius: 6px; border: 2px solid #3b82f6;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 600; color: #1e40af;">Monto de Honorarios:</span>
                <span id="editMontoCalculado" style="font-size: 1.5rem; font-weight: 700; color: #3b82f6;">$0.00</span>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <button onclick="cerrarModalEditar()" style="padding: 0.6rem 1.2rem; border: 1px solid #ddd; background: white; border-radius: 6px; cursor: pointer; font-weight: 600;">
                Cancelar
            </button>
            <button onclick="guardarPorcentaje()" class="btn-primary">
                <i class="fas fa-save"></i> Guardar Cambios
            </button>
        </div>
    </div>
</div>

<script>
let todosHonorarios = [];

function formatoContable(numero) {
    const num = parseFloat(numero);
    if (isNaN(num)) return '0.00';
    return num.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatoPorcentaje(numero) {
    const num = parseFloat(numero);
    if (isNaN(num)) return '0.00';
    return num.toFixed(2);
}

function getNombreMes(mes) {
    const meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                   'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    return meses[parseInt(mes)] || '';
}

async function cargarHonorarios() {
    try {
        const estado = document.getElementById('filtroEstado').value;
        const cliente = document.getElementById('filtroCliente').value;
        const mes = document.getElementById('filtroMes').value;
        const anio = document.getElementById('filtroAnio').value;

        const params = new URLSearchParams();
        if (estado) params.append('estado', estado);
        if (cliente) params.append('cliente', cliente);
        if (mes) params.append('mes', mes);
        if (anio) params.append('anio', anio);

        const response = await fetch(`/honorarios-administracion/obtener?${params}`);
        const data = await response.json();

        if (!data.success) {
            alert('Error al cargar honorarios: ' + data.message);
            return;
        }

        todosHonorarios = data.honorarios;
        renderizarTabla();
        calcularEstadisticas();

    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar los honorarios');
    }
}

function renderizarTabla() {
    const tbody = document.getElementById('cuerpoTabla');

    if (todosHonorarios.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" style="text-align: center; padding: 2rem; color: #64748b;">No hay honorarios registrados</td></tr>';
        return;
    }

    tbody.innerHTML = todosHonorarios.map(hon => `
        <tr>
            <td>${getNombreMes(hon.mes)} ${hon.anio}</td>
            <td style="font-weight: 600;">${hon.cliente || ''}</td>
            <td>${hon.inmueble_nombre || ''}</td>
            <td style="text-align: right; font-weight: 600;">$${formatoContable(hon.renta_base || 0)}</td>
            <td style="text-align: center; font-weight: 700; color: #8b5cf6;">
                ${formatoPorcentaje(hon.porcentaje_honorarios || 0)}%
                <button class="btn-sm" onclick="editarPorcentaje(${hon.id})" title="Editar %" style="background: #8b5cf6; color: white; margin-left: 0.5rem;">
                    <i class="fas fa-edit"></i>
                </button>
            </td>
            <td style="text-align: right; font-weight: 700; color: #3b82f6;">$${formatoContable(hon.monto_honorarios || 0)}</td>
            <td>
                <span class="badge badge-${hon.estado || 'pendiente'}">${hon.estado || 'pendiente'}</span>
            </td>
            <td>${hon.fecha_cobro ? new Date(hon.fecha_cobro).toLocaleDateString('es-MX') : '-'}</td>
            <td style="text-align: center;">
                ${(hon.estado !== 'cobrado') ? `
                    <button class="btn-sm btn-success" onclick="marcarCobrado(${hon.id})" title="Marcar como Cobrado">
                        <i class="fas fa-check"></i> Cobrar
                    </button>
                ` : '-'}
            </td>
        </tr>
    `).join('');
}

function calcularEstadisticas() {
    const honorariosPendientes = todosHonorarios.filter(h => h.estado === 'pendiente');
    const honorariosCobrados = todosHonorarios.filter(h => h.estado === 'cobrado');

    const montoPendiente = honorariosPendientes.reduce((sum, h) => sum + parseFloat(h.monto_honorarios || 0), 0);
    const montoCobrado = honorariosCobrados.reduce((sum, h) => sum + parseFloat(h.monto_honorarios || 0), 0);

    // Total de rentas pagadas (base para los honorarios)
    const totalRentasPagadas = todosHonorarios.reduce((sum, h) => sum + parseFloat(h.renta_base || 0), 0);

    const promedio = todosHonorarios.length > 0
        ? todosHonorarios.reduce((sum, h) => sum + parseFloat(h.porcentaje_honorarios || 0), 0) / todosHonorarios.length
        : 10;

    // Actualizar estadísticas
    document.getElementById('totalPendiente').textContent = '$' + formatoContable(montoPendiente);
    document.getElementById('cantidadPendiente').textContent = honorariosPendientes.length + ' honorario' + (honorariosPendientes.length !== 1 ? 's' : '');

    document.getElementById('totalCobrado').textContent = '$' + formatoContable(montoCobrado);
    document.getElementById('cantidadCobrado').textContent = honorariosCobrados.length + ' honorario' + (honorariosCobrados.length !== 1 ? 's' : '');

    document.getElementById('totalRentasPagadas').textContent = '$' + formatoContable(totalRentasPagadas);
    document.getElementById('cantidadRentasPagadas').textContent = todosHonorarios.length + ' renta' + (todosHonorarios.length !== 1 ? 's' : '');

    document.getElementById('promedioPorcentaje').textContent = formatoPorcentaje(promedio) + '%';
}

async function marcarCobrado(id) {
    if (!confirm('¿Marcar este honorario como cobrado?')) {
        return;
    }

    try {
        const response = await fetch(`/honorarios-administracion/${id}/marcar-cobrado`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        const data = await response.json();

        if (!data.success) {
            alert('Error: ' + data.message);
            return;
        }

        alert('✅ Honorario marcado como cobrado');
        cargarHonorarios();

    } catch (error) {
        console.error('Error:', error);
        alert('Error al marcar como cobrado');
    }
}

// Cargar al inicio
window.addEventListener('DOMContentLoaded', () => {
    cargarHonorarios();
});

let honorarioActual = null;

function editarPorcentaje(id) {
    honorarioActual = todosHonorarios.find(h => h.id === id);
    if (!honorarioActual) return;

    document.getElementById('editCliente').value = `${honorarioActual.cliente} - ${honorarioActual.inmueble_nombre}`;
    document.getElementById('editRentaBase').value = '$' + formatoContable(honorarioActual.renta_base);
    document.getElementById('editPorcentaje').value = honorarioActual.porcentaje_honorarios;

    calcularMontoHonorarios();

    document.getElementById('modalEditarPorcentaje').style.display = 'flex';
}

function cerrarModalEditar() {
    document.getElementById('modalEditarPorcentaje').style.display = 'none';
    honorarioActual = null;
}

function calcularMontoHonorarios() {
    if (!honorarioActual) return;

    const porcentaje = parseFloat(document.getElementById('editPorcentaje').value) || 0;
    const rentaBase = parseFloat(honorarioActual.renta_base) || 0;
    const monto = rentaBase * (porcentaje / 100);

    document.getElementById('editMontoCalculado').textContent = '$' + formatoContable(monto);
}

async function guardarPorcentaje() {
    if (!honorarioActual) return;

    const porcentaje = parseFloat(document.getElementById('editPorcentaje').value);

    if (isNaN(porcentaje) || porcentaje < 0 || porcentaje > 100) {
        alert('Por favor ingresa un porcentaje válido entre 0 y 100');
        return;
    }

    try {
        const response = await fetch(`/honorarios-administracion/${honorarioActual.id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                porcentaje_honorarios: porcentaje
            })
        });

        const data = await response.json();

        if (!data.success) {
            alert('Error: ' + data.message);
            return;
        }

        alert(`✅ Porcentaje actualizado exitosamente\n\nNuevo porcentaje: ${porcentaje}%\nNuevo monto: $${formatoContable(data.honorario.monto_honorarios)}`);
        cerrarModalEditar();
        cargarHonorarios();

    } catch (error) {
        console.error('Error:', error);
        alert('Error al guardar el porcentaje');
    }
}

// Event listener para recalcular automáticamente
document.addEventListener('DOMContentLoaded', () => {
    const inputPorcentaje = document.getElementById('editPorcentaje');
    if (inputPorcentaje) {
        inputPorcentaje.addEventListener('input', calcularMontoHonorarios);
    }
});

// Event listeners para filtros
['filtroEstado', 'filtroMes', 'filtroAnio'].forEach(id => {
    document.getElementById(id)?.addEventListener('change', cargarHonorarios);
});

document.getElementById('filtroCliente')?.addEventListener('keyup', (e) => {
    if (e.key === 'Enter') cargarHonorarios();
});
</script>

@endsection
