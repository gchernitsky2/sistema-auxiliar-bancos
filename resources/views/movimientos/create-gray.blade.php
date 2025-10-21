@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Nuevo Movimiento';
    @endphp

    <!-- Header -->
    <div class="mb-4">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">
                    <i class="fas fa-plus-circle mr-2" style="color: var(--accent);"></i>
                    Registrar Nuevo Movimiento
                </h2>
            </div>
            <a href="{{ url('/auxiliar-gray') }}" class="btn-gray-outline" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                <i class="fas fa-arrow-left mr-2"></i>
                Regresar
            </a>
        </div>
    </div>

    <!-- Mensajes de Error -->
    @if ($errors->any())
        <div class="mb-4 p-3" style="background: #fee2e2; border: 1px solid #ef4444; border-radius: 8px;">
            <div style="display: flex; align-items: start; gap: 0.75rem;">
                <i class="fas fa-exclamation-circle" style="color: #ef4444; font-size: 1.25rem;"></i>
                <div style="flex: 1;">
                    <h3 style="color: #991b1b; font-weight: 600; font-size: 1rem; margin: 0 0 0.5rem 0;">
                        Error al registrar
                    </h3>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        @foreach ($errors->all() as $error)
                            <li style="padding: 0.25rem 0; color: #7f1d1d; font-size: 0.875rem;">
                                <i class="fas fa-chevron-right" style="font-size: 0.625rem;"></i> {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-3" style="background: #fef2f2; border: 1px solid #f87171; border-radius: 8px;">
            <div style="display: flex; align-items: start; gap: 0.75rem;">
                <i class="fas fa-exclamation-triangle" style="color: #f87171; font-size: 1.25rem;"></i>
                <div>
                    <h3 style="color: #991b1b; font-weight: 600; margin: 0;">{{ session('error') }}</h3>
                    @if (session('error_details'))
                        <p style="color: #7f1d1d; margin: 0.25rem 0 0 0; font-size: 0.875rem;">{{ session('error_details') }}</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Form -->
    <form action="{{ route('movimientos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="return_url" value="{{ request()->headers->get('referer') ?? url()->previous() }}">

        <!-- SECCIÓN 1: Tipo de Operación (Destacado) -->
        <div class="gray-card mb-4" style="padding: 1rem;">
            <div class="mb-3" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem;">
                <button type="button" id="btn-ingreso" onclick="selectTipoOperacion('ingreso')"
                        style="padding: 1rem; border: 2px solid #22c55e; border-radius: 8px; background: rgba(34, 197, 94, 0.1); cursor: pointer; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.25rem;">
                    <i class="fas fa-arrow-down" style="font-size: 1.5rem; color: #22c55e;"></i>
                    <span style="font-size: 0.875rem; font-weight: 700; color: #22c55e;">INGRESO</span>
                </button>
                <button type="button" id="btn-egreso" onclick="selectTipoOperacion('egreso')"
                        style="padding: 1rem; border: 2px solid transparent; border-radius: 8px; background: rgba(239, 68, 68, 0.1); cursor: pointer; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.25rem;">
                    <i class="fas fa-arrow-up" style="font-size: 1.5rem; color: #ef4444;"></i>
                    <span style="font-size: 0.875rem; font-weight: 700; color: #ef4444;">EGRESO</span>
                </button>
                <button type="button" id="btn-traspaso" onclick="selectTipoOperacion('traspaso')"
                        style="padding: 1rem; border: 2px solid transparent; border-radius: 8px; background: rgba(59, 130, 246, 0.1); cursor: pointer; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.25rem;">
                    <i class="fas fa-exchange-alt" style="font-size: 1.5rem; color: #3b82f6;"></i>
                    <span style="font-size: 0.875rem; font-weight: 700; color: #3b82f6;">TRASPASO</span>
                </button>
            </div>

            <!-- Dirección del Traspaso -->
            <div id="traspaso_direccion" style="display: none; padding: 0.75rem; background: rgba(59, 130, 246, 0.05); border-radius: 6px;">
                <div style="display: flex; gap: 1rem; justify-content: center;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem 1rem; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 6px;">
                        <input type="radio" name="traspaso_direccion" value="ingreso" id="radio_traspaso_ingreso" style="width: 14px; height: 14px;" onchange="updateTipoOperacionFromTraspaso()" checked>
                        <span style="font-size: 0.8rem; font-weight: 600; color: #22c55e;">
                            <i class="fas fa-arrow-down"></i> Ingreso
                        </span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem 1rem; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 6px;">
                        <input type="radio" name="traspaso_direccion" value="egreso" id="radio_traspaso_egreso" style="width: 14px; height: 14px;" onchange="updateTipoOperacionFromTraspaso()">
                        <span style="font-size: 0.8rem; font-weight: 600; color: #ef4444;">
                            <i class="fas fa-arrow-up"></i> Egreso
                        </span>
                    </label>
                </div>
            </div>

            <input type="hidden" id="tipo_operacion" name="tipo_operacion" value="ingreso" required>
        </div>

        <!-- SECCIÓN 2: Datos Básicos (3 columnas compactas) -->
        <div class="gray-card mb-4" style="padding: 1rem;">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="form-label-compact">
                        <i class="fas fa-calendar"></i> Fecha <span class="required">*</span>
                    </label>
                    <input type="date" name="fecha_movimiento" class="input-gray-compact @error('fecha_movimiento') border-red-500 @enderror" required value="{{ old('fecha_movimiento', date('Y-m-d')) }}">
                </div>

                <div class="md:col-span-2">
                    <label class="form-label-compact">
                        <i class="fas fa-wallet"></i> Cuenta Bancaria <span class="required">*</span>
                    </label>
                    <select name="cuenta_bancaria_id" class="input-gray-compact @error('cuenta_bancaria_id') border-red-500 @enderror" required>
                        <option value="">Seleccione</option>
                        @php
                            $cuentaPorDefecto = \App\Models\CuentaBancaria::where('es_cuenta_por_defecto', true)->first();
                            $cuentas = \App\Models\CuentaBancaria::with('banco')->get();
                        @endphp
                        @foreach($cuentas as $cuenta)
                            <option value="{{ $cuenta->id }}" {{ old('cuenta_bancaria_id', $cuentaPorDefecto ? $cuentaPorDefecto->id : null) == $cuenta->id ? 'selected' : '' }}>
                                {{ $cuenta->nombre }} - {{ $cuenta->banco->nombre ?? 'Sin banco' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label-compact">
                        <i class="fas fa-hashtag"></i> N° Referencia
                    </label>
                    <input type="text" name="referencia" class="input-gray-compact" placeholder="REF-12345" value="{{ old('referencia') }}">
                </div>
            </div>
        </div>

        <!-- SECCIÓN 3: Descripción y Clasificación (Layout 60/40) -->
        <div class="gray-card mb-4" style="padding: 1rem;">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

                <!-- Columna Izquierda (60%) - Descripción y Beneficiario -->
                <div class="md:col-span-3">
                    <label class="form-label-compact">
                        <i class="fas fa-edit"></i> Descripción / Concepto <span class="required">*</span>
                    </label>
                    <textarea name="concepto" id="concepto" class="input-gray-compact @error('concepto') border-red-500 @enderror" rows="2" required placeholder="Describa el movimiento...">{{ old('concepto') }}</textarea>

                    <div class="mt-3">
                        <label class="form-label-compact">
                            <i class="fas fa-user"></i> Beneficiario
                        </label>
                        <select name="beneficiario" class="input-gray-compact" id="beneficiario-select">
                            <option value="">Seleccione</option>
                            @if(isset($beneficiarios))
                                @foreach($beneficiarios as $beneficiario)
                                    <option value="{{ $beneficiario }}" {{ old('beneficiario', 'BIENES RAICES MONICA') == $beneficiario ? 'selected' : '' }}>{{ $beneficiario }}</option>
                                @endforeach
                            @endif
                            @php
                                $tieneBienesRaicesMonica = isset($beneficiarios) && in_array('BIENES RAICES MONICA', $beneficiarios->toArray());
                            @endphp
                            @if(!$tieneBienesRaicesMonica)
                                <option value="BIENES RAICES MONICA" selected>BIENES RAICES MONICA</option>
                            @endif
                            <option value="__nuevo__" style="background: #8b5cf6; color: white; font-weight: 600;">+ Agregar nuevo</option>
                        </select>
                    </div>
                </div>

                <!-- Columna Derecha (40%) - Clasificación Compacta -->
                <div class="md:col-span-2">
                    <div style="background: rgba(139, 92, 246, 0.05); border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 8px; padding: 0.75rem;">
                        <h4 style="font-size: 0.75rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.75rem; text-transform: uppercase;">
                            <i class="fas fa-tags" style="color: var(--accent);"></i> Clasificación
                        </h4>

                        <div class="grid grid-cols-2 gap-2 mb-2">
                            <div>
                                <label style="font-size: 0.7rem; color: var(--text-secondary); display: block; margin-bottom: 0.25rem;">Clase</label>
                                <select name="clase" class="input-gray-compact" id="clase-select" onchange="actualizarCategorias()" style="padding: 0.4rem; font-size: 0.8rem;">
                                    <option value="">-</option>
                                    <option value="administrativo">Administrativo</option>
                                    <option value="bancos">Bancos</option>
                                    <option value="extraordinario">Extraordinario</option>
                                    <option value="financiero">Financiero</option>
                                    <option value="gch">GCH</option>
                                    <option value="impuestos">Impuestos</option>
                                    <option value="ingresos">Ingresos</option>
                                    <option value="inversion">Inversión</option>
                                    <option value="operativo">Operativo</option>
                                    <option value="traspaso">Traspaso</option>
                                    <option value="www">WWW</option>
                                </select>
                            </div>

                            <div>
                                <label style="font-size: 0.7rem; color: var(--text-secondary); display: block; margin-bottom: 0.25rem;">Categoría</label>
                                <select name="categoria" class="input-gray-compact" id="categoria-select" style="padding: 0.4rem; font-size: 0.8rem;">
                                    <option value="">-</option>
                                    <option value="4%">4%</option>
                                    <option value="abogado">Abogado</option>
                                    <option value="agua">Agua</option>
                                    <option value="compras">Compras</option>
                                    <option value="contabilidad">Contabilidad</option>
                                    <option value="general">General</option>
                                    <option value="honorarios_administracion">Honorarios Admin</option>
                                    <option value="imss">IMSS</option>
                                    <option value="impuestos">Impuestos</option>
                                    <option value="isr">ISR</option>
                                    <option value="iva">IVA</option>
                                    <option value="luz">Luz</option>
                                    <option value="mantenimiento">Mantenimiento</option>
                                    <option value="nomina">Nómina</option>
                                    <option value="otros">Otros</option>
                                    <option value="predial">Predial</option>
                                    <option value="prestamo_socios">Préstamo Socios</option>
                                    <option value="renta">Renta</option>
                                    <option value="rentas">Rentas</option>
                                    <option value="sar">SAR</option>
                                    <option value="servicios">Servicios</option>
                                    <option value="telefono">Teléfono</option>
                                    <option value="ventas">Ventas</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label style="font-size: 0.7rem; color: var(--text-secondary); display: block; margin-bottom: 0.25rem;">Cliente</label>
                                <select name="cliente" id="cliente-clasificacion-select" class="input-gray-compact" onchange="sincronizarClienteRenta()" style="padding: 0.4rem; font-size: 0.8rem;">
                                    <option value="">-</option>
                                    <option value="AB CAPITA">AB CAPITA</option>
                                    <option value="AVANCES MODERNOS">AVANCES MODERNOS</option>
                                    <option value="CARLOS BALLESTEROS">CARLOS BALLESTEROS</option>
                                    <option value="ELVIA">ELVIA</option>
                                    <option value="ILVI">ILVI</option>
                                    <option value="ILVI (SIN IVA)">ILVI (SIN IVA)</option>
                                    <option value="NATURISMO">NATURISMO</option>
                                    <option value="RICARDO HERNANDEZ">RICARDO HERNANDEZ</option>
                                </select>
                            </div>

                            <div>
                                <label style="font-size: 0.7rem; color: var(--text-secondary); display: block; margin-bottom: 0.25rem;">Inmueble</label>
                                <select name="inmueble" id="inmueble-clasificacion-select" class="input-gray-compact" style="padding: 0.4rem; font-size: 0.8rem;">
                                    <option value="">-</option>
                                    @php
                                        $inmuebles = DB::table('configuracion_listas')
                                            ->where('tipo', 'inmueble')
                                            ->where('activo', 1)
                                            ->orderBy('orden')
                                            ->get();
                                    @endphp
                                    @foreach($inmuebles as $inmueble)
                                        <option value="{{ $inmueble->valor }}">{{ $inmueble->valor }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECCIÓN 4: Monto y Opciones (Layout compacto horizontal) -->
        <div class="gray-card mb-4" style="padding: 1rem;">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <!-- Monto -->
                <div>
                    <label class="form-label-compact">
                        <i class="fas fa-dollar-sign"></i> Monto <span class="required">*</span>
                    </label>
                    <input type="text" name="monto" id="monto" class="input-gray-compact currency-input @error('monto') border-red-500 @enderror" required placeholder="$0.00" value="{{ old('monto') }}" style="font-size: 1.125rem; font-weight: 600;">

                    <!-- Vista del Monto Compacta -->
                    <div id="montos-display" class="p-2 rounded mt-2" style="background: var(--bg-tertiary); font-size: 0.8rem;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-secondary);">Neto:</span>
                            <span id="monto-neto" style="color: var(--text-primary); font-weight: 600;">$0.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-secondary);">IVA:</span>
                            <span id="monto-iva" style="color: var(--text-primary); font-weight: 600;">$0.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-top: 0.25rem; border-top: 1px solid var(--border-primary);">
                            <span style="color: var(--text-primary); font-weight: 700;">Total:</span>
                            <span id="monto-total" style="color: var(--accent); font-weight: 700;">$0.00</span>
                        </div>
                    </div>
                </div>

                <!-- Opciones Especiales Compactas -->
                <div>
                    <label class="form-label-compact">
                        <i class="fas fa-check-double"></i> Opciones Especiales
                    </label>
                    <div class="p-2 rounded" style="background: var(--bg-tertiary); border: 1px solid var(--border-primary);">
                        <div class="grid grid-cols-1 gap-1">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.35rem 0.5rem; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='rgba(139, 92, 246, 0.05)'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="iva_desglosado" id="checkbox_iva_desglosado" class="checkbox-compact" onchange="actualizarMontosDisplay(); actualizarBeneficiarioSegunIVA();">
                                <span style="color: var(--text-primary); font-size: 0.75rem; font-weight: 500;">IVA Desglosado</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.35rem 0.5rem; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='rgba(139, 92, 246, 0.05)'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="es_www" id="checkbox_www" class="checkbox-compact" onchange="toggleWWWFields()">
                                <span style="color: var(--text-primary); font-size: 0.75rem; font-weight: 500;">WWW</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.35rem 0.5rem; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='rgba(139, 92, 246, 0.05)'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="es_prestamo_socio" id="checkbox_prestamo_socio" class="checkbox-compact" onchange="togglePrestamoSocios()">
                                <span style="color: var(--text-primary); font-size: 0.75rem; font-weight: 500;">Préstamo Socios</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.35rem 0.5rem; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='rgba(139, 92, 246, 0.05)'" onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="es_agua" class="checkbox-compact">
                                <span style="color: var(--text-primary); font-size: 0.75rem; font-weight: 500;">Agua Cobrada/Pagada</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Rentas Cobradas (Solo aparece en Ingresos) -->
                <div>
                    <label class="form-label-compact">
                        <i class="fas fa-home"></i> Rentas
                    </label>
                    <div class="p-2 rounded" style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3);">
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem; background: rgba(255,255,255,0.3); border-radius: 6px;">
                            <input type="checkbox" name="es_renta" id="checkbox_renta" class="checkbox-compact" onchange="toggleRentaFields()">
                            <span style="color: var(--text-primary); font-size: 0.75rem; font-weight: 600;">Rentas Cobradas</span>
                        </label>

                        <!-- Cliente Renta (oculto, sincronizado) -->
                        <input type="hidden" id="cliente_renta_select" value="">

                        <!-- Mes y Año de Renta -->
                        <div class="mt-2 grid grid-cols-2 gap-1">
                            <select id="mes_renta_autofill_select" class="input-gray-compact" onchange="actualizarConceptoRenta()" style="padding: 0.4rem; font-size: 0.75rem;">
                                <option value="">Mes</option>
                                <option value="ENERO">ENERO</option>
                                <option value="FEBRERO">FEBRERO</option>
                                <option value="MARZO">MARZO</option>
                                <option value="ABRIL">ABRIL</option>
                                <option value="MAYO">MAYO</option>
                                <option value="JUNIO">JUNIO</option>
                                <option value="JULIO">JULIO</option>
                                <option value="AGOSTO">AGOSTO</option>
                                <option value="SEPTIEMBRE">SEPTIEMBRE</option>
                                <option value="OCTUBRE">OCTUBRE</option>
                                <option value="NOVIEMBRE">NOVIEMBRE</option>
                                <option value="DICIEMBRE">DICIEMBRE</option>
                            </select>
                            <select id="ano_renta_autofill_select" class="input-gray-compact" onchange="actualizarConceptoRenta()" style="padding: 0.4rem; font-size: 0.75rem;">
                                <option value="">Año</option>
                                @php
                                    $añoActual = date('Y');
                                    $añoInicio = 2020;
                                    $añoFin = $añoActual + 2;
                                @endphp
                                @for($año = $añoInicio; $año <= $añoFin; $año++)
                                    <option value="{{ $año }}" {{ $año == $añoActual ? 'selected' : '' }}>{{ $año }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Campos ocultos para renta -->
            <input type="hidden" name="mes_renta" id="mes_renta_hidden">
            <input type="hidden" name="ano_renta" id="ano_renta_hidden">
            <input type="hidden" name="tipo_pago_renta" id="tipo_pago_renta_hidden" value="saldo">

            <!-- WWW Fields (condicional) -->
            <div id="www_fields" style="display: none; margin-top: 1rem; padding: 0.75rem; background: rgba(139, 92, 246, 0.1); border-left: 3px solid #8b5cf6; border-radius: 6px;">
                <div class="grid grid-cols-3 gap-2">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem; background: rgba(255,255,255,0.15); border-radius: 4px;">
                        <input type="checkbox" name="www_pago" class="checkbox-compact">
                        <span style="font-size: 0.75rem; font-weight: 500;">WWW Pago</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem; background: rgba(255,255,255,0.15); border-radius: 4px;">
                        <input type="checkbox" name="www_regreso" class="checkbox-compact">
                        <span style="font-size: 0.75rem; font-weight: 500;">WWW Regreso</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem; background: rgba(255,255,255,0.15); border-radius: 4px;">
                        <input type="checkbox" name="www_comision" class="checkbox-compact">
                        <span style="font-size: 0.75rem; font-weight: 500;">WWW Comisión</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- SECCIÓN 5: Documentos y Botones -->
        <div style="display: grid; grid-template-columns: 1fr auto; gap: 1rem; margin-bottom: 1rem;">
            <!-- Documentos -->
            <div class="gray-card" style="padding: 0.75rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <h3 style="color: var(--text-primary); font-size: 0.875rem; font-weight: 600;">
                        <i class="fas fa-paperclip mr-1" style="color: var(--accent);"></i>
                        Documentos
                    </h3>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" onclick="agregarDocumento()" class="btn-gray-outline" style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                            <i class="fas fa-file-upload"></i> Archivo
                        </button>
                        <button type="button" onclick="agregarLink()" class="btn-gray-outline" style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                            <i class="fas fa-link"></i> Link
                        </button>
                    </div>
                </div>

                <div id="documentos-container" style="display: flex; flex-direction: column; gap: 0.5rem; min-height: 40px;">
                    <!-- Documentos dinámicos -->
                </div>

                <p style="font-size: 0.65rem; color: var(--text-muted); margin-top: 0.5rem;">
                    <i class="fas fa-info-circle"></i> PDF, Imágenes, Word, Excel. Máx. 50MB
                </p>
            </div>

            <!-- Botones de Acción -->
            <div style="display: flex; flex-direction: column; gap: 0.5rem; min-width: 160px;">
                <button type="button" onclick="window.history.back()" class="btn-gray" style="padding: 0.75rem 1rem; font-size: 0.875rem;">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="submit" class="btn-primary" style="padding: 0.75rem 1rem; font-size: 0.875rem;">
                    <i class="fas fa-save"></i> Guardar
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    // ==================== FUNCIONES PRINCIPALES ====================

    function selectTipoOperacion(tipo) {
        document.getElementById('tipo_operacion').value = tipo;

        const btnIngreso = document.getElementById('btn-ingreso');
        const btnEgreso = document.getElementById('btn-egreso');
        const btnTraspaso = document.getElementById('btn-traspaso');

        // Reset
        btnIngreso.style.border = '2px solid transparent';
        btnEgreso.style.border = '2px solid transparent';
        btnTraspaso.style.border = '2px solid transparent';

        // Activate
        if (tipo === 'ingreso') {
            btnIngreso.style.border = '2px solid #22c55e';
            btnIngreso.style.background = 'rgba(34, 197, 94, 0.2)';
        } else if (tipo === 'egreso') {
            btnEgreso.style.border = '2px solid #ef4444';
            btnEgreso.style.background = 'rgba(239, 68, 68, 0.2)';
        } else if (tipo === 'traspaso') {
            btnTraspaso.style.border = '2px solid #3b82f6';
            btnTraspaso.style.background = 'rgba(59, 130, 246, 0.2)';
        }

        // Mostrar/ocultar dirección del traspaso
        const traspasoDireccion = document.getElementById('traspaso_direccion');
        if (tipo === 'traspaso') {
            traspasoDireccion.style.display = 'block';
            updateTipoOperacionFromTraspaso();
        } else {
            traspasoDireccion.style.display = 'none';
        }

        // Actualizar color del monto
        const montoInput = document.getElementById('monto');
        if (tipo === 'ingreso') {
            montoInput.style.color = '#22c55e';
        } else if (tipo === 'egreso') {
            montoInput.style.color = '#ef4444';
        } else {
            montoInput.style.color = '#3b82f6';
        }
    }

    function updateTipoOperacionFromTraspaso() {
        const radioIngreso = document.getElementById('radio_traspaso_ingreso');
        const radioEgreso = document.getElementById('radio_traspaso_egreso');
        const tipoOperacionInput = document.getElementById('tipo_operacion');
        const montoInput = document.getElementById('monto');

        if (radioIngreso && radioIngreso.checked) {
            tipoOperacionInput.value = 'ingreso';
            montoInput.style.color = '#22c55e';
        } else if (radioEgreso && radioEgreso.checked) {
            tipoOperacionInput.value = 'egreso';
            montoInput.style.color = '#ef4444';
        }
    }

    function formatCurrency(value) {
        const numericValue = value.replace(/[^0-9.]/g, '');
        const number = parseFloat(numericValue) || 0;
        return number.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function getNumericValue(formattedValue) {
        return parseFloat(formattedValue.replace(/[^0-9.]/g, '')) || 0;
    }

    function actualizarCategorias() {
        const claseSelect = document.getElementById('clase-select');
        const categoriaSelect = document.getElementById('categoria-select');
        const claseValue = claseSelect.value;

        const categoriaActual = categoriaSelect.value;
        categoriaSelect.innerHTML = '<option value="">-</option>';

        if (claseValue === 'gch') {
            const categoriasGCH = [
                { value: 'prestamo_socios', text: 'PRESTAMO SOCIOS' },
                { value: 'autos', text: 'AUTOS' },
                { value: 'seguros', text: 'SEGUROS' },
                { value: 'bancos', text: 'BANCOS' },
                { value: 'imss', text: 'IMSS' },
                { value: 'personal', text: 'PERSONAL' }
            ];

            categoriasGCH.forEach(function(categoria) {
                const option = document.createElement('option');
                option.value = categoria.value;
                option.textContent = categoria.text;
                categoriaSelect.appendChild(option);
            });
        } else {
            const todasCategorias = [
                { value: 'administrativo', text: 'ADMINISTRATIVO' },
                { value: 'prestamo_socios', text: 'PRESTAMO SOCIOS' },
                { value: 'mantenimiento', text: 'MANTENIMIENTO' },
                { value: 'publicidad', text: 'PUBLICIDAD' },
                { value: 'servicios', text: 'SERVICIOS' },
                { value: 'impuestos', text: 'IMPUESTOS' },
                { value: 'operativo', text: 'OPERATIVO' },
                { value: 'financiero', text: 'FINANCIERO' },
                { value: 'legal', text: 'LEGAL' },
                { value: 'tecnologia', text: 'TECNOLOGIA' },
                { value: 'recursos_humanos', text: 'RECURSOS HUMANOS' },
                { value: 'marketing', text: 'MARKETING' },
                { value: 'ventas', text: 'VENTAS' },
                { value: 'rentas', text: 'RENTAS' },
                { value: 'otros', text: 'OTROS' },
                { value: 'autos', text: 'AUTOS' },
                { value: 'seguros', text: 'SEGUROS' },
                { value: 'bancos', text: 'BANCOS' },
                { value: 'imss', text: 'IMSS' },
                { value: 'personal', text: 'PERSONAL' }
            ];

            todasCategorias.forEach(function(categoria) {
                const option = document.createElement('option');
                option.value = categoria.value;
                option.textContent = categoria.text;
                categoriaSelect.appendChild(option);
            });
        }

        if (categoriaActual) {
            const options = categoriaSelect.options;
            for (let i = 0; i < options.length; i++) {
                if (options[i].value === categoriaActual) {
                    categoriaSelect.value = categoriaActual;
                    break;
                }
            }
        }
    }

    function actualizarMontosDisplay() {
        const montoInput = document.getElementById('monto');
        const monto = getNumericValue(montoInput.value) || 0;
        const checkboxIVADesglosado = document.querySelector('input[name="iva_desglosado"]');

        const montoNetoSpan = document.getElementById('monto-neto');
        const montoIVASpan = document.getElementById('monto-iva');
        const montoTotalSpan = document.getElementById('monto-total');

        if (!montoNetoSpan || !montoIVASpan || !montoTotalSpan) return;

        if (checkboxIVADesglosado && checkboxIVADesglosado.checked) {
            const total = monto;
            const neto = monto / 1.16;
            const iva = total - neto;

            montoNetoSpan.textContent = '$' + formatCurrency(neto.toString());
            montoIVASpan.textContent = '$' + formatCurrency(iva.toString());
            montoTotalSpan.textContent = '$' + formatCurrency(total.toString());
        } else {
            montoNetoSpan.textContent = '$' + formatCurrency(monto.toString());
            montoIVASpan.textContent = '$0.00';
            montoTotalSpan.textContent = '$' + formatCurrency(monto.toString());
        }
    }

    function toggleWWWFields() {
        const checkbox = document.getElementById('checkbox_www');
        const fields = document.getElementById('www_fields');
        const checkboxIVA = document.getElementById('checkbox_iva_desglosado');

        if (checkbox.checked) {
            fields.style.display = 'block';
            if (checkboxIVA && !checkboxIVA.checked) {
                checkboxIVA.checked = true;
                actualizarMontosDisplay();
                actualizarBeneficiarioSegunIVA();
            }
        } else {
            fields.style.display = 'none';
        }
    }

    function toggleRentaFields() {
        const checkbox = document.getElementById('checkbox_renta');
        const claseSelect = document.getElementById('clase-select');
        const categoriaSelect = document.getElementById('categoria-select');
        const checkboxIVA = document.getElementById('checkbox_iva_desglosado');

        if (checkbox.checked) {
            if (checkboxIVA && !checkboxIVA.checked) {
                checkboxIVA.checked = true;
                actualizarMontosDisplay();
            }

            actualizarBeneficiarioSegunIVA();
            claseSelect.value = 'ingresos';
            actualizarCategorias();

            setTimeout(() => {
                categoriaSelect.value = 'rentas';
            }, 50);

            actualizarConceptoRenta();
        }
    }

    const clienteInmuebleMap = {
        'NATURISMO': { inmueble: 'ISABEL LA CATOLICA', total: 99050, interior: '' },
        'AVANCES MODERNOS': { inmueble: 'NETZAHUALCOYOTL', total: 95500, interior: '' },
        'AB CAPITA': { inmueble: 'MONTE PELVOUX', total: 82000, interior: '' },
        'ILVI': { inmueble: 'ISABEL LA CATOLICA', total: 15500, interior: '' },
        'ILVI (SIN IVA)': { inmueble: 'ISABEL LA CATOLICA', total: 19500, interior: '' },
        'CARLOS BALLESTEROS': { inmueble: 'ISABEL LA CATOLICA', total: 32500, interior: '' },
        'RICARDO HERNANDEZ': { inmueble: 'ISABEL LA CATOLICA', total: 44520, interior: '' },
        'ELVIA': { inmueble: 'ISABEL LA CATOLICA', total: 0, interior: 'AZOTEA' }
    };

    function actualizarBeneficiarioSegunIVA() {
        const checkboxRenta = document.getElementById('checkbox_renta');
        const beneficiarioSelect = document.getElementById('beneficiario-select');

        if (checkboxRenta && checkboxRenta.checked && beneficiarioSelect) {
            const options = beneficiarioSelect.options;
            for (let i = 0; i < options.length; i++) {
                if (options[i].value.toUpperCase() === 'BIENES RAICES MONICA' ||
                    options[i].text.toUpperCase() === 'BIENES RAICES MONICA') {
                    beneficiarioSelect.value = options[i].value;
                    return;
                }
            }
            const newOption = document.createElement('option');
            newOption.value = 'BIENES RAICES MONICA';
            newOption.textContent = 'BIENES RAICES MONICA';
            newOption.selected = true;
            beneficiarioSelect.insertBefore(newOption, beneficiarioSelect.options[beneficiarioSelect.options.length - 1]);
        }
    }

    function sincronizarClienteRenta() {
        const clienteClasificacion = document.getElementById('cliente-clasificacion-select');
        const clienteRentaHidden = document.getElementById('cliente_renta_select');
        const inmuebleSelect = document.getElementById('inmueble-clasificacion-select');
        const montoInput = document.getElementById('monto');
        const checkboxIVA = document.getElementById('checkbox_iva_desglosado');
        const checkboxRenta = document.getElementById('checkbox_renta');

        if (clienteClasificacion) {
            const clienteSeleccionado = clienteClasificacion.value;

            if (clienteRentaHidden) {
                clienteRentaHidden.value = clienteSeleccionado;
            }

            if (checkboxRenta && clienteSeleccionado) {
                checkboxRenta.checked = true;
                toggleRentaFields();
            }

            if (checkboxIVA && clienteSeleccionado && clienteSeleccionado.toUpperCase().includes('SIN IVA')) {
                checkboxIVA.checked = false;
                actualizarMontosDisplay();
            }

            if (clienteSeleccionado) {
                const datosCliente = clienteInmuebleMap[clienteSeleccionado];

                if (datosCliente) {
                    if (inmuebleSelect) {
                        inmuebleSelect.value = datosCliente.inmueble;
                    }

                    const asignarMontoForzado = () => {
                        const montoInputActualizado = document.getElementById('monto');
                        if (montoInputActualizado) {
                            const montoAsignar = datosCliente.total;
                            montoInputActualizado.value = montoAsignar.toFixed(2);

                            const inputEvent = new Event('input', { bubbles: true });
                            montoInputActualizado.dispatchEvent(inputEvent);
                            montoInputActualizado.blur();

                            setTimeout(() => actualizarMontosDisplay(), 50);
                            setTimeout(() => actualizarConceptoRenta(), 100);
                        }
                    };

                    asignarMontoForzado();
                    setTimeout(asignarMontoForzado, 50);
                }
            }

            actualizarConceptoRenta();
        }
    }

    function actualizarConceptoRenta() {
        const checkboxRenta = document.getElementById('checkbox_renta');
        const clienteSelect = document.getElementById('cliente-clasificacion-select');
        const mesSelect = document.getElementById('mes_renta_autofill_select');
        const anoSelect = document.getElementById('ano_renta_autofill_select');
        const conceptoTextarea = document.getElementById('concepto');

        const mesHidden = document.getElementById('mes_renta_hidden');
        const anoHidden = document.getElementById('ano_renta_hidden');

        const mesesMap = {
            'ENERO': 1, 'FEBRERO': 2, 'MARZO': 3, 'ABRIL': 4,
            'MAYO': 5, 'JUNIO': 6, 'JULIO': 7, 'AGOSTO': 8,
            'SEPTIEMBRE': 9, 'OCTUBRE': 10, 'NOVIEMBRE': 11, 'DICIEMBRE': 12
        };

        if (mesSelect && mesHidden) {
            const mesNombre = mesSelect.value;
            mesHidden.value = mesesMap[mesNombre] || '';
        }

        if (anoSelect && anoHidden) {
            anoHidden.value = anoSelect.value;
        }

        if (checkboxRenta && checkboxRenta.checked && clienteSelect) {
            const cliente = clienteSelect.value;
            const mes = mesSelect.value;
            const ano = anoSelect.value;

            if (cliente && mes && ano) {
                conceptoTextarea.value = `RENTA DE ${cliente.toUpperCase()} (${mes} ${ano})`;
            } else if (cliente && mes) {
                conceptoTextarea.value = `RENTA DE ${cliente.toUpperCase()} (${mes})`;
            } else if (cliente) {
                conceptoTextarea.value = `RENTA DE ${cliente.toUpperCase()}`;
            }
        }
    }

    function togglePrestamoSocios() {
        const checkbox = document.getElementById('checkbox_prestamo_socio');
        const claseSelect = document.getElementById('clase-select');
        const categoriaSelect = document.getElementById('categoria-select');
        const conceptoTextarea = document.getElementById('concepto');

        if (checkbox.checked) {
            selectTipoOperacion('ingreso');
            claseSelect.value = 'gch';
            actualizarCategorias();

            setTimeout(() => {
                categoriaSelect.value = 'prestamo_socios';
            }, 50);

            if (!conceptoTextarea.value || conceptoTextarea.value.trim() === '') {
                conceptoTextarea.value = 'PRESTAMO SOCIOS';
            }
        }
    }

    // ==================== DOCUMENTOS ====================

    let documentoIndex = 0;

    function agregarDocumento() {
        const container = document.getElementById('documentos-container');
        const index = documentoIndex++;

        const div = document.createElement('div');
        div.className = 'documento-item';
        div.style.cssText = 'display: flex; gap: 0.5rem; align-items: center; padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border-primary); border-radius: 6px;';

        div.innerHTML = `
            <i class="fas fa-file" style="color: var(--accent); font-size: 1rem;"></i>
            <input type="file" name="documentos[${index}][archivo]" class="input-gray-compact" style="flex: 1; padding: 0.4rem; font-size: 0.75rem;"
                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx,.zip,.rar,.txt">
            <input type="text" name="documentos[${index}][nombre]" class="input-gray-compact"
                   placeholder="Nombre (opcional)" style="width: 150px; padding: 0.4rem; font-size: 0.75rem;">
            <button type="button" onclick="eliminarDocumento(this)"
                    style="padding: 0.4rem 0.6rem; background: #ef4444; color: white; border: none; border-radius: 4px; cursor: pointer;">
                <i class="fas fa-trash" style="font-size: 0.75rem;"></i>
            </button>
        `;

        container.appendChild(div);
    }

    function agregarLink() {
        const container = document.getElementById('documentos-container');
        const index = documentoIndex++;

        const div = document.createElement('div');
        div.className = 'documento-item';
        div.style.cssText = 'display: flex; gap: 0.5rem; align-items: center; padding: 0.75rem; background: var(--bg-secondary); border: 1px solid var(--border-primary); border-radius: 6px;';

        div.innerHTML = `
            <i class="fas fa-link" style="color: var(--accent); font-size: 1rem;"></i>
            <input type="url" name="links[${index}][url]" class="input-gray-compact"
                   placeholder="https://ejemplo.com/documento.pdf" style="flex: 1; padding: 0.4rem; font-size: 0.75rem;">
            <input type="text" name="links[${index}][nombre]" class="input-gray-compact"
                   placeholder="Nombre (opcional)" style="width: 150px; padding: 0.4rem; font-size: 0.75rem;">
            <button type="button" onclick="eliminarDocumento(this)"
                    style="padding: 0.4rem 0.6rem; background: #ef4444; color: white; border: none; border-radius: 4px; cursor: pointer;">
                <i class="fas fa-trash" style="font-size: 0.75rem;"></i>
            </button>
        `;

        container.appendChild(div);
    }

    function eliminarDocumento(btn) {
        btn.closest('.documento-item').remove();
    }

    // ==================== EVENT LISTENERS ====================

    document.getElementById('monto').addEventListener('input', function(e) {
        actualizarMontosDisplay();
    });

    document.getElementById('monto').addEventListener('blur', function(e) {
        const value = e.target.value;
        const numericValue = getNumericValue(value);

        if (numericValue > 0) {
            e.target.value = '$' + formatCurrency(numericValue.toString());
        }
        actualizarMontosDisplay();
    });

    document.getElementById('monto').addEventListener('focus', function(e) {
        const value = e.target.value;
        if (value.startsWith('$')) {
            const numericValue = getNumericValue(value);
            if (numericValue > 0) {
                e.target.value = numericValue.toString();
            }
        }
    });

    document.querySelector('form').addEventListener('submit', function(e) {
        const checkboxWWW = document.getElementById('checkbox_www');
        if (checkboxWWW && checkboxWWW.checked) {
            const wwwPago = document.querySelector('input[name="www_pago"]');
            const wwwRegreso = document.querySelector('input[name="www_regreso"]');
            const wwwComision = document.querySelector('input[name="www_comision"]');

            const alMenosUnoMarcado = (wwwPago && wwwPago.checked) ||
                                       (wwwRegreso && wwwRegreso.checked) ||
                                       (wwwComision && wwwComision.checked);

            if (!alMenosUnoMarcado) {
                e.preventDefault();
                alert('Si selecciona WWW, debe marcar al menos uno de los tipos');
                return false;
            }
        }

        const montoInput = document.getElementById('monto');
        const numericValue = getNumericValue(montoInput.value);

        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'monto';
        hiddenInput.value = numericValue;

        montoInput.removeAttribute('name');
        this.appendChild(hiddenInput);
    });

    // ==================== INICIALIZACIÓN ====================

    document.addEventListener('DOMContentLoaded', function() {
        actualizarMontosDisplay();
        selectTipoOperacion('ingreso');

        const beneficiarioSelect = document.getElementById('beneficiario-select');
        if (beneficiarioSelect) {
            beneficiarioSelect.addEventListener('change', function() {
                if (this.value === '__nuevo__') {
                    const nombreNuevo = prompt('Ingrese el nombre del nuevo beneficiario:');
                    if (nombreNuevo && nombreNuevo.trim()) {
                        const newOption = document.createElement('option');
                        newOption.value = nombreNuevo.trim();
                        newOption.textContent = nombreNuevo.trim();
                        newOption.selected = true;
                        this.insertBefore(newOption, this.options[this.options.length - 1]);
                    } else {
                        this.value = '';
                    }
                }
            });
        }
    });
</script>

<style>
    .form-label-compact {
        display: block;
        margin-bottom: 0.25rem;
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-weight: 600;
    }

    .required {
        color: #ef4444;
        font-weight: 700;
    }

    .input-gray-compact {
        width: 100%;
        padding: 0.5rem;
        background: var(--bg-secondary);
        border: 1px solid var(--border-primary);
        border-radius: 6px;
        color: var(--text-primary);
        font-size: 0.875rem;
        transition: all 0.2s;
    }

    .input-gray-compact:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }

    .input-gray-compact.border-red-500 {
        border-color: #ef4444;
    }

    .checkbox-compact {
        width: 14px;
        height: 14px;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(59, 130, 246, 0.4);
    }

    .btn-gray {
        background: #6b7280;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-gray:hover {
        background: #4b5563;
    }
</style>
@endpush
