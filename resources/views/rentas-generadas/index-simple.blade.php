@extends('layouts.app-gray')

@section('content')
<div class="content-header">
    <h1>Generación de Rentas Mensuales</h1>
</div>

<!-- Tabla de Rentas -->
<div class="gray-card" style="padding: 0;">
    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1); background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05)); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">📊 Configuración de Rentas</h3>
            <p style="font-size: 0.875rem; color: var(--text-muted); margin-top: 0.5rem;">Escribe en Neto O en Total, luego presiona el botón 🧮 para calcular.</p>
        </div>
        <button onclick="agregarFila()" style="padding: 0.75rem 1.5rem; background: #10b981; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3);">
            <i class="fas fa-plus"></i> Agregar Fila
        </button>
    </div>

    <div style="overflow-x: auto;">
        <table class="gray-table" style="width: 100%; white-space: nowrap;">
            <thead>
                <tr style="background: rgba(16, 185, 129, 0.1);">
                    <th style="width: 50px;">#</th>
                    <th style="min-width: 200px;">Inquilino</th>
                    <th style="min-width: 200px;">Propiedad</th>
                    <th style="min-width: 150px;">Neto</th>
                    <th style="width: 60px;">IVA</th>
                    <th style="min-width: 80px;">IVA %</th>
                    <th style="min-width: 110px;">IVA $</th>
                    <th style="min-width: 150px;">Total</th>
                    <th style="width: 70px;">Calcular</th>
                    <th style="min-width: 80px;">Día</th>
                    <th style="min-width: 140px;">Próx. Fecha</th>
                    <th style="min-width: 100px;">Guardar</th>
                </tr>
            </thead>
            <tbody id="tablaRentas">
                <!-- Las filas se agregan dinámicamente -->
            </tbody>
        </table>
    </div>
</div>

<script>
let filaCounter = 1;

function agregarFila() {
    const tbody = document.getElementById('tablaRentas');
    const nuevaFila = filaCounter++;

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td style="text-align: center; font-weight: 600; background: rgba(16, 185, 129, 0.1);">${nuevaFila}</td>
        <td><input type="text" class="inp inquilino" style="width: 100%; padding: 0.75rem; background: #fff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000; font-size: 1rem;" placeholder="Nombre del inquilino"></td>
        <td><input type="text" class="inp propiedad" style="width: 100%; padding: 0.75rem; background: #fff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000; font-size: 1rem;" placeholder="Nombre de la propiedad"></td>
        <td><input type="text" class="inp neto" style="width: 100%; padding: 0.75rem; background: #fff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000; font-size: 1rem; font-weight: 600; text-align: right;" placeholder="0.00"></td>
        <td style="text-align: center;"><input type="checkbox" class="iva-check" checked style="width: 24px; height: 24px; cursor: pointer; accent-color: #10b981;"></td>
        <td><input type="text" class="inp iva-pct" value="16" style="width: 100%; padding: 0.75rem; background: #fff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000; font-size: 1rem; text-align: center;"></td>
        <td><div class="iva-monto" style="padding: 0.75rem; text-align: right; color: #f59e0b; font-weight: 600; background: rgba(245, 158, 11, 0.1); border-radius: 0.375rem;">$0.00</div></td>
        <td><input type="text" class="inp total" style="width: 100%; padding: 0.75rem; background: #fff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000; font-size: 1rem; font-weight: 700; text-align: right;" placeholder="0.00"></td>
        <td style="text-align: center;"><button onclick="calcularFila(this)" style="padding: 0.5rem 0.75rem; background: #8b5cf6; color: white; border: none; border-radius: 0.375rem; cursor: pointer; font-size: 1.2rem;" title="Calcular">🧮</button></td>
        <td><input type="text" class="inp dia" value="10" style="width: 100%; padding: 0.75rem; background: #fff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000; font-size: 1rem; text-align: center;"></td>
        <td><input type="date" class="inp fecha" style="width: 100%; padding: 0.75rem; background: #fff; border: 2px solid #d1d5db; border-radius: 0.5rem; color: #000; font-size: 1rem; color-scheme: light;"></td>
        <td><button onclick="guardarFila(this)" style="padding: 0.75rem 1rem; background: #2563eb; color: white; border: none; border-radius: 0.5rem; cursor: pointer; font-weight: 600;"><i class="fas fa-save"></i></button></td>
    `;

    tbody.appendChild(tr);

    // Establecer fecha inicial
    const inputFecha = tr.querySelector('.fecha');
    const sig = new Date();
    sig.setMonth(sig.getMonth() + 1);
    sig.setDate(10);
    inputFecha.valueAsDate = sig;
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

    // Limpiar valores (quitar comas, espacios, etc)
    const limpiar = (str) => str.replace(/[,\s$]/g, '');

    // Si escribió en NETO, calcular TOTAL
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

        // Resaltar el resultado
        totalInput.style.background = '#dcfce7';
        setTimeout(() => totalInput.style.background = '#fff', 1000);
    }
    // Si escribió en TOTAL, calcular NETO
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

        // Resaltar el resultado
        netoInput.style.background = '#dcfce7';
        setTimeout(() => netoInput.style.background = '#fff', 1000);
    }
    // Si escribió en AMBOS o en NINGUNO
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
            // Limpiar la fila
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

// Agregar la primera fila automáticamente al cargar
agregarFila();
</script>

@endsection
