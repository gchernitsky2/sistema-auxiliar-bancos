@extends('layouts.app-gray')

@section('title', 'Flujo de Caja')

@section('content')
<style>
    .card-modern {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .balance-card {
        padding: 2rem;
        border-radius: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-align: center;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .balance-label {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-bottom: 0.5rem;
    }

    .balance-amount {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 0.5rem 0;
    }

    .accordion {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .accordion-header {
        padding: 1.25rem 1.5rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 700;
        transition: all 0.3s;
        user-select: none;
    }

    .accordion-header:hover {
        background: #f8fafc;
    }

    .accordion-header.ingreso {
        background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
        color: #047857;
    }

    .accordion-header.egreso {
        background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
        color: #c2410c;
    }

    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }

    .accordion-content.open {
        max-height: 2000px;
    }

    .accordion-body {
        padding: 1.5rem;
        background: #fafafa;
    }

    .movement-item {
        display: grid;
        grid-template-columns: 100px 1fr 150px 120px;
        gap: 1rem;
        padding: 0.75rem 1rem;
        background: white;
        border-radius: 8px;
        margin-bottom: 0.5rem;
        align-items: center;
        border-left: 4px solid transparent;
        transition: all 0.2s;
    }

    .movement-item:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transform: translateX(4px);
    }

    .movement-item.ingreso {
        border-left-color: #10b981;
    }

    .movement-item.egreso {
        border-left-color: #ef4444;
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

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .summary-card {
        padding: 1.5rem;
        border-radius: 12px;
        text-align: center;
    }

    .summary-card.inicial {
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        border: 2px solid #6366f1;
    }

    .summary-card.ingresos {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border: 2px solid #10b981;
    }

    .summary-card.egresos {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border: 2px solid #ef4444;
    }

    .summary-card.final {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border: 2px solid #f59e0b;
    }

    .summary-amount {
        font-size: 2rem;
        font-weight: 800;
        margin: 0.5rem 0;
    }

    .chevron {
        transition: transform 0.3s;
    }

    .chevron.rotate {
        transform: rotate(180deg);
    }
</style>

<div style="padding: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 700; color: #1e293b; margin: 0;">
                <i class="fas fa-chart-line"></i> Flujo de Caja
            </h1>
            <p style="color: #64748b; margin-top: 0.5rem;">Análisis detallado de ingresos y egresos del mes</p>
        </div>
        <button onclick="exportarFlujo()" class="btn-primary">
            <i class="fas fa-download"></i> Exportar
        </button>
    </div>

    <!-- Filtros -->
    <div class="card-modern">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <select class="filter-input" id="filtroMes" onchange="cargarFlujo()">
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

            <select class="filter-input" id="filtroAnio" onchange="cargarFlujo()">
                <option value="2024">2024</option>
                <option value="2025" selected>2025</option>
                <option value="2026">2026</option>
            </select>

            <select class="filter-input" id="filtroCuenta" onchange="cargarFlujo()">
                <option value="">Todas las cuentas</option>
            </select>
        </div>
    </div>

    <!-- Resumen -->
    <div class="summary-grid">
        <div class="summary-card inicial">
            <div class="balance-label">💰 Saldo Inicial</div>
            <div class="summary-amount" style="color: #6366f1;">$<span id="saldoInicial">0.00</span></div>
            <small style="font-weight: 600;">Al inicio del mes</small>
        </div>
        <div class="summary-card ingresos">
            <div class="balance-label">📈 Ingresos</div>
            <div class="summary-amount" style="color: #10b981;">$<span id="totalIngresos">0.00</span></div>
            <small style="font-weight: 600;"><span id="cantidadIngresos">0</span> movimientos</small>
        </div>
        <div class="summary-card egresos">
            <div class="balance-label">📉 Egresos</div>
            <div class="summary-amount" style="color: #ef4444;">$<span id="totalEgresos">0.00</span></div>
            <small style="font-weight: 600;"><span id="cantidadEgresos">0</span> movimientos</small>
        </div>
        <div class="summary-card final">
            <div class="balance-label">💵 Saldo Final</div>
            <div class="summary-amount" style="color: #f59e0b;">$<span id="saldoFinal">0.00</span></div>
            <small style="font-weight: 600;">Al final del mes</small>
        </div>
    </div>

    <!-- Ingresos (Accordion) -->
    <div class="accordion">
        <div class="accordion-header ingreso" onclick="toggleAccordion('ingresos')">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-arrow-up" style="font-size: 1.5rem;"></i>
                <div>
                    <div style="font-size: 1.25rem;">INGRESOS</div>
                    <small style="opacity: 0.8;"><span id="cantidadIngresosHeader">0</span> movimientos - $<span id="totalIngresosHeader">0.00</span></small>
                </div>
            </div>
            <i class="fas fa-chevron-down chevron" id="chevron-ingresos"></i>
        </div>
        <div class="accordion-content" id="content-ingresos">
            <div class="accordion-body" id="listaIngresos">
                <p style="text-align: center; color: #64748b;">Cargando...</p>
            </div>
        </div>
    </div>

    <!-- Egresos (Accordion) -->
    <div class="accordion">
        <div class="accordion-header egreso" onclick="toggleAccordion('egresos')">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-arrow-down" style="font-size: 1.5rem;"></i>
                <div>
                    <div style="font-size: 1.25rem;">EGRESOS</div>
                    <small style="opacity: 0.8;"><span id="cantidadEgresosHeader">0</span> movimientos - $<span id="totalEgresosHeader">0.00</span></small>
                </div>
            </div>
            <i class="fas fa-chevron-down chevron" id="chevron-egresos"></i>
        </div>
        <div class="accordion-content" id="content-egresos">
            <div class="accordion-body" id="listaEgresos">
                <p style="text-align: center; color: #64748b;">Cargando...</p>
            </div>
        </div>
    </div>
</div>

<script>
let todosMovimientos = [];

function formatoContable(numero) {
    const num = parseFloat(numero);
    if (isNaN(num)) return '0.00';
    return num.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function toggleAccordion(tipo) {
    const content = document.getElementById(`content-${tipo}`);
    const chevron = document.getElementById(`chevron-${tipo}`);

    if (content.classList.contains('open')) {
        content.classList.remove('open');
        chevron.classList.remove('rotate');
    } else {
        content.classList.add('open');
        chevron.classList.add('rotate');
    }
}

async function cargarCuentas() {
    try {
        const response = await fetch('/api/cuentas-bancarias');
        const data = await response.json();

        const select = document.getElementById('filtroCuenta');
        const optionsHtml = data.cuentas.map(cuenta =>
            `<option value="${cuenta.id}">${cuenta.banco} - ${cuenta.numero_cuenta}</option>`
        ).join('');

        select.innerHTML = '<option value="">Todas las cuentas</option>' + optionsHtml;
    } catch (error) {
        console.error('Error cargando cuentas:', error);
    }
}

async function cargarFlujo() {
    try {
        const mes = document.getElementById('filtroMes').value;
        const anio = document.getElementById('filtroAnio').value;
        const cuentaId = document.getElementById('filtroCuenta').value;

        const params = new URLSearchParams();
        params.append('mes', mes);
        params.append('anio', anio);
        if (cuentaId) params.append('cuenta_id', cuentaId);

        const response = await fetch(`/flujo-proyecciones/obtener?${params}`);
        const data = await response.json();

        if (!data.success) {
            alert('Error al cargar flujo: ' + data.message);
            return;
        }

        todosMovimientos = data.movimientos || [];

        // Actualizar saldos
        document.getElementById('saldoInicial').textContent = formatoContable(data.saldo_inicial || 0);

        // Separar ingresos y egresos
        const ingresos = todosMovimientos.filter(m => m.tipo === 'ingreso');
        const egresos = todosMovimientos.filter(m => m.tipo === 'egreso');

        const totalIngresos = ingresos.reduce((sum, m) => sum + parseFloat(m.monto || 0), 0);
        const totalEgresos = egresos.reduce((sum, m) => sum + parseFloat(m.monto || 0), 0);

        // Actualizar resumen
        document.getElementById('totalIngresos').textContent = formatoContable(totalIngresos);
        document.getElementById('cantidadIngresos').textContent = ingresos.length;
        document.getElementById('totalEgresos').textContent = formatoContable(totalEgresos);
        document.getElementById('cantidadEgresos').textContent = egresos.length;

        const saldoFinal = parseFloat(data.saldo_inicial || 0) + totalIngresos - totalEgresos;
        document.getElementById('saldoFinal').textContent = formatoContable(saldoFinal);

        // Actualizar headers
        document.getElementById('cantidadIngresosHeader').textContent = ingresos.length;
        document.getElementById('totalIngresosHeader').textContent = formatoContable(totalIngresos);
        document.getElementById('cantidadEgresosHeader').textContent = egresos.length;
        document.getElementById('totalEgresosHeader').textContent = formatoContable(totalEgresos);

        // Renderizar listas
        renderizarMovimientos('ingresos', ingresos);
        renderizarMovimientos('egresos', egresos);

    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar el flujo de caja');
    }
}

function renderizarMovimientos(tipo, movimientos) {
    const lista = document.getElementById(`lista${tipo.charAt(0).toUpperCase() + tipo.slice(1)}`);

    if (movimientos.length === 0) {
        lista.innerHTML = '<p style="text-align: center; color: #64748b;">No hay movimientos registrados</p>';
        return;
    }

    lista.innerHTML = movimientos.map(mov => `
        <div class="movement-item ${tipo === 'ingresos' ? 'ingreso' : 'egreso'}">
            <div style="font-weight: 600; color: #64748b;">
                ${new Date(mov.fecha_movimiento).toLocaleDateString('es-MX')}
            </div>
            <div>
                <div style="font-weight: 700; margin-bottom: 0.25rem;">${mov.concepto || 'Sin concepto'}</div>
                <small style="color: #64748b;">
                    ${mov.categoria || ''} ${mov.clase ? '• ' + mov.clase : ''}
                </small>
            </div>
            <div style="font-weight: 600; color: #64748b;">
                <i class="fas fa-building"></i> ${mov.banco || 'Sin banco'}
            </div>
            <div style="text-align: right; font-size: 1.1rem; font-weight: 800; color: ${tipo === 'ingresos' ? '#10b981' : '#ef4444'};">
                $${formatoContable(mov.monto || 0)}
            </div>
        </div>
    `).join('');
}

function exportarFlujo() {
    alert('Función de exportación en desarrollo.\n\nPróximamente podrás exportar este reporte a PDF y Excel.');
}

// Inicializar
window.addEventListener('DOMContentLoaded', () => {
    // Establecer mes actual
    const mesActual = new Date().getMonth() + 1;
    document.getElementById('filtroMes').value = mesActual;

    cargarCuentas();
    cargarFlujo();
});
</script>

@endsection
