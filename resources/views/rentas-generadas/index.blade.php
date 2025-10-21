@extends('layouts.app-gray')

@section('content')
<div class="content-header">
    <h1>Generación de Rentas Mensuales</h1>
    <p style="color: var(--text-muted); margin-top: 0.5rem;">Ingresa los datos de tus clientes y genera las rentas automáticamente</p>
</div>

<!-- Resumen -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
    <div class="gray-card" style="padding: 1.5rem; text-align: center; border-left: 4px solid #10b981;">
        <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem;">GENERADAS</div>
        <div style="font-size: 2rem; font-weight: 700; color: #10b981;">${{ number_format($rentasGeneradas, 2) }}</div>
    </div>
    <div class="gray-card" style="padding: 1.5rem; text-align: center; border-left: 4px solid #2563eb;">
        <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem;">PAGADAS</div>
        <div style="font-size: 2rem; font-weight: 700; color: #2563eb;">${{ number_format($rentasPagadas, 2) }}</div>
    </div>
    <div class="gray-card" style="padding: 1.5rem; text-align: center; border-left: 4px solid #f59e0b;">
        <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem;">POR COBRAR</div>
        <div style="font-size: 2rem; font-weight: 700; color: #f59e0b;">${{ number_format($rentasPorPagar, 2) }}</div>
    </div>
</div>

<!-- Tabla Tipo Excel para Configuración de Rentas -->
<div class="gray-card" style="padding: 0; overflow: hidden; margin-bottom: 1.5rem;">
    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1); background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">📊 Tabla de Clientes y Rentas</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin-top: 0.5rem;">Ingresa Renta Neto o Total, los cálculos se hacen automáticamente</p>
            </div>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <button onclick="agregarFila()" style="padding: 0.75rem 1.5rem; background: #2563eb; color: white; border: none; border-radius: 0.375rem; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-plus"></i> Agregar Fila
                </button>
                <button onclick="abrirModalImportar()" style="padding: 0.75rem 1.5rem; background: #8b5cf6; color: white; border: none; border-radius: 0.375rem; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-file-excel"></i> Importar desde Excel
                </button>
                <form action="{{ route('rentas.generar') }}" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="mes" value="{{ now()->addMonth()->month }}">
                    <input type="hidden" name="año" value="{{ now()->addMonth()->year }}">
                    <button type="submit" style="padding: 0.75rem 2rem; background: #10b981; color: white; border: none; border-radius: 0.375rem; font-weight: 600; cursor: pointer;">
                        <i class="fas fa-calendar-plus"></i> Generar Rentas del Siguiente Mes
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="table-container">
        <table class="gray-table">
            <thead>
                <tr style="background: rgba(16, 185, 129, 0.1);">
                    <th style="width: 40px;">#</th>
                    <th style="width: 180px;">Inquilino *</th>
                    <th style="width: 180px;">Propiedad *</th>
                    <th style="width: 130px;">Neto *</th>
                    <th style="width: 80px; text-align: center;">¿Inc. IVA?</th>
                    <th style="width: 80px;">IVA %</th>
                    <th style="width: 110px;">IVA $</th>
                    <th style="width: 130px;">Total *</th>
                    <th style="width: 80px;">Día Pago</th>
                    <th style="width: 140px;">Próx. Fecha</th>
                    <th style="width: 90px;">Guardar</th>
                </tr>
            </thead>
            <tbody id="tablaPropiedades">
                @php
                    $propiedadesOcupadas = App\Models\Propiedad::where('estado_ocupacion', 'ocupada')
                        ->with('inquilino')
                        ->get();
                    $contador = 1;
                @endphp
                @foreach($propiedadesOcupadas as $propiedad)
                @php
                    $inquilino = $propiedad->inquilino;
                    $incluyeIva = $propiedad->incluye_iva ?? true;
                    $rentaNeto = $propiedad->renta_neto ?? $propiedad->precio_renta ?? 0;
                    $ivaPorcentaje = $propiedad->iva_porcentaje ?? 16;
                    $ivaMonto = $incluyeIva ? ($rentaNeto * $ivaPorcentaje) / 100 : 0;
                    $rentaTotal = $incluyeIva ? $rentaNeto + $ivaMonto : $rentaNeto;
                    $diaPago = $propiedad->dia_pago ?? 10;

                    $proximaFecha = $propiedad->proxima_fecha_pago;
                    if (!$proximaFecha) {
                        $siguienteMes = now()->addMonth();
                        $proximaFecha = \Carbon\Carbon::create($siguienteMes->year, $siguienteMes->month, $diaPago);
                    }
                @endphp
                <tr data-propiedad-id="{{ $propiedad->id }}" data-tipo="existente">
                    <td style="text-align: center; font-weight: 600; background: rgba(255,255,255,0.05);">{{ $contador++ }}</td>
                    <td>
                        <input type="text" class="campo-tabla" value="{{ $inquilino->nombre ?? '' }}" readonly
                               style="width: 100%; padding: 0.5rem; background: #f3f4f6; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 600; font-size: 1rem;">
                    </td>
                    <td>
                        <input type="text" class="campo-tabla" value="{{ $propiedad->nombre }}" readonly
                               style="width: 100%; padding: 0.5rem; background: #f3f4f6; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 1rem;">
                    </td>
                    <td>
                        <input type="number" step="0.01" class="campo-tabla renta-neto campo-navegable"
                               value="{{ number_format($rentaNeto, 2, '.', '') }}"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 600; font-size: 1rem;">
                    </td>
                    <td style="text-align: center;">
                        <input type="checkbox" class="incluye-iva campo-navegable" {{ $incluyeIva ? 'checked' : '' }}
                               style="width: 18px; height: 18px; cursor: pointer; accent-color: #10b981; border-radius: 2px;">
                    </td>
                    <td>
                        <input type="number" step="0.01" class="campo-tabla iva-porcentaje campo-navegable"
                               value="{{ number_format($ivaPorcentaje, 2, '.', '') }}"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 600; text-align: center; font-size: 1rem;">
                    </td>
                    <td>
                        <div class="iva-monto" style="padding: 0.5rem; font-weight: 600; color: #f59e0b; text-align: right; font-size: 1rem;">${{ number_format($ivaMonto, 2) }}</div>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="campo-tabla renta-total campo-navegable"
                               value="{{ number_format($rentaTotal, 2, '.', '') }}"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 700; font-size: 1rem;">
                    </td>
                    <td>
                        <input type="number" min="1" max="31" class="campo-tabla dia-pago campo-navegable"
                               value="{{ $diaPago }}"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; text-align: center; font-weight: 600; font-size: 1rem;">
                    </td>
                    <td>
                        <input type="text" class="campo-tabla proxima-fecha campo-navegable"
                               value="{{ $proximaFecha->format('d-M-Y') }}"
                               placeholder="DD-MMM-YYYY"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 1rem; font-weight: 500;">
                    </td>
                    <td style="text-align: center;">
                        <button type="button" class="btn-guardar-fila"
                                style="padding: 0.5rem 1rem; background: #2563eb; color: white; border: none; border-radius: 0.25rem; font-size: 0.875rem; cursor: pointer;">
                            <i class="fas fa-save"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding: 1rem; background: rgba(255,255,255,0.02); border-top: 1px solid rgba(255,255,255,0.1);">
        <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">
            <i class="fas fa-info-circle"></i> <strong>Cálculo bidireccional:</strong>
            <br>• Escribe en <strong>Neto</strong> y presiona <kbd style="background: rgba(255,255,255,0.1); padding: 0.2rem 0.4rem; border-radius: 0.25rem;">Ctrl+Enter</kbd> → calcula Total agregando IVA
            <br>• Escribe en <strong>Total</strong> y presiona <kbd style="background: rgba(255,255,255,0.1); padding: 0.2rem 0.4rem; border-radius: 0.25rem;">Ctrl+Enter</kbd> → calcula Neto quitando IVA
            <br>• Usa <kbd style="background: rgba(255,255,255,0.1); padding: 0.2rem 0.4rem; border-radius: 0.25rem;">Tab</kbd> o <kbd style="background: rgba(255,255,255,0.1); padding: 0.2rem 0.4rem; border-radius: 0.25rem;">Enter</kbd> para navegar entre celdas
            <br>• Marca/desmarca el checkbox para activar/desactivar IVA
        </p>
    </div>
</div>

<!-- Lista de Rentas Generadas del Mes Actual -->
<div class="gray-card" style="padding: 0; overflow: hidden;">
    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
        <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary);">Rentas Generadas del Mes Actual</h3>
    </div>
    <div class="table-container">
        <table class="gray-table">
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Monto</th>
                    <th>Vencimiento</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rentasMes as $renta)
                <tr>
                    <td>{{ $renta->descripcion }}</td>
                    <td style="font-weight: 600;">${{ number_format($renta->monto, 2) }}</td>
                    <td>
                        @php
                            $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
                            $dia = $renta->fecha_vencimiento->format('d');
                            $mes = $meses[$renta->fecha_vencimiento->format('n') - 1];
                            $año = $renta->fecha_vencimiento->format('Y');
                        @endphp
                        {{ $dia }}-{{ $mes }}-{{ $año }}
                    </td>
                    <td>
                        <span class="status-badge {{ $renta->estado == 'pagado' ? 'success' : ($renta->estado == 'vencido' ? 'danger' : 'warning') }}">
                            {{ ucfirst($renta->estado) }}
                        </span>
                    </td>
                    <td>
                        @if($renta->estado != 'pagado')
                        <button onclick="marcarPagada({{ $renta->id }})" style="padding: 0.5rem 1rem; background: #10b981; color: white; border: none; border-radius: 0.375rem; font-size: 0.875rem; cursor: pointer;">
                            <i class="fas fa-check"></i> Marcar Pagada
                        </button>
                        @else
                        <span style="color: #10b981;"><i class="fas fa-check-circle"></i> Pagada</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        No hay rentas generadas para este mes
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para Importar desde Excel -->
<div id="importarModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1000; justify-content: center; align-items: center;" onclick="if(event.target.id === 'importarModal') cerrarModalImportar();">
    <div class="gray-card" style="width: 600px; max-width: 90%; padding: 2rem; max-height: 80vh; overflow-y: auto;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem;">📊 Importar Datos desde Excel</h3>

        <div style="margin-bottom: 1.5rem;">
            <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 1rem;">
                Copia y pega los datos desde Excel. Acepta dos formatos:
            </p>
            <div style="background: rgba(255,255,255,0.05); padding: 0.75rem; border-radius: 0.375rem; margin-bottom: 0.5rem;">
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem;">Formato completo:</div>
                <code style="font-size: 0.875rem; color: #10b981;">Inquilino | Propiedad | Neto | IVA% | Total | Día | Fecha</code>
            </div>
            <div style="background: rgba(255,255,255,0.05); padding: 0.75rem; border-radius: 0.375rem;">
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem;">Formato simplificado (desde Excel):</div>
                <code style="font-size: 0.875rem; color: #8b5cf6;">Propiedad | $ | Total con IVA</code>
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">El Neto se calcula automáticamente quitando el IVA</div>
            </div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--text-muted);">
                Pega los datos aquí:
            </label>
            <textarea id="datosExcel" rows="10"
                      placeholder="Formato simplificado (copiar directo de Excel):&#10;ILVI&#9;$&#9;15,500.00&#10;ILVI EFFECT&#9;$&#9;19,500.00&#10;AVANCES MODERNOS&#9;$&#9;95,500.00&#10;&#10;O formato completo:&#10;Juan Pérez&#9;Casa Centro&#9;10000&#9;16&#9;11600&#9;10&#9;01-nov-2025"
                      style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 1rem; font-family: monospace;"></textarea>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox" id="incluirEncabezado" checked style="width: 20px; height: 20px; cursor: pointer; accent-color: #10b981;">
                <span style="font-size: 0.875rem; color: var(--text-muted);">La primera fila contiene encabezados (ignorar)</span>
            </label>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="button" onclick="cerrarModalImportar()" style="flex: 1; padding: 0.75rem; background: rgba(255,255,255,0.1); color: var(--text-primary); border: none; border-radius: 0.375rem; cursor: pointer;">
                Cancelar
            </button>
            <button type="button" onclick="procesarDatosExcel()" style="flex: 1; padding: 0.75rem; background: #8b5cf6; color: white; border: none; border-radius: 0.375rem; font-weight: 600; cursor: pointer;">
                <i class="fas fa-upload"></i> Importar Datos
            </button>
        </div>
    </div>
</div>

<!-- Modal para Marcar Pagada -->
<div id="pagoModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1000; justify-content: center; align-items: center;">
    <div class="gray-card" style="width: 500px; max-width: 90%; padding: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem;">Marcar Renta como Pagada</h3>
        <form id="pagoForm" method="POST">
            @csrf
            @method('POST')
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--text-muted);">Cuenta Bancaria</label>
                <select name="cuenta_bancaria_id" required style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 0.875rem;">
                    @foreach($cuentasBancarias as $cuenta)
                    <option value="{{ $cuenta->id }}">{{ $cuenta->nombre }} - {{ $cuenta->numero_cuenta }}</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--text-muted);">Fecha de Pago</label>
                <input type="date" name="fecha_pago" required value="{{ date('Y-m-d') }}" style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 0.875rem; color-scheme: light;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--text-muted);">Notas (opcional)</label>
                <textarea name="notas" rows="3" style="width: 100%; padding: 0.75rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 0.875rem;"></textarea>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="button" onclick="cerrarModal()" style="flex: 1; padding: 0.75rem; background: rgba(255,255,255,0.1); color: var(--text-primary); border: none; border-radius: 0.375rem; cursor: pointer;">
                    Cancelar
                </button>
                <button type="submit" style="flex: 1; padding: 0.75rem; background: #10b981; color: white; border: none; border-radius: 0.375rem; font-weight: 600; cursor: pointer;">
                    Guardar Pago
                </button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
<div style="position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; z-index: 1001; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

<style>
/* Resaltar campo con focus */
.campo-navegable:focus {
    outline: none;
    border: 2px solid #10b981 !important;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2) !important;
    background: #f0fdf4 !important;
}

/* Checkbox focus */
.campo-navegable[type="checkbox"]:focus {
    outline: 2px solid #10b981;
    outline-offset: 2px;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
}

/* Transiciones suaves */
.campo-navegable {
    transition: all 0.2s ease;
}
</style>

<script>
let contadorFilas = {{ $propiedadesOcupadas->count() + 1 }};
let calculandoDesde = null; // Para evitar loops infinitos

// Listas de inquilinos y propiedades para los dropdowns
const inquilinosDisponibles = @json($inquilinos->map(function($i) {
    return ['id' => $i->id, 'nombre' => $i->nombre];
}));

const propiedadesDisponibles = @json($propiedades->map(function($p) {
    return ['id' => $p->id, 'nombre' => $p->nombre];
}));

// Función para convertir fecha de formato DD-MMM-YYYY a YYYY-MM-DD
function convertirFechaABaseDeDatos(fechaTexto) {
    const meses = {
        'ene': '01', 'feb': '02', 'mar': '03', 'abr': '04', 'may': '05', 'jun': '06',
        'jul': '07', 'ago': '08', 'sep': '09', 'oct': '10', 'nov': '11', 'dic': '12',
        'Jan': '01', 'Feb': '02', 'Mar': '03', 'Apr': '04', 'May': '05', 'Jun': '06',
        'Jul': '07', 'Aug': '08', 'Sep': '09', 'Oct': '10', 'Nov': '11', 'Dec': '12'
    };

    const partes = fechaTexto.split('-');
    if (partes.length === 3) {
        const dia = partes[0];
        const mes = meses[partes[1].toLowerCase()] || meses[partes[1]] || partes[1];
        const año = partes[2];
        return `${año}-${mes}-${dia}`;
    }
    return fechaTexto;
}

// Agregar nueva fila vacía
function agregarFila() {
    const tbody = document.getElementById('tablaPropiedades');
    const siguienteMes = new Date();
    siguienteMes.setMonth(siguienteMes.getMonth() + 1);
    siguienteMes.setDate(10);

    const dia = String(siguienteMes.getDate()).padStart(2, '0');
    const meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    const mes = meses[siguienteMes.getMonth()];
    const año = siguienteMes.getFullYear();
    const fechaFormateado = `${dia}-${mes}-${año}`;

    // Generar opciones de inquilinos
    const opcionesInquilinos = inquilinosDisponibles.map(inq =>
        `<option value="${inq.nombre}">`
    ).join('');

    // Generar opciones de propiedades
    const opcionesPropiedades = propiedadesDisponibles.map(prop =>
        `<option value="${prop.nombre}">`
    ).join('');

    const fila = `
        <tr data-tipo="nuevo" data-temp-id="${contadorFilas}">
            <td style="text-align: center; font-weight: 600; background: rgba(16, 185, 129, 0.1);">${contadorFilas}</td>
            <td>
                <input type="text" list="inquilinos-list-${contadorFilas}" class="campo-tabla cliente-nombre campo-navegable" required placeholder="Selecciona o escribe un inquilino"
                       style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 600; font-size: 1rem;">
                <datalist id="inquilinos-list-${contadorFilas}">
                    ${opcionesInquilinos}
                </datalist>
            </td>
            <td>
                <input type="text" list="propiedades-list-${contadorFilas}" class="campo-tabla propiedad-nombre campo-navegable" required placeholder="Selecciona o escribe una propiedad"
                       style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 1rem;">
                <datalist id="propiedades-list-${contadorFilas}">
                    ${opcionesPropiedades}
                </datalist>
            </td>
            <td>
                <input type="number" step="0.01" class="campo-tabla renta-neto campo-navegable" placeholder="0.00"
                       style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 600; font-size: 1rem;">
            </td>
            <td style="text-align: center;">
                <input type="checkbox" class="incluye-iva campo-navegable" checked
                       style="width: 18px; height: 18px; cursor: pointer; accent-color: #10b981; border-radius: 2px;">
            </td>
            <td>
                <input type="number" step="0.01" class="campo-tabla iva-porcentaje campo-navegable" value="16"
                       style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 600; text-align: center; font-size: 1rem;">
            </td>
            <td>
                <div class="iva-monto" style="padding: 0.5rem; font-weight: 600; color: #f59e0b; text-align: right; font-size: 1rem;">$0.00</div>
            </td>
            <td>
                <input type="number" step="0.01" class="campo-tabla renta-total campo-navegable" placeholder="0.00"
                       style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 700; font-size: 1rem;">
            </td>
            <td>
                <input type="number" min="1" max="31" class="campo-tabla dia-pago campo-navegable" value="10"
                       style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; text-align: center; font-weight: 600; font-size: 1rem;">
            </td>
            <td>
                <input type="text" class="campo-tabla proxima-fecha campo-navegable" value="${fechaFormateado}" placeholder="DD-MMM-YYYY"
                       style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 1rem; font-weight: 500;">
            </td>
            <td style="text-align: center;">
                <button type="button" class="btn-guardar-fila"
                        style="padding: 0.5rem 1rem; background: #10b981; color: white; border: none; border-radius: 0.25rem; font-size: 0.875rem; cursor: pointer;">
                    <i class="fas fa-save"></i>
                </button>
            </td>
        </tr>
    `;

    tbody.insertAdjacentHTML('beforeend', fila);
    contadorFilas++;

    // Adjuntar eventos a la nueva fila
    const nuevaFila = tbody.lastElementChild;
    adjuntarEventosFila(nuevaFila);
}

// Adjuntar eventos de cálculo y guardado a una fila
function adjuntarEventosFila(fila) {
    const rentaNeto = fila.querySelector('.renta-neto');
    const rentaTotal = fila.querySelector('.renta-total');
    const ivaPorcentaje = fila.querySelector('.iva-porcentaje');
    const ivaMonto = fila.querySelector('.iva-monto');
    const incluyeIva = fila.querySelector('.incluye-iva');

    // Calcular desde Renta Neto (agregando el IVA al neto para obtener el total)
    const calcularDesdeNeto = () => {
        if (calculandoDesde === 'total') return;
        calculandoDesde = 'neto';

        const netoValue = rentaNeto.value.trim();
        const neto = parseFloat(netoValue);
        const iva = parseFloat(ivaPorcentaje.value) || 0;
        const tieneIva = incluyeIva.checked;

        if (netoValue !== '' && !isNaN(neto) && neto >= 0) {
            if (tieneIva) {
                const ivaMontoCalc = (neto * iva) / 100;
                const total = neto + ivaMontoCalc;
                ivaMonto.textContent = '$' + ivaMontoCalc.toFixed(2);
                rentaTotal.value = total.toFixed(2);
            } else {
                ivaMonto.textContent = '$0.00';
                rentaTotal.value = neto.toFixed(2);
            }
        }

        calculandoDesde = null;
    };

    // Calcular desde Renta Total (quitando el IVA del total para obtener el neto)
    const calcularDesdeTotal = () => {
        if (calculandoDesde === 'neto') return;
        calculandoDesde = 'total';

        const totalValue = rentaTotal.value.trim();
        const total = parseFloat(totalValue);
        const iva = parseFloat(ivaPorcentaje.value) || 0;
        const tieneIva = incluyeIva.checked;

        if (totalValue !== '' && !isNaN(total) && total >= 0) {
            if (tieneIva) {
                const neto = total / (1 + (iva / 100));
                const ivaMontoCalc = total - neto;
                rentaNeto.value = neto.toFixed(2);
                ivaMonto.textContent = '$' + ivaMontoCalc.toFixed(2);
            } else {
                rentaNeto.value = total.toFixed(2);
                ivaMonto.textContent = '$0.00';
            }
        }

        calculandoDesde = null;
    };

    // SOLO calcular con Ctrl+Enter - NADA MÁS
    rentaNeto.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.ctrlKey) {
            e.preventDefault();
            e.stopPropagation();
            calcularDesdeNeto();
        }
    });

    rentaTotal.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.ctrlKey) {
            e.preventDefault();
            e.stopPropagation();
            calcularDesdeTotal();
        }
    });

    // Checkbox: recalcular basado en qué campo tiene valor
    incluyeIva.addEventListener('change', () => {
        const netoValue = rentaNeto.value.trim();
        const totalValue = rentaTotal.value.trim();

        if (totalValue && parseFloat(totalValue) > 0) {
            calcularDesdeTotal();
        } else if (netoValue && parseFloat(netoValue) > 0) {
            calcularDesdeNeto();
        }
    });

    // Actualizar fecha al cambiar día
    const diaPago = fila.querySelector('.dia-pago');
    const proximaFecha = fila.querySelector('.proxima-fecha');

    diaPago.addEventListener('change', () => {
        const dia = parseInt(diaPago.value);
        if (dia >= 1 && dia <= 31) {
            const siguienteMes = new Date();
            siguienteMes.setMonth(siguienteMes.getMonth() + 1);
            siguienteMes.setDate(dia);

            const diaStr = String(siguienteMes.getDate()).padStart(2, '0');
            const meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
            const mes = meses[siguienteMes.getMonth()];
            const año = siguienteMes.getFullYear();

            proximaFecha.value = `${diaStr}-${mes}-${año}`;
        }
    });

    // Guardar fila
    const btnGuardar = fila.querySelector('.btn-guardar-fila');
    btnGuardar.addEventListener('click', async () => {
        const tipo = fila.dataset.tipo;

        if (tipo === 'nuevo') {
            // Guardar nueva fila
            const clienteNombre = fila.querySelector('.cliente-nombre').value;
            const propiedadNombre = fila.querySelector('.propiedad-nombre').value;
            const rentaNetoVal = fila.querySelector('.renta-neto').value;
            const rentaTotalVal = fila.querySelector('.renta-total').value;
            const ivaPorcentajeVal = fila.querySelector('.iva-porcentaje').value;
            const incluyeIvaVal = fila.querySelector('.incluye-iva').checked;
            const diaPagoVal = fila.querySelector('.dia-pago').value;
            const proximaFechaVal = fila.querySelector('.proxima-fecha').value;

            if (!clienteNombre || !propiedadNombre || (!rentaNetoVal && !rentaTotalVal)) {
                alert('Por favor completa los campos obligatorios');
                return;
            }

            try {
                btnGuardar.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btnGuardar.disabled = true;

                const response = await fetch('{{ route("rentas.crear-cliente-propiedad") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        cliente_nombre: clienteNombre,
                        propiedad_nombre: propiedadNombre,
                        renta_neto: rentaNetoVal ? parseFloat(rentaNetoVal) : null,
                        iva_porcentaje: ivaPorcentajeVal ? parseFloat(ivaPorcentajeVal) : 16,
                        incluye_iva: incluyeIvaVal,
                        renta_total: rentaTotalVal ? parseFloat(rentaTotalVal) : null,
                        dia_pago: diaPagoVal ? parseInt(diaPagoVal) : 10,
                        proxima_fecha_pago: proximaFechaVal ? convertirFechaABaseDeDatos(proximaFechaVal) : null
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    btnGuardar.innerHTML = '<i class="fas fa-check"></i> ✓';
                    btnGuardar.style.background = '#10b981';

                    // Mostrar mensaje de éxito
                    const mensaje = document.createElement('div');
                    mensaje.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; z-index: 1001; box-shadow: 0 4px 6px rgba(0,0,0,0.3);';
                    mensaje.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                    document.body.appendChild(mensaje);

                    setTimeout(() => {
                        mensaje.style.opacity = '0';
                        mensaje.style.transition = 'opacity 0.5s';
                        setTimeout(() => mensaje.remove(), 500);
                    }, 3000);

                    setTimeout(() => location.reload(), 1500);
                } else {
                    btnGuardar.innerHTML = '<i class="fas fa-save"></i>';
                    btnGuardar.disabled = false;

                    const errorMsg = data.message || 'Error al guardar';
                    const erroresDetalle = data.errors ? '\n\n' + Object.values(data.errors).flat().join('\n') : '';
                    alert(errorMsg + erroresDetalle);
                }
            } catch (error) {
                console.error('Error completo:', error);
                btnGuardar.innerHTML = '<i class="fas fa-save"></i>';
                btnGuardar.disabled = false;
                alert('Error de conexión al guardar. Por favor revisa la consola para más detalles.');
            }
        } else {
            // Actualizar fila existente
            const propiedadId = fila.dataset.propiedadId;
            const rentaNetoVal = parseFloat(fila.querySelector('.renta-neto').value);
            const rentaTotalVal = parseFloat(fila.querySelector('.renta-total').value);
            const ivaPorcentajeVal = parseFloat(fila.querySelector('.iva-porcentaje').value);
            const incluyeIvaVal = fila.querySelector('.incluye-iva').checked;
            const diaPagoVal = parseInt(fila.querySelector('.dia-pago').value);
            const proximaFechaVal = fila.querySelector('.proxima-fecha').value;

            try {
                const response = await fetch(`/propiedades/${propiedadId}/update-field`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        renta_neto: rentaNetoVal,
                        iva_porcentaje: ivaPorcentajeVal,
                        incluye_iva: incluyeIvaVal,
                        renta_total: rentaTotalVal,
                        dia_pago: diaPagoVal,
                        proxima_fecha_pago: convertirFechaABaseDeDatos(proximaFechaVal)
                    })
                });

                if (response.ok) {
                    btnGuardar.innerHTML = '<i class="fas fa-check"></i>';
                    btnGuardar.style.background = '#10b981';
                    setTimeout(() => {
                        btnGuardar.innerHTML = '<i class="fas fa-save"></i>';
                        btnGuardar.style.background = '#2563eb';
                    }, 1500);
                } else {
                    alert('Error al guardar los cambios');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al guardar los cambios');
            }
        }
    });
}

// Adjuntar eventos a filas existentes
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('tr[data-tipo="existente"]').forEach(fila => {
        adjuntarEventosFila(fila);
    });

    // Configurar navegación con Tab y Enter
    configurarNavegacionCeldas();
});

// Función para navegar entre celdas con Tab y Enter
function configurarNavegacionCeldas() {
    const tabla = document.getElementById('tablaPropiedades');
    const tableContainer = tabla.closest('.table-container');

    // Función mejorada de auto-scroll que mantiene la celda siempre visible
    function scrollToField(field) {
        const fieldRect = field.getBoundingClientRect();
        const containerRect = tableContainer.getBoundingClientRect();

        // Calcular el desplazamiento necesario para centrar la celda
        const fieldCenter = fieldRect.left + (fieldRect.width / 2);
        const containerCenter = containerRect.left + (containerRect.width / 2);
        const scrollOffset = fieldCenter - containerCenter;

        // Hacer scroll horizontal suave
        tableContainer.scrollBy({
            left: scrollOffset,
            behavior: 'smooth'
        });

        // También asegurar scroll vertical
        setTimeout(() => {
            field.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest',
                inline: 'center'
            });
        }, 50);
    }

    tabla.addEventListener('keydown', function(e) {
        const target = e.target;

        // Solo procesar si es un campo navegable
        if (!target.classList.contains('campo-navegable')) return;

        // Tab o Enter para avanzar (NO Ctrl+Enter ni Alt+Enter)
        if ((e.key === 'Tab' || e.key === 'Enter') && !e.ctrlKey && !e.altKey) {
            e.preventDefault();
            e.stopPropagation();

            const fila = target.closest('tr');
            const campos = Array.from(fila.querySelectorAll('.campo-navegable'));
            const currentIndex = campos.indexOf(target);

            let nextField = null;

            if (e.shiftKey && e.key === 'Tab') {
                // Shift+Tab: ir hacia atrás
                if (currentIndex > 0) {
                    nextField = campos[currentIndex - 1];
                } else {
                    // Ir a la última celda de la fila anterior
                    const filaAnterior = fila.previousElementSibling;
                    if (filaAnterior && filaAnterior.tagName === 'TR') {
                        const camposAnterior = filaAnterior.querySelectorAll('.campo-navegable');
                        nextField = camposAnterior[camposAnterior.length - 1];
                    }
                }
            } else {
                // Tab o Enter: ir hacia adelante
                if (currentIndex < campos.length - 1) {
                    nextField = campos[currentIndex + 1];
                } else {
                    // Ir a la primera celda de la siguiente fila
                    const filaSiguiente = fila.nextElementSibling;
                    if (filaSiguiente && filaSiguiente.tagName === 'TR') {
                        const camposSiguiente = filaSiguiente.querySelectorAll('.campo-navegable');
                        nextField = camposSiguiente[0];
                    }
                }
            }

            if (nextField) {
                nextField.focus();

                // Si es un input de texto/número, seleccionar todo el contenido
                if (nextField.type === 'text' || nextField.type === 'number') {
                    nextField.select();
                }

                // Auto-scroll mejorado para mantener el campo visible
                scrollToField(nextField);
            }
        }
    });

    // También agregar navegación al hacer focus en los campos
    tabla.addEventListener('focus', function(e) {
        if (e.target.classList.contains('campo-navegable')) {
            scrollToField(e.target);
        }
    }, true);
}

function marcarPagada(id) {
    document.getElementById('pagoForm').action = `/rentas/${id}/marcar-pagada`;
    document.getElementById('pagoModal').style.display = 'flex';
}

function cerrarModal() {
    document.getElementById('pagoModal').style.display = 'none';
}

// Funciones para importar desde Excel
function abrirModalImportar() {
    document.getElementById('importarModal').style.display = 'flex';
    document.getElementById('datosExcel').value = '';
}

function cerrarModalImportar() {
    document.getElementById('importarModal').style.display = 'none';
}

function procesarDatosExcel() {
    const datos = document.getElementById('datosExcel').value.trim();
    const incluirEncabezado = document.getElementById('incluirEncabezado').checked;

    if (!datos) {
        alert('Por favor pega los datos de Excel');
        return;
    }

    // Dividir en líneas
    const lineas = datos.split('\n').filter(linea => linea.trim() !== '');

    console.log('Total de líneas:', lineas.length);
    console.log('Incluir encabezado:', incluirEncabezado);

    if (lineas.length === 0) {
        alert('No se encontraron datos para importar');
        return;
    }

    // Si incluye encabezado, saltar la primera línea
    const inicio = incluirEncabezado ? 1 : 0;
    let filasImportadas = 0;

    for (let i = inicio; i < lineas.length; i++) {
        const linea = lineas[i];
        console.log(`Línea ${i}:`, linea);

        // Intentar separar por tabulador primero, luego por coma
        let columnas = linea.split('\t');
        console.log('Columnas (tab):', columnas.length, columnas);

        if (columnas.length < 2) {
            columnas = linea.split(',');
            console.log('Columnas (coma):', columnas.length, columnas);
        }

        // Limpiar espacios en blanco y símbolos $
        columnas = columnas.map(col => col.trim().replace(/^\$/, '').replace(/\$$/, ''));

        // Detectar formato: puede ser 7 columnas completas O 2-3 columnas (nombre, $, monto)
        let propiedad = '';
        let inquilino = '';
        let total = '';
        let neto = '';
        let ivaPorcentaje = '16';
        let diaPago = '10';
        let fecha = '';

        if (columnas.length >= 7) {
            // Formato completo: Inquilino | Propiedad | Renta Neto | IVA% | Total | Día Pago | Fecha
            inquilino = columnas[0];
            propiedad = columnas[1];
            neto = columnas[2];
            ivaPorcentaje = columnas[3] || '16';
            total = columnas[4];
            diaPago = columnas[5] || '10';
            fecha = columnas[6] || '';
            console.log('Formato completo detectado');
        } else if (columnas.length >= 2) {
            // Formato simplificado de Excel: Propiedad | $ | Total (con IVA)
            // O puede ser: Propiedad | Total
            propiedad = columnas[0];

            // Buscar el monto (puede estar en columna 1, 2 o última dependiendo del formato)
            let montoStr = '';

            // Si hay 3 columnas, el monto está en la última (formato: ILVI | $ | 15,500.00)
            if (columnas.length === 3) {
                montoStr = columnas[2];
            } else {
                // Si hay 2 columnas, el monto está en la segunda
                montoStr = columnas[1];
            }

            // Limpiar el monto: quitar comas, espacios, símbolos
            montoStr = montoStr.replace(/,/g, '').replace(/\$/g, '').replace(/\s+/g, '').trim();
            total = montoStr;

            console.log('Monto limpiado:', montoStr);

            // Calcular neto quitando el IVA del total
            const totalNum = parseFloat(total);
            if (!isNaN(totalNum) && totalNum > 0) {
                const netoNum = totalNum / (1 + (parseFloat(ivaPorcentaje) / 100));
                neto = netoNum.toFixed(2);
                console.log('Formato simplificado - Total:', totalNum, 'Neto:', neto);
            } else {
                console.log('No se pudo parsear el monto:', total);
            }

            inquilino = ''; // Dejar vacío para que el usuario lo llene
        }

        console.log('Datos procesados - Propiedad:', propiedad, 'Total:', total, 'Neto:', neto);

        if (propiedad && (total || neto)) {
            const tbody = document.getElementById('tablaPropiedades');
            const siguienteMes = new Date();
            siguienteMes.setMonth(siguienteMes.getMonth() + 1);
            siguienteMes.setDate(parseInt(diaPago) || 10);

            const dia = String(siguienteMes.getDate()).padStart(2, '0');
            const meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
            const mes = meses[siguienteMes.getMonth()];
            const año = siguienteMes.getFullYear();
            const fechaFormateado = fecha || `${dia}-${mes}-${año}`;

            // Generar opciones de inquilinos
            const opcionesInquilinos = inquilinosDisponibles.map(inq =>
                `<option value="${inq.nombre}">`
            ).join('');

            // Generar opciones de propiedades
            const opcionesPropiedades = propiedadesDisponibles.map(prop =>
                `<option value="${prop.nombre}">`
            ).join('');

            const fila = `
                <tr data-tipo="nuevo" data-temp-id="${contadorFilas}">
                    <td style="text-align: center; font-weight: 600; background: rgba(16, 185, 129, 0.1);">${contadorFilas}</td>
                    <td>
                        <input type="text" list="inquilinos-list-${contadorFilas}" class="campo-tabla cliente-nombre campo-navegable" value="${inquilino}" required placeholder="Selecciona o escribe un inquilino"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 600; font-size: 1rem;">
                        <datalist id="inquilinos-list-${contadorFilas}">
                            ${opcionesInquilinos}
                        </datalist>
                    </td>
                    <td>
                        <input type="text" list="propiedades-list-${contadorFilas}" class="campo-tabla propiedad-nombre campo-navegable" value="${propiedad}" required placeholder="Selecciona o escribe una propiedad"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 1rem;">
                        <datalist id="propiedades-list-${contadorFilas}">
                            ${opcionesPropiedades}
                        </datalist>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="campo-tabla renta-neto campo-navegable" value="${neto}" placeholder="0.00"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 600; font-size: 1rem;">
                    </td>
                    <td style="text-align: center;">
                        <input type="checkbox" class="incluye-iva campo-navegable" checked
                               style="width: 18px; height: 18px; cursor: pointer; accent-color: #10b981; border-radius: 2px;">
                    </td>
                    <td>
                        <input type="number" step="0.01" class="campo-tabla iva-porcentaje campo-navegable" value="${ivaPorcentaje}"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 600; text-align: center; font-size: 1rem;">
                    </td>
                    <td>
                        <div class="iva-monto" style="padding: 0.5rem; font-weight: 600; color: #f59e0b; text-align: right; font-size: 1rem;">$0.00</div>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="campo-tabla renta-total campo-navegable" value="${total}" placeholder="0.00"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-weight: 700; font-size: 1rem;">
                    </td>
                    <td>
                        <input type="number" min="1" max="31" class="campo-tabla dia-pago campo-navegable" value="${diaPago}"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; text-align: center; font-weight: 600; font-size: 1rem;">
                    </td>
                    <td>
                        <input type="text" class="campo-tabla proxima-fecha campo-navegable" value="${fechaFormateado}" placeholder="DD-MMM-YYYY"
                               style="width: 100%; padding: 0.5rem; background: #ffffff; border: 2px solid #d1d5db; border-radius: 0.375rem; color: #000000; font-size: 1rem; font-weight: 500;">
                    </td>
                    <td style="text-align: center;">
                        <button type="button" class="btn-guardar-fila"
                                style="padding: 0.5rem 1rem; background: #10b981; color: white; border: none; border-radius: 0.25rem; font-size: 0.875rem; cursor: pointer;">
                            <i class="fas fa-save"></i>
                        </button>
                    </td>
                </tr>
            `;

            tbody.insertAdjacentHTML('beforeend', fila);
            contadorFilas++;
            filasImportadas++;

            // Adjuntar eventos a la nueva fila
            const nuevaFila = tbody.lastElementChild;
            adjuntarEventosFila(nuevaFila);
        }
    }

    cerrarModalImportar();

    if (filasImportadas > 0) {
        alert(`Se importaron ${filasImportadas} filas correctamente. Completa los nombres de inquilinos y revisa los datos.`);
    } else {
        alert('No se pudo importar ninguna fila. Verifica el formato de los datos.');
    }
}

// Auto-cerrar mensaje de éxito
setTimeout(() => {
    const successMsg = document.querySelector('[style*="position: fixed"]');
    if (successMsg && (successMsg.textContent.includes('éxito') || successMsg.textContent.includes('generaron') || successMsg.textContent.includes('creados'))) {
        successMsg.style.opacity = '0';
        successMsg.style.transition = 'opacity 0.5s';
        setTimeout(() => successMsg.style.display = 'none', 500);
    }
}, 3000);
</script>
@endsection
