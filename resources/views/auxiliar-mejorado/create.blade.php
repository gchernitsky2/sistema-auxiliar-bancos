@extends('layouts.app-gray')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold" style="color: var(--text-primary);">
                    <i class="fas fa-{{ isset($movimientoOriginal) ? 'copy' : 'plus-circle' }} mr-3" style="color: var(--accent);"></i>
                    {{ isset($movimientoOriginal) ? 'Copiar' : 'Nuevo' }} Movimiento Bancario
                </h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">
                    @if(isset($movimientoOriginal))
                        Copiando datos del movimiento #{{ $movimientoOriginal->id }}
                    @else
                        Sistema simplificado de registro de movimientos con datos de configuración
                    @endif
                </p>
            </div>
            <a href="{{ route('auxiliar-mejorado.index') }}" class="btn-gray">
                <i class="fas fa-arrow-left mr-2"></i>
                Regresar
            </a>
        </div>
    </div>

    <form action="{{ route('auxiliar-mejorado.store') }}" method="POST" id="formMovimiento" enctype="multipart/form-data">
        @csrf

        <div class="gray-card">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-info-circle mr-2"></i>
                Información del Movimiento
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <!-- Fecha -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Fecha <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" name="fecha" id="fecha" class="input-gray" value="{{ old('fecha', isset($movimientoOriginal) ? $movimientoOriginal->fecha->format('Y-m-d') : date('Y-m-d')) }}" required>
                    @error('fecha')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cuenta Bancaria -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Cuenta Bancaria <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="cuenta_bancaria_id" id="cuenta_bancaria_id" class="input-gray" required>
                        <option value="">Seleccione una cuenta...</option>
                        @foreach($cuentas as $cuenta)
                            <option value="{{ $cuenta->id }}" {{ old('cuenta_bancaria_id') == $cuenta->id ? 'selected' : '' }}>
                                {{ $cuenta->banco->nombre ?? 'Sin Banco' }} - {{ $cuenta->nombre_cuenta }} ({{ $cuenta->numero_cuenta }})
                            </option>
                        @endforeach
                    </select>
                    @error('cuenta_bancaria_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Checkbox Es Renta -->
                <div class="flex items-end">
                    <label class="flex items-center cursor-pointer p-3 rounded-lg" style="background: rgba(16, 185, 129, 0.1); border: 2px solid #10b981;">
                        <input type="checkbox" name="es_renta" id="es_renta" class="mr-3" style="width: 20px; height: 20px;">
                        <div>
                            <span class="font-medium" style="color: #10b981;">
                                <i class="fas fa-home mr-1"></i>
                                Cobro de Renta
                            </span>
                            <p class="text-xs" style="color: var(--text-muted);">Autocompletar datos de renta</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Sección de Rentas (solo visible si checkbox está marcado) -->
        <div class="gray-card mt-6" id="seccionRenta" style="display: none;">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-home mr-2" style="color: #10b981;"></i>
                Datos de Renta
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <!-- Cliente -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Cliente <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="configuracion_renta_id" id="configuracion_renta_id" class="input-gray">
                        <option value="">Seleccione cliente...</option>
                        @foreach($rentasConfig as $renta)
                            <option value="{{ $renta->id }}"
                                    data-cliente="{{ $renta->cliente }}"
                                    data-inmueble="{{ $renta->inmueble }}"
                                    data-interior="{{ $renta->interior }}"
                                    data-importe-neto="{{ $renta->importe_neto }}"
                                    data-iva="{{ $renta->iva }}"
                                    data-total="{{ $renta->total }}"
                                    data-sin-iva="{{ $renta->sin_iva ? 'true' : 'false' }}"
                                    {{ old('configuracion_renta_id') == $renta->id ? 'selected' : '' }}>
                                {{ $renta->cliente }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Inmueble (autocompletado) -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Inmueble
                    </label>
                    <input type="text" id="inmueble_display" class="input-gray" readonly style="background: var(--bg-tertiary);" placeholder="Se llenará automáticamente">
                    <input type="hidden" name="inmueble" id="inmueble">
                </div>

                <!-- Interior (autocompletado) -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Interior/Local
                    </label>
                    <input type="text" id="interior_display" class="input-gray" readonly style="background: var(--bg-tertiary);" placeholder="Se llenará automáticamente">
                    <input type="hidden" name="interior" id="interior">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <!-- Mes -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Mes de Renta <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="mes_renta" id="mes_renta" class="input-gray">
                        <option value="">Seleccione mes...</option>
                        <option value="Enero">Enero</option>
                        <option value="Febrero">Febrero</option>
                        <option value="Marzo">Marzo</option>
                        <option value="Abril">Abril</option>
                        <option value="Mayo">Mayo</option>
                        <option value="Junio">Junio</option>
                        <option value="Julio">Julio</option>
                        <option value="Agosto">Agosto</option>
                        <option value="Septiembre">Septiembre</option>
                        <option value="Octubre">Octubre</option>
                        <option value="Noviembre">Noviembre</option>
                        <option value="Diciembre">Diciembre</option>
                    </select>
                </div>

                <!-- Año -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Año de Renta <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="number" name="anio_renta" id="anio_renta" class="input-gray" value="{{ date('Y') }}" min="2020" max="2050">
                </div>
            </div>

            <!-- Preview IVA Desglosado -->
            <div id="seccionIVA" style="display: none;">
                <div class="p-4 rounded-lg mb-4" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%); border-left: 4px solid #3b82f6;">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-bold" style="color: var(--text-primary);">
                            <i class="fas fa-receipt mr-2"></i>
                            Desglose con IVA
                        </h4>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="iva_desglosado" id="iva_desglosado" class="mr-2">
                            <span class="text-sm font-medium">Incluir IVA desglosado</span>
                        </label>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm" style="color: var(--text-muted);">Importe Neto</p>
                            <p class="text-lg font-bold" style="color: var(--text-primary);" id="preview_importe_neto">$0.00</p>
                            <input type="hidden" name="importe_neto" id="importe_neto" value="0">
                        </div>
                        <div>
                            <p class="text-sm" style="color: var(--text-muted);">IVA (16%)</p>
                            <p class="text-lg font-bold" style="color: #f59e0b;" id="preview_iva">$0.00</p>
                            <input type="hidden" name="iva" id="iva" value="0">
                        </div>
                        <div>
                            <p class="text-sm" style="color: var(--text-muted);">Total</p>
                            <p class="text-xl font-bold" style="color: #10b981;" id="preview_total">$0.00</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Campos ocultos -->
            <input type="hidden" name="cliente" id="cliente">
        </div>

        <!-- Información del Movimiento -->
        <div class="gray-card mt-6">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-file-invoice-dollar mr-2"></i>
                Detalles del Movimiento
            </h3>

            <div class="mb-4">
                <!-- Concepto (se genera automático si es renta) -->
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                    Concepto <span style="color: #ef4444;">*</span>
                </label>
                <input type="text" name="concepto" id="concepto" class="input-gray"
                       value="{{ old('concepto', $movimientoOriginal->concepto ?? '') }}" placeholder="Descripción del movimiento" required>
                <p class="text-xs mt-1" style="color: var(--text-muted);">
                    <i class="fas fa-info-circle mr-1"></i>
                    Si es renta, se generará automáticamente como: "RENTA DE [CLIENTE] ([MES AÑO])"
                </p>
                @error('concepto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <!-- Monto Total -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Monto Total <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="number" name="monto" id="monto" step="0.01" min="0.01" class="input-gray"
                           value="{{ old('monto', $movimientoOriginal->monto ?? '') }}" placeholder="0.00" required>
                    <p class="text-xs mt-1" style="color: var(--text-muted);">
                        <i class="fas fa-magic mr-1"></i>
                        Se llenará automáticamente al seleccionar cliente
                    </p>
                </div>

                <!-- Beneficiario (automático para rentas) -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Beneficiario
                    </label>
                    <input type="text" name="beneficiario" id="beneficiario" class="input-gray"
                           value="{{ old('beneficiario', $movimientoOriginal->beneficiario ?? '') }}" placeholder="Nombre del beneficiario">
                    <p class="text-xs mt-1" style="color: var(--text-muted);">
                        <i class="fas fa-user-check mr-1"></i>
                        Para rentas será automáticamente: "Bienes Raices Monica" o "Efectivo"
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <!-- Clase -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Clase
                    </label>
                    <select name="clase" id="clase" class="input-gray">
                        <option value="">Seleccione...</option>
                        @foreach($clases as $clase)
                            <option value="{{ $clase->valor }}" {{ old('clase') == $clase->valor ? 'selected' : '' }}>
                                {{ $clase->valor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Categoría -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Categoría
                    </label>
                    <select name="categoria" id="categoria" class="input-gray">
                        <option value="">Seleccione...</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->valor }}" {{ old('categoria') == $categoria->valor ? 'selected' : '' }}>
                                {{ $categoria->valor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Método de Pago -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Método de Pago
                    </label>
                    <select name="metodo_pago" id="metodo_pago" class="input-gray">
                        <option value="">Seleccione...</option>
                        @foreach($metodosPago as $metodo)
                            <option value="{{ $metodo->valor }}" {{ old('metodo_pago') == $metodo->valor ? 'selected' : '' }}>
                                {{ $metodo->valor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Referencia -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        Referencia
                    </label>
                    <input type="text" name="referencia" id="referencia" class="input-gray" placeholder="Folio/Ref">
                </div>
            </div>

            <!-- Notas -->
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                    Notas Adicionales
                </label>
                <textarea name="notas" id="notas" class="input-gray" rows="2" placeholder="Notas adicionales opcionales"></textarea>
            </div>
        </div>

        <!-- Comprobantes y Archivos -->
        <div class="gray-card mt-6">
            <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-file-upload mr-2"></i>
                Comprobantes y Archivos
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Subir Archivo -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        <i class="fas fa-upload mr-1"></i>
                        Subir Comprobante
                    </label>
                    <input type="file" name="archivo_comprobante" id="archivo_comprobante" class="input-gray"
                           accept=".pdf,.jpg,.jpeg,.png,.xlsx,.xls,.doc,.docx">
                    <p class="text-xs mt-1" style="color: var(--text-muted);">
                        Formatos: PDF, JPG, PNG, Excel, Word (Max: 10MB)
                    </p>
                </div>

                <!-- Link del Archivo -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                        <i class="fas fa-link mr-1"></i>
                        Link del Archivo en Línea
                    </label>
                    <input type="url" name="link_archivo" id="link_archivo" class="input-gray"
                           placeholder="https://drive.google.com/file/...">
                    <p class="text-xs mt-1" style="color: var(--text-muted);">
                        URL donde está almacenado el archivo (Google Drive, Dropbox, etc.)
                    </p>
                </div>
            </div>
        </div>

        <!-- Traspaso (solo si NO es renta) -->
        <div class="gray-card mt-6" id="seccionTraspaso" style="display: none;">
            <div class="p-4 rounded-lg" style="background: var(--bg-tertiary); border-left: 3px solid #f59e0b;">
                <label class="block text-sm font-medium mb-2" style="color: var(--text-secondary);">
                    <i class="fas fa-exchange-alt mr-2"></i>
                    Cuenta Destino (Traspaso)
                </label>
                <select name="cuenta_destino_id" id="cuenta_destino_id" class="input-gray">
                    <option value="">No es traspaso</option>
                    @foreach($cuentas as $cuenta)
                        <option value="{{ $cuenta->id }}" {{ old('cuenta_bancaria_id', $movimientoOriginal->cuenta_bancaria_id ?? null) == $cuenta->id ? 'selected' : '' }}>
                            {{ $cuenta->banco->nombre ?? 'Sin Banco' }} - {{ $cuenta->nombre_cuenta }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('auxiliar-mejorado.index') }}" class="px-6 py-3 rounded-lg"
               style="background: var(--bg-secondary); color: var(--text-primary);">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                <i class="fas fa-save mr-2"></i>
                Guardar Movimiento
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const esRentaCheckbox = document.getElementById('es_renta');
    const seccionRenta = document.getElementById('seccionRenta');
    const seccionTraspaso = document.getElementById('seccionTraspaso');
    const claseSelect = document.getElementById('clase');
    const categoriaSelect = document.getElementById('categoria');
    const metodoPagoSelect = document.getElementById('metodo_pago');
    const rentaConfigSelect = document.getElementById('configuracion_renta_id');
    const mesRentaSelect = document.getElementById('mes_renta');
    const anioRentaInput = document.getElementById('anio_renta');
    const conceptoInput = document.getElementById('concepto');
    const montoInput = document.getElementById('monto');
    const beneficiarioInput = document.getElementById('beneficiario');
    const seccionIVA = document.getElementById('seccionIVA');
    const ivaDesglosadoCheckbox = document.getElementById('iva_desglosado');

    // Variable para guardar si tiene IVA
    let tieneIVA = false;

    // Mostrar/ocultar sección de renta
    esRentaCheckbox.addEventListener('change', function() {
        if (this.checked) {
            seccionRenta.style.display = 'block';
            seccionTraspaso.style.display = 'none';
            // AUTOMATICO: Clase = Administrativo, Categoría = Rentas
            claseSelect.value = 'Administrativo';
            categoriaSelect.value = 'Rentas';
            beneficiarioInput.readOnly = true;
            rentaConfigSelect.required = true;
            mesRentaSelect.required = true;
            anioRentaInput.required = true;
            // Aplicar beneficiario y método de pago según IVA
            aplicarBeneficiarioYMetodo();
            // Generar concepto si ya hay datos
            generarConcepto();
        } else {
            seccionRenta.style.display = 'none';
            seccionTraspaso.style.display = 'block';
            beneficiarioInput.value = '';
            beneficiarioInput.readOnly = false;
            claseSelect.value = '';
            categoriaSelect.value = '';
            metodoPagoSelect.value = '';
            seccionIVA.style.display = 'none';
            rentaConfigSelect.required = false;
            mesRentaSelect.required = false;
            anioRentaInput.required = false;
            limpiarCamposRenta();
        }
    });

    // Al seleccionar cliente, autocompletar todos los datos
    rentaConfigSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];

        if (this.value) {
            const cliente = selectedOption.dataset.cliente;
            const inmueble = selectedOption.dataset.inmueble;
            const interior = selectedOption.dataset.interior;
            const importeNeto = parseFloat(selectedOption.dataset.importeNeto) || 0;
            const iva = parseFloat(selectedOption.dataset.iva) || 0;
            const total = parseFloat(selectedOption.dataset.total) || 0;
            const sinIva = selectedOption.dataset.sinIva === 'true';

            // Guardar estado de IVA
            tieneIVA = !sinIva;

            // Llenar campos ocultos y visibles
            document.getElementById('cliente').value = cliente;
            document.getElementById('inmueble').value = inmueble;
            document.getElementById('inmueble_display').value = inmueble;
            document.getElementById('interior').value = interior;
            document.getElementById('interior_display').value = interior;

            // Llenar monto total
            montoInput.value = total.toFixed(2);

            // Mostrar sección de IVA si tiene IVA
            if (tieneIVA) {
                seccionIVA.style.display = 'block';
                ivaDesglosadoCheckbox.checked = true;
                document.getElementById('importe_neto').value = importeNeto.toFixed(2);
                document.getElementById('iva').value = iva.toFixed(2);
                document.getElementById('preview_importe_neto').textContent = '$' + importeNeto.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                document.getElementById('preview_iva').textContent = '$' + iva.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                document.getElementById('preview_total').textContent = '$' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } else {
                seccionIVA.style.display = 'none';
                ivaDesglosadoCheckbox.checked = false;
            }

            // Aplicar beneficiario y método de pago según IVA
            aplicarBeneficiarioYMetodo();

            // Generar concepto automáticamente
            generarConcepto();
        } else {
            limpiarCamposRenta();
        }
    });

    // Función para aplicar beneficiario y método de pago según IVA
    function aplicarBeneficiarioYMetodo() {
        if (!esRentaCheckbox.checked) return;

        if (tieneIVA) {
            // Con IVA: Beneficiario = Bienes Raices Monica, Método = Transferencia
            beneficiarioInput.value = 'Bienes Raices Monica';
            metodoPagoSelect.value = 'Transferencia';
        } else {
            // Sin IVA: Beneficiario = Efectivo, Método = Efectivo
            beneficiarioInput.value = 'Efectivo';
            metodoPagoSelect.value = 'Efectivo';
        }
    }

    // Detectar cambio en checkbox de IVA (aunque se llene automático)
    ivaDesglosadoCheckbox.addEventListener('change', function() {
        tieneIVA = this.checked;
        aplicarBeneficiarioYMetodo();
    });

    // Generar concepto al cambiar mes o año
    mesRentaSelect.addEventListener('change', generarConcepto);
    anioRentaInput.addEventListener('change', generarConcepto);

    function generarConcepto() {
        if (!esRentaCheckbox.checked) return;

        const selectedOption = rentaConfigSelect.options[rentaConfigSelect.selectedIndex];
        const cliente = selectedOption.dataset.cliente;
        const mes = mesRentaSelect.value;
        const anio = anioRentaInput.value;

        if (cliente && mes && anio) {
            conceptoInput.value = `RENTA DE ${cliente} (${mes.toUpperCase()} ${anio})`;
        }
    }

    function limpiarCamposRenta() {
        document.getElementById('cliente').value = '';
        document.getElementById('inmueble').value = '';
        document.getElementById('inmueble_display').value = '';
        document.getElementById('interior').value = '';
        document.getElementById('interior_display').value = '';
        montoInput.value = '';
        conceptoInput.value = '';
        document.getElementById('importe_neto').value = '0';
        document.getElementById('iva').value = '0';
        rentaConfigSelect.value = '';
        mesRentaSelect.value = '';
        anioRentaInput.value = new Date().getFullYear();
    }

    // Mostrar traspaso si clase es Traspaso
    claseSelect.addEventListener('change', function() {
        if (!esRentaCheckbox.checked && this.value === 'Traspaso') {
            seccionTraspaso.style.display = 'block';
        } else if (!esRentaCheckbox.checked) {
            seccionTraspaso.style.display = 'block';
        }
    });
});
</script>
@endsection
