@extends('layouts.app-gray')

@section('title', 'Generar Rentas - Rentas del Mes')

@section('content')
<div class="container-custom">
    <div class="header-section">
        <div>
            <h1 style="margin: 0; color: var(--text-primary); font-size: 1.75rem; font-weight: 700;">
                <i class="fas fa-file-invoice-dollar"></i> Generar Rentas del Mes
            </h1>
            <p style="margin: 0.5rem 0 0 0; color: var(--text-secondary);">Carga los datos predeterminados y genera rentas para el siguiente mes</p>
        </div>
    </div>

    <!-- Botones de Acción -->
    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
        <button onclick="agregarFila()" class="btn-accion" style="background: #059669; color: white;">
            <i class="fas fa-plus-circle"></i> Agregar Fila
        </button>
        <button onclick="recargarRentas()" class="btn-accion" style="background: #8b5cf6; color: white;">
            <i class="fas fa-download"></i> Cargar Datos Predeterminados
        </button>
        <button onclick="generarSiguienteMes()" class="btn-accion" style="background: #3b82f6; color: white;">
            <i class="fas fa-calendar-plus"></i> Generar Siguiente Mes
        </button>
        <button onclick="guardarTodos()" class="btn-accion" style="background: #10b981; color: white;">
            <i class="fas fa-save"></i> Guardar Configuración
        </button>
        <button onclick="generarAdeudosRenta()" class="btn-accion" style="background: #ef4444; color: white;">
            <i class="fas fa-file-invoice-dollar"></i> Crear Adeudos de Renta
        </button>
        <button onclick="ordenarAlfabeticamente()" class="btn-accion" style="background: #f59e0b; color: white;">
            <i class="fas fa-sort-alpha-down"></i> Ordenar A-Z
        </button>
    </div>

    <!-- Tabla de Rentas -->
    <div class="card-modern">
        <div style="overflow-x: auto;">
            <table class="table-rentas">
                <thead>
                    <tr style="background: var(--bg-tertiary);">
                        <th style="width: 40px;">#</th>
                        <th style="width: 200px;">Cliente/Inquilino</th>
                        <th style="width: 180px;">Propiedad</th>
                        <th style="width: 110px;">Renta Neto</th>
                        <th style="width: 45px; text-align: center;">IVA</th>
                        <th style="width: 50px; text-align: center;">%</th>
                        <th style="width: 90px;">IVA $</th>
                        <th style="width: 110px;">Total</th>
                        <th style="width: 50px; text-align: center;">Calc</th>
                        <th style="width: 55px; text-align: center;">Día</th>
                        <th style="width: 130px;">Próx. Fecha</th>
                        <th style="width: 70px;">Guardar</th>
                        <th style="width: 70px;">Borrar</th>
                    </tr>
                </thead>
                <tbody id="tablaRentas">
                    <!-- Filas se agregan dinámicamente -->
                </tbody>
                <tfoot>
                    <tr style="background: var(--bg-tertiary); font-weight: 700; border-top: 3px solid var(--border-primary);">
                        <td colspan="3" style="text-align: right; padding: 0.75rem; color: var(--text-primary);">
                            <i class="fas fa-calculator"></i> TOTAL GENERAL:
                        </td>
                        <td id="totalNeto" style="text-align: right; color: #059669; padding: 0.75rem;">$0.00</td>
                        <td colspan="2"></td>
                        <td id="totalIva" style="text-align: right; color: #f59e0b; padding: 0.75rem;">$0.00</td>
                        <td id="totalGeneral" style="text-align: right; color: #2563eb; font-size: 1.1rem; padding: 0.75rem;">$0.00</td>
                        <td colspan="5"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<style>
:root {
    --bg-primary: #ffffff;
    --bg-secondary: #f9fafb;
    --bg-tertiary: #f3f4f6;
    --text-primary: #111827;
    --text-secondary: #6b7280;
    --border-primary: #e5e7eb;
    --border-secondary: #d1d5db;
}

.container-custom {
    max-width: 1800px;
    margin: 0 auto;
    padding: 2rem;
}

.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 3px solid var(--border-primary);
}

.card-modern {
    background: var(--bg-primary);
    border: 1px solid var(--border-primary);
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.btn-accion {
    width: 250px;
    min-width: 250px;
    max-width: 250px;
    padding: 0.65rem 1.25rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: all 0.2s;
}

.btn-accion:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
}

.table-rentas {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
}

.table-rentas th {
    padding: 0.75rem 0.5rem;
    text-align: left;
    font-weight: 600;
    color: var(--text-primary);
    border-bottom: 2px solid var(--border-secondary);
    white-space: nowrap;
}

.table-rentas td {
    padding: 0.5rem;
    border-bottom: 1px solid var(--border-primary);
}

.table-rentas tbody tr:hover {
    background: var(--bg-secondary);
}

.inp {
    width: 100%;
    padding: 0.4rem 0.5rem;
    border: 1px solid var(--border-secondary);
    border-radius: 6px;
    font-size: 0.875rem;
    transition: all 0.2s;
}

.inp:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.iva-monto {
    text-align: right;
    font-weight: 600;
    color: #f59e0b;
    padding: 0.4rem 0.5rem;
}

.btn-calc {
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 0.4rem 0.6rem;
    cursor: pointer;
    font-size: 1.1rem;
    transition: all 0.2s;
}

.btn-calc:hover {
    background: #2563eb;
    transform: scale(1.1);
}

.btn-save {
    background: #10b981;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 0.4rem 0.8rem;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-save:hover {
    background: #059669;
}

.btn-delete {
    background: #ef4444;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 0.4rem 0.8rem;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-delete:hover {
    background: #dc2626;
}

.row-number {
    text-align: center;
    font-weight: 600;
    color: var(--text-secondary);
}
</style>

<script>
let filaCounter = 1;

// Agregar una fila vacía
function agregarFila() {
    const tbody = document.getElementById('tablaRentas');
    const tr = document.createElement('tr');
    const numero = filaCounter++;

    // Calcular fecha del próximo mes
    const hoy = new Date();
    const proximaFecha = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 10);
    const fechaISO = proximaFecha.toISOString().split('T')[0];

    tr.innerHTML = `
        <td class="row-number">${numero}</td>
        <td><input type="text" class="inp inquilino" placeholder="Nombre del inquilino"></td>
        <td><input type="text" class="inp propiedad" placeholder="Nombre de la propiedad"></td>
        <td><input type="text" class="inp neto" placeholder="0.00" style="text-align: right; font-weight: 600;"></td>
        <td style="text-align: center;"><input type="checkbox" class="iva-check" checked style="width: 18px; height: 18px; cursor: pointer;"></td>
        <td><input type="text" class="inp iva-pct" value="16" style="text-align: center;"></td>
        <td><div class="iva-monto">0.00</div></td>
        <td><input type="text" class="inp total" placeholder="0.00" style="text-align: right; font-weight: 700;"></td>
        <td style="text-align: center;"><button class="btn-calc" onclick="calcularFila(this)" title="Calcular">🧮</button></td>
        <td><input type="text" class="inp dia" value="10" style="text-align: center;"></td>
        <td><input type="date" class="inp fecha" value="${fechaISO}"></td>
        <td><button class="btn-save" onclick="guardarFila(this)"><i class="fas fa-save"></i></button></td>
        <td><button class="btn-delete" onclick="borrarFila(this)"><i class="fas fa-trash"></i></button></td>
    `;

    tbody.appendChild(tr);
    aplicarEventos(tr);
    actualizarTotales();
}

// Aplicar eventos automáticos a una fila
function aplicarEventos(tr) {
    const neto = tr.querySelector('.neto');
    const ivaCheck = tr.querySelector('.iva-check');
    const ivaPct = tr.querySelector('.iva-pct');
    const ivaMonto = tr.querySelector('.iva-monto');
    const total = tr.querySelector('.total');
    const dia = tr.querySelector('.dia');
    const fecha = tr.querySelector('.fecha');

    // Auto-cálculo cuando cambia neto
    neto.addEventListener('input', () => {
        const netoVal = parseFloat(neto.value) || 0;
        const tieneIva = ivaCheck.checked;
        const pctIva = parseFloat(ivaPct.value) || 0;

        if (tieneIva) {
            const ivaVal = netoVal * (pctIva / 100);
            ivaMonto.textContent = ivaVal.toFixed(2);
            total.value = (netoVal + ivaVal).toFixed(2);
        } else {
            ivaMonto.textContent = '0.00';
            total.value = netoVal.toFixed(2);
        }

        actualizarTotales();
    });

    // Auto-cálculo cuando cambia IVA checkbox
    ivaCheck.addEventListener('change', () => {
        neto.dispatchEvent(new Event('input'));
    });

    // Auto-cálculo cuando cambia % IVA
    ivaPct.addEventListener('input', () => {
        neto.dispatchEvent(new Event('input'));
    });

    // Auto-cálculo cuando cambia total (calcular neto)
    total.addEventListener('input', () => {
        const totalVal = parseFloat(total.value) || 0;
        const tieneIva = ivaCheck.checked;
        const pctIva = parseFloat(ivaPct.value) || 0;

        if (tieneIva && pctIva > 0) {
            const netoVal = totalVal / (1 + (pctIva / 100));
            const ivaVal = totalVal - netoVal;
            neto.value = netoVal.toFixed(2);
            ivaMonto.textContent = ivaVal.toFixed(2);
        } else {
            neto.value = totalVal.toFixed(2);
            ivaMonto.textContent = '0.00';
        }

        actualizarTotales();
    });

    // Actualizar fecha cuando cambia el día
    dia.addEventListener('input', () => {
        const diaVal = parseInt(dia.value) || 10;
        const fechaActual = new Date(fecha.value || new Date());
        fechaActual.setDate(diaVal);
        fecha.value = fechaActual.toISOString().split('T')[0];
    });
}

// Calcular manualmente una fila
function calcularFila(btn) {
    const tr = btn.closest('tr');
    const neto = tr.querySelector('.neto');
    neto.dispatchEvent(new Event('input'));
}

// Borrar una fila
function borrarFila(btn) {
    const tr = btn.closest('tr');
    tr.remove();

    // Renumerar filas
    const tbody = document.getElementById('tablaRentas');
    const filas = tbody.querySelectorAll('tr');
    filas.forEach((fila, index) => {
        fila.querySelector('.row-number').textContent = index + 1;
    });

    actualizarTotales();
}

// Actualizar totales
function actualizarTotales() {
    const tbody = document.getElementById('tablaRentas');
    const filas = tbody.querySelectorAll('tr');

    let sumaNeto = 0;
    let sumaIva = 0;
    let sumaTotal = 0;

    filas.forEach(fila => {
        const neto = parseFloat(fila.querySelector('.neto')?.value) || 0;
        const total = parseFloat(fila.querySelector('.total')?.value) || 0;
        const ivaMonto = parseFloat(fila.querySelector('.iva-monto')?.textContent) || 0;

        sumaNeto += neto;
        sumaIva += ivaMonto;
        sumaTotal += total;
    });

    document.getElementById('totalNeto').textContent = '$' + sumaNeto.toFixed(2);
    document.getElementById('totalIva').textContent = '$' + sumaIva.toFixed(2);
    document.getElementById('totalGeneral').textContent = '$' + sumaTotal.toFixed(2);
}

// Guardar una fila individual
async function guardarFila(btn) {
    const tr = btn.closest('tr');

    const inquilino = tr.querySelector('.inquilino').value.trim();
    const propiedad = tr.querySelector('.propiedad').value.trim();
    const neto = tr.querySelector('.neto').value.trim();
    const total = tr.querySelector('.total').value.trim();
    const ivaPct = tr.querySelector('.iva-pct').value.trim();
    const tieneIva = tr.querySelector('.iva-check').checked;
    const dia = tr.querySelector('.dia').value.trim();
    const fecha = tr.querySelector('.fecha').value;

    if (!inquilino || !propiedad || !neto || !total || !fecha) {
        alert('⚠️ Completa todos los campos obligatorios');
        return;
    }

    const ivaMonto = tieneIva ? (parseFloat(neto) * parseFloat(ivaPct) / 100) : 0;

    const data = {
        inquilino_nombre: inquilino,
        propiedad_nombre: propiedad,
        renta_neto: parseFloat(neto),
        renta_total: parseFloat(total),
        iva_porcentaje: parseFloat(ivaPct),
        iva_monto: ivaMonto,
        incluye_iva: tieneIva,
        dia_pago: parseInt(dia),
        proxima_fecha_pago: fecha
    };

    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    btn.disabled = true;

    try {
        const res = await fetch('{{ route("rentas.sistema.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        });

        const json = await res.json();

        if (json.success) {
            tr.style.background = '#dcfce7';
            btn.innerHTML = '<i class="fas fa-check"></i> OK';
            setTimeout(() => {
                tr.style.background = '';
                btn.innerHTML = '<i class="fas fa-save"></i>';
                btn.disabled = false;
            }, 2000);
        } else {
            alert('❌ Error: ' + (json.message || 'Error desconocido'));
            btn.innerHTML = '<i class="fas fa-save"></i>';
            btn.disabled = false;
        }
    } catch (e) {
        alert('❌ Error al guardar: ' + e.message);
        btn.innerHTML = '<i class="fas fa-save"></i>';
        btn.disabled = false;
    }
}

// Guardar todos
async function guardarTodos() {
    const tbody = document.getElementById('tablaRentas');
    const filas = Array.from(tbody.querySelectorAll('tr'));

    if (filas.length === 0) {
        alert('⚠️ No hay filas para guardar');
        return;
    }

    let guardadas = 0;
    let errores = 0;

    for (let i = 0; i < filas.length; i++) {
        const tr = filas[i];
        const btn = tr.querySelector('.btn-save');

        const inquilino = tr.querySelector('.inquilino').value.trim();
        const propiedad = tr.querySelector('.propiedad').value.trim();
        const neto = tr.querySelector('.neto').value.trim();
        const total = tr.querySelector('.total').value.trim();
        const ivaPct = tr.querySelector('.iva-pct').value.trim();
        const tieneIva = tr.querySelector('.iva-check').checked;
        const dia = tr.querySelector('.dia').value.trim();
        const fecha = tr.querySelector('.fecha').value;

        if (!inquilino || !propiedad || !neto || !total || !fecha) {
            errores++;
            continue;
        }

        const ivaMonto = tieneIva ? (parseFloat(neto) * parseFloat(ivaPct) / 100) : 0;

        const data = {
            inquilino_nombre: inquilino,
            propiedad_nombre: propiedad,
            renta_neto: parseFloat(neto),
            renta_total: parseFloat(total),
            iva_porcentaje: parseFloat(ivaPct),
            iva_monto: ivaMonto,
            incluye_iva: tieneIva,
            dia_pago: parseInt(dia),
            proxima_fecha_pago: fecha
        };

        btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${i + 1}/${filas.length}`;
        btn.disabled = true;

        try {
            const res = await fetch('{{ route("rentas.sistema.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            });

            const json = await res.json();

            if (json.success) {
                guardadas++;
                tr.style.background = '#dcfce7';
                btn.innerHTML = '<i class="fas fa-check"></i> OK';
            } else {
                errores++;
                btn.innerHTML = '<i class="fas fa-times"></i> Error';
                btn.disabled = false;
            }
        } catch (e) {
            errores++;
            btn.innerHTML = '<i class="fas fa-times"></i> Error';
            btn.disabled = false;
        }

        await new Promise(resolve => setTimeout(resolve, 200));
    }

    alert(`✅ Guardadas: ${guardadas} | ❌ Errores: ${errores}`);
}

// Recargar rentas desde BD
async function recargarRentas() {
    try {
        const res = await fetch('/rentas-predeterminadas/obtener');
        const json = await res.json();

        if (json.success && json.rentas && json.rentas.length > 0) {
            const tbody = document.getElementById('tablaRentas');
            tbody.innerHTML = '';
            filaCounter = 1;

            // Ordenar alfabéticamente
            const rentas = json.rentas.sort((a, b) =>
                a.cliente.localeCompare(b.cliente)
            );

            // Calcular fecha próxima (siguiente mes, día 10)
            const hoy = new Date();
            const proximaFecha = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 10);
            const fechaISO = proximaFecha.toISOString().split('T')[0];

            rentas.forEach(renta => {
                const tr = document.createElement('tr');
                const numero = filaCounter++;

                // Calcular IVA (16%)
                const neto = parseFloat(renta.renta_nueva);
                const ivaPct = 16;
                const ivaMonto = neto * (ivaPct / 100);
                const total = neto + ivaMonto;

                // Usar inmueble si existe, sino usar cliente
                const inmuebleNombre = renta.inmueble || renta.cliente;

                tr.innerHTML = `
                    <td class="row-number">${numero}</td>
                    <td><input type="text" class="inp inquilino" value="${renta.cliente}"></td>
                    <td><input type="text" class="inp propiedad" value="${inmuebleNombre}"></td>
                    <td><input type="text" class="inp neto" value="${neto.toFixed(2)}" style="text-align: right; font-weight: 600;"></td>
                    <td style="text-align: center;"><input type="checkbox" class="iva-check" checked style="width: 18px; height: 18px; cursor: pointer;"></td>
                    <td><input type="text" class="inp iva-pct" value="${ivaPct}" style="text-align: center;"></td>
                    <td><div class="iva-monto">${ivaMonto.toFixed(2)}</div></td>
                    <td><input type="text" class="inp total" value="${total.toFixed(2)}" style="text-align: right; font-weight: 700;"></td>
                    <td style="text-align: center;"><button class="btn-calc" onclick="calcularFila(this)" title="Calcular">🧮</button></td>
                    <td><input type="text" class="inp dia" value="10" style="text-align: center;"></td>
                    <td><input type="date" class="inp fecha" value="${fechaISO}"></td>
                    <td><button class="btn-save" onclick="guardarFila(this)"><i class="fas fa-save"></i></button></td>
                    <td><button class="btn-delete" onclick="borrarFila(this)"><i class="fas fa-trash"></i></button></td>
                `;

                tbody.appendChild(tr);
                aplicarEventos(tr);
            });

            actualizarTotales();
        }
    } catch (e) {
        alert('❌ Error al cargar: ' + e.message);
    }
}

// Generar siguiente mes
function generarSiguienteMes() {
    const tbody = document.getElementById('tablaRentas');
    const filasActuales = Array.from(tbody.querySelectorAll('tr'));

    if (filasActuales.length === 0) {
        alert('⚠️ No hay filas para generar el siguiente mes');
        return;
    }

    // Obtener fechas existentes
    const fechasExistentes = new Set();
    filasActuales.forEach(fila => {
        const fecha = fila.querySelector('.fecha')?.value;
        if (fecha) {
            const d = new Date(fecha);
            fechasExistentes.add(`${d.getMonth()}-${d.getFullYear()}`);
        }
    });

    // Calcular siguiente mes
    const primeraFecha = filasActuales[0].querySelector('.fecha')?.value;
    if (!primeraFecha) {
        alert('⚠️ La primera fila debe tener una fecha válida');
        return;
    }

    const fecha = new Date(primeraFecha);
    fecha.setMonth(fecha.getMonth() + 1);
    const siguienteMes = `${fecha.getMonth()}-${fecha.getFullYear()}`;

    // Verificar duplicados
    if (fechasExistentes.has(siguienteMes)) {
        alert(`❌ Las rentas de ${fecha.toLocaleDateString('es', {month: 'long', year: 'numeric'})} ya existen`);
        return;
    }

    // Generar nuevas filas
    let generadas = 0;

    filasActuales.forEach(filaActual => {
        const inquilino = filaActual.querySelector('.inquilino').value.trim();
        const propiedad = filaActual.querySelector('.propiedad').value.trim();
        const neto = filaActual.querySelector('.neto').value.trim();
        const total = filaActual.querySelector('.total').value.trim();
        const ivaPct = filaActual.querySelector('.iva-pct').value.trim();
        const tieneIva = filaActual.querySelector('.iva-check').checked;
        const dia = filaActual.querySelector('.dia').value.trim();

        if (inquilino && propiedad && neto && total) {
            const fechaNueva = new Date(primeraFecha);
            fechaNueva.setMonth(fechaNueva.getMonth() + 1);
            fechaNueva.setDate(parseInt(dia) || 10);
            const fechaISO = fechaNueva.toISOString().split('T')[0];

            const ivaMonto = tieneIva ? (parseFloat(neto) * parseFloat(ivaPct) / 100) : 0;

            const tr = document.createElement('tr');
            const numero = filaCounter++;

            tr.innerHTML = `
                <td class="row-number">${numero}</td>
                <td><input type="text" class="inp inquilino" value="${inquilino}"></td>
                <td><input type="text" class="inp propiedad" value="${propiedad}"></td>
                <td><input type="text" class="inp neto" value="${neto}" style="text-align: right; font-weight: 600;"></td>
                <td style="text-align: center;"><input type="checkbox" class="iva-check" ${tieneIva ? 'checked' : ''} style="width: 18px; height: 18px; cursor: pointer;"></td>
                <td><input type="text" class="inp iva-pct" value="${ivaPct}" style="text-align: center;"></td>
                <td><div class="iva-monto">${ivaMonto.toFixed(2)}</div></td>
                <td><input type="text" class="inp total" value="${total}" style="text-align: right; font-weight: 700;"></td>
                <td style="text-align: center;"><button class="btn-calc" onclick="calcularFila(this)" title="Calcular">🧮</button></td>
                <td><input type="text" class="inp dia" value="${dia}" style="text-align: center;"></td>
                <td><input type="date" class="inp fecha" value="${fechaISO}"></td>
                <td><button class="btn-save" onclick="guardarFila(this)"><i class="fas fa-save"></i></button></td>
                <td><button class="btn-delete" onclick="borrarFila(this)"><i class="fas fa-trash"></i></button></td>
            `;

            tbody.appendChild(tr);
            aplicarEventos(tr);
            generadas++;
        }
    });

    actualizarTotales();
    alert(`✅ Se generaron ${generadas} rentas para ${fecha.toLocaleDateString('es', {month: 'long', year: 'numeric'})}`);
}

// Ordenar alfabéticamente
function ordenarAlfabeticamente() {
    const tbody = document.getElementById('tablaRentas');
    const filas = Array.from(tbody.querySelectorAll('tr'));

    if (filas.length === 0) return;

    filas.sort((a, b) => {
        const nombreA = a.querySelector('.inquilino').value.trim().toLowerCase();
        const nombreB = b.querySelector('.inquilino').value.trim().toLowerCase();
        return nombreA.localeCompare(nombreB);
    });

    tbody.innerHTML = '';
    filas.forEach((fila, index) => {
        fila.querySelector('.row-number').textContent = index + 1;
        tbody.appendChild(fila);
    });

    alert('✅ Filas ordenadas alfabéticamente');
}

// Crear adeudos de renta desde las filas actuales
async function generarAdeudosRenta() {
    const tbody = document.getElementById('tablaRentas');
    const filas = Array.from(tbody.querySelectorAll('tr'));

    if (filas.length === 0) {
        alert('⚠️ No hay filas para generar adeudos');
        return;
    }

    // Obtener mes y año de la primera fila
    const primeraFecha = filas[0].querySelector('.fecha')?.value;
    if (!primeraFecha) {
        alert('⚠️ La primera fila debe tener una fecha válida');
        return;
    }

    const fecha = new Date(primeraFecha);
    const mes = fecha.getMonth() + 1;
    const año = fecha.getFullYear();

    let generados = 0;
    let errores = 0;

    for (let i = 0; i < filas.length; i++) {
        const tr = filas[i];

        const inquilino = tr.querySelector('.inquilino').value.trim();
        const propiedad = tr.querySelector('.propiedad').value.trim();
        const total = tr.querySelector('.total').value.trim();
        const dia = tr.querySelector('.dia').value.trim();
        const fechaVenc = tr.querySelector('.fecha').value;

        if (!inquilino || !propiedad || !total || !fechaVenc) {
            errores++;
            continue;
        }

        const data = {
            tipo: 'renta',
            descripcion: `Renta ${propiedad} - ${fecha.toLocaleDateString('es', {month: 'long', year: 'numeric'})}`,
            monto: parseFloat(total),
            fecha_vencimiento: fechaVenc,
            estado: 'pendiente',
            prioridad: 'alta',
            proveedor: inquilino,
            recurrente: true,
            frecuencia: 'mensual',
            dias_alerta: 5
        };

        try {
            const res = await fetch('/api/adeudos/crear-renta', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            });

            const json = await res.json();

            if (json.success) {
                generados++;
                tr.style.background = '#dbeafe';
            } else {
                errores++;
            }
        } catch (e) {
            errores++;
        }

        await new Promise(resolve => setTimeout(resolve, 100));
    }

    alert(`✅ Adeudos creados: ${generados} | ❌ Errores: ${errores}\n\nPuedes ver las rentas generadas en la pestaña "Rentas Generadas"`);
}

// No cargar automáticamente - el usuario debe presionar "Cargar Datos Predeterminados"
window.addEventListener('DOMContentLoaded', () => {
    // Tabla vacía al inicio
});
</script>
@endsection
