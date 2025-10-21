<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Generación de Rentas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f3f4f6;
            padding: 2rem;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 2rem;
        }

        .header h1 {
            font-size: 1.875rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            opacity: 0.9;
        }

        .toolbar {
            padding: 1.5rem;
            border-bottom: 2px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: #10b981;
            color: white;
        }

        .btn-primary:hover {
            background: #059669;
        }

        .btn-calc {
            background: #8b5cf6;
            color: white;
            padding: 0.5rem 0.75rem;
            font-size: 1.2rem;
        }

        .btn-save {
            background: #2563eb;
            color: white;
            padding: 0.75rem 1rem;
        }

        .table-container {
            overflow-x: auto;
            padding: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background: #f9fafb;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
        }

        td {
            padding: 0.5rem;
            border-bottom: 1px solid #f3f4f6;
        }

        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 1rem;
        }

        input[type="text"]:focus,
        input[type="date"]:focus {
            outline: none;
            border-color: #10b981;
        }

        input[type="checkbox"] {
            width: 24px;
            height: 24px;
            cursor: pointer;
            accent-color: #10b981;
        }

        .iva-monto {
            padding: 0.75rem;
            text-align: right;
            color: #f59e0b;
            font-weight: 600;
            background: rgba(245, 158, 11, 0.1);
            border-radius: 0.375rem;
        }

        .row-number {
            text-align: center;
            font-weight: 600;
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Generación de Rentas Mensuales</h1>
            <p>Sistema independiente - Sin interferencias</p>
        </div>

        <div class="toolbar">
            <div>
                <strong>✨ Cálculo Automático:</strong> Escribe en Neto O en Total, el cálculo se hace solo
            </div>
            <div style="display: flex; gap: 1rem;">
                <button class="btn btn-primary" onclick="agregarFila()">
                    <i class="fas fa-plus"></i> Agregar Fila
                </button>
                <button class="btn btn-primary" onclick="guardarTodos()" style="background: #10b981; color: white;">
                    <i class="fas fa-save"></i> Guardar Todos
                </button>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th style="min-width: 200px;">Inquilino</th>
                        <th style="min-width: 200px;">Propiedad</th>
                        <th style="min-width: 150px;">Neto</th>
                        <th style="width: 60px;">IVA</th>
                        <th style="min-width: 80px;">IVA %</th>
                        <th style="min-width: 110px;">IVA $</th>
                        <th style="min-width: 150px;">Total</th>
                        <th style="width: 70px;">Calc</th>
                        <th style="min-width: 80px;">Día</th>
                        <th style="min-width: 140px;">Próx. Fecha</th>
                        <th style="min-width: 100px;">Guardar</th>
                    </tr>
                </thead>
                <tbody id="tablaRentas">
                    <!-- Filas dinámicas -->
                </tbody>
            </table>
        </div>
    </div>

<script>
let filaCounter = 1;

// Función compartida para aplicar eventos automáticos a una fila
function aplicarEventosAutomaticos(tr) {
    const netoInput = tr.querySelector('.neto');
    const totalInput = tr.querySelector('.total');
    const ivaCheck = tr.querySelector('.iva-check');
    const ivaPctInput = tr.querySelector('.iva-pct');
    const ivaMonto = tr.querySelector('.iva-monto');

    let calculando = false;
    let timeoutCalculo = null;
    let ultimoEditado = null;

    function calcularAutomatico() {
        if (calculando) return;

        clearTimeout(timeoutCalculo);
        timeoutCalculo = setTimeout(() => {
            calculando = true;

            const netoStr = netoInput.value.trim();
            const totalStr = totalInput.value.trim();
            const pct = parseFloat(ivaPctInput.value) || 16;
            const tieneIva = ivaCheck.checked;

            const limpiar = (str) => str.replace(/[,\s$]/g, '');

            // Si editó NETO, calcular TOTAL
            if (ultimoEditado === 'neto' && netoStr && !totalStr) {
                const neto = parseFloat(limpiar(netoStr));
                if (!isNaN(neto) && neto > 0) {
                    if (tieneIva) {
                        const ivaM = (neto * pct) / 100;
                        const tot = neto + ivaM;
                        ivaMonto.textContent = '$' + ivaM.toFixed(2);
                        totalInput.value = tot.toFixed(2);
                    } else {
                        ivaMonto.textContent = '$0.00';
                        totalInput.value = neto.toFixed(2);
                    }
                }
            }
            // Si editó TOTAL, calcular NETO
            else if (ultimoEditado === 'total' && totalStr && !netoStr) {
                const total = parseFloat(limpiar(totalStr));
                if (!isNaN(total) && total > 0) {
                    if (tieneIva) {
                        const net = total / (1 + (pct / 100));
                        const ivaM = total - net;
                        netoInput.value = net.toFixed(2);
                        ivaMonto.textContent = '$' + ivaM.toFixed(2);
                    } else {
                        netoInput.value = total.toFixed(2);
                        ivaMonto.textContent = '$0.00';
                    }
                }
            }

            calculando = false;
        }, 800);
    }

    // Event listeners
    netoInput.addEventListener('input', () => {
        ultimoEditado = 'neto';
        calcularAutomatico();
    });

    totalInput.addEventListener('input', () => {
        ultimoEditado = 'total';
        calcularAutomatico();
    });

    ivaCheck.addEventListener('change', () => {
        if (ultimoEditado) {
            calcularAutomatico();
        }
    });

    ivaPctInput.addEventListener('input', () => {
        if (ultimoEditado) {
            calcularAutomatico();
        }
    });
}

function agregarFila() {
    const tbody = document.getElementById('tablaRentas');
    const nuevaFila = filaCounter++;

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="row-number">${nuevaFila}</td>
        <td><input type="text" class="inp inquilino" placeholder="Nombre del inquilino"></td>
        <td><input type="text" class="inp propiedad" placeholder="Nombre de la propiedad"></td>
        <td><input type="text" class="inp neto" placeholder="0.00" style="text-align: right; font-weight: 600;"></td>
        <td style="text-align: center;"><input type="checkbox" class="iva-check" checked></td>
        <td><input type="text" class="inp iva-pct" value="16" style="text-align: center;"></td>
        <td><div class="iva-monto">$0.00</div></td>
        <td><input type="text" class="inp total" placeholder="0.00" style="text-align: right; font-weight: 700;"></td>
        <td style="text-align: center;"><button class="btn btn-calc" onclick="calcularFila(this)" title="Calcular manual">🧮</button></td>
        <td><input type="text" class="inp dia" value="10" style="text-align: center;"></td>
        <td><input type="date" class="inp fecha"></td>
        <td><button class="btn btn-save" onclick="guardarFila(this)"><i class="fas fa-save"></i></button></td>
    `;

    tbody.appendChild(tr);

    // Fecha inicial
    const inputFecha = tr.querySelector('.fecha');
    const sig = new Date();
    sig.setMonth(sig.getMonth() + 1);
    sig.setDate(10);
    inputFecha.valueAsDate = sig;

    // Aplicar eventos automáticos
    aplicarEventosAutomaticos(tr);
}

function calcularFila(btn) {
    const tr = btn.closest('tr');
    const netoInput = tr.querySelector('.neto');
    const totalInput = tr.querySelector('.total');
    const ivaCheck = tr.querySelector('.iva-check');
    const ivaPctInput = tr.querySelector('.iva-pct');
    const ivaMonto = tr.querySelector('.iva-monto');

    const netoStr = netoInput.value.trim();
    const totalStr = totalInput.value.trim();
    const pct = parseFloat(ivaPctInput.value) || 16;
    const tieneIva = ivaCheck.checked;

    const limpiar = (str) => str.replace(/[,\s$]/g, '');

    if (netoStr && !totalStr) {
        const neto = parseFloat(limpiar(netoStr));
        if (isNaN(neto)) {
            alert('❌ El valor de Neto no es válido');
            return;
        }

        if (tieneIva) {
            const ivaM = (neto * pct) / 100;
            const tot = neto + ivaM;
            ivaMonto.textContent = '$' + ivaM.toFixed(2);
            totalInput.value = tot.toFixed(2);
        } else {
            ivaMonto.textContent = '$0.00';
            totalInput.value = neto.toFixed(2);
        }

        totalInput.style.background = '#dcfce7';
        setTimeout(() => totalInput.style.background = '#fff', 1000);
    }
    else if (totalStr && !netoStr) {
        const total = parseFloat(limpiar(totalStr));
        if (isNaN(total)) {
            alert('❌ El valor de Total no es válido');
            return;
        }

        if (tieneIva) {
            const net = total / (1 + (pct / 100));
            const ivaM = total - net;
            netoInput.value = net.toFixed(2);
            ivaMonto.textContent = '$' + ivaM.toFixed(2);
        } else {
            netoInput.value = total.toFixed(2);
            ivaMonto.textContent = '$0.00';
        }

        netoInput.style.background = '#dcfce7';
        setTimeout(() => netoInput.style.background = '#fff', 1000);
    }
    else if (netoStr && totalStr) {
        alert('⚠️ Escribe solo en Neto O en Total, no en ambos');
    } else {
        alert('⚠️ Escribe un valor en Neto o en Total primero');
    }
}

async function guardarFila(btn) {
    const tr = btn.closest('tr');
    const inquilino = tr.querySelector('.inquilino').value.trim();
    const propiedad = tr.querySelector('.propiedad').value.trim();
    const netoStr = tr.querySelector('.neto').value.trim();
    const totalStr = tr.querySelector('.total').value.trim();
    const ivaPct = tr.querySelector('.iva-pct').value.trim();
    const tieneIva = tr.querySelector('.iva-check').checked;
    const dia = tr.querySelector('.dia').value.trim();
    const fecha = tr.querySelector('.fecha').value;

    if (!inquilino || !propiedad) {
        alert('❌ Completa Inquilino y Propiedad');
        return;
    }

    if (!netoStr && !totalStr) {
        alert('❌ Ingresa el Neto o el Total (y presiona 🧮 para calcular)');
        return;
    }

    const data = {
        cliente_nombre: inquilino,
        propiedad_nombre: propiedad,
        renta_neto: parseFloat(netoStr) || 0,
        renta_total: parseFloat(totalStr) || 0,
        iva_porcentaje: parseFloat(ivaPct) || 16,
        incluye_iva: tieneIva,
        dia_pago: parseInt(dia) || 10,
        proxima_fecha_pago: fecha
    };

    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    btn.disabled = true;

    try {
        const res = await fetch('{{ route("rentas.crear-cliente-propiedad") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        });

        const json = await res.json();

        if (json.success) {
            alert('✅ Guardado exitosamente');
            tr.querySelector('.inquilino').value = '';
            tr.querySelector('.propiedad').value = '';
            tr.querySelector('.neto').value = '';
            tr.querySelector('.total').value = '';
            tr.querySelector('.iva-monto').textContent = '$0.00';
            btn.innerHTML = '<i class="fas fa-save"></i>';
            btn.disabled = false;
        } else {
            alert('❌ Error: ' + (json.message || 'Desconocido'));
            btn.innerHTML = '<i class="fas fa-save"></i>';
            btn.disabled = false;
        }
    } catch (e) {
        alert('❌ Error de conexión: ' + e.message);
        btn.innerHTML = '<i class="fas fa-save"></i>';
        btn.disabled = false;
    }
}

// Guardar todas las filas pendientes
async function guardarTodos() {
    const tbody = document.getElementById('tablaRentas');
    const filas = tbody.querySelectorAll('tr');

    // Filtrar solo filas con datos (que tengan inputs)
    const filasPendientes = Array.from(filas).filter(tr => tr.querySelector('.inp'));

    if (filasPendientes.length === 0) {
        alert('⚠️ No hay filas pendientes para guardar');
        return;
    }

    if (!confirm(`¿Guardar ${filasPendientes.length} rentas?`)) {
        return;
    }

    let guardadas = 0;
    let errores = 0;
    const erroresList = [];

    for (let i = 0; i < filasPendientes.length; i++) {
        const tr = filasPendientes[i];
        const btnGuardar = tr.querySelector('button[onclick*="guardarFila"]');

        if (!btnGuardar) continue;

        const inquilino = tr.querySelector('.inquilino').value.trim();
        const propiedad = tr.querySelector('.propiedad').value.trim();
        const netoStr = tr.querySelector('.neto').value.trim();
        const totalStr = tr.querySelector('.total').value.trim();
        const ivaPct = tr.querySelector('.iva-pct').value.trim();
        const ivaMonto = tr.querySelector('.iva-monto').textContent.replace(/[$,\s]/g, '');
        const tieneIva = tr.querySelector('.iva-check').checked;
        const dia = tr.querySelector('.dia').value.trim();
        const fecha = tr.querySelector('.fecha').value;

        // Validar datos mínimos
        if (!inquilino || !propiedad || !netoStr || !totalStr || !fecha) {
            errores++;
            erroresList.push(`Fila ${i + 1}: Datos incompletos`);
            continue;
        }

        const data = {
            cliente_nombre: inquilino,
            propiedad_nombre: propiedad,
            renta_neto: parseFloat(netoStr) || 0,
            renta_total: parseFloat(totalStr) || 0,
            iva_porcentaje: parseFloat(ivaPct) || 16,
            incluye_iva: tieneIva,
            dia_pago: parseInt(dia) || 10,
            proxima_fecha_pago: fecha
        };

        // Mostrar progreso
        btnGuardar.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${i + 1}/${filasPendientes.length}`;
        btnGuardar.disabled = true;

        try {
            const res = await fetch('{{ route("rentas.crear-cliente-propiedad") }}', {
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
                btnGuardar.innerHTML = '<i class="fas fa-check"></i> OK';
            } else {
                errores++;
                erroresList.push(`Fila ${i + 1}: ${json.message || 'Error desconocido'}`);
                btnGuardar.innerHTML = '<i class="fas fa-times"></i> Error';
                btnGuardar.disabled = false;
            }
        } catch (e) {
            errores++;
            erroresList.push(`Fila ${i + 1}: ${e.message}`);
            btnGuardar.innerHTML = '<i class="fas fa-times"></i> Error';
            btnGuardar.disabled = false;
        }

        // Pequeña pausa entre requests
        await new Promise(resolve => setTimeout(resolve, 300));
    }

    // Mostrar resumen
    let mensaje = `✅ Guardadas: ${guardadas}\n`;
    if (errores > 0) {
        mensaje += `❌ Errores: ${errores}\n\n`;
        mensaje += erroresList.join('\n');
    }

    alert(mensaje);

    if (guardadas > 0) {
        setTimeout(() => location.reload(), 2000);
    }
}

// Cargar rentas guardadas al iniciar
async function cargarRentasGuardadas() {
    try {
        const res = await fetch('{{ route("rentas.obtener") }}');
        const json = await res.json();

        if (json.success && json.rentas && json.rentas.length > 0) {
            json.rentas.forEach(renta => {
                const tr = crearFilaConDatos(renta);
                document.getElementById('tablaRentas').appendChild(tr);
            });
        } else {
            // Si no hay rentas guardadas, agregar una fila vacía
            agregarFila();
        }
    } catch (e) {
        console.error('Error al cargar rentas:', e);
        // En caso de error, agregar una fila vacía
        agregarFila();
    }
}

function crearFilaConDatos(renta) {
    const nuevaFila = filaCounter++;
    const tr = document.createElement('tr');

    // Calcular IVA monto
    const ivaMonto = renta.incluye_iva ? (renta.renta_neto * renta.iva_porcentaje / 100) : 0;

    tr.innerHTML = `
        <td class="row-number">${nuevaFila}</td>
        <td><input type="text" class="inp inquilino" value="${renta.inquilino_nombre}" placeholder="Nombre del inquilino"></td>
        <td><input type="text" class="inp propiedad" value="${renta.propiedad_nombre}" placeholder="Nombre de la propiedad"></td>
        <td><input type="text" class="inp neto" value="${renta.renta_neto}" placeholder="0.00" style="text-align: right; font-weight: 600;"></td>
        <td style="text-align: center;"><input type="checkbox" class="iva-check" ${renta.incluye_iva ? 'checked' : ''}></td>
        <td><input type="text" class="inp iva-pct" value="${renta.iva_porcentaje}" style="text-align: center;"></td>
        <td><div class="iva-monto">$${ivaMonto.toFixed(2)}</div></td>
        <td><input type="text" class="inp total" value="${renta.renta_total}" placeholder="0.00" style="text-align: right; font-weight: 700;"></td>
        <td style="text-align: center;"><button class="btn btn-calc" onclick="calcularFila(this)" title="Calcular manual">🧮</button></td>
        <td><input type="text" class="inp dia" value="${renta.dia_pago}" style="text-align: center;"></td>
        <td><input type="date" class="inp fecha" value="${renta.proxima_fecha_pago || ''}"></td>
        <td><button class="btn btn-save" onclick="guardarFila(this)"><i class="fas fa-save"></i></button></td>
    `;

    // Aplicar eventos automáticos igual que agregarFila()
    aplicarEventosAutomaticos(tr);

    return tr;
}

// Cargar rentas al iniciar la página
cargarRentasGuardadas();
</script>

</body>
</html>
