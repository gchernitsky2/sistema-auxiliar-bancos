@extends('layouts.app-gray')

@section('title', 'Dashboard de Honorarios')

@section('content')
<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-left: 4px solid;
        cursor: pointer;
        transition: all 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .stat-card.blue { border-left-color: #3b82f6; }
    .stat-card.green { border-left-color: #10b981; }
    .stat-card.yellow { border-left-color: #f59e0b; }
    .stat-card.purple { border-left-color: #8b5cf6; }
    .stat-card.red { border-left-color: #ef4444; }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .stat-title {
        font-size: 0.85rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #94a3b8;
    }

    .chart-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 1.5rem;
    }

    .chart-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #1e293b;
    }

    .table-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .alert-vencimiento {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: #fef3c7;
        border: 1px solid #fbbf24;
        border-radius: 8px;
        margin-bottom: 0.75rem;
    }

    .alert-vencimiento.urgente {
        background: #fee2e2;
        border-color: #ef4444;
    }

    .progress-ring {
        width: 120px;
        height: 120px;
    }

    .btn-nav {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        color: #6b7280;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .btn-nav:hover {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-nav.back:hover {
        transform: translateX(-2px);
    }

    .btn-nav.forward:hover {
        transform: translateX(2px);
    }

    .nav-buttons {
        display: flex;
        gap: 0.5rem;
    }

    /* Tooltip para botones */
    .btn-nav {
        position: relative;
    }

    .btn-nav::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: -35px;
        left: 50%;
        transform: translateX(-50%) scale(0.9);
        background: rgba(0, 0, 0, 0.9);
        color: white;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: all 0.2s;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    .btn-nav:hover::after {
        opacity: 1;
        transform: translateX(-50%) scale(1);
    }

    .btn-nav::before {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-bottom: 6px solid rgba(0, 0, 0, 0.9);
        opacity: 0;
        pointer-events: none;
        transition: all 0.2s;
        z-index: 1001;
    }

    .btn-nav:hover::before {
        opacity: 1;
    }

    /* Modal de detalles */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9998;
        animation: fadeIn 0.2s;
    }

    .modal-container {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 900px;
        width: 90%;
        max-height: 80vh;
        overflow: hidden;
        z-index: 9999;
        animation: slideIn 0.3s;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translate(-50%, -45%);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%);
        }
    }

    .modal-header {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #64748b;
        cursor: pointer;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .modal-close:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .modal-body {
        padding: 1.5rem 2rem;
        max-height: calc(80vh - 140px);
        overflow-y: auto;
    }

    .modal-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modal-table th {
        background: #f8fafc;
        padding: 0.75rem;
        text-align: left;
        font-weight: 600;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.85rem;
    }

    .modal-table td {
        padding: 0.75rem;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.9rem;
    }

    .modal-table tbody tr:hover {
        background: #f8fafc;
    }

    .badge-estado {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-pendiente {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-pagado {
        background: #dcfce7;
        color: #166534;
    }

    .badge-parcial {
        background: #dbeafe;
        color: #1e40af;
    }

    /* Vista previa flotante */
    .preview-tooltip {
        position: absolute;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        padding: 1rem;
        z-index: 10000;
        display: none;
        min-width: 600px;
        max-width: 800px;
        max-height: 500px;
        overflow-y: auto;
        animation: fadeInPreview 0.2s ease-out;
    }

    .preview-tooltip.show {
        display: block;
    }

    @keyframes fadeInPreview {
        from {
            opacity: 0;
            transform: translateY(-10px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .preview-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .preview-close {
        background: none;
        border: none;
        font-size: 1.2rem;
        color: #64748b;
        cursor: pointer;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .preview-close:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .preview-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }

    .preview-table th {
        background: #f8fafc;
        padding: 0.5rem;
        text-align: left;
        font-weight: 600;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .preview-table td {
        padding: 0.5rem;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.8rem;
    }

    .preview-table tbody tr:hover {
        background: #f8fafc;
    }

    .preview-table tbody tr:last-child td {
        border-bottom: none;
    }

    .preview-empty {
        text-align: center;
        padding: 2rem;
        color: #94a3b8;
        font-size: 0.9rem;
    }

    .preview-footer {
        margin-top: 1rem;
        padding-top: 0.75rem;
        border-top: 2px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        color: #64748b;
    }

    .preview-footer-total {
        font-weight: 700;
        color: #1e293b;
        font-size: 1rem;
    }

    /* Indicador de hover en cards */
    .stat-card {
        position: relative;
    }

    .stat-card::after {
        content: '👁️ Vista Previa';
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        font-size: 0.7rem;
        color: white;
        background: rgba(0, 0, 0, 0.6);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        opacity: 0;
        transition: opacity 0.2s;
        pointer-events: none;
    }

    .stat-card:hover::after {
        opacity: 1;
    }
</style>

<div style="padding: 2rem;">
    <!-- Header -->
    <div class="header-section" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1rem;">
            <div>
                <h1 style="font-size: 2rem; font-weight: 700; color: #1e293b; margin: 0;">
                    <i class="fas fa-chart-pie"></i> Dashboard de Honorarios
                </h1>
                <p style="color: #64748b; margin-top: 0.5rem;">Panel de control y estadísticas de honorarios por administración</p>
            </div>

            <!-- Selector de Mes -->
            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <label style="font-weight: 600; color: #475569; font-size: 0.9rem;">
                    <i class="fas fa-calendar-alt"></i> Filtrar por:
                </label>
                <select id="mesSelector" onchange="cambiarMes()" style="padding: 0.5rem 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9rem; font-weight: 500; color: #1e293b; cursor: pointer; background: white; min-width: 120px;">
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
                <select id="anioSelector" onchange="cambiarMes()" style="padding: 0.5rem 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9rem; font-weight: 500; color: #1e293b; cursor: pointer; background: white; min-width: 100px;">
                </select>
            </div>
        </div>
    </div>

    <!-- Estadísticas Principales -->
    <div class="dashboard-grid">
        <div class="stat-card blue"
             onmouseenter="mostrarPreview(event, 'todos')"
             onmouseleave="ocultarPreview()"
             onclick="abrirDetalleIngresos('todos')"
             title="Hover para vista previa, Click para ver detalles">
            <div class="stat-header">
                <div class="stat-title">Total Honorarios</div>
                <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <div class="stat-value" style="color: #3b82f6;" id="totalHonorarios">$0</div>
            <div class="stat-label">Honorarios generados</div>
        </div>

        <div class="stat-card green"
             onmouseenter="mostrarPreviewRentas(event)"
             onmouseleave="ocultarPreview()"
             onclick="abrirDetalleRentasCobradas()"
             title="Hover para vista previa, Click para ver detalles">
            <div class="stat-header">
                <div class="stat-title">Rentas Cobradas (<span id="mesNombre">Mes</span>)</div>
                <div class="stat-icon" style="background: #dcfce7; color: #10b981;">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
            <div class="stat-value" style="color: #10b981;" id="totalRentasCobradas">$0</div>
            <div class="stat-label"><span id="cantidadRentasCobradas">0</span> rentas cobradas</div>
        </div>

        <div class="stat-card yellow"
             onmouseenter="mostrarPreview(event, 'pendiente')"
             onmouseleave="ocultarPreview()"
             onclick="abrirDetalleIngresos('pendiente')"
             title="Hover para vista previa, Click para ver detalles">
            <div class="stat-header">
                <div class="stat-title">Por Cobrar</div>
                <div class="stat-icon" style="background: #fef3c7; color: #f59e0b;">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="stat-value" style="color: #f59e0b;" id="totalPendiente">$0</div>
            <div class="stat-label"><span id="cantidadPendiente">0</span> honorarios pendientes</div>
        </div>

        <div class="stat-card purple">
            <div class="stat-header">
                <div class="stat-title">Tasa de Cobro</div>
                <div class="stat-icon" style="background: #f3e8ff; color: #8b5cf6;">
                    <i class="fas fa-percent"></i>
                </div>
            </div>
            <div class="stat-value" style="color: #8b5cf6;" id="tasaCobro">0%</div>
            <div class="stat-label">Eficiencia de cobro</div>
        </div>
    </div>

    <!-- Gráficas -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
        <div class="chart-card">
            <h3 class="chart-title"><i class="fas fa-chart-line"></i> Tendencia Últimos 6 Meses</h3>
            <canvas id="chartTendencia" height="100"></canvas>
        </div>

        <div class="chart-card">
            <h3 class="chart-title"><i class="fas fa-chart-pie"></i> Distribución</h3>
            <canvas id="chartDistribucion" height="200"></canvas>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
        <div class="chart-card">
            <h3 class="chart-title"><i class="fas fa-users"></i> Top 10 Clientes</h3>
            <canvas id="chartClientes" height="150"></canvas>
        </div>

        <div class="table-card">
            <h3 class="chart-title"><i class="fas fa-exclamation-triangle"></i> Honorarios Vencidos</h3>
            <div id="listaVencimientos"></div>
        </div>
    </div>

    <!-- Mes Actual -->
    <div class="chart-card">
        <h3 class="chart-title"><i class="fas fa-calendar-alt"></i> Honorarios del Mes Actual</h3>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;">
            <div style="text-align: center; padding: 1.5rem; background: #f8fafc; border-radius: 8px;">
                <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.5rem;">Total</div>
                <div style="font-size: 2rem; font-weight: 700; color: #3b82f6;" id="mesTotal">$0</div>
            </div>
            <div style="text-align: center; padding: 1.5rem; background: #f0fdf4; border-radius: 8px;">
                <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.5rem;">Cobrado</div>
                <div style="font-size: 2rem; font-weight: 700; color: #10b981;" id="mesCobrado">$0</div>
            </div>
            <div style="text-align: center; padding: 1.5rem; background: #fffbeb; border-radius: 8px;">
                <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.5rem;">Pendiente</div>
                <div style="font-size: 2rem; font-weight: 700; color: #f59e0b;" id="mesPendiente">$0</div>
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
        <a href="/reportes/honorarios-administracion" class="btn-primary" style="background: linear-gradient(135deg, #3b82f6, #2563eb); text-decoration: none;">
            <i class="fas fa-file-alt"></i> Ver Reporte Completo
        </a>
        <a href="/honorarios-administracion" class="btn-primary" style="background: linear-gradient(135deg, #10b981, #059669); text-decoration: none;">
            <i class="fas fa-list"></i> Gestionar Honorarios
        </a>
    </div>
</div>

<!-- Modal de Detalles de Ingresos -->
<div class="modal-overlay" id="modalOverlay" onclick="cerrarModal()"></div>
<div class="modal-container" id="modalDetalles">
    <div class="modal-header">
        <h3 class="modal-title" id="modalTitulo">Detalles de Ingresos</h3>
        <button class="modal-close" onclick="cerrarModal()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="modal-body">
        <div id="modalLoading" style="text-align: center; padding: 2rem; display: none;">
            <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: #3b82f6;"></i>
            <p style="margin-top: 1rem; color: #64748b;">Cargando datos...</p>
        </div>
        <div id="modalContenido"></div>
    </div>
</div>

<!-- Tooltip de Vista Previa -->
<div class="preview-tooltip" id="previewTooltip">
    <div class="preview-header">
        <div class="preview-title">
            <i class="fas fa-eye"></i>
            <span id="previewTitulo">Vista Previa</span>
        </div>
        <button class="preview-close" onclick="cerrarPreview()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div id="previewContenido"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let chartTendencia, chartDistribucion, chartClientes;

function formatoMoneda(numero) {
    return '$' + parseFloat(numero).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// Nombres de meses
const nombresMeses = [
    '', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];

// Inicializar selectores
function inicializarSelectores() {
    const anioActual = new Date().getFullYear();
    const mesActual = new Date().getMonth() + 1;

    // Llenar selector de años (últimos 5 años)
    const anioSelector = document.getElementById('anioSelector');
    for (let i = 0; i < 5; i++) {
        const anio = anioActual - i;
        const option = document.createElement('option');
        option.value = anio;
        option.textContent = anio;
        if (anio === anioActual) {
            option.selected = true;
        }
        anioSelector.appendChild(option);
    }

    // Seleccionar mes actual
    document.getElementById('mesSelector').value = mesActual;
}

// Cambiar mes y recargar datos
function cambiarMes() {
    const mes = document.getElementById('mesSelector').value;
    const anio = document.getElementById('anioSelector').value;

    // Actualizar nombre del mes en el card
    document.getElementById('mesNombre').textContent = nombresMeses[mes] + ' ' + anio;

    cargarDashboard();
}

async function cargarDashboard() {
    try {
        const mes = document.getElementById('mesSelector').value;
        const anio = document.getElementById('anioSelector').value;

        const response = await fetch(`/dashboard-honorarios/estadisticas?mes=${mes}&anio=${anio}`);
        const data = await response.json();

        if (!data.success) {
            console.error('Error:', data.message);
            return;
        }

        const stats = data.estadisticas;

        // Actualizar estadísticas principales
        document.getElementById('totalHonorarios').textContent = formatoMoneda(stats.general.total_honorarios);

        // NUEVO: Actualizar rentas cobradas del mes seleccionado
        document.getElementById('totalRentasCobradas').textContent = formatoMoneda(stats.mes_seleccionado.rentas_cobradas);
        document.getElementById('cantidadRentasCobradas').textContent = stats.mes_seleccionado.cantidad_rentas;
        document.getElementById('mesNombre').textContent = nombresMeses[stats.mes_seleccionado.mes] + ' ' + stats.mes_seleccionado.anio;

        document.getElementById('totalPendiente').textContent = formatoMoneda(stats.general.total_pendiente);

        // Tasa de cobro con formato mejorado
        const tasaCobro = parseFloat(stats.general.tasa_cobro || 0);
        document.getElementById('tasaCobro').textContent = tasaCobro.toFixed(2) + '%';

        document.getElementById('cantidadPendiente').textContent = stats.general.honorarios_pendientes;

        // Mes actual
        document.getElementById('mesTotal').textContent = formatoMoneda(stats.mes_actual.total);
        document.getElementById('mesCobrado').textContent = formatoMoneda(stats.mes_actual.pagado);
        document.getElementById('mesPendiente').textContent = formatoMoneda(stats.mes_actual.pendiente);

        // Gráfica de tendencia
        renderizarTendencia(stats.tendencia);

        // Gráfica de distribución
        renderizarDistribucion(stats.general);

        // Gráfica de clientes
        renderizarClientes(stats.por_cliente);

        // Vencimientos
        renderizarVencimientos(stats.vencimientos);

    } catch (error) {
        console.error('Error al cargar dashboard:', error);
    }
}

function renderizarTendencia(tendencia) {
    const ctx = document.getElementById('chartTendencia').getContext('2d');

    if (chartTendencia) chartTendencia.destroy();

    chartTendencia = new Chart(ctx, {
        type: 'line',
        data: {
            labels: tendencia.map(t => t.mes),
            datasets: [{
                label: 'Honorarios Generados',
                data: tendencia.map(t => t.total),
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Cobrado',
                data: tendencia.map(t => t.pagado),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Pendiente',
                data: tendencia.map(t => t.pendiente),
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
}

function renderizarDistribucion(general) {
    const ctx = document.getElementById('chartDistribucion').getContext('2d');

    if (chartDistribucion) chartDistribucion.destroy();

    chartDistribucion = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Cobrado', 'Pendiente'],
            datasets: [{
                data: [general.total_pagado, general.total_pendiente],
                backgroundColor: ['#10b981', '#f59e0b'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

function renderizarClientes(clientes) {
    const ctx = document.getElementById('chartClientes').getContext('2d');

    if (chartClientes) chartClientes.destroy();

    chartClientes = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: clientes.map(c => c.cliente || 'Sin nombre'),
            datasets: [{
                label: 'Total Honorarios',
                data: clientes.map(c => c.total_honorarios),
                backgroundColor: '#3b82f6'
            }, {
                label: 'Pendiente',
                data: clientes.map(c => c.total_pendiente),
                backgroundColor: '#f59e0b'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
}

function renderizarVencimientos(vencimientos) {
    const container = document.getElementById('listaVencimientos');

    if (vencimientos.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #64748b; padding: 2rem;">No hay honorarios vencidos</p>';
        return;
    }

    container.innerHTML = vencimientos.map(v => {
        const dias = Math.abs(v.dias_vencido);
        const esUrgente = dias > 60;
        const claseAlerta = esUrgente ? 'urgente' : '';

        return `
            <div class="alert-vencimiento ${claseAlerta}">
                <i class="fas fa-${esUrgente ? 'exclamation-circle' : 'exclamation-triangle'}" style="font-size: 1.5rem; color: ${esUrgente ? '#ef4444' : '#f59e0b'};"></i>
                <div style="flex: 1;">
                    <div style="font-weight: 600; margin-bottom: 0.25rem;">${v.cliente} - ${v.periodo}</div>
                    <div style="font-size: 0.85rem; color: #64748b;">${dias} días de antigüedad</div>
                </div>
                <div style="font-weight: 700; font-size: 1.1rem; color: ${esUrgente ? '#dc2626' : '#d97706'};">
                    ${formatoMoneda(v.monto)}
                </div>
            </div>
        `;
    }).join('');
}

// Abrir modal con detalles de ingresos
async function abrirDetalleIngresos(filtro) {
    const modalOverlay = document.getElementById('modalOverlay');
    const modalDetalles = document.getElementById('modalDetalles');
    const modalTitulo = document.getElementById('modalTitulo');
    const modalLoading = document.getElementById('modalLoading');
    const modalContenido = document.getElementById('modalContenido');

    // Configurar título según el filtro
    const titulos = {
        'todos': 'Todos los Honorarios',
        'pendiente': 'Honorarios Pendientes',
        'pagado_completo': 'Honorarios Cobrados',
        'pagado_parcial': 'Honorarios con Pago Parcial'
    };
    modalTitulo.textContent = titulos[filtro] || 'Detalles de Ingresos';

    // Mostrar modal y loading
    modalOverlay.style.display = 'block';
    modalDetalles.style.display = 'block';
    modalLoading.style.display = 'block';
    modalContenido.innerHTML = '';

    try {
        // Obtener datos de honorarios con tracking
        const params = new URLSearchParams();
        if (filtro !== 'todos') {
            params.append('estado', filtro);
        }

        const response = await fetch(`/honorarios-administracion/obtener-tracking?${params}`);
        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'Error al cargar datos');
        }

        const honorarios = data.honorarios;

        // Ocultar loading
        modalLoading.style.display = 'none';

        if (honorarios.length === 0) {
            modalContenido.innerHTML = `
                <div style="text-align: center; padding: 3rem; color: #64748b;">
                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p style="font-size: 1.1rem; font-weight: 600;">No hay honorarios para mostrar</p>
                    <p style="font-size: 0.9rem; margin-top: 0.5rem;">No se encontraron registros con los criterios seleccionados</p>
                </div>
            `;
            return;
        }

        // Renderizar tabla
        let html = `
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Inmueble</th>
                        <th>Periodo</th>
                        <th style="text-align: right;">Monto Honorario</th>
                        <th style="text-align: right;">Pagado</th>
                        <th style="text-align: right;">Saldo</th>
                        <th style="text-align: center;">Estado</th>
                    </tr>
                </thead>
                <tbody>
        `;

        honorarios.forEach(h => {
            const estadoClase = h.estado === 'pagado_completo' ? 'badge-pagado' :
                              h.estado === 'pagado_parcial' ? 'badge-parcial' : 'badge-pendiente';
            const estadoTexto = h.estado === 'pagado_completo' ? 'Al Corriente' :
                              h.estado === 'pagado_parcial' ? 'Pago Parcial' : 'Con Adeudo';

            html += `
                <tr>
                    <td style="font-weight: 600;">${h.cliente || 'Sin cliente'}</td>
                    <td>${h.inmueble || 'Sin inmueble'}</td>
                    <td>${h.mes}/${h.anio}</td>
                    <td style="text-align: right; font-weight: 600;">${formatoMoneda(h.monto_honorario)}</td>
                    <td style="text-align: right; color: #10b981;">${formatoMoneda(h.monto_pagado)}</td>
                    <td style="text-align: right; color: ${h.saldo_pendiente > 0 ? '#f59e0b' : '#10b981'};">${formatoMoneda(h.saldo_pendiente)}</td>
                    <td style="text-align: center;">
                        <span class="badge-estado ${estadoClase}">${estadoTexto}</span>
                    </td>
                </tr>
            `;
        });

        html += `
                </tbody>
                <tfoot>
                    <tr style="background: #f8fafc; font-weight: 700;">
                        <td colspan="3" style="text-align: right; padding-top: 1rem;">TOTALES:</td>
                        <td style="text-align: right; color: #3b82f6; padding-top: 1rem;">${formatoMoneda(honorarios.reduce((sum, h) => sum + parseFloat(h.monto_honorario || 0), 0))}</td>
                        <td style="text-align: right; color: #10b981; padding-top: 1rem;">${formatoMoneda(honorarios.reduce((sum, h) => sum + parseFloat(h.monto_pagado || 0), 0))}</td>
                        <td style="text-align: right; color: #f59e0b; padding-top: 1rem;">${formatoMoneda(honorarios.reduce((sum, h) => sum + parseFloat(h.saldo_pendiente || 0), 0))}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        `;

        modalContenido.innerHTML = html;

    } catch (error) {
        console.error('Error:', error);
        modalLoading.style.display = 'none';
        modalContenido.innerHTML = `
            <div style="text-align: center; padding: 2rem; color: #ef4444;">
                <i class="fas fa-exclamation-circle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <p style="font-weight: 600;">Error al cargar los datos</p>
                <p style="font-size: 0.9rem; margin-top: 0.5rem;">${error.message}</p>
            </div>
        `;
    }
}

// Cerrar modal
function cerrarModal() {
    document.getElementById('modalOverlay').style.display = 'none';
    document.getElementById('modalDetalles').style.display = 'none';
}

// Cerrar modal con tecla ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cerrarModal();
    }
});

// Variables para controlar el preview
let previewTimeout = null;
let currentPreviewType = null;

// Mostrar vista previa al hacer hover
async function mostrarPreview(event, filtro) {
    // Cancelar cualquier timeout previo
    if (previewTimeout) {
        clearTimeout(previewTimeout);
    }

    // Guardar el tipo actual
    currentPreviewType = filtro;

    // Esperar un momento antes de mostrar (evitar mostrar si el mouse se mueve rápido)
    previewTimeout = setTimeout(async () => {
        const tooltip = document.getElementById('previewTooltip');
        const titulo = document.getElementById('previewTitulo');
        const contenido = document.getElementById('previewContenido');

        // Configurar título según el filtro
        const titulos = {
            'todos': '📊 Últimos 10 Honorarios',
            'pendiente': '⏰ Últimos 10 Honorarios Pendientes',
            'pagado_completo': '✅ Últimos 10 Honorarios Cobrados'
        };
        titulo.textContent = titulos[filtro] || 'Vista Previa';

        // Mostrar loading
        contenido.innerHTML = '<div class="preview-empty"><i class="fas fa-spinner fa-spin"></i> Cargando...</div>';

        // Posicionar el tooltip cerca del card
        const cardRect = event.currentTarget.getBoundingClientRect();
        tooltip.style.top = (cardRect.bottom + 10) + 'px';
        tooltip.style.left = cardRect.left + 'px';
        tooltip.classList.add('show');

        try {
            // Obtener datos
            const params = new URLSearchParams();
            if (filtro !== 'todos') {
                params.append('estado', filtro);
            }

            const response = await fetch(`/honorarios-administracion/obtener-tracking?${params}`);
            const data = await response.json();

            if (!data.success) {
                throw new Error(data.message || 'Error al cargar datos');
            }

            // Tomar solo los últimos 10 o última semana
            let honorarios = data.honorarios;
            const haceUnaSemana = new Date();
            haceUnaSemana.setDate(haceUnaSemana.getDate() - 7);

            // Filtrar por última semana o tomar 10
            const honorariosSemana = honorarios.filter(h => {
                const fechaGen = new Date(h.fecha_generacion);
                return fechaGen >= haceUnaSemana;
            });

            // Usar el criterio que tenga más registros
            if (honorariosSemana.length > 10) {
                honorarios = honorariosSemana.slice(0, 10);
            } else {
                honorarios = honorarios.slice(0, 10);
            }

            if (honorarios.length === 0) {
                contenido.innerHTML = '<div class="preview-empty"><i class="fas fa-inbox"></i> No hay datos disponibles</div>';
                return;
            }

            // Renderizar tabla compacta
            let html = `
                <table class="preview-table">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Inmueble</th>
                            <th>Periodo</th>
                            <th style="text-align: right;">Honorario</th>
                            <th style="text-align: right;">Pagado</th>
                            <th style="text-align: right;">Saldo</th>
                            <th style="text-align: center;">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            let totalHonorario = 0;
            let totalPagado = 0;
            let totalSaldo = 0;

            honorarios.forEach(h => {
                const estadoClase = h.estado === 'pagado_completo' ? 'badge-pagado' :
                                  h.estado === 'pagado_parcial' ? 'badge-parcial' : 'badge-pendiente';
                const estadoTexto = h.estado === 'pagado_completo' ? 'Cobrado' :
                                  h.estado === 'pagado_parcial' ? 'Parcial' : 'Pendiente';

                totalHonorario += parseFloat(h.monto_honorario || 0);
                totalPagado += parseFloat(h.monto_pagado || 0);
                totalSaldo += parseFloat(h.saldo_pendiente || 0);

                html += `
                    <tr>
                        <td style="font-weight: 600; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${h.cliente || 'Sin cliente'}</td>
                        <td style="max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${h.inmueble || 'N/A'}</td>
                        <td style="text-align: center;">${h.mes}/${h.anio}</td>
                        <td style="text-align: right; font-weight: 600; color: #3b82f6;">${formatoMoneda(h.monto_honorario)}</td>
                        <td style="text-align: right; color: #10b981;">${formatoMoneda(h.monto_pagado)}</td>
                        <td style="text-align: right; color: ${h.saldo_pendiente > 0 ? '#f59e0b' : '#10b981'};">${formatoMoneda(h.saldo_pendiente)}</td>
                        <td style="text-align: center;">
                            <span class="badge-estado ${estadoClase}" style="font-size: 0.7rem; padding: 0.2rem 0.5rem;">${estadoTexto}</span>
                        </td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
                <div class="preview-footer">
                    <span>Mostrando ${honorarios.length} registro${honorarios.length !== 1 ? 's' : ''}</span>
                    <div style="display: flex; gap: 1.5rem;">
                        <span>Total: <span class="preview-footer-total" style="color: #3b82f6;">${formatoMoneda(totalHonorario)}</span></span>
                        <span>Pagado: <span class="preview-footer-total" style="color: #10b981;">${formatoMoneda(totalPagado)}</span></span>
                        <span>Saldo: <span class="preview-footer-total" style="color: #f59e0b;">${formatoMoneda(totalSaldo)}</span></span>
                    </div>
                </div>
            `;

            contenido.innerHTML = html;

        } catch (error) {
            console.error('Error:', error);
            contenido.innerHTML = '<div class="preview-empty"><i class="fas fa-exclamation-circle"></i> Error al cargar datos</div>';
        }
    }, 500); // Esperar 500ms antes de mostrar
}

// Ocultar vista previa al salir del hover
function ocultarPreview() {
    if (previewTimeout) {
        clearTimeout(previewTimeout);
        previewTimeout = null;
    }

    // Delay para permitir mover el mouse al tooltip
    setTimeout(() => {
        const tooltip = document.getElementById('previewTooltip');
        const isHoveringTooltip = tooltip.matches(':hover');

        if (!isHoveringTooltip) {
            tooltip.classList.remove('show');
        }
    }, 200);
}

// Cerrar preview manualmente
function cerrarPreview() {
    const tooltip = document.getElementById('previewTooltip');
    tooltip.classList.remove('show');
    if (previewTimeout) {
        clearTimeout(previewTimeout);
        previewTimeout = null;
    }
}

// Mantener el preview abierto si el mouse está sobre él
document.addEventListener('DOMContentLoaded', function() {
    const tooltip = document.getElementById('previewTooltip');

    tooltip.addEventListener('mouseenter', function() {
        // Mantener abierto
    });

    tooltip.addEventListener('mouseleave', function() {
        ocultarPreview();
    });
});

// ========== FUNCIONES PARA RENTAS COBRADAS ==========

// Mostrar preview de rentas cobradas
async function mostrarPreviewRentas(event) {
    if (previewTimeout) {
        clearTimeout(previewTimeout);
    }

    currentPreviewType = 'rentas';

    previewTimeout = setTimeout(async () => {
        const tooltip = document.getElementById('previewTooltip');
        const titulo = document.getElementById('previewTitulo');
        const contenido = document.getElementById('previewContenido');

        const mes = document.getElementById('mesSelector').value;
        const anio = document.getElementById('anioSelector').value;

        titulo.textContent = `💰 Últimas 10 Rentas Cobradas - ${nombresMeses[mes]} ${anio}`;
        contenido.innerHTML = '<div class="preview-empty"><i class="fas fa-spinner fa-spin"></i> Cargando...</div>';

        const cardRect = event.currentTarget.getBoundingClientRect();
        tooltip.style.top = (cardRect.bottom + 10) + 'px';
        tooltip.style.left = cardRect.left + 'px';
        tooltip.classList.add('show');

        try {
            const response = await fetch(`/ingreso-rentas/obtener?mes_inicio=${mes}&mes_fin=${mes}&anio=${anio}`);
            const data = await response.json();

            if (!data.success) {
                throw new Error(data.message || 'Error al cargar datos');
            }

            let rentas = data.datos.slice(0, 10);

            if (rentas.length === 0) {
                contenido.innerHTML = '<div class="preview-empty"><i class="fas fa-inbox"></i> No hay rentas cobradas en este mes</div>';
                return;
            }

            let html = `
                <table class="preview-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Inmueble</th>
                            <th>Periodo</th>
                            <th style="text-align: right;">Monto</th>
                            <th>Tipo Pago</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            let total = 0;

            rentas.forEach(r => {
                total += parseFloat(r.ingresos || 0);
                const fecha = new Date(r.fecha_cobro);
                const fechaFormato = fecha.toLocaleDateString('es-MX', { day: '2-digit', month: '2-digit', year: 'numeric' });

                html += `
                    <tr>
                        <td>${fechaFormato}</td>
                        <td style="font-weight: 600; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${r.cliente}</td>
                        <td style="max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${r.inmueble}</td>
                        <td style="text-align: center;">${r.mes_nombre} ${r.anio}</td>
                        <td style="text-align: right; font-weight: 600; color: #10b981;">${formatoMoneda(r.ingresos)}</td>
                        <td style="text-align: center;">${r.tipo_pago}</td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
                <div class="preview-footer">
                    <span>Mostrando ${rentas.length} de ${data.resumen.cantidad_pagos} rentas</span>
                    <div>
                        <span>Total: <span class="preview-footer-total" style="color: #10b981;">${formatoMoneda(total)}</span></span>
                    </div>
                </div>
            `;

            contenido.innerHTML = html;

        } catch (error) {
            console.error('Error:', error);
            contenido.innerHTML = '<div class="preview-empty"><i class="fas fa-exclamation-circle"></i> Error al cargar datos</div>';
        }
    }, 500);
}

// Abrir modal con todas las rentas cobradas
async function abrirDetalleRentasCobradas() {
    const modalOverlay = document.getElementById('modalOverlay');
    const modalDetalles = document.getElementById('modalDetalles');
    const modalTitulo = document.getElementById('modalTitulo');
    const modalLoading = document.getElementById('modalLoading');
    const modalContenido = document.getElementById('modalContenido');

    const mes = document.getElementById('mesSelector').value;
    const anio = document.getElementById('anioSelector').value;

    modalTitulo.textContent = `Rentas Cobradas - ${nombresMeses[mes]} ${anio}`;

    modalOverlay.style.display = 'block';
    modalDetalles.style.display = 'block';
    modalLoading.style.display = 'block';
    modalContenido.innerHTML = '';

    try {
        const response = await fetch(`/ingreso-rentas/obtener?mes_inicio=${mes}&mes_fin=${mes}&anio=${anio}`);
        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'Error al cargar datos');
        }

        const rentas = data.datos;

        modalLoading.style.display = 'none';

        if (rentas.length === 0) {
            modalContenido.innerHTML = `
                <div style="text-align: center; padding: 3rem; color: #64748b;">
                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p style="font-size: 1.1rem; font-weight: 600;">No hay rentas cobradas en este periodo</p>
                    <p style="font-size: 0.9rem; margin-top: 0.5rem;">No se encontraron ingresos de rentas para ${nombresMeses[mes]} ${anio}</p>
                </div>
            `;
            return;
        }

        let html = `
            <div style="margin-bottom: 1rem; padding: 1rem; background: #f0fdf4; border-left: 4px solid #10b981; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.25rem;">Total de Rentas Cobradas</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: #10b981;">${formatoMoneda(data.resumen.total_ingresos)}</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.25rem;">Cantidad de Pagos</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: #3b82f6;">${data.resumen.cantidad_pagos}</div>
                    </div>
                </div>
            </div>
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Fecha Cobro</th>
                        <th>Cliente</th>
                        <th>Inmueble</th>
                        <th>Periodo</th>
                        <th style="text-align: right;">Monto</th>
                        <th style="text-align: center;">Tipo Pago</th>
                        <th>Concepto</th>
                    </tr>
                </thead>
                <tbody>
        `;

        rentas.forEach(r => {
            const fecha = new Date(r.fecha_cobro);
            const fechaFormato = fecha.toLocaleDateString('es-MX', { day: '2-digit', month: '2-digit', year: 'numeric' });

            html += `
                <tr>
                    <td style="font-weight: 600;">${fechaFormato}</td>
                    <td style="font-weight: 600;">${r.cliente}</td>
                    <td>${r.inmueble}</td>
                    <td style="text-align: center;">${r.mes_nombre} ${r.anio}</td>
                    <td style="text-align: right; font-weight: 600; color: #10b981;">${formatoMoneda(r.ingresos)}</td>
                    <td style="text-align: center;">
                        <span style="background: #dbeafe; color: #1e40af; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                            ${r.tipo_pago}
                        </span>
                    </td>
                    <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${r.concepto}</td>
                </tr>
            `;
        });

        html += `
                </tbody>
                <tfoot>
                    <tr style="background: #f8fafc; font-weight: 700;">
                        <td colspan="4" style="text-align: right; padding-top: 1rem;">TOTAL:</td>
                        <td style="text-align: right; color: #10b981; padding-top: 1rem; font-size: 1.1rem;">${formatoMoneda(data.resumen.total_ingresos)}</td>
                        <td colspan="2" style="padding-top: 1rem;">${data.resumen.cantidad_pagos} pagos</td>
                    </tr>
                </tfoot>
            </table>
        `;

        modalContenido.innerHTML = html;

    } catch (error) {
        console.error('Error:', error);
        modalLoading.style.display = 'none';
        modalContenido.innerHTML = `
            <div style="text-align: center; padding: 2rem; color: #ef4444;">
                <i class="fas fa-exclamation-circle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <p style="font-weight: 600;">Error al cargar los datos</p>
                <p style="font-size: 0.9rem; margin-top: 0.5rem;">${error.message}</p>
            </div>
        `;
    }
}

// Cargar al iniciar
window.addEventListener('DOMContentLoaded', function() {
    inicializarSelectores();
    cargarDashboard();
});
</script>

@endsection
