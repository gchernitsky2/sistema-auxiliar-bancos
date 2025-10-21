@extends('layouts.app-gray')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/table-resize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table-enhancements.css') }}">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">

    <style>
        /* Ocultar el sidebar lateral en esta página */
        .app-sidebar {
            display: none !important;
        }

        /* Hacer que el contenido ocupe todo el ancho */
        .app-content {
            margin-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        /* Estilos personalizados para Flatpickr */
        .flatpickr-calendar {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .flatpickr-day.selected {
            background: #3b82f6 !important;
            border-color: #3b82f6 !important;
        }

        .flatpickr-day.today {
            border-color: #3b82f6;
        }

        .flatpickr-day:hover {
            background: #dbeafe;
        }

        /* Icono de calendario en el input */
        .flatpickr-input {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%233b82f6' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='4' width='18' height='18' rx='2' ry='2'%3E%3C/rect%3E%3Cline x1='16' y1='2' x2='16' y2='6'%3E%3C/line%3E%3Cline x1='8' y1='2' x2='8' y2='6'%3E%3C/line%3E%3Cline x1='3' y1='10' x2='21' y2='10'%3E%3C/line%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1.25rem;
            padding-right: 2.5rem;
        }

        .flatpickr-months .flatpickr-month {
            background: #3b82f6;
            color: white;
        }

        .flatpickr-current-month .flatpickr-monthDropdown-months {
            background: #3b82f6;
            color: white;
        }

        .flatpickr-current-month input.cur-year {
            color: white;
        }

        .flatpickr-weekdays {
            background: #f3f4f6;
        }
    </style>
@endpush

@section('content')
    @php
        $header = 'Configuración de Rentas';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-cog mr-2" style="color: var(--accent);"></i>
                Configuración de Rentas
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Administra los contratos de renta activos
            </p>
        </div>
    </div>

    <!-- Controles de Tabla -->
    <div class="gray-card no-print" style="margin-bottom: 1rem; padding: 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <label style="font-weight: 600; color: var(--text-primary);">
                    <i class="fas fa-palette"></i> Gama de Colores:
                </label>
                <select id="colorSchemeSelector" class="color-scheme-select" style="padding: 0.5rem; border: 1px solid var(--border-primary); border-radius: 6px; background: var(--bg-card); color: var(--text-primary);">
                    <option value="blue">Azul</option>
                    <option value="green">Verde</option>
                    <option value="purple">Púrpura</option>
                    <option value="orange">Naranja</option>
                    <option value="pink">Rosa</option>
                    <option value="gray">Gris</option>
                    <option value="gold">Dorado</option>
                    <option value="silver">Plateado</option>
                </select>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 0.5rem; border-right: 1px solid var(--border-primary); padding-right: 0.5rem;">
                    <button onclick="abrirModalNuevo()" class="control-btn" title="Crear nueva configuración de renta" style="background: rgba(16, 185, 129, 0.15); color: #000000; border: 1px solid rgba(16, 185, 129, 0.3); font-weight: 500;">
                        <i class="fas fa-plus"></i> Nuevo
                    </button>
                    <button class="control-btn" id="btn-text-normal" onclick="setTextMode('normal')" title="Texto normal">
                        <i class="fas fa-font"></i> Normal
                    </button>
                    <button class="control-btn" id="btn-text-wrap" onclick="setTextMode('wrap')" title="Ajustar texto">
                        <i class="fas fa-align-justify"></i> Ajustar
                    </button>
                    <button class="control-btn" id="btn-text-shrink" onclick="setTextMode('shrink')" title="Comprimir texto">
                        <i class="fas fa-compress-alt"></i> Comprimir
                    </button>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; border-right: 1px solid var(--border-primary); padding-right: 0.5rem;">
                    <button class="control-btn" onclick="imprimirTabla()" title="Imprimir tabla" style="border-right: 1px solid var(--border-primary); padding-right: 0.5rem; margin-right: 0.25rem;">
                        <i class="fas fa-print" style="font-size: 1rem;"></i>
                    </button>
                    <span style="font-size: 0.875rem; color: var(--text-muted);">Alinear Columna:</span>
                    <button class="control-btn" onclick="alinearColumnaSeleccionada('left')" title="Alinear a la izquierda">
                        <i class="fas fa-align-left"></i>
                    </button>
                    <button class="control-btn" onclick="alinearColumnaSeleccionada('center')" title="Centrar">
                        <i class="fas fa-align-center"></i>
                    </button>
                    <button class="control-btn" onclick="alinearColumnaSeleccionada('right')" title="Alinear a la derecha">
                        <i class="fas fa-align-right"></i>
                    </button>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 0.875rem; color: var(--text-muted);">Filas:</span>
                    <button class="control-btn" onclick="ocultarFilasSeleccionadas()" title="Ocultar filas seleccionadas">
                        <i class="fas fa-eye-slash"></i> Ocultar
                    </button>
                    <button id="btnMostrarTodas" class="control-btn" onclick="mostrarTodasFilas()" title="Mostrar todas las filas">
                        <i class="fas fa-eye"></i> Mostrar Todas
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Configuraciones -->
    <div class="gray-card" style="padding: 0;">
        @if($rentas->count() > 0)
            <div class="overflow-x-auto">
                <style>
                    .excel-table {
                        width: 100%;
                        border-collapse: collapse;
                        background: white;
                        font-size: 0.875rem;
                    }

                    .excel-table thead th {
                        background: #f8f9fa;
                        font-weight: 700;
                        text-align: center;
                        padding: 0.75rem 0.5rem;
                        border: 1px solid #dee2e6;
                        position: sticky;
                        top: 0;
                        z-index: 10;
                        white-space: nowrap;
                    }

                    .excel-table thead th .header-title {
                        display: block;
                        text-align: center;
                        margin-bottom: 0.25rem;
                    }

                    .excel-table thead th .filter-input {
                        width: 100%;
                        margin-top: 0.25rem;
                        padding: 0.25rem;
                        border: 1px solid #ced4da;
                        border-radius: 3px;
                        font-size: 0.75rem;
                        text-align: center;
                    }

                    .excel-table tbody td {
                        padding: 0.5rem;
                        border: 1px solid #dee2e6;
                        text-align: center;
                    }

                    .excel-table tbody td.text-left {
                        text-align: left;
                    }

                    /* Columnas sin marco (fechas, vigencia, acciones) */
                    .excel-table tbody td.no-border {
                        border-left: none;
                        border-right: none;
                    }

                    .excel-table thead th.no-border {
                        border-left: none;
                        border-right: none;
                    }

                    .excel-table tfoot td.no-border {
                        border-left: none;
                        border-right: none;
                    }

                    .excel-table tfoot td {
                        background: #f8f9fa;
                        font-weight: 700;
                        padding: 0.75rem 0.5rem;
                        border: 3px solid #495057;
                        text-align: center;
                        box-shadow: inset 0 0 0 1px #dee2e6;
                    }

                    .excel-table tfoot td .total-value {
                        font-size: calc(0.813rem + 4pt);
                        font-weight: 800;
                        padding: 0.5rem;
                        display: block;
                        width: 100%;
                        min-width: fit-content;
                        white-space: nowrap;
                        overflow: visible;
                    }

                    .excel-table .total-cell {
                        background: #e8f5e9;
                        font-weight: 700;
                        color: #2e7d32;
                    }

                    .excel-table .checkbox-cell {
                        text-align: center;
                        width: 40px;
                        padding: 0.5rem 0.25rem;
                    }

                    .excel-table .checkbox-cell input[type="checkbox"] {
                        cursor: pointer;
                        width: 16px;
                        height: 16px;
                    }

                    .excel-table tbody tr.selected {
                        background: #e3f2fd !important;
                    }

                    .aggregate-selector {
                        width: 100%;
                        padding: 0.15rem 0.25rem;
                        border: 1px solid #cbd5e1;
                        border-radius: 3px;
                        background: white;
                        font-size: 0.7rem;
                        font-weight: 500;
                        color: #475569;
                        cursor: pointer;
                    }

                    .aggregate-selector:hover {
                        background: #f1f5f9;
                        border-color: #94a3b8;
                    }

                    .aggregate-selector:focus {
                        outline: 2px solid #3b82f6;
                        outline-offset: 1px;
                    }

                    #syncAggregates {
                        accent-color: #3b82f6;
                    }

                    /* Zebra Striping - Diferentes gamas de colores */
                    .excel-table.color-scheme-blue tbody tr:nth-child(even):not(.selected) {
                        background-color: #eff6ff;
                    }
                    .excel-table.color-scheme-blue tbody tr:nth-child(odd):not(.selected) {
                        background-color: #dbeafe;
                    }

                    .excel-table.color-scheme-green tbody tr:nth-child(even):not(.selected) {
                        background-color: #f0fdf4;
                    }
                    .excel-table.color-scheme-green tbody tr:nth-child(odd):not(.selected) {
                        background-color: #dcfce7;
                    }

                    .excel-table.color-scheme-gray tbody tr:nth-child(even):not(.selected) {
                        background-color: #f8fafc;
                    }
                    .excel-table.color-scheme-gray tbody tr:nth-child(odd):not(.selected) {
                        background-color: #f1f5f9;
                    }

                    .excel-table.color-scheme-orange tbody tr:nth-child(even):not(.selected) {
                        background-color: #fff7ed;
                    }
                    .excel-table.color-scheme-orange tbody tr:nth-child(odd):not(.selected) {
                        background-color: #ffedd5;
                    }

                    .excel-table.color-scheme-purple tbody tr:nth-child(even):not(.selected) {
                        background-color: #faf5ff;
                    }
                    .excel-table.color-scheme-purple tbody tr:nth-child(odd):not(.selected) {
                        background-color: #f3e8ff;
                    }

                    .excel-table.color-scheme-pink tbody tr:nth-child(even):not(.selected) {
                        background-color: #fdf2f8;
                    }
                    .excel-table.color-scheme-pink tbody tr:nth-child(odd):not(.selected) {
                        background-color: #fce7f3;
                    }

                    .excel-table.color-scheme-gold tbody tr:nth-child(even):not(.selected) {
                        background-color: #fefce8;
                    }
                    .excel-table.color-scheme-gold tbody tr:nth-child(odd):not(.selected) {
                        background-color: #fef9c3;
                    }

                    .excel-table.color-scheme-silver tbody tr:nth-child(even):not(.selected) {
                        background-color: #f8fafc;
                    }
                    .excel-table.color-scheme-silver tbody tr:nth-child(odd):not(.selected) {
                        background-color: #e2e8f0;
                    }

                    /* Resize handle para columnas */
                    .excel-table th {
                        position: relative;
                        user-select: none;
                    }

                    .resize-handle {
                        position: absolute;
                        top: 0;
                        right: 0;
                        width: 5px;
                        height: 100%;
                        cursor: col-resize;
                        background: transparent;
                        z-index: 1;
                    }

                    .resize-handle:hover {
                        background: rgba(59, 130, 246, 0.3);
                    }

                    .resizing {
                        background: rgba(59, 130, 246, 0.1) !important;
                    }

                    /* Text modes */
                    .text-wrap {
                        white-space: normal !important;
                        word-wrap: break-word;
                    }

                    .text-shrink {
                        white-space: nowrap !important;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        font-size: 0.7rem !important;
                    }

                    .control-btn.active {
                        background: #3b82f6;
                        color: white;
                        border-color: #3b82f6;
                    }

                    /* Columna seleccionada */
                    .excel-table th.column-selected {
                        background: #dbeafe !important;
                        outline: 2px solid #3b82f6;
                        outline-offset: -2px;
                    }

                    .excel-table td.column-selected {
                        background: #eff6ff !important;
                    }

                    .excel-table th {
                        cursor: pointer;
                        user-select: none;
                    }

                    .excel-table th:hover {
                        background: #f1f5f9;
                    }

                    /* Estilos para totales marcados */
                    .excel-table .total-cell-marked {
                        background: transparent;
                        font-weight: 700;
                        padding: 0.75rem 0.5rem;
                        border: 1px solid #dee2e6;
                        text-align: center;
                    }

                    /* Estilos para ordenamiento de columnas */
                    .excel-table .sortable {
                        cursor: pointer;
                        user-select: none;
                        transition: background 0.2s;
                    }

                    .excel-table .sortable:hover {
                        background: #e9ecef !important;
                    }

                    .sort-icon {
                        font-size: 0.875rem;
                        color: #6c757d;
                        margin-left: 0.25rem;
                        display: inline-block;
                        transition: color 0.2s;
                    }

                    .excel-table .sortable:hover .sort-icon {
                        color: #495057;
                    }

                    .excel-table .sortable.sort-asc .sort-icon,
                    .excel-table .sortable.sort-desc .sort-icon {
                        color: #3b82f6;
                        font-weight: 700;
                    }

                    /* ========================================== */
                    /* ESTILOS PARA IMPRESIÓN */
                    /* ========================================== */

                    /* Configuración de página para impresión */
                    @page {
                        size: letter landscape;
                        margin: 10mm;
                    }

                    @media print {
                        /* Ocultar elementos que no se deben imprimir */
                        .flex.justify-between.items-center.mb-6,
                        .btn-gray,
                        .control-btn,
                        .actions,
                        .checkbox-cell,
                        .aggregate-selector,
                        .resize-handle,
                        .sort-icon,
                        nav,
                        .no-print,
                        .content-header,
                        tr[style*="display: none"] {
                            display: none !important;
                        }

                        /* Mostrar sección de datos de contratos */
                        .datos-contratos-print {
                            display: block !important;
                            page-break-before: always;
                        }

                        /* Resetear estilos de página */
                        body {
                            background: white !important;
                            margin: 0;
                            padding: 5mm;
                        }

                        /* Contenedor de tabla - ajustar al ancho de página */
                        .table-container {
                            width: 100% !important;
                            max-width: 100% !important;
                            overflow: visible !important;
                        }

                        /* Tabla principal en impresión - ajustada para que quepa todo */
                        .excel-table {
                            width: 100%;
                            border-collapse: collapse;
                            font-size: 6.5pt;
                            page-break-inside: auto;
                            table-layout: auto;
                        }

                        .excel-table thead th {
                            background: #4a5568 !important;
                            color: white !important;
                            font-weight: bold;
                            padding: 3px 2px;
                            border: 1px solid #333;
                            position: static;
                            font-size: 6.5pt;
                            white-space: nowrap;
                            overflow: hidden;
                            text-overflow: ellipsis;
                        }

                        .excel-table tbody td {
                            padding: 2px 2px;
                            border: 1px solid #ddd;
                            page-break-inside: avoid;
                            font-size: 6pt;
                            white-space: nowrap;
                            overflow: hidden;
                            text-overflow: ellipsis;
                            max-width: 100px;
                        }

                        .excel-table tbody tr:nth-child(even) {
                            background: #f9f9f9 !important;
                        }

                        .excel-table tfoot td {
                            background: #e2e8f0 !important;
                            font-weight: bold;
                            padding: 3px 2px;
                            border: 2px solid #333;
                            font-size: 6.5pt;
                        }

                        /* Tabla de datos de contratos */
                        .datos-contratos-print table {
                            width: 100%;
                            border-collapse: collapse;
                            font-size: 8pt;
                        }

                        .datos-contratos-print thead th {
                            background: #e5e7eb !important;
                            font-weight: 600;
                            padding: 6px;
                            border: 1px solid #9ca3af;
                            font-size: 8pt;
                        }

                        .datos-contratos-print tbody td {
                            padding: 4px 6px;
                            border: 1px solid #d1d5db;
                            font-size: 7.5pt;
                        }

                        .datos-contratos-print h2 {
                            font-size: 12pt;
                            margin-bottom: 10px;
                            page-break-after: avoid;
                        }

                        /* Forzar saltos de página */
                        thead {
                            display: table-header-group;
                        }

                        tfoot {
                            display: table-footer-group;
                        }

                        tr {
                            page-break-inside: avoid;
                        }

                        /* Ajustar márgenes para aprovechar mejor el espacio */
                        .gray-card {
                            padding: 0 !important;
                            margin: 0 !important;
                            box-shadow: none !important;
                        }
                    }

                    /* Elementos de impresión ocultos por defecto */
                    .print-header,
                    .print-footer {
                        display: none;
                    }
                </style>

                <!-- Encabezado de Impresión -->
                <table class="excel-table" data-no-crud="true" id="tablaRentas"
                       data-total-neto="{{ $rentas->sum('importe_neto') }}"
                       data-total-iva="{{ $rentas->sum('iva') }}"
                       data-total-general="{{ $rentas->sum('total') }}">
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align: right; font-weight: 700; background: transparent; border: 1px solid #dee2e6;">
                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem;">
                                    <input type="checkbox" id="syncAggregates" onchange="toggleSyncAggregates()" title="Sincronizar todos los totales" style="width: 1rem; height: 1rem; cursor: pointer;">
                                    <span>TOTALES:</span>
                                </div>
                            </td>
                            <td class="total-cell-marked" style="font-weight: 700; text-align: right; position: relative;">
                                <div id="totalNeto" class="total-value" style="text-align: right; font-size: 1rem; margin-bottom: 0.25rem;">${{ number_format($rentas->sum('importe_neto'), 2) }}</div>
                                <select class="aggregate-selector" id="aggregateNeto" onchange="recalcularTotales()" style="font-size: 0.7rem;">
                                    <option value="total">Total (Todas las filas)</option>
                                    <option value="subtotal-visibles">Subtotal (Visibles)</option>
                                    <option value="subtotal-seleccionados">Subtotal (Seleccionados)</option>
                                    <option value="promedio">Promedio</option>
                                    <option value="contar">Contar</option>
                                    <option value="maximo">Máximo</option>
                                    <option value="minimo">Mínimo</option>
                                </select>
                            </td>
                            <td class="total-cell-marked" style="font-weight: 700; text-align: right; position: relative;">
                                <div id="totalIva" class="total-value" style="text-align: right; font-size: 1rem; margin-bottom: 0.25rem;">${{ number_format($rentas->sum('iva'), 2) }}</div>
                                <select class="aggregate-selector" id="aggregateIva" onchange="recalcularTotales()" style="font-size: 0.7rem;">
                                    <option value="total">Total (Todas las filas)</option>
                                    <option value="subtotal-visibles">Subtotal (Visibles)</option>
                                    <option value="subtotal-seleccionados">Subtotal (Seleccionados)</option>
                                    <option value="promedio">Promedio</option>
                                    <option value="contar">Contar</option>
                                    <option value="maximo">Máximo</option>
                                    <option value="minimo">Mínimo</option>
                                </select>
                            </td>
                            <td class="total-cell-marked" style="font-weight: 700; text-align: right; position: relative;">
                                <div id="totalGeneral" class="total-value" style="text-align: right; font-size: 1rem; margin-bottom: 0.25rem;">${{ number_format($rentas->sum('total'), 2) }}</div>
                                <select class="aggregate-selector" id="aggregateTotal" onchange="recalcularTotales()" style="font-size: 0.7rem;">
                                    <option value="total">Total (Todas las filas)</option>
                                    <option value="subtotal-visibles">Subtotal (Visibles)</option>
                                    <option value="subtotal-seleccionados">Subtotal (Seleccionados)</option>
                                    <option value="promedio">Promedio</option>
                                    <option value="contar">Contar</option>
                                    <option value="maximo">Máximo</option>
                                    <option value="minimo">Mínimo</option>
                                </select>
                            </td>
                            <td colspan="4" class="no-border" style="background: transparent; border-top: 1px solid #dee2e6; border-bottom: 1px solid #dee2e6;"></td>
                        </tr>
                    </tfoot>
                    <thead>
                        <tr>
                            <th class="checkbox-cell">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)" title="Seleccionar todo">
                            </th>
                            <th class="sortable" data-column="1">
                                <div class="header-title">CLIENTE <span class="sort-icon">⇅</span></div>
                            </th>
                            <th class="sortable" data-column="2">
                                <div class="header-title">INMUEBLE <span class="sort-icon">⇅</span></div>
                            </th>
                            <th class="sortable" data-column="3">
                                <div class="header-title">INTERIOR <span class="sort-icon">⇅</span></div>
                            </th>
                            <th class="sortable" data-column="4">
                                <div class="header-title">NETO <span class="sort-icon">⇅</span></div>
                            </th>
                            <th class="sortable" data-column="5">
                                <div class="header-title">IVA <span class="sort-icon">⇅</span></div>
                            </th>
                            <th class="sortable" data-column="6">
                                <div class="header-title">TOTAL <span class="sort-icon">⇅</span></div>
                            </th>
                            <th class="sortable no-border" data-column="7">
                                <div class="header-title">FECHA INICIO <span class="sort-icon">⇅</span></div>
                            </th>
                            <th class="sortable no-border" data-column="8">
                                <div class="header-title">VENCIMIENTO <span class="sort-icon">⇅</span></div>
                            </th>
                            <th class="sortable no-border" data-column="9">
                                <div class="header-title">VIGENCIA <span class="sort-icon">⇅</span></div>
                            </th>
                            <th class="no-border"><div class="header-title">ACCIONES</div></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rentas as $renta)
                            @php
                                // Calcular vigencia en meses
                                $vigenciaMeses = '-';
                                if ($renta->fecha_contrato && $renta->vencimiento_contrato) {
                                    $inicio = $renta->fecha_contrato;
                                    $fin = $renta->vencimiento_contrato;
                                    $diff = $inicio->diff($fin);
                                    $meses = ($diff->y * 12) + $diff->m;
                                    if ($meses > 0) {
                                        if ($meses == 12) {
                                            $vigenciaMeses = '1 año';
                                        } elseif ($meses > 12 && $meses % 12 == 0) {
                                            $vigenciaMeses = ($meses / 12) . ' años';
                                        } elseif ($meses > 12) {
                                            $anos = floor($meses / 12);
                                            $mesesRestantes = $meses % 12;
                                            $vigenciaMeses = $anos . ' año' . ($anos > 1 ? 's' : '') . ' ' . $mesesRestantes . ' mes' . ($mesesRestantes > 1 ? 'es' : '');
                                        } else {
                                            $vigenciaMeses = $meses . ' mes' . ($meses > 1 ? 'es' : '');
                                        }
                                    }
                                }
                            @endphp
                            <tr data-no-crud="true" data-renta-id="{{ $renta->id }}" class="filtrable">
                                <td class="checkbox-cell">
                                    <input type="checkbox" class="row-checkbox" onchange="toggleRowSelection(this)">
                                </td>
                                <td class="text-left no-click-details" style="font-weight: 600;" ondblclick="event.stopPropagation();">
                                    {{ $renta->cliente }}
                                    @if($renta->forma_pago === 'Efectivo' && $renta->sin_iva)
                                        <span style="display: inline-block; margin-left: 0.5rem; padding: 0.125rem 0.5rem; background: #fef3c7; border: 1px solid #f59e0b; border-radius: 4px; font-size: 0.65rem; font-weight: 700; color: #92400e;">
                                            <i class="fas fa-money-bill-wave"></i> EFECTIVO SIN IVA
                                        </span>
                                    @endif
                                </td>
                                <td class="no-click-details" ondblclick="event.stopPropagation();">{{ $renta->inmueble }}</td>
                                <td class="no-click-details" ondblclick="event.stopPropagation();">{{ $renta->interior ?? '-' }}</td>
                                <td class="no-click-details" style="text-align: right;" ondblclick="event.stopPropagation();">${{ number_format($renta->importe_neto, 2) }}</td>
                                <td class="no-click-details" style="text-align: right;" ondblclick="event.stopPropagation();">${{ number_format($renta->iva, 2) }}</td>
                                <td class="total-cell editable-cell no-click-details" style="text-align: right;"
                                    data-field="total"
                                    data-renta-id="{{ $renta->id }}"
                                    data-value="{{ $renta->total }}"
                                    ondblclick="editarCeldaRenta(this, event)"
                                    title="Doble click para editar"
                                    style="cursor: pointer;">${{ number_format($renta->total, 2) }}</td>
                                <td class="no-click-details no-border" ondblclick="event.stopPropagation();">{{ \Carbon\Carbon::parse($renta->fecha_contrato)->locale('es')->isoFormat('DD-MMM-YYYY') }}</td>
                                <td class="no-click-details no-border" ondblclick="event.stopPropagation();">{{ $renta->vencimiento_contrato ? \Carbon\Carbon::parse($renta->vencimiento_contrato)->locale('es')->isoFormat('DD-MMM-YYYY') : '-' }}</td>
                                <td class="no-click-details no-border" ondblclick="event.stopPropagation();">{{ $vigenciaMeses }}</td>
                                <td class="actions no-border">
                                    <div class="flex gap-2">
                                        <button onclick="editarConfiguracion({{ $renta->id }})"
                                                class="text-blue-600 hover:text-blue-800"
                                                title="Editar configuración">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="verPreviewAumento({{ $renta->id }})"
                                                class="text-purple-600 hover:text-purple-800"
                                                title="Ver cálculo de aumento previsto">
                                            <i class="fas fa-calculator"></i>
                                        </button>
                                        <button onclick="generarRentaIndividual({{ $renta->id }})"
                                                class="text-green-600 hover:text-green-800"
                                                title="Generar renta individual">
                                            <i class="fas fa-plus-circle"></i>
                                        </button>
                                        <button onclick="eliminarConfiguracion({{ $renta->id }})"
                                                class="text-red-600 hover:text-red-800"
                                                title="Eliminar configuración">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Sección de Datos de Contratos (solo visible al imprimir) -->
            <div class="datos-contratos-print" style="display: none; margin-top: 2rem; page-break-before: always;">
                <h2 style="text-align: center; font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #1f2937;">
                    DATOS DE CONTRATOS
                </h2>

                <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
                    <thead>
                        <tr style="background: #e5e7eb; border: 1px solid #9ca3af;">
                            <th style="padding: 8px; text-align: left; border: 1px solid #9ca3af; font-weight: 600;">Cliente</th>
                            <th style="padding: 8px; text-align: left; border: 1px solid #9ca3af; font-weight: 600;">Inmueble</th>
                            <th style="padding: 8px; text-align: left; border: 1px solid #9ca3af; font-weight: 600;">Interior</th>
                            <th style="padding: 8px; text-align: center; border: 1px solid #9ca3af; font-weight: 600;">Fecha Inicio</th>
                            <th style="padding: 8px; text-align: center; border: 1px solid #9ca3af; font-weight: 600;">Vencimiento</th>
                            <th style="padding: 8px; text-align: center; border: 1px solid #9ca3af; font-weight: 600;">Vigencia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rentas as $renta)
                            @php
                                // Calcular vigencia
                                $vigenciaTexto = '';
                                if ($renta->fecha_contrato && $renta->vencimiento_contrato) {
                                    $inicio = \Carbon\Carbon::parse($renta->fecha_contrato);
                                    $fin = \Carbon\Carbon::parse($renta->vencimiento_contrato);

                                    $years = $fin->year - $inicio->year;
                                    $months = $fin->month - $inicio->month;
                                    $days = $fin->day - $inicio->day;

                                    // Si el día de fin es mayor o igual al de inicio, sumar 1 mes
                                    if ($days >= 0) {
                                        $months++;
                                    }

                                    if ($months <= 0) {
                                        $years--;
                                        $months += 12;
                                    }

                                    $totalMeses = ($years * 12) + $months;

                                    if ($totalMeses === 12) {
                                        $vigenciaTexto = '1 año';
                                    } elseif ($totalMeses > 12 && $totalMeses % 12 === 0) {
                                        $vigenciaTexto = ($totalMeses / 12) . ' años';
                                    } elseif ($totalMeses > 12) {
                                        $anios = floor($totalMeses / 12);
                                        $mesesRestantes = $totalMeses % 12;
                                        $vigenciaTexto = $anios . ' año' . ($anios > 1 ? 's' : '') . ' y ' . $mesesRestantes . ' mes' . ($mesesRestantes > 1 ? 'es' : '');
                                    } else {
                                        $vigenciaTexto = $totalMeses . ' mes' . ($totalMeses > 1 ? 'es' : '');
                                    }
                                }

                                // Formatear fechas como DD-MMM-AAAA
                                $mesesEs = [
                                    1 => 'ENE', 2 => 'FEB', 3 => 'MAR', 4 => 'ABR', 5 => 'MAY', 6 => 'JUN',
                                    7 => 'JUL', 8 => 'AGO', 9 => 'SEP', 10 => 'OCT', 11 => 'NOV', 12 => 'DIC'
                                ];

                                $fechaInicioFormateada = '';
                                if ($renta->fecha_contrato) {
                                    $fecha = \Carbon\Carbon::parse($renta->fecha_contrato);
                                    $fechaInicioFormateada = sprintf('%02d-%s-%04d',
                                        $fecha->day,
                                        $mesesEs[$fecha->month],
                                        $fecha->year
                                    );
                                }

                                $fechaVencimientoFormateada = '';
                                if ($renta->vencimiento_contrato) {
                                    $fecha = \Carbon\Carbon::parse($renta->vencimiento_contrato);
                                    $fechaVencimientoFormateada = sprintf('%02d-%s-%04d',
                                        $fecha->day,
                                        $mesesEs[$fecha->month],
                                        $fecha->year
                                    );
                                }
                            @endphp
                            <tr style="border: 1px solid #d1d5db;">
                                <td style="padding: 6px 8px; border: 1px solid #d1d5db;">{{ $renta->cliente }}</td>
                                <td style="padding: 6px 8px; border: 1px solid #d1d5db;">{{ $renta->inmueble }}</td>
                                <td style="padding: 6px 8px; border: 1px solid #d1d5db;">{{ $renta->interior ?? '-' }}</td>
                                <td style="padding: 6px 8px; text-align: center; border: 1px solid #d1d5db;">{{ $fechaInicioFormateada }}</td>
                                <td style="padding: 6px 8px; text-align: center; border: 1px solid #d1d5db;">{{ $fechaVencimientoFormateada }}</td>
                                <td style="padding: 6px 8px; text-align: center; border: 1px solid #d1d5db;">{{ $vigenciaTexto }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 4rem 0; color: var(--text-muted);">
                <i class="fas fa-file-contract" style="font-size: 4rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.125rem;">No hay configuraciones de renta</p>
            </div>
        @endif
    </div>

    <!-- Tablas de Configuración: Clientes, Inmuebles, Oficinas/Locales -->
    <div class="gray-card" style="margin-top: 1.5rem;">
        <div style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem;">
                <i class="fas fa-database mr-2" style="color: var(--accent);"></i>
                Configuraciones del Sistema
            </h3>
            <p style="color: var(--text-muted); font-size: 0.875rem;">
                Administra los catálogos de clientes, inmuebles y oficinas/locales utilizados en las configuraciones de rentas
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">

            <!-- Tabla de Clientes -->
            <div class="gray-card" style="padding: 1rem; background: rgba(59, 130, 246, 0.05); border: 1px solid rgba(59, 130, 246, 0.2);">
                <h4 style="font-weight: 600; margin-bottom: 0.75rem; color: #3b82f6; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-users"></i>
                    Clientes
                    <span style="font-size: 0.75rem; background: #3b82f6; color: white; padding: 0.125rem 0.5rem; border-radius: 12px; font-weight: 600;">
                        {{ $clientes->count() }}
                    </span>
                </h4>
                <div style="max-height: 400px; overflow-y: auto; background: white; border-radius: 6px; border: 1px solid #e5e7eb;">
                    <table style="width: 100%; font-size: 0.875rem;">
                        <thead style="position: sticky; top: 0; background: #f9fafb; z-index: 5;">
                            <tr>
                                <th style="padding: 0.5rem; text-align: left; border-bottom: 2px solid #e5e7eb; font-weight: 600; color: #374151;">
                                    Cliente
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clientes as $cliente)
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 0.5rem; color: #1f2937;">
                                        <i class="fas fa-user" style="color: #9ca3af; margin-right: 0.5rem; font-size: 0.75rem;"></i>
                                        {{ $cliente->valor }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 0.75rem; text-align: center;">
                    <button onclick="window.location.href='/configuracion'" class="btn-gray" style="font-size: 0.75rem; padding: 0.5rem 1rem; background: #3b82f6; color: white;">
                        <i class="fas fa-cog mr-1"></i>
                        Administrar Clientes
                    </button>
                </div>
            </div>

            <!-- Tabla de Inmuebles -->
            <div class="gray-card" style="padding: 1rem; background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2);">
                <h4 style="font-weight: 600; margin-bottom: 0.75rem; color: #10b981; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-building"></i>
                    Inmuebles
                    <span style="font-size: 0.75rem; background: #10b981; color: white; padding: 0.125rem 0.5rem; border-radius: 12px; font-weight: 600;">
                        {{ $inmuebles->count() }}
                    </span>
                </h4>
                <div style="max-height: 400px; overflow-y: auto; background: white; border-radius: 6px; border: 1px solid #e5e7eb;">
                    <table style="width: 100%; font-size: 0.875rem;">
                        <thead style="position: sticky; top: 0; background: #f9fafb; z-index: 5;">
                            <tr>
                                <th style="padding: 0.5rem; text-align: left; border-bottom: 2px solid #e5e7eb; font-weight: 600; color: #374151;">
                                    Inmueble
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inmuebles as $inmueble)
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 0.5rem; color: #1f2937;">
                                        <i class="fas fa-building" style="color: #9ca3af; margin-right: 0.5rem; font-size: 0.75rem;"></i>
                                        {{ $inmueble->valor }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 0.75rem; text-align: center;">
                    <button onclick="window.location.href='/configuracion'" class="btn-gray" style="font-size: 0.75rem; padding: 0.5rem 1rem; background: #10b981; color: white;">
                        <i class="fas fa-cog mr-1"></i>
                        Administrar Inmuebles
                    </button>
                </div>
            </div>

            <!-- Tabla de Oficinas/Locales -->
            <div class="gray-card" style="padding: 1rem; background: rgba(139, 92, 246, 0.05); border: 1px solid rgba(139, 92, 246, 0.2);">
                <h4 style="font-weight: 600; margin-bottom: 0.75rem; color: #8b5cf6; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-door-open"></i>
                    Oficinas/Locales
                    <span style="font-size: 0.75rem; background: #8b5cf6; color: white; padding: 0.125rem 0.5rem; border-radius: 12px; font-weight: 600;">
                        @php
                            $totalOficinas = 0;
                            foreach ($oficinasLocales as $inmueble => $oficinas) {
                                $totalOficinas += count($oficinas);
                            }
                        @endphp
                        {{ $totalOficinas }}
                    </span>
                </h4>
                <div style="max-height: 400px; overflow-y: auto; background: white; border-radius: 6px; border: 1px solid #e5e7eb;">
                    <table style="width: 100%; font-size: 0.875rem;">
                        <thead style="position: sticky; top: 0; background: #f9fafb; z-index: 5;">
                            <tr>
                                <th style="padding: 0.5rem; text-align: left; border-bottom: 2px solid #e5e7eb; font-weight: 600; color: #374151;">
                                    Inmueble
                                </th>
                                <th style="padding: 0.5rem; text-align: left; border-bottom: 2px solid #e5e7eb; font-weight: 600; color: #374151;">
                                    Oficina/Local
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($oficinasLocales as $inmueble => $oficinas)
                                @foreach($oficinas as $oficina)
                                    <tr style="border-bottom: 1px solid #f3f4f6;">
                                        <td style="padding: 0.5rem; color: #6b7280; font-size: 0.75rem;">
                                            <i class="fas fa-building" style="color: #9ca3af; margin-right: 0.5rem;"></i>
                                            {{ $inmueble }}
                                        </td>
                                        <td style="padding: 0.5rem; color: #1f2937; font-weight: 500;">
                                            <i class="fas fa-door-open" style="color: #9ca3af; margin-right: 0.5rem; font-size: 0.75rem;"></i>
                                            {{ $oficina->valor }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 0.75rem; text-align: center;">
                    <button onclick="window.location.href='/configuracion'" class="btn-gray" style="font-size: 0.75rem; padding: 0.5rem 1rem; background: #8b5cf6; color: white;">
                        <i class="fas fa-cog mr-1"></i>
                        Administrar Oficinas/Locales
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Menú contextual para filtrado de columnas -->
    <div id="columnFilterMenu" style="display: none; position: fixed; background: white; border: 1px solid #cbd5e1; border-radius: 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 10000; min-width: 200px; max-height: 400px; overflow-y: auto;">
        <div style="padding: 0.75rem; border-bottom: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600; font-size: 0.875rem; display: flex; justify-content: space-between; align-items: center;">
            <span id="filterColumnTitle">Filtrar por:</span>
            <button onclick="cerrarMenuFiltro()" style="background: none; border: none; cursor: pointer; color: #6b7280; font-size: 1.25rem; padding: 0; line-height: 1;">&times;</button>
        </div>
        <div style="padding: 0.5rem;">
            <div style="margin-bottom: 0.5rem;">
                <button onclick="seleccionarTodosFiltro()" style="font-size: 0.75rem; padding: 0.25rem 0.5rem; background: #3b82f6; color: white; border: none; border-radius: 3px; cursor: pointer; margin-right: 0.25rem;">Todos</button>
                <button onclick="deseleccionarTodosFiltro()" style="font-size: 0.75rem; padding: 0.25rem 0.5rem; background: #6b7280; color: white; border: none; border-radius: 3px; cursor: pointer;">Ninguno</button>
            </div>
            <div id="filterOptionsContainer" style="max-height: 300px; overflow-y: auto;">
                <!-- Opciones de filtro se generarán dinámicamente -->
            </div>
        </div>
    </div>

    <!-- Modal Nuevo/Editar Configuración de Renta -->
    <div id="modalFormRenta" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 800px; max-height: 90vh; overflow-y: auto;">
            <div class="modal-header" style="position: sticky; top: 0; background: white; z-index: 10;">
                <h3 id="tituloModalForm">Nueva Configuración de Renta</h3>
                <button onclick="cerrarModalForm()" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="formNuevaRenta" onsubmit="guardarConfiguracion(event)">
                    <input type="hidden" id="form_renta_id" name="id">

                    <!-- Fila 1: Cliente e Inmueble -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Cliente *</label>
                            <input type="text" id="form_cliente" name="cliente" class="form-control" required list="form-clientes-list" style="width: 100%;">
                            <datalist id="form-clientes-list">
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->valor }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Inmueble *</label>
                            <select id="form_inmueble" name="inmueble" class="form-control" required onchange="actualizarInteriorForm()" style="width: 100%;">
                                <option value="">Seleccionar inmueble...</option>
                                @foreach($inmuebles as $inmueble)
                                    <option value="{{ $inmueble->valor }}">{{ $inmueble->valor }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Fila 2: Interior -->
                    <div style="display: grid; grid-template-columns: 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Interior</label>
                            <select id="form_interior" name="interior" class="form-control" style="width: 100%;">
                                <option value="">Seleccionar...</option>
                            </select>
                        </div>
                    </div>

                    <!-- Fila 3: Neto, IVA, Total (todos editables con formato contable) -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Importe Neto *</label>
                            <input type="text" inputmode="decimal" id="form_importe_neto" name="importe_neto" class="form-control" required
                                   onblur="formatearCampoMonetario(this)"
                                   onfocus="limpiarCampoMonetario(this)"
                                   style="width: 100%; text-align: right; font-family: monospace;">
                        </div>
                        <div>
                            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">IVA (16%) *</label>
                            <input type="text" inputmode="decimal" id="form_iva" name="iva" class="form-control" required
                                   onblur="formatearCampoMonetario(this)"
                                   onfocus="limpiarCampoMonetario(this)"
                                   style="width: 100%; text-align: right; font-family: monospace;">
                        </div>
                        <div>
                            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Total *</label>
                            <input type="text" inputmode="decimal" id="form_total" name="total" class="form-control" required
                                   onblur="formatearCampoMonetario(this)"
                                   onfocus="limpiarCampoMonetario(this)"
                                   style="width: 100%; font-weight: 600; border: 2px solid #10b981; text-align: right; font-family: monospace;">
                        </div>
                    </div>

                    <!-- Fila 4: Fecha Inicio y Vencimiento -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Fecha de Inicio *</label>
                            <input type="date" id="form_fecha_contrato" name="fecha_contrato" class="form-control" required style="width: 100%;" onchange="calcularVencimientoAutomatico()">
                        </div>
                        <div>
                            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Vencimiento del Contrato</label>
                            <input type="date" id="form_vencimiento_contrato" name="vencimiento_contrato" class="form-control" style="width: 100%;">
                        </div>
                    </div>

                    <!-- Fila 5: Forma de Pago y Sin IVA -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                        <div>
                            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Forma de Pago</label>
                            <select id="form_forma_pago" name="forma_pago" class="form-control" style="width: 100%;">
                                <option value="Transferencia">Transferencia</option>
                                <option value="Efectivo">Efectivo</option>
                            </select>
                        </div>
                        <div style="display: flex; align-items: center; padding-top: 1.5rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: #fef3c7; border: 2px solid #f59e0b; border-radius: 6px; cursor: pointer;">
                                <input type="checkbox" id="form_sin_iva" name="sin_iva" value="1" style="width: 1.25rem; height: 1.25rem; cursor: pointer;">
                                <span style="font-weight: 600; color: #92400e;">Pago SIN IVA</span>
                            </label>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem;">
                        <button type="button" onclick="cerrarModalForm()" class="btn-gray" style="background: #6b7280; color: white;">
                            Cancelar
                        </button>
                        <button type="submit" class="btn-gray" style="background: linear-gradient(135deg, #10b981, #059669); color: white; font-weight: 600;">
                            <i class="fas fa-save mr-2"></i>
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Preview de Aumento -->
    <div id="modalPreviewAumento" class="modal-overlay" style="display: none; font-family: Calibri, 'Segoe UI', sans-serif;">
        <div class="modal-content" style="max-width: 95vw; width: 600px; max-height: 95vh; overflow-y: auto; overflow-x: hidden;">
            <div class="modal-header" style="background: #4b5563; color: white; padding: 1rem 1.25rem; position: sticky; top: 0; z-index: 10;">
                <h3 style="font-size: 1.25rem; margin: 0; font-family: Calibri, 'Segoe UI', sans-serif; color: white;">
                    <i class="fas fa-calculator" style="font-size: 1.25rem; margin-right: 0.5rem; color: white;"></i>
                    Cálculo de Aumento Previsto
                </h3>
                <button onclick="cerrarModalPreviewAumento()" class="modal-close" style="color: white; font-size: 1.25rem;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" style="padding: 1.25rem;">
                <!-- Información del Cliente -->
                <div style="background: #f3f4f6; padding: 0.75rem 1rem; border-radius: 4px; margin-bottom: 1rem; border-left: 3px solid #6b7280;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                        <div>
                            <label style="font-size: 0.875rem; color: #6b7280; font-weight: 600; text-transform: uppercase; font-family: Calibri, 'Segoe UI', sans-serif;">Cliente</label>
                            <div id="previewCliente" style="font-size: 0.875rem; font-weight: 700; color: #1f2937; margin-top: 0.25rem; font-family: Calibri, 'Segoe UI', sans-serif;">-</div>
                        </div>
                        <div>
                            <label style="font-size: 0.875rem; color: #6b7280; font-weight: 600; text-transform: uppercase; font-family: Calibri, 'Segoe UI', sans-serif;">Inmueble</label>
                            <div id="previewInmueble" style="font-size: 0.875rem; font-weight: 700; color: #1f2937; margin-top: 0.25rem; font-family: Calibri, 'Segoe UI', sans-serif;">-</div>
                        </div>
                    </div>
                </div>

                <!-- Renta Actual y Vigencia de Nueva Renta -->
                <div style="background: #f3f4f6; padding: 0.75rem 1rem; border-radius: 4px; margin-bottom: 1rem; border-left: 3px solid #4b5563;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                        <div>
                            <label style="font-size: 0.875rem; color: #6b7280; font-weight: 600; display: block; text-transform: uppercase; font-family: Calibri, 'Segoe UI', sans-serif;">Renta Actual</label>
                            <div id="previewRentaActual" style="font-size: 0.875rem; font-weight: 700; color: #1f2937; margin-top: 0.25rem; font-family: Calibri, 'Segoe UI', sans-serif;">-</div>
                        </div>
                        <div>
                            <label style="font-size: 0.875rem; color: #6b7280; font-weight: 600; display: block; text-transform: uppercase; font-family: Calibri, 'Segoe UI', sans-serif;">Vigencia Nueva Renta</label>
                            <div id="previewFechaAumento" style="font-size: 0.75rem; font-weight: 700; color: #1f2937; margin-top: 0.25rem; font-family: Calibri, 'Segoe UI', sans-serif;">-</div>
                        </div>
                    </div>
                </div>

                <!-- Detalles del Aumento -->
                <div style="background: #f9fafb; padding: 1rem; border-radius: 4px; border: 1px solid #e5e7eb; margin-bottom: 1rem;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem;">
                        <div>
                            <label style="font-size: 0.875rem; color: #6b7280; font-weight: 600; text-transform: uppercase; font-family: Calibri, 'Segoe UI', sans-serif;">INPC %</label>
                            <div id="previewINPC" style="font-size: 0.875rem; font-weight: 700; color: #4b5563; margin-top: 0.25rem; font-family: Calibri, 'Segoe UI', sans-serif;">-</div>
                            <div id="previewINPCFechas" style="font-size: 0.75rem; font-weight: 500; color: #6b7280; margin-top: 0.25rem; font-family: Calibri, 'Segoe UI', sans-serif; text-align: left;">-</div>
                        </div>
                        <div>
                            <label style="font-size: 0.875rem; color: #6b7280; font-weight: 600; text-transform: uppercase; font-family: Calibri, 'Segoe UI', sans-serif;">Puntos +</label>
                            <div id="previewPuntosAdicionales" style="font-size: 0.875rem; font-weight: 700; color: #4b5563; margin-top: 0.25rem; font-family: Calibri, 'Segoe UI', sans-serif;">-</div>
                        </div>
                    </div>
                    <div style="border-top: 1px solid #e5e7eb; padding-top: 0.75rem; margin-top: 0.75rem;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                            <div>
                                <label style="font-size: 0.875rem; color: #6b7280; font-weight: 600; text-transform: uppercase; font-family: Calibri, 'Segoe UI', sans-serif;">% Total</label>
                                <div id="previewPorcentajeTotal" style="font-size: 0.875rem; font-weight: 700; color: #1f2937; margin-top: 0.25rem; font-family: Calibri, 'Segoe UI', sans-serif;">-</div>
                            </div>
                            <div>
                                <label style="font-size: 0.875rem; color: #6b7280; font-weight: 600; text-transform: uppercase; font-family: Calibri, 'Segoe UI', sans-serif;">Importe $</label>
                                <div id="previewImporteAumento" style="font-size: 0.875rem; font-weight: 700; color: #1f2937; margin-top: 0.25rem; font-family: Calibri, 'Segoe UI', sans-serif;">-</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nueva Renta - DESTACADA -->
                <div style="background: #4b5563; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                    <label style="font-size: 0.875rem; color: #d1d5db; font-weight: 600; display: block; margin-bottom: 0.5rem; text-transform: uppercase; font-family: Calibri, 'Segoe UI', sans-serif;">Nueva Renta con Aumento</label>
                    <div id="previewNuevaRenta" style="font-size: 1.75rem; font-weight: 800; color: white; font-family: Calibri, 'Segoe UI', sans-serif;">-</div>
                </div>

                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                    <button onclick="cerrarModalPreviewAumento()" class="btn-gray" style="font-size: 0.875rem; padding: 0.625rem 1.25rem; font-family: Calibri, 'Segoe UI', sans-serif;">
                        <i class="fas fa-times mr-2"></i>
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Fullscreen para Vista de Tabla -->
    <div id="modalFullscreenTabla" class="modal-overlay" style="display: none; background: rgba(0, 0, 0, 0.95);">
        <div style="width: 100%; height: 100%; display: flex; flex-direction: column; padding: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding: 0 1rem;">
                <h3 style="color: white; margin: 0;">
                    <i class="fas fa-expand-alt" style="margin-right: 0.5rem;"></i>
                    Configuración de Rentas - Vista Completa
                </h3>
                <button onclick="cerrarModalFullscreen()" style="background: transparent; border: none; color: white; font-size: 2rem; cursor: pointer; padding: 0; line-height: 1; opacity: 0.8; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="contenedorTablaFullscreen" style="flex: 1; overflow: auto; background: white; border-radius: 8px; padding: 1rem;">
                <!-- La tabla se clonará aquí -->
            </div>
        </div>
    </div>

    @push('scripts')
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>

    <script>
        let datosFormularioTemporal = null;
        let cargandoDatos = false; // Bandera para evitar recalcular al cargar datos
        let celdaEditando = null; // Referencia a la celda que se está editando

        // Datos de rentas existentes para auto-selección
        const rentasExistentes = @json($rentasParaAutoseleccion);

        // Datos de oficinas/locales por inmueble
        const oficinasLocales = @json($oficinasLocales);

        // ============================================
        // FUNCIONES PARA NUEVO SISTEMA DE CRUD
        // ============================================

        /**
         * Formatear campo monetario con formato contable
         */
        function formatearCampoMonetario(input) {
            let valor = input.value.replace(/[^0-9.-]/g, '');
            if (valor === '' || isNaN(valor)) {
                input.value = '';
                return;
            }
            const numero = parseFloat(valor);
            input.value = formatearNumeroContable(numero);
        }

        /**
         * Limpiar campo monetario para edición
         */
        function limpiarCampoMonetario(input) {
            const valor = limpiarFormatoContable(input.value);
            input.value = valor;
        }

        /**
         * Abrir modal para nueva configuración
         */
        function abrirModalNuevo() {
            document.getElementById('tituloModalForm').textContent = 'Nueva Configuración de Renta';
            document.getElementById('formNuevaRenta').reset();
            document.getElementById('form_renta_id').value = '';
            document.getElementById('modalFormRenta').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        /**
         * Cerrar modal de formulario
         */
        function cerrarModalForm() {
            document.getElementById('modalFormRenta').style.display = 'none';
            document.body.style.overflow = '';
        }

        /**
         * Calcular fecha de vencimiento automáticamente (1 año después de la fecha de inicio)
         */
        function calcularVencimientoAutomatico() {
            const fechaInicio = document.getElementById('form_fecha_contrato').value;

            if (!fechaInicio) {
                return;
            }

            // Crear objeto Date desde la fecha de inicio
            const fecha = new Date(fechaInicio + 'T00:00:00');

            // Sumar 1 año
            fecha.setFullYear(fecha.getFullYear() + 1);

            // Formatear como YYYY-MM-DD para el input type="date"
            const año = fecha.getFullYear();
            const mes = String(fecha.getMonth() + 1).padStart(2, '0');
            const dia = String(fecha.getDate()).padStart(2, '0');
            const fechaVencimiento = `${año}-${mes}-${dia}`;

            // Establecer la fecha de vencimiento
            document.getElementById('form_vencimiento_contrato').value = fechaVencimiento;
        }

        /**
         * Actualizar opciones de interior según el inmueble seleccionado (desde tabla de configuraciones)
         */
        function actualizarInteriorForm() {
            const inmueble = document.getElementById('form_inmueble').value;
            const selectInterior = document.getElementById('form_interior');

            selectInterior.innerHTML = '<option value="">Seleccionar...</option>';

            if (!inmueble) return;

            // Obtener interiores del inmueble desde oficinasLocales
            if (oficinasLocales[inmueble]) {
                oficinasLocales[inmueble].forEach(function(oficina) {
                    const option = document.createElement('option');
                    option.value = oficina.valor;
                    option.textContent = oficina.valor;
                    selectInterior.appendChild(option);
                });
            }
        }

        /**
         * Editar configuración existente
         */
        function editarConfiguracion(id) {
            fetch(`/rentas/configuracion/${id}`)
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        alert('Error al cargar configuración');
                        return;
                    }

                    const renta = data.renta;

                    document.getElementById('tituloModalForm').textContent = 'Editar Configuración de Renta';
                    document.getElementById('form_renta_id').value = renta.id;
                    document.getElementById('form_cliente').value = renta.cliente;
                    document.getElementById('form_inmueble').value = renta.inmueble;

                    // Actualizar interiores basado en inmueble
                    actualizarInteriorForm();

                    setTimeout(() => {
                        document.getElementById('form_interior').value = renta.interior || '';
                    }, 50);

                    document.getElementById('form_total').value = formatearNumeroContable(renta.total);
                    document.getElementById('form_importe_neto').value = formatearNumeroContable(renta.importe_neto);
                    document.getElementById('form_iva').value = formatearNumeroContable(renta.iva);
                    document.getElementById('form_fecha_contrato').value = renta.fecha_contrato;
                    document.getElementById('form_vencimiento_contrato').value = renta.vencimiento_contrato || '';
                    document.getElementById('form_forma_pago').value = renta.forma_pago || 'Transferencia';
                    document.getElementById('form_sin_iva').checked = renta.sin_iva || false;

                    document.getElementById('modalFormRenta').style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Error al cargar configuración');
                });
        }

        /**
         * Guardar configuración (crear o actualizar)
         */
        function guardarConfiguracion(event) {
            event.preventDefault();

            const formData = new FormData(event.target);
            const data = Object.fromEntries(formData);

            // Limpiar formato contable de los campos numéricos
            data.total = limpiarFormatoContable(data.total);
            data.importe_neto = limpiarFormatoContable(data.importe_neto);
            data.iva = limpiarFormatoContable(data.iva);

            const id = data.id;
            const url = id ? `/rentas/configuracion/${id}` : '/rentas/configuracion';
            const method = id ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    cerrarModalForm();
                    window.location.reload();
                } else {
                    alert(data.message || 'Error al guardar configuración');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al guardar configuración');
            });
        }

        /**
         * Eliminar configuración
         */
        function eliminarConfiguracion(id) {
            if (!confirm('¿Está seguro de eliminar esta configuración de renta?')) return;

            fetch(`/rentas/configuracion/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert(data.message || 'Error al eliminar configuración');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al eliminar configuración');
            });
        }

        // ============================================
        // FUNCIONES ORIGINALES
        // ============================================

        // Formatear fecha al formato DD-MMM-AAAA para visualización
        function formatearFecha(fecha) {
            if (!fecha) return '-';

            const meses = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];

            let fechaObj;
            if (typeof fecha === 'string') {
                // Si es string, crear objeto Date
                fechaObj = new Date(fecha);
            } else if (fecha instanceof Date) {
                fechaObj = fecha;
            } else {
                return '-';
            }

            const dia = String(fechaObj.getDate()).padStart(2, '0');
            const mes = meses[fechaObj.getMonth()];
            const anio = fechaObj.getFullYear();

            return `${dia}-${mes}-${anio}`;
        }

        // Convertir DD-MM-AAAA a YYYY-MM-DD
        function convertirDDMMaYYYYMM(fechaDDMM) {
            if (!fechaDDMM) return '';
            const partes = fechaDDMM.split('-');
            if (partes.length !== 3) return '';
            return `${partes[2]}-${partes[1].padStart(2, '0')}-${partes[0].padStart(2, '0')}`;
        }

        // Convertir YYYY-MM-DD a DD-MM-AAAA
        function convertirYYYYMMaDDMM(fechaYYYYMM) {
            if (!fechaYYYYMM) return '';
            const partes = fechaYYYYMM.split('-');
            if (partes.length !== 3) return '';
            return `${partes[2].padStart(2, '0')}-${partes[1].padStart(2, '0')}-${partes[0]}`;
        }

        // Formatear input de fecha mientras se escribe
        function formatearInputFecha(input) {
            let valor = input.value.replace(/\D/g, ''); // Eliminar no-dígitos
            if (valor.length >= 2) {
                valor = valor.substring(0, 2) + '-' + valor.substring(2);
            }
            if (valor.length >= 5) {
                valor = valor.substring(0, 5) + '-' + valor.substring(5, 9);
            }
            input.value = valor;
        }

        // Validar y mantener formato DD-MM-AAAA
        function validarYConvertirFecha(input) {
            const valor = input.value;
            if (!valor) return;

            // Validar formato DD-MM-AAAA
            const regex = /^(\d{2})-(\d{2})-(\d{4})$/;
            const match = valor.match(regex);

            if (match) {
                const dia = parseInt(match[1]);
                const mes = parseInt(match[2]);
                const anio = parseInt(match[3]);

                // Validar rangos
                if (dia < 1 || dia > 31 || mes < 1 || mes > 12) {
                    alert('Fecha inválida. Use formato DD-MM-AAAA');
                    input.value = '';
                    return;
                }

                // Crear fecha para validar que existe (por ejemplo, 31-02-2024 no es válida)
                const fechaTest = new Date(anio, mes - 1, dia);
                if (fechaTest.getDate() !== dia || fechaTest.getMonth() !== mes - 1) {
                    alert('Fecha inválida. El día no existe en ese mes.');
                    input.value = '';
                    return;
                }

                // Guardar en atributo data para uso posterior
                const fechaYYYYMM = `${anio}-${mes.toString().padStart(2, '0')}-${dia.toString().padStart(2, '0')}`;
                input.setAttribute('data-fecha-iso', fechaYYYYMM);
            } else if (valor.length === 10) {
                alert('Formato inválido. Use DD-MM-AAAA (ejemplo: 15-01-2025)');
                input.value = '';
            }
        }

        // Obtener fecha en formato YYYY-MM-DD desde input DD-MM-AAAA
        function obtenerFechaISO(input) {
            if (!input.value) return '';
            return input.getAttribute('data-fecha-iso') || convertirDDMMaYYYYMM(input.value);
        }

        // Formatear número con formato contable (comas de miles y 2 decimales, negativos con paréntesis)
        function formatearNumeroContable(numero) {
            if (!numero && numero !== 0) return '';
            const num = parseFloat(numero);
            if (isNaN(num)) return '';

            const absValue = Math.abs(num);
            const formatted = absValue.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            // Si es negativo, usar paréntesis en lugar de signo menos
            return num < 0 ? `(${formatted})` : formatted;
        }

        // Limpiar formato contable para convertir a número (maneja paréntesis para negativos)
        function limpiarFormatoContable(valor) {
            if (!valor) return 0;
            let valorStr = String(valor).trim();

            // Si tiene paréntesis, es un número negativo
            const esNegativo = valorStr.startsWith('(') && valorStr.endsWith(')');

            // Remover paréntesis, comas, signos de dólar y espacios
            valorStr = valorStr.replace(/[\$,()]/g, '').trim();

            const numero = parseFloat(valorStr) || 0;

            return esNegativo ? -numero : numero;
        }

        function actualizarFechaHoy() {
            const hoy = new Date();
            const fechaFormateada = formatearFecha(hoy);

            const fechaHoyElement = document.getElementById('fechaHoy');
            if (fechaHoyElement) {
                fechaHoyElement.textContent = fechaFormateada;
            }
        }

        function calcularVencimientoAutomatico() {
            console.log('⚡ calcularVencimientoAutomatico() - cargandoDatos:', cargandoDatos);

            // NO calcular si estamos cargando datos de edición
            if (cargandoDatos) {
                console.log('🛑 Bloqueado por cargandoDatos');
                return;
            }

            const fechaInicio = document.getElementById('fecha_contrato').value;
            console.log('📆 Fecha de inicio actual:', fechaInicio);

            if (!fechaInicio) {
                calcularVigencia();
                calcularPorcentajeAumentoTotal();
                return;
            }

            // Calcular vencimiento: Inicio + 1 año
            const inicio = new Date(fechaInicio);
            const vencimiento = new Date(inicio);
            vencimiento.setFullYear(inicio.getFullYear() + 1);

            console.log('🔄 Actualizando fechas automáticamente:', {
                inicio: fechaInicio,
                vencimiento: vencimiento.toISOString().split('T')[0]
            });

            // Actualizar vencimiento automáticamente
            if (vencimientoCalendar) {
                vencimientoCalendar.setDate(vencimiento, true);
            }

            // Actualizar fecha de aumento automáticamente
            if (fechaAumentoCalendar) {
                fechaAumentoCalendar.setDate(vencimiento, true);
            }

            calcularVigencia();
            calcularPorcentajeAumentoTotal();
        }

        function calcularVigencia() {
            const inputInicio = document.getElementById('fecha_contrato');
            const inputVencimiento = document.getElementById('vencimiento_contrato');

            const fechaInicio = obtenerFechaISO(inputInicio);
            const fechaVencimiento = obtenerFechaISO(inputVencimiento);

            if (!fechaInicio || !fechaVencimiento) {
                document.getElementById('vigencia_contrato').value = '';
                return;
            }

            const inicio = new Date(fechaInicio);
            const fin = new Date(fechaVencimiento);

            // Calcular diferencia en meses
            let years = fin.getFullYear() - inicio.getFullYear();
            let months = fin.getMonth() - inicio.getMonth();
            let days = fin.getDate() - inicio.getDate();

            // Si el día de fin es mayor o igual al de inicio, sumar 1 mes
            if (days >= 0) {
                months++;
            }

            if (months <= 0) {
                years--;
                months += 12;
            }

            let totalMeses = (years * 12) + months;

            // Redondear: si tenemos 11, 23, 35, etc. meses (es decir, X años 11 meses), redondear al año completo siguiente
            // Esto convierte 11 meses → 12 meses (1 año), 23 meses → 24 meses (2 años), etc.
            if (totalMeses % 12 === 11) {
                totalMeses++;
            }

            let texto = '';
            if (totalMeses === 0) {
                texto = 'Menos de 1 mes';
            } else if (totalMeses === 12) {
                texto = '1 año';
            } else if (totalMeses > 12 && totalMeses % 12 === 0) {
                texto = (totalMeses / 12) + ' años';
            } else if (totalMeses > 12) {
                const anos = Math.floor(totalMeses / 12);
                const mesesRestantes = totalMeses % 12;
                texto = anos + ' año' + (anos > 1 ? 's' : '') + ' ' + mesesRestantes + ' mes' + (mesesRestantes > 1 ? 'es' : '');
            } else {
                texto = totalMeses + ' mes' + (totalMeses > 1 ? 'es' : '');
            }

            document.getElementById('vigencia_contrato').value = texto;
        }

        // Auto-seleccionar inmueble e interior basado en cliente
        function autoSeleccionarInmuebleInterior() {
            const clienteSeleccionado = document.getElementById('cliente').value.trim();

            if (!clienteSeleccionado) {
                // Limpiar campos si no hay cliente
                document.getElementById('inmueble').value = '';
                document.getElementById('interior').innerHTML = '<option value="">Seleccionar...</option>';
                return;
            }

            // Filtrar rentas del cliente seleccionado
            const rentasCliente = rentasExistentes.filter(r => r.cliente === clienteSeleccionado);

            if (rentasCliente.length > 0) {
                // Ordenar por fecha más reciente
                rentasCliente.sort((a, b) => new Date(b.fecha_contrato) - new Date(a.fecha_contrato));

                // Tomar la configuración más reciente
                const rentaMasReciente = rentasCliente[0];

                // Auto-seleccionar inmueble
                document.getElementById('inmueble').value = rentaMasReciente.inmueble;

                // Actualizar opciones de interior
                actualizarOpcionesInterior();

                // Si la renta más reciente tiene interior, auto-seleccionarlo
                if (rentaMasReciente.interior) {
                    document.getElementById('interior').value = rentaMasReciente.interior;
                }
            } else {
                // No hay rentas previas para este cliente, limpiar inmueble y opciones de interior
                document.getElementById('inmueble').value = '';
                document.getElementById('interior').innerHTML = '<option value="">Seleccionar...</option>';
            }
        }

        // Actualizar opciones de interior basado en inmueble seleccionado
        function actualizarOpcionesInterior() {
            const inmuebleSeleccionado = document.getElementById('inmueble').value.trim();
            const selectInterior = document.getElementById('interior');

            // Limpiar opciones actuales
            selectInterior.innerHTML = '<option value="">Seleccionar...</option>';

            if (!inmuebleSeleccionado) {
                return;
            }

            // Obtener oficinas/locales del inmueble seleccionado desde la base de datos
            const interioresDelInmueble = oficinasLocales[inmuebleSeleccionado] || [];

            // Ordenar alfabéticamente
            const interioresOrdenados = [...interioresDelInmueble].sort((a, b) => a.valor.localeCompare(b.valor));

            // Agregar opciones al select
            interioresOrdenados.forEach(oficina => {
                const option = document.createElement('option');
                option.value = oficina.valor;
                option.textContent = oficina.valor;
                selectInterior.appendChild(option);
            });

            // Agregar opción para "Otro" al final
            const optionOtro = document.createElement('option');
            optionOtro.value = '__OTRO__';
            optionOtro.textContent = '+ Agregar Nuevo Interior';
            selectInterior.appendChild(optionOtro);

            // Si solo hay un interior (sin contar la opción "Otro"), auto-seleccionarlo
            if (interioresOrdenados.length === 1) {
                selectInterior.value = interioresOrdenados[0].valor;
            }
        }

        // Manejar cuando se selecciona "Agregar Nuevo Interior"
        document.addEventListener('DOMContentLoaded', function() {
            const selectInterior = document.getElementById('interior');

            selectInterior.addEventListener('change', function() {
                if (this.value === '__OTRO__') {
                    const nuevoInterior = prompt('Ingrese el nombre del nuevo interior:');
                    if (nuevoInterior && nuevoInterior.trim()) {
                        // Agregar la nueva opción antes de "Otro"
                        const option = document.createElement('option');
                        option.value = nuevoInterior.trim();
                        option.textContent = nuevoInterior.trim();

                        // Insertar antes de la última opción (Otro)
                        this.insertBefore(option, this.lastElementChild);

                        // Seleccionar la nueva opción
                        this.value = nuevoInterior.trim();
                    } else {
                        // Si cancela o no ingresa nada, volver a "Seleccionar..."
                        this.value = '';
                    }
                }
            });
        });

        function calcularDesdeTotal() {
            // NO recalcular si estamos cargando datos de edición
            if (cargandoDatos) {
                return;
            }

            const totalInput = document.getElementById('total');
            let totalValue = limpiarFormatoContable(totalInput.value);

            // No hacer nada si el campo está vacío
            if (!totalValue && totalValue !== 0) {
                return;
            }

            const total = totalValue;

            // Verificar que sea un número válido
            if (isNaN(total) || total < 0) {
                return;
            }

            // Actualizar el campo con formato contable
            totalInput.value = formatearNumeroContable(total);

            // Verificar si IVA está desglosado
            const ivaDesglosado = document.getElementById('iva_desglosado').checked;

            // Solo calcular si hay un total válido
            if (total > 0) {
                if (ivaDesglosado) {
                    // Calcular importe neto dividiendo entre 1.16 (100% + 16% IVA)
                    const importeNeto = total / 1.16;
                    const iva = total - importeNeto;

                    document.getElementById('importe_neto').value = formatearNumeroContable(importeNeto);
                    document.getElementById('iva').value = formatearNumeroContable(iva);
                } else {
                    // Sin IVA desglosado: Neto = Total, IVA = 0
                    document.getElementById('importe_neto').value = formatearNumeroContable(total);
                    document.getElementById('iva').value = formatearNumeroContable(0);
                }

                // Recalcular aumento si existe un porcentaje
                calcularImporteAumento();
            } else {
                // Si total es 0, limpiar los campos calculados
                document.getElementById('importe_neto').value = formatearNumeroContable(0);
                document.getElementById('iva').value = formatearNumeroContable(0);
            }
        }

        /**
         * Toggle IVA Desglosado
         * Si se desmarca, poner IVA en 0 y Neto = Total
         * Si se marca, recalcular desde Total
         */
        function toggleIvaDesglosado() {
            const checkbox = document.getElementById('iva_desglosado');
            const totalInput = document.getElementById('total');
            const netoInput = document.getElementById('importe_neto');
            const ivaInput = document.getElementById('iva');

            let totalValue = limpiarFormatoContable(totalInput.value) || 0;

            if (!checkbox.checked) {
                // Sin IVA desglosado: Neto = Total, IVA = 0
                netoInput.value = formatearNumeroContable(totalValue);
                ivaInput.value = formatearNumeroContable(0);
            } else {
                // Con IVA desglosado: recalcular desde Total
                if (totalValue > 0) {
                    const importeNeto = totalValue / 1.16;
                    const iva = totalValue - importeNeto;
                    netoInput.value = formatearNumeroContable(importeNeto);
                    ivaInput.value = formatearNumeroContable(iva);
                }
            }
        }

        /**
         * Calcular INPC desde fecha de inicio hasta hoy
         * Por ahora usa un cálculo aproximado. Puede conectarse a una API real de INPC más adelante.
         */
        function calcularINPC() {
            const fechaInicio = document.getElementById('fecha_contrato').value;

            if (!fechaInicio) {
                // No borrar el INPC si no hay fecha, solo retornar el valor actual
                const inpcActual = limpiarFormatoContable(document.getElementById('inpc').value) || 0;
                return inpcActual;
            }

            const inicio = new Date(fechaInicio);
            const hoy = new Date();

            // Calcular meses transcurridos
            let years = hoy.getFullYear() - inicio.getFullYear();
            let months = hoy.getMonth() - inicio.getMonth();

            if (months < 0) {
                years--;
                months += 12;
            }

            const totalMeses = (years * 12) + months;

            // Cálculo aproximado: 0.33% mensual promedio (aproximadamente 4% anual)
            // Este es un valor aproximado. Puedes conectar a una API real de INPC más adelante.
            const tasaMensualINPC = 0.33;
            const inpcCalculado = totalMeses * tasaMensualINPC;

            // Mostrar en el campo con formato contable
            document.getElementById('inpc').value = formatearNumeroContable(inpcCalculado);

            return inpcCalculado;
        }

        /**
         * Calcular % de Aumento Total = INPC + Puntos Adicionales
         */
        function calcularPorcentajeAumentoTotal() {
            // NO recalcular si estamos cargando datos de edición
            if (cargandoDatos) {
                return;
            }

            // Calcular INPC automáticamente desde fecha de contrato hasta hoy
            const inpcCalculado = calcularINPC();

            // Obtener puntos adicionales ingresados por el usuario
            const puntosAdicionalesInput = document.getElementById('puntos_adicionales');
            const puntosAdicionales = limpiarFormatoContable(puntosAdicionalesInput.value) || 0;

            // Formatear puntos adicionales si tiene valor
            if (puntosAdicionales > 0) {
                puntosAdicionalesInput.value = formatearNumeroContable(puntosAdicionales);
            }

            // Calcular % de aumento total (INPC + Puntos Adicionales)
            const porcentajeTotal = inpcCalculado + puntosAdicionales;

            // Mostrar en el campo de % de Aumento (siempre visible, nunca desaparece)
            const porcentajeAumentoInput = document.getElementById('porcentaje_aumento');
            porcentajeAumentoInput.value = formatearNumeroContable(porcentajeTotal);

            // Recalcular el importe de aumento con el nuevo porcentaje
            calcularImporteAumento();
        }

        function calcularImporteAumento() {
            // NO recalcular si estamos cargando datos de edición
            if (cargandoDatos) {
                return;
            }

            const total = limpiarFormatoContable(document.getElementById('total').value);
            const porcentaje = limpiarFormatoContable(document.getElementById('porcentaje_aumento').value) || 0;

            // Validar que el total existe
            if (!total && total !== 0) {
                return;
            }

            // Verificar que sea un número válido
            if (isNaN(total)) {
                return;
            }

            // Calcular importe de aumento = Total × (% / 100)
            const importeAumento = total * (porcentaje / 100);

            document.getElementById('importe_aumento').value = formatearNumeroContable(importeAumento);

            // Calcular renta total con aumento
            const rentaConAumento = total + importeAumento;
            document.getElementById('renta_con_aumento').value = formatearNumeroContable(rentaConAumento);
        }

        function generarRentaIndividual(configId) {
            const periodo = prompt('Ingrese el periodo (YYYY-MM-DD):', new Date().toISOString().substr(0, 10));

            if (!periodo) return;

            fetch('/rentas/generar-individual', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    configuracion_renta_id: configId,
                    periodo: periodo
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                } else {
                    alert(data.message || 'Error al generar renta');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al generar renta');
            });
        }

        // ============================================
        // PREVIEW DE AUMENTO DE RENTA
        // ============================================

        function verPreviewAumento(id) {
            fetch(`/rentas/configuracion/${id}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const renta = data.renta;

                        // Información básica
                        document.getElementById('previewCliente').textContent = renta.cliente;
                        document.getElementById('previewInmueble').textContent = renta.inmueble + (renta.interior ? ' - ' + renta.interior : '');

                        // Renta actual
                        document.getElementById('previewRentaActual').textContent = '$' + parseFloat(renta.total).toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                        // Calcular INPC desde fecha de inicio hasta hoy
                        const fechaInicio = new Date(renta.fecha_contrato);
                        const hoy = new Date();

                        let years = hoy.getFullYear() - fechaInicio.getFullYear();
                        let months = hoy.getMonth() - fechaInicio.getMonth();

                        if (months < 0) {
                            years--;
                            months += 12;
                        }

                        const totalMeses = (years * 12) + months;
                        const tasaMensualINPC = 0.33; // 0.33% mensual (aproximado)
                        const inpcCalculado = totalMeses * tasaMensualINPC;

                        // Obtener puntos adicionales (o 0 si no existe)
                        const puntosAdicionales = parseFloat(renta.puntos_adicionales) || 0;

                        // Calcular % total
                        const porcentajeTotal = inpcCalculado + puntosAdicionales;

                        // Calcular importe de aumento
                        const importeAumento = parseFloat(renta.total) * (porcentajeTotal / 100);

                        // Nueva renta
                        const nuevaRenta = parseFloat(renta.total) + importeAumento;

                        // Mostrar valores
                        document.getElementById('previewINPC').textContent = inpcCalculado.toFixed(2) + '%';

                        // Mostrar rango de fechas del INPC
                        const fechaInicioFormateada = formatearFecha(renta.fecha_contrato);
                        const fechaHoyFormateada = formatearFecha(hoy);
                        document.getElementById('previewINPCFechas').textContent = `Del ${fechaInicioFormateada} al ${fechaHoyFormateada}`;

                        document.getElementById('previewPuntosAdicionales').textContent = puntosAdicionales.toFixed(2) + '%';
                        document.getElementById('previewPorcentajeTotal').textContent = porcentajeTotal.toFixed(2) + '%';
                        document.getElementById('previewImporteAumento').textContent = '$' + importeAumento.toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                        document.getElementById('previewNuevaRenta').textContent = '$' + nuevaRenta.toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                        // Fecha de aumento - Mostrar rango de vigencia
                        if (renta.fecha_aumento_renta) {
                            const fechaInicioAumento = formatearFecha(renta.fecha_aumento_renta);
                            if (renta.vencimiento_contrato) {
                                const fechaFinAumento = formatearFecha(renta.vencimiento_contrato);
                                document.getElementById('previewFechaAumento').textContent = `Del ${fechaInicioAumento} al ${fechaFinAumento}`;
                            } else {
                                document.getElementById('previewFechaAumento').textContent = `Desde ${fechaInicioAumento}`;
                            }
                        } else {
                            document.getElementById('previewFechaAumento').textContent = 'No especificada';
                        }

                        // Mostrar modal
                        document.getElementById('modalPreviewAumento').style.display = 'flex';
                        document.body.style.overflow = 'hidden';
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Error al cargar la información de aumento');
                });
        }

        function cerrarModalPreviewAumento() {
            document.getElementById('modalPreviewAumento').style.display = 'none';
            document.body.style.overflow = '';
        }

        // ============================================
        // FUNCIÓN DE IMPRESIÓN
        // ============================================

        function imprimirTabla() {
            // Imprimir solo la tabla, sin metadata
            window.print();
        }

        // ============================================
        // EDICIÓN INLINE CON DOBLE CLICK
        // ============================================

        function editarCeldaRenta(celda, event) {
            event.stopPropagation();
            event.preventDefault();

            // Si ya hay una celda editándose, ignorar
            if (celdaEditando) {
                return;
            }

            const field = celda.dataset.field;
            const rentaId = celda.dataset.rentaId;
            const valorActual = celda.dataset.value || '';

            // Guardar referencia
            celdaEditando = celda;

            // Guardar contenido original
            const contenidoOriginal = celda.innerHTML;
            celda.dataset.originalContent = contenidoOriginal;

            // Crear input
            const input = document.createElement('input');
            input.type = 'number';
            input.value = valorActual;
            input.step = '0.01';
            input.min = '0';
            input.style.width = '100%';
            input.style.padding = '0.25rem';
            input.style.border = '2px solid #3b82f6';
            input.style.borderRadius = '4px';
            input.style.textAlign = 'right';
            input.style.fontWeight = 'bold';

            if (field === 'porcentaje_aumento') {
                input.max = '100';
            }

            // Reemplazar contenido
            celda.innerHTML = '';
            celda.appendChild(input);
            input.focus();
            input.select();

            // Evento: Guardar con Enter
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    guardarEdicionCelda(celda, input.value, field, rentaId);
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    cancelarEdicionCelda(celda);
                }
            });

            // Evento: Guardar al perder foco
            input.addEventListener('blur', function() {
                setTimeout(() => {
                    if (celdaEditando === celda) {
                        guardarEdicionCelda(celda, input.value, field, rentaId);
                    }
                }, 200);
            });
        }

        function guardarEdicionCelda(celda, nuevoValor, field, rentaId) {
            const valorNumerico = parseFloat(nuevoValor) || 0;

            // Mostrar loading
            celda.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            // Preparar datos para enviar
            const datosActualizacion = {};
            datosActualizacion[field] = valorNumerico;

            // Obtener datos actuales de la renta para recalcular
            fetch(`/rentas/configuracion/${rentaId}`)
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        const renta = result.renta;

                        // Actualizar el campo editado
                        renta[field] = valorNumerico;

                        // Recalcular según el campo editado
                        if (field === 'total') {
                            // Recalcular importe_neto e IVA
                            renta.importe_neto = valorNumerico / 1.16;
                            renta.iva = valorNumerico - renta.importe_neto;

                            // Recalcular importe_aumento si hay porcentaje
                            if (renta.porcentaje_aumento) {
                                renta.importe_aumento = valorNumerico * (renta.porcentaje_aumento / 100);
                            }
                        }

                        // Enviar actualización completa
                        return fetch(`/rentas/configuracion/${rentaId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                cliente: renta.cliente,
                                fecha_contrato: renta.fecha_contrato,
                                vigencia_contrato: renta.vigencia_contrato || null,
                                vencimiento_contrato: renta.vencimiento_contrato || null,
                                inmueble: renta.inmueble,
                                interior: renta.interior,
                                importe_neto: renta.importe_neto,
                                iva: renta.iva,
                                total: renta.total,
                                importe_aumento: renta.importe_aumento || null,
                                porcentaje_aumento: renta.porcentaje_aumento || null,
                                fecha_aumento_renta: renta.fecha_aumento_renta || null
                            })
                        });
                    } else {
                        throw new Error('No se pudo obtener la configuración');
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Recargar la página para mostrar todos los cambios
                        window.location.reload();
                    } else {
                        alert(data.message || 'Error al actualizar');
                        cancelarEdicionCelda(celda);
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Error al actualizar: ' + err.message);
                    cancelarEdicionCelda(celda);
                });
        }

        function cancelarEdicionCelda(celda) {
            if (celda.dataset.originalContent) {
                celda.innerHTML = celda.dataset.originalContent;
                delete celda.dataset.originalContent;
            }
            celdaEditando = null;
        }

        // Prevenir que el sistema CRUD global interfiera
        document.addEventListener('DOMContentLoaded', function() {
            // Desactivar clicks en celdas con clase no-click-details
            document.querySelectorAll('.no-click-details').forEach(function(td) {
                td.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });

            // Agregar estilo hover a celdas editables
            const style = document.createElement('style');
            style.textContent = `
                .editable-cell {
                    cursor: pointer;
                    position: relative;
                    transition: background 0.2s;
                }
                .excel-table .editable-cell:hover {
                    background: rgba(46, 125, 50, 0.15) !important;
                }
                .excel-table .editable-cell:hover::after {
                    content: '✎';
                    position: absolute;
                    right: 0.5rem;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #2e7d32;
                    font-size: 0.875rem;
                    opacity: 0.7;
                }
            `;
            document.head.appendChild(style);
        });

        // ============================================
        // SISTEMA DE FILTRADO DE TABLA
        // ============================================

        function filtrarTabla(columna, valor) {
            const tabla = document.getElementById('tablaRentas');
            const filas = tabla.getElementsByClassName('filtrable');
            const filtro = valor.toLowerCase().trim();

            for (let i = 0; i < filas.length; i++) {
                const celdas = filas[i].getElementsByTagName('td');
                if (celdas.length > columna) {
                    const textoCelda = celdas[columna].textContent || celdas[columna].innerText;

                    if (textoCelda.toLowerCase().indexOf(filtro) > -1) {
                        filas[i].style.display = '';
                    } else {
                        filas[i].style.display = 'none';
                    }
                }
            }

            // Recalcular totales después de filtrar
            recalcularTotales();
        }

        function toggleSelectAll(checkbox) {
            const checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(cb => {
                if (cb.closest('tr').style.display !== 'none') {
                    cb.checked = checkbox.checked;
                    toggleRowSelection(cb);
                }
            });
        }

        function toggleRowSelection(checkbox) {
            const row = checkbox.closest('tr');
            if (checkbox.checked) {
                row.classList.add('selected');
            } else {
                row.classList.remove('selected');
                document.getElementById('selectAll').checked = false;
            }
            recalcularTotales();
        }

        function calcularAgregado(valores, tipo, totalGlobal = 0) {
            if (tipo === 'total') {
                // Devolver el total global de todas las filas
                return totalGlobal;
            }

            if (valores.length === 0) return 0;

            switch(tipo) {
                case 'subtotal-visibles':
                case 'subtotal-seleccionados':
                    return valores.reduce((a, b) => a + b, 0);
                case 'promedio':
                    return valores.reduce((a, b) => a + b, 0) / valores.length;
                case 'contar':
                    return valores.length;
                case 'maximo':
                    return Math.max(...valores);
                case 'minimo':
                    return Math.min(...valores);
                default:
                    return valores.reduce((a, b) => a + b, 0);
            }
        }

        function formatearValor(valor, tipo) {
            if (tipo === 'contar') {
                return valor.toString();
            }
            return '$' + valor.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        function toggleSyncAggregates() {
            const syncCheckbox = document.getElementById('syncAggregates');
            const isSynced = syncCheckbox.checked;

            if (isSynced) {
                // Al activar sincronización, hacer que todos los selectores tomen el valor del primero
                const valorPrincipal = document.getElementById('aggregateNeto').value;
                document.getElementById('aggregateIva').value = valorPrincipal;
                document.getElementById('aggregateTotal').value = valorPrincipal;

                // Agregar event listener para sincronizar cambios
                document.getElementById('aggregateNeto').addEventListener('change', sincronizarSelectores);
                document.getElementById('aggregateIva').addEventListener('change', sincronizarSelectores);
                document.getElementById('aggregateTotal').addEventListener('change', sincronizarSelectores);

                // Recalcular con los valores sincronizados
                recalcularTotales();
            } else {
                // Remover event listeners cuando se desactiva sincronización
                document.getElementById('aggregateNeto').removeEventListener('change', sincronizarSelectores);
                document.getElementById('aggregateIva').removeEventListener('change', sincronizarSelectores);
                document.getElementById('aggregateTotal').removeEventListener('change', sincronizarSelectores);
            }
        }

        function sincronizarSelectores(event) {
            const nuevoValor = event.target.value;
            document.getElementById('aggregateNeto').value = nuevoValor;
            document.getElementById('aggregateIva').value = nuevoValor;
            document.getElementById('aggregateTotal').value = nuevoValor;
            recalcularTotales();
        }

        function recalcularTotales() {
            const tabla = document.getElementById('tablaRentas');
            const filas = tabla.getElementsByClassName('filtrable');

            // Obtener totales globales de todas las filas
            const totalGlobalNeto = parseFloat(tabla.dataset.totalNeto) || 0;
            const totalGlobalIva = parseFloat(tabla.dataset.totalIva) || 0;
            const totalGlobalGeneral = parseFloat(tabla.dataset.totalGeneral) || 0;

            // Obtener tipos de agregado seleccionados
            const tipoNeto = document.getElementById('aggregateNeto').value;
            const tipoIva = document.getElementById('aggregateIva').value;
            const tipoTotal = document.getElementById('aggregateTotal').value;

            let valoresNeto = [];
            let valoresIva = [];
            let valoresTotal = [];

            for (let i = 0; i < filas.length; i++) {
                const celdas = filas[i].getElementsByTagName('td');
                const checkbox = celdas[0].querySelector('.row-checkbox');
                const esVisible = filas[i].style.display !== 'none';

                // Para 'subtotal-visibles', incluir todas las filas visibles
                // Para 'subtotal-seleccionados', solo incluir filas seleccionadas
                // Para 'total', se usará el total global (no importan los valores aquí)

                if (tipoNeto === 'subtotal-visibles' && esVisible) {
                    const neto = parseFloat(celdas[4].textContent.replace('$', '').replace(/,/g, '')) || 0;
                    valoresNeto.push(neto);
                } else if (tipoNeto === 'subtotal-seleccionados' && checkbox && checkbox.checked) {
                    const neto = parseFloat(celdas[4].textContent.replace('$', '').replace(/,/g, '')) || 0;
                    valoresNeto.push(neto);
                } else if (tipoNeto !== 'total' && tipoNeto !== 'subtotal-visibles' && tipoNeto !== 'subtotal-seleccionados' && esVisible) {
                    // Para promedio, contar, máximo, mínimo: usar filas visibles
                    const neto = parseFloat(celdas[4].textContent.replace('$', '').replace(/,/g, '')) || 0;
                    valoresNeto.push(neto);
                }

                if (tipoIva === 'subtotal-visibles' && esVisible) {
                    const iva = parseFloat(celdas[5].textContent.replace('$', '').replace(/,/g, '')) || 0;
                    valoresIva.push(iva);
                } else if (tipoIva === 'subtotal-seleccionados' && checkbox && checkbox.checked) {
                    const iva = parseFloat(celdas[5].textContent.replace('$', '').replace(/,/g, '')) || 0;
                    valoresIva.push(iva);
                } else if (tipoIva !== 'total' && tipoIva !== 'subtotal-visibles' && tipoIva !== 'subtotal-seleccionados' && esVisible) {
                    const iva = parseFloat(celdas[5].textContent.replace('$', '').replace(/,/g, '')) || 0;
                    valoresIva.push(iva);
                }

                if (tipoTotal === 'subtotal-visibles' && esVisible) {
                    const total = parseFloat(celdas[6].textContent.replace('$', '').replace(/,/g, '')) || 0;
                    valoresTotal.push(total);
                } else if (tipoTotal === 'subtotal-seleccionados' && checkbox && checkbox.checked) {
                    const total = parseFloat(celdas[6].textContent.replace('$', '').replace(/,/g, '')) || 0;
                    valoresTotal.push(total);
                } else if (tipoTotal !== 'total' && tipoTotal !== 'subtotal-visibles' && tipoTotal !== 'subtotal-seleccionados' && esVisible) {
                    const total = parseFloat(celdas[6].textContent.replace('$', '').replace(/,/g, '')) || 0;
                    valoresTotal.push(total);
                }
            }

            // Calcular agregados
            const resultadoNeto = calcularAgregado(valoresNeto, tipoNeto, totalGlobalNeto);
            const resultadoIva = calcularAgregado(valoresIva, tipoIva, totalGlobalIva);
            const resultadoTotal = calcularAgregado(valoresTotal, tipoTotal, totalGlobalGeneral);

            // Actualizar totales en el footer
            document.getElementById('totalNeto').textContent = formatearValor(resultadoNeto, tipoNeto);
            document.getElementById('totalIva').textContent = formatearValor(resultadoIva, tipoIva);
            document.getElementById('totalGeneral').textContent = formatearValor(resultadoTotal, tipoTotal);
        }

        // ============================================
        // OCULTAR/MOSTRAR FILAS
        // ============================================

        function ocultarFilasSeleccionadas() {
            const checkboxes = document.querySelectorAll('.row-checkbox:checked');

            if (checkboxes.length === 0) {
                alert('Por favor, selecciona al menos una fila para ocultar');
                return;
            }

            let filasOcultadas = 0;
            checkboxes.forEach(checkbox => {
                const row = checkbox.closest('tr');
                row.style.display = 'none';
                checkbox.checked = false;
                row.classList.remove('selected');
                filasOcultadas++;
            });

            // Actualizar el checkbox de seleccionar todo
            document.getElementById('selectAll').checked = false;

            // Actualizar el color del botón "Mostrar Todas"
            actualizarBotonMostrarTodas();

            // Recalcular totales
            recalcularTotales();

            // Mensaje discreto
            console.log(`${filasOcultadas} fila(s) oculta(s)`);
        }

        function mostrarTodasFilas() {
            const tabla = document.getElementById('tablaRentas');
            const filas = tabla.querySelectorAll('tbody tr.filtrable');

            filas.forEach(row => {
                row.style.display = '';
            });

            // Actualizar el color del botón "Mostrar Todas"
            actualizarBotonMostrarTodas();

            // Recalcular totales
            recalcularTotales();

            console.log('Todas las filas mostradas');
        }

        // Actualizar el color del botón "Mostrar Todas" según si hay filas ocultas
        function actualizarBotonMostrarTodas() {
            const tabla = document.getElementById('tablaRentas');
            const filas = tabla.querySelectorAll('tbody tr.filtrable');
            const btnMostrarTodas = document.getElementById('btnMostrarTodas');

            let hayOcultas = false;
            filas.forEach(row => {
                if (row.style.display === 'none') {
                    hayOcultas = true;
                }
            });

            if (hayOcultas) {
                // Cambiar a color naranja/amarillo cuando hay filas ocultas
                btnMostrarTodas.style.background = 'linear-gradient(135deg, #f59e0b, #d97706)';
                btnMostrarTodas.style.color = 'white';
                btnMostrarTodas.style.fontWeight = '600';
            } else {
                // Color normal cuando no hay filas ocultas
                btnMostrarTodas.style.background = '';
                btnMostrarTodas.style.color = '';
                btnMostrarTodas.style.fontWeight = '';
            }
        }

        // ============================================
        // FILTRADO POR COLUMNA (CLICK DERECHO EN HEADER)
        // ============================================

        let columnaFiltroActual = null;
        let valoresFiltroSeleccionados = new Set();

        function mostrarMenuFiltroColumna(columnIndex, event) {
            event.preventDefault();
            event.stopPropagation();

            columnaFiltroActual = columnIndex;
            const menu = document.getElementById('columnFilterMenu');
            const container = document.getElementById('filterOptionsContainer');
            const title = document.getElementById('filterColumnTitle');

            // Obtener nombre de la columna
            const tabla = document.getElementById('tablaRentas');
            const headers = tabla.querySelectorAll('thead th');
            const columnName = headers[columnIndex]?.textContent.trim().replace('⇅', '').trim() || 'Columna';
            title.textContent = `Filtrar por: ${columnName}`;

            // Obtener valores únicos de la columna
            const valores = new Set();
            const filas = tabla.querySelectorAll('tbody tr.filtrable');
            filas.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells[columnIndex]) {
                    const valor = cells[columnIndex].textContent.trim();
                    if (valor) valores.add(valor);
                }
            });

            // Generar opciones
            container.innerHTML = '';
            const valoresArray = Array.from(valores).sort();

            valoresArray.forEach(valor => {
                const div = document.createElement('div');
                div.style.cssText = 'padding: 0.25rem 0.5rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;';
                div.innerHTML = `
                    <input type="checkbox"
                           value="${valor}"
                           checked
                           onchange="toggleFiltroValor(this)"
                           style="cursor: pointer;">
                    <label style="cursor: pointer; font-size: 0.875rem; user-select: none; flex: 1;" onclick="this.previousElementSibling.click()">
                        ${valor}
                    </label>
                `;
                container.appendChild(div);
            });

            // Inicializar todos los valores como seleccionados
            valoresFiltroSeleccionados = new Set(valoresArray);

            // Posicionar menú
            menu.style.display = 'block';
            menu.style.left = event.pageX + 'px';
            menu.style.top = event.pageY + 'px';

            // Cerrar menú al hacer clic fuera
            setTimeout(() => {
                document.addEventListener('click', cerrarMenuFiltroExterno, { once: true });
            }, 100);
        }

        function toggleFiltroValor(checkbox) {
            const valor = checkbox.value;
            if (checkbox.checked) {
                valoresFiltroSeleccionados.add(valor);
            } else {
                valoresFiltroSeleccionados.delete(valor);
            }
            aplicarFiltroColumna();
        }

        function aplicarFiltroColumna() {
            if (columnaFiltroActual === null) return;

            const tabla = document.getElementById('tablaRentas');
            const filas = tabla.querySelectorAll('tbody tr.filtrable');

            filas.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells[columnaFiltroActual]) {
                    const valor = cells[columnaFiltroActual].textContent.trim();
                    if (valoresFiltroSeleccionados.has(valor)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });

            // Actualizar el color del botón "Mostrar Todas"
            actualizarBotonMostrarTodas();

            recalcularTotales();
        }

        function seleccionarTodosFiltro() {
            const checkboxes = document.querySelectorAll('#filterOptionsContainer input[type="checkbox"]');
            checkboxes.forEach(cb => {
                cb.checked = true;
                valoresFiltroSeleccionados.add(cb.value);
            });
            aplicarFiltroColumna();
        }

        function deseleccionarTodosFiltro() {
            const checkboxes = document.querySelectorAll('#filterOptionsContainer input[type="checkbox"]');
            checkboxes.forEach(cb => {
                cb.checked = false;
                valoresFiltroSeleccionados.delete(cb.value);
            });
            aplicarFiltroColumna();
        }

        function cerrarMenuFiltro() {
            document.getElementById('columnFilterMenu').style.display = 'none';
        }

        function cerrarMenuFiltroExterno(event) {
            const menu = document.getElementById('columnFilterMenu');
            if (!menu.contains(event.target)) {
                cerrarMenuFiltro();
            }
        }

        // ============================================
        // SISTEMA DE ORDENAMIENTO DE TABLA
        // ============================================

        let currentSortColumn = null;
        let currentSortDirection = 'asc';

        function ordenarTabla(columnIndex) {
            const tabla = document.getElementById('tablaRentas');
            const tbody = tabla.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr.filtrable'));

            // Determinar dirección del ordenamiento
            if (currentSortColumn === columnIndex) {
                currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortDirection = 'asc';
                currentSortColumn = columnIndex;
            }

            // Ordenar las filas
            rows.sort((a, b) => {
                const cellA = a.getElementsByTagName('td')[columnIndex];
                const cellB = b.getElementsByTagName('td')[columnIndex];

                let valueA = cellA.textContent.trim();
                let valueB = cellB.textContent.trim();

                // Detectar si son números (incluye formato monetario)
                const isNumber = /^[\$\-\(\)0-9,\.]+$/.test(valueA) && /^[\$\-\(\)0-9,\.]+$/.test(valueB);

                if (isNumber) {
                    // Limpiar formato para comparar números
                    valueA = parseFloat(valueA.replace(/[\$,\(\)]/g, '').trim()) || 0;
                    valueB = parseFloat(valueB.replace(/[\$,\(\)]/g, '').trim()) || 0;

                    // Manejar negativos con paréntesis
                    if (cellA.textContent.includes('(')) valueA = -Math.abs(valueA);
                    if (cellB.textContent.includes('(')) valueB = -Math.abs(valueB);
                } else {
                    // Detectar si son fechas (formato DD-MMM-AAAA)
                    const dateRegex = /^\d{2}-[A-Z]{3}-\d{4}$/;
                    if (dateRegex.test(valueA) && dateRegex.test(valueB)) {
                        // Convertir DD-MMM-AAAA a objeto Date para comparar
                        const mesesMap = {
                            'ENE': 0, 'FEB': 1, 'MAR': 2, 'ABR': 3, 'MAY': 4, 'JUN': 5,
                            'JUL': 6, 'AGO': 7, 'SEP': 8, 'OCT': 9, 'NOV': 10, 'DIC': 11
                        };
                        const partsA = valueA.split('-');
                        const partsB = valueB.split('-');
                        valueA = new Date(partsA[2], mesesMap[partsA[1]], partsA[0]);
                        valueB = new Date(partsB[2], mesesMap[partsB[1]], partsB[0]);
                    }
                }

                // Comparar valores
                if (valueA < valueB) return currentSortDirection === 'asc' ? -1 : 1;
                if (valueA > valueB) return currentSortDirection === 'asc' ? 1 : -1;
                return 0;
            });

            // Reordenar el DOM
            rows.forEach(row => tbody.appendChild(row));

            // Actualizar iconos de ordenamiento
            actualizarIconosOrdenamiento(columnIndex);
        }

        function actualizarIconosOrdenamiento(columnIndex) {
            const headers = document.querySelectorAll('#tablaRentas thead th.sortable');
            headers.forEach((header, index) => {
                header.classList.remove('sort-asc', 'sort-desc');
                const icon = header.querySelector('.sort-icon');
                if (icon) {
                    if (index + 1 === columnIndex) {
                        header.classList.add(currentSortDirection === 'asc' ? 'sort-asc' : 'sort-desc');
                        icon.textContent = currentSortDirection === 'asc' ? '↑' : '↓';
                    } else {
                        icon.textContent = '⇅';
                    }
                }
            });
        }

        // ============================================
        // SISTEMA DE RESIZE DE COLUMNAS
        // ============================================

        class ColumnResizer {
            constructor(tableId) {
                this.table = document.getElementById(tableId);
                if (!this.table) return;

                this.isResizing = false;
                this.currentTh = null;
                this.startX = 0;
                this.startWidth = 0;

                this.init();
            }

            init() {
                const ths = this.table.querySelectorAll('th');
                ths.forEach(th => {
                    if (!th.querySelector('.resize-handle')) {
                        const handle = document.createElement('div');
                        handle.className = 'resize-handle';
                        th.appendChild(handle);

                        handle.addEventListener('mousedown', (e) => this.startResize(e, th));
                    }
                });

                document.addEventListener('mousemove', (e) => this.resize(e));
                document.addEventListener('mouseup', () => this.stopResize());
            }

            startResize(e, th) {
                e.preventDefault();
                e.stopPropagation();
                this.isResizing = true;
                this.currentTh = th;
                this.startX = e.pageX;
                this.startWidth = th.offsetWidth;
                th.classList.add('resizing');
                document.body.style.cursor = 'col-resize';
            }

            resize(e) {
                if (!this.isResizing) return;

                const diff = e.pageX - this.startX;
                const newWidth = this.startWidth + diff;

                if (newWidth > 50) {
                    this.currentTh.style.width = newWidth + 'px';
                    this.currentTh.style.minWidth = newWidth + 'px';
                }
            }

            stopResize() {
                if (this.isResizing) {
                    this.isResizing = false;
                    if (this.currentTh) {
                        this.currentTh.classList.remove('resizing');
                    }
                    this.currentTh = null;
                    document.body.style.cursor = '';
                }
            }
        }

        // ============================================
        // SELECTOR DE GAMAS DE COLORES
        // ============================================

        function changeColorScheme(scheme) {
            const tabla = document.getElementById('tablaRentas');
            if (!tabla) return;

            // Remover esquemas anteriores
            tabla.classList.remove(
                'color-scheme-blue',
                'color-scheme-green',
                'color-scheme-purple',
                'color-scheme-orange',
                'color-scheme-pink',
                'color-scheme-gray',
                'color-scheme-gold',
                'color-scheme-silver'
            );

            // Aplicar nuevo esquema
            tabla.classList.add(`color-scheme-${scheme}`);

            // Guardar en localStorage
            localStorage.setItem('tabla-rentas-color-scheme', scheme);
        }

        // ============================================
        // MODOS DE TEXTO
        // ============================================

        let currentTextMode = 'normal';

        function setTextMode(mode) {
            const tabla = document.getElementById('tablaRentas');
            if (!tabla) return;

            const cells = tabla.querySelectorAll('td');

            // Remover clases anteriores
            cells.forEach(cell => {
                cell.classList.remove('text-wrap', 'text-shrink');
            });

            // Aplicar nueva clase
            if (mode !== 'normal') {
                cells.forEach(cell => {
                    cell.classList.add(`text-${mode}`);
                });
            }

            currentTextMode = mode;

            // Actualizar botones activos
            document.querySelectorAll('.control-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            const activeBtn = document.getElementById(`btn-text-${mode}`);
            if (activeBtn) {
                activeBtn.classList.add('active');
            }

            // Guardar en localStorage
            localStorage.setItem('tabla-rentas-text-mode', mode);
        }

        // ============================================
        // SELECTOR DE COLUMNAS Y ALINEACIÓN
        // ============================================

        let columnaSeleccionada = null;

        function seleccionarColumna(columnIndex) {
            const tabla = document.getElementById('tablaRentas');
            if (!tabla) return;

            // Remover selección anterior
            tabla.querySelectorAll('th, td').forEach(cell => {
                cell.classList.remove('column-selected');
            });

            // Si se hace clic en la misma columna, deseleccionar
            if (columnaSeleccionada === columnIndex) {
                columnaSeleccionada = null;
                return;
            }

            columnaSeleccionada = columnIndex;

            // Seleccionar nueva columna
            // Headers
            const headers = tabla.querySelectorAll('thead th');
            if (headers[columnIndex]) {
                headers[columnIndex].classList.add('column-selected');
            }

            // Celdas del body
            const rows = tabla.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells[columnIndex]) {
                    cells[columnIndex].classList.add('column-selected');
                }
            });

            // Celdas del footer
            const footerCells = tabla.querySelectorAll('tfoot td');
            if (footerCells[columnIndex]) {
                footerCells[columnIndex].classList.add('column-selected');
            }
        }

        function alinearColumnaSeleccionada(alignment) {
            if (columnaSeleccionada === null) {
                alert('Por favor, selecciona primero una columna haciendo clic en su encabezado');
                return;
            }

            const tabla = document.getElementById('tablaRentas');
            if (!tabla) return;

            const textAlign = alignment === 'left' ? 'left' : alignment === 'center' ? 'center' : 'right';

            // Aplicar alineación a todas las celdas de la columna
            const rows = tabla.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells[columnaSeleccionada]) {
                    cells[columnaSeleccionada].style.textAlign = textAlign;
                }
            });

            // Guardar preferencia
            const columnKey = `tabla-rentas-align-col-${columnaSeleccionada}`;
            localStorage.setItem(columnKey, textAlign);
        }

        function aplicarAlineacionesGuardadas() {
            const tabla = document.getElementById('tablaRentas');
            if (!tabla) return;

            const headers = tabla.querySelectorAll('thead th');
            headers.forEach((header, index) => {
                const columnKey = `tabla-rentas-align-col-${index}`;
                const savedAlignment = localStorage.getItem(columnKey);

                if (savedAlignment) {
                    const rows = tabla.querySelectorAll('tbody tr');
                    rows.forEach(row => {
                        const cells = row.querySelectorAll('td');
                        if (cells[index]) {
                            cells[index].style.textAlign = savedAlignment;
                        }
                    });
                }
            });
        }

        // ============================================
        // FLATPICKR - CALENDARIOS DE FECHA
        // ============================================

        let fechaContratoCalendar = null;
        let vencimientoCalendar = null;
        let fechaAumentoCalendar = null;

        function inicializarCalendarios() {
            // Configuración común para todos los calendarios
            const configComun = {
                locale: 'es',
                dateFormat: 'd-m-Y',
                allowInput: true,
                clickOpens: true,
                allowInvalidPreload: false,
                onChange: function(selectedDates, dateStr, instance) {
                    // Actualizar el atributo data-fecha-iso cuando cambia la fecha
                    if (selectedDates.length > 0) {
                        const fecha = selectedDates[0];
                        const year = fecha.getFullYear();
                        const month = String(fecha.getMonth() + 1).padStart(2, '0');
                        const day = String(fecha.getDate()).padStart(2, '0');
                        const fechaISO = `${year}-${month}-${day}`;
                        instance.input.setAttribute('data-fecha-iso', fechaISO);
                    }
                }
            };

            // Calendario para Fecha de Contrato
            fechaContratoCalendar = flatpickr('#fecha_contrato', {
                ...configComun,
                onClose: function(selectedDates, dateStr, instance) {
                    // NO ejecutar cálculos si estamos cargando datos
                    if (cargandoDatos) return;

                    if (selectedDates.length > 0) {
                        validarYConvertirFecha(instance.input);
                        // Actualizar automáticamente vencimiento y fecha de aumento
                        calcularVencimientoAutomatico();
                    }
                }
            });

            // Calendario para Vencimiento de Contrato
            vencimientoCalendar = flatpickr('#vencimiento_contrato', {
                ...configComun,
                onClose: function(selectedDates, dateStr, instance) {
                    // NO ejecutar cálculos si estamos cargando datos
                    if (cargandoDatos) return;

                    if (selectedDates.length > 0) {
                        validarYConvertirFecha(instance.input);
                        calcularVigencia();
                    }
                }
            });

            // Calendario para Fecha de Aumento
            fechaAumentoCalendar = flatpickr('#fecha_aumento_renta', {
                ...configComun,
                onClose: function(selectedDates, dateStr, instance) {
                    // NO ejecutar cálculos si estamos cargando datos
                    if (cargandoDatos) return;

                    if (selectedDates.length > 0) {
                        validarYConvertirFecha(instance.input);
                    }
                }
            });
        }

        function actualizarFechaCalendario(calendarioInstance, fechaDDMM) {
            if (!fechaDDMM || !calendarioInstance) return;

            const partes = fechaDDMM.split('-');
            if (partes.length === 3) {
                calendarioInstance.setDate(`${partes[0]}-${partes[1]}-${partes[2]}`, false);
            }
        }

        // ============================================
        // FULLSCREEN TABLE VIEW
        // ============================================

        /**
         * Abrir modal fullscreen con la tabla
         */
        function abrirModalFullscreen() {
            const tabla = document.getElementById('tablaRentas');
            const contenedor = document.getElementById('contenedorTablaFullscreen');
            const modal = document.getElementById('modalFullscreenTabla');

            // Clonar la tabla completa
            const tablaClonada = tabla.cloneNode(true);

            // Limpiar contenedor y agregar tabla clonada
            contenedor.innerHTML = '';
            contenedor.appendChild(tablaClonada);

            // Mostrar modal
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        /**
         * Cerrar modal fullscreen
         */
        function cerrarModalFullscreen() {
            const modal = document.getElementById('modalFullscreenTabla');
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }

        // ============================================
        // INICIALIZACIÓN
        // ============================================

        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar calendarios
            inicializarCalendarios();
            // Inicializar resize de columnas
            const resizer = new ColumnResizer('tablaRentas');

            // Cargar esquema de color guardado
            const savedScheme = localStorage.getItem('tabla-rentas-color-scheme') || 'blue';
            const colorSelector = document.getElementById('colorSchemeSelector');
            if (colorSelector) {
                colorSelector.value = savedScheme;
                changeColorScheme(savedScheme);

                // Event listener para cambios
                colorSelector.addEventListener('change', function(e) {
                    changeColorScheme(e.target.value);
                });
            }

            // Cargar modo de texto guardado
            const savedTextMode = localStorage.getItem('tabla-rentas-text-mode') || 'normal';
            setTextMode(savedTextMode);

            // Hacer headers sortables clickeables
            const sortableHeaders = document.querySelectorAll('#tablaRentas thead th.sortable');
            sortableHeaders.forEach((header) => {
                header.addEventListener('click', function(e) {
                    // Evitar que se active si se hace clic en el handle de resize
                    if (e.target.classList.contains('resize-handle')) {
                        return;
                    }
                    const columnIndex = parseInt(this.dataset.column);
                    ordenarTabla(columnIndex);
                });
            });

            // Hacer headers clickeables para seleccionar columnas (con Ctrl o Cmd)
            const headers = document.querySelectorAll('#tablaRentas thead th');
            headers.forEach((header, index) => {
                header.addEventListener('click', function(e) {
                    // Evitar que se active si se hace clic en el handle de resize o en el input de filtro
                    if (e.target.classList.contains('resize-handle') ||
                        e.target.classList.contains('filter-input') ||
                        e.target.tagName === 'INPUT') {
                        return;
                    }
                    // Solo seleccionar columna si se mantiene presionado Ctrl o Cmd
                    if (e.ctrlKey || e.metaKey) {
                        seleccionarColumna(index);
                    }
                });

                // Agregar event listener para clic derecho (menú de filtrado)
                header.addEventListener('contextmenu', function(e) {
                    // Solo mostrar menú en columnas que no sean checkbox o acciones
                    if (!header.classList.contains('checkbox-cell') &&
                        index > 0 &&
                        index < headers.length - 1) {
                        mostrarMenuFiltroColumna(index, e);
                    }
                });
            });

            // Agregar event listener para doble clic en la tabla (abrir fullscreen)
            const tabla = document.getElementById('tablaRentas');
            if (tabla) {
                tabla.addEventListener('dblclick', function(e) {
                    // Solo abrir fullscreen si no se está editando una celda
                    if (!e.target.classList.contains('editable-cell') &&
                        !e.target.classList.contains('form-control') &&
                        e.target.tagName !== 'INPUT' &&
                        e.target.tagName !== 'SELECT' &&
                        e.target.tagName !== 'BUTTON' &&
                        e.target.tagName !== 'A') {
                        abrirModalFullscreen();
                    }
                });
            }

            // Aplicar alineaciones guardadas
            aplicarAlineacionesGuardadas();
        });
    </script>
    @endpush
@endsection
