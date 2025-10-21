<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="chanel-gray">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1a1a1a">

    <title>{{ config('app.name', 'Sistema Auxiliar Bancos') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Table Enhancements CSS -->
    <link rel="stylesheet" href="{{ asset('css/table-enhancements.css') }}">

    <!-- ZERO SPACING - ULTRA AGGRESSIVE -->
    <link rel="stylesheet" href="{{ asset('css/zero-spacing.css') }}">

    @stack('styles')


    <style>
        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.2);
                opacity: 0.8;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Tooltip for new features */
        .new-feature-dot {
            position: absolute;
            top: 0.5rem;
            right: 1rem;
            width: 8px;
            height: 8px;
            background: #ff3838;
            border-radius: 50%;
            box-shadow: 0 0 0 2px rgba(255, 56, 56, 0.3);
            animation: pulse 2s infinite;
            cursor: help;
        }

        .new-feature-dot::after {
            content: 'NUEVO';
            position: absolute;
            top: -25px;
            right: -10px;
            background: #ff3838;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
            white-space: nowrap;
        }

        .new-feature-dot:hover::after {
            opacity: 1;
        }

        /* ============================================
           DISEÑO ULTRA SIMPLE
           ============================================ */

        /* Sin divisores visibles */
        .sidebar-divider {
            display: none;
        }

        /* Items de menú - ultra simple */
        .sidebar-nav-item {
            display: block;
            padding: 0.6rem 1rem;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-size: 0.9rem;
            position: relative;
            cursor: pointer;
            transition: background 0.15s;
        }

        .sidebar-nav-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-nav-item.has-submenu {
            padding-right: 2rem;
        }

        /* Item activo - solo fondo más claro */
        .sidebar-nav-item.active {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .sidebar-nav-item i {
            margin-right: 0.5rem;
            font-size: 0.85rem;
            opacity: 0.7;
        }

        /* Flecha simple */
        .submenu-arrow {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.6rem;
            opacity: 0.5;
        }

        .submenu-arrow::before {
            content: '▸';
        }

        .submenu-arrow.open::before {
            content: '▾';
        }

        .submenu-arrow.closed::before {
            content: '▸';
        }

        /* Submenús ultra simples */
        .sidebar-submenu {
            background: rgba(0, 0, 0, 0.15);
        }

        .sidebar-submenu .sidebar-nav-item {
            padding: 0.5rem 1rem 0.5rem 2rem;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.75);
        }

        .sidebar-submenu .sidebar-nav-item.active {
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.95);
        }

        .sidebar-submenu .sidebar-nav-item i {
            font-size: 0.75rem;
        }

        /* Botones dorados simplificados */
        .sidebar-submenu .sidebar-nav-item.golden-submenu {
            background: #f59e0b;
            color: #000;
            font-weight: 500;
            margin: 0.25rem 0 0.25rem 1rem;
        }

        .sidebar-submenu .sidebar-nav-item.golden-submenu:hover {
            background: #d97706;
        }

        .sidebar-submenu .sidebar-nav-item.golden-submenu.active {
            background: #000;
            color: #f59e0b;
        }

        .sidebar-submenu .sidebar-nav-item.golden-submenu i {
            opacity: 1;
        }

        /* Separador interno entre submenús */
        .sidebar-submenu > div {
            margin: 0;
            padding: 0;
        }

        /* Hacer el sidebar fijo para que nunca se mueva */
        .app-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        /* Brand sticky al top */
        .sidebar-brand {
            position: sticky;
            top: 0;
            z-index: 10;
            flex-shrink: 0;
        }

        /* Asegurar que el navigation tenga scroll interno */
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* Prevenir que el sidebar salte cuando se abren submenus */
        .sidebar-submenu {
            overflow: hidden;
        }

        /* Mejorar scroll del sidebar navigation */
        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Contenido principal sin padding - empieza justo después del sidebar */
        .app-content {
            padding: 0 !important;
            margin: 0 !important;
        }

        .content-body {
            padding: 1.5rem !important;
        }

        /* ============================================
           SISTEMA GLOBAL DE EDICIÓN INLINE
           ============================================ */

        /* Campos editables - mostrar cursor pointer y transición */
        .editable-field {
            position: relative;
            cursor: pointer;
            transition: all 0.2s ease;
            padding-right: 1.5rem;
            min-height: 1.5rem;
            display: inline-block;
        }

        /* Hover effect en campos editables */
        .editable-field:hover {
            background: rgba(59, 130, 246, 0.05);
            border-radius: 4px;
        }

        /* Icono de editar al hover */
        .editable-field .edit-icon-hover {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: opacity 0.2s;
            font-size: 0.75rem;
            color: var(--accent);
            pointer-events: none;
        }

        .editable-field:hover .edit-icon-hover {
            opacity: 1;
        }

        /* Campos en cualquier tabla que sean editables */
        table td.editable-cell,
        table td.editable-field {
            cursor: pointer;
            position: relative;
            transition: background 0.2s;
        }

        table td.editable-cell:hover,
        table td.editable-field:hover {
            background: rgba(59, 130, 246, 0.08);
        }

        /* Quick add button styles */
        .quick-add-wrapper {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .quick-add-btn {
            padding: 0.5rem 0.75rem;
            background: #8b5cf6;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.875rem;
        }

        .quick-add-btn:hover {
            background: #7c3aed;
            transform: scale(1.05);
        }

        /* Estilos para opción de "Agregar" dentro de dropdowns */
        select option[value="__nuevo__"],
        select option[data-is-add-option="true"] {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
            color: white !important;
            font-weight: 600 !important;
            padding: 0.75rem !important;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Hover estado para opción de agregar */
        select option[value="__nuevo__"]:hover,
        select option[data-is-add-option="true"]:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
        }

        /* Indicador visual de que un campo es editable */
        .editable-indicator::before {
            content: '✎';
            opacity: 0;
            margin-left: 0.25rem;
            color: var(--accent);
            font-size: 0.75rem;
            transition: opacity 0.2s;
        }

        .editable-indicator:hover::before {
            opacity: 1;
        }

        /* Botón de Regresar Global - Oculto */
        .btn-back-global {
            display: none;
        }

        /* Botones de Navegación en Sidebar */
        .nav-buttons-sidebar {
            display: flex;
            gap: 0.5rem;
            margin: 0.5rem 1rem;
        }

        .btn-nav-sidebar {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: var(--text-sidebar);
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.875rem;
            font-weight: 500;
            position: relative;
        }

        .btn-nav-sidebar:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .btn-nav-sidebar.back:hover {
            transform: translateX(-2px);
        }

        .btn-nav-sidebar.forward:hover {
            transform: translateX(2px);
        }

        .btn-nav-sidebar i {
            font-size: 1rem;
        }

        .btn-nav-sidebar span {
            font-size: 0.75rem;
        }

        /* Tooltip para botones de navegación */
        .btn-nav-sidebar::after {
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

        .btn-nav-sidebar:hover::after {
            opacity: 1;
            transform: translateX(-50%) scale(1);
        }

        /* Flecha del tooltip */
        .btn-nav-sidebar::before {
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

        .btn-nav-sidebar:hover::before {
            opacity: 1;
        }

        /* Menú desplegable de acciones */
        .actions-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            padding: 0.5rem 0;
            min-width: 220px;
            z-index: 10000;
            display: none;
            animation: slideDown 0.2s ease-out;
        }

        .actions-dropdown.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .actions-dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: #374151;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border-left: 3px solid transparent;
        }

        .actions-dropdown-item:hover {
            background: #f3f4f6;
            border-left-color: #3b82f6;
        }

        .actions-dropdown-item i {
            width: 18px;
            text-align: center;
            color: #6b7280;
        }

        .actions-dropdown-item:hover i {
            color: #3b82f6;
        }

        .actions-dropdown-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 0.5rem 0;
        }

        .actions-dropdown-header {
            padding: 0.5rem 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Ajustar el menú flotante para que esté al lado del botón de regresar */
        .report-actions-menu.top-left {
            top: 10px !important;
            left: calc(260px + 60px) !important; /* Dejar espacio para el botón de regresar */
        }

        /* Responsive para el botón de regresar */
        @media (max-width: 768px) {
            .btn-back-global {
                left: 15px;
                top: 10px;
            }

            .report-actions-menu.top-left {
                left: 60px !important;
                top: 10px !important;
            }
        }

        /* ============================================
           ESTILOS GLOBALES PARA IMPRESIÓN
           ============================================ */
        @media print {
            /* Ocultar sidebar y elementos de navegación */
            .app-sidebar,
            .mobile-menu-toggle,
            .btn-back-global,
            #global-search {
                display: none !important;
            }

            /* El contenido principal debe ocupar todo el ancho */
            .app-container {
                display: block !important;
            }

            .app-content {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            .content-body {
                padding: 0 !important;
            }

            /* Fondo blanco para impresión */
            body {
                background: white !important;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Fixed Left Sidebar -->
        <aside class="app-sidebar" id="sidebar">
            <!-- Brand/Logo -->
            <div class="sidebar-brand">
                <i class="fas fa-university" style="font-size: 1.5rem; margin-bottom: 0.5rem; display: block;"></i>
                SISTEMA BANCARIO
            </div>

            <!-- Navigation -->
            <nav class="sidebar-nav">
                <!-- Botones de Navegación -->
                <div class="nav-buttons-sidebar" style="position: relative;">
                    <button onclick="window.history.back()" class="btn-nav-sidebar back" data-tooltip="Regresar">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <button onclick="window.history.forward()" class="btn-nav-sidebar forward" data-tooltip="Avanzar">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    <button onclick="toggleActionsMenu(event)" class="btn-nav-sidebar" data-tooltip="Menú de Acciones" id="actionsMenuBtn">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>

                    <!-- Menú Desplegable -->
                    <div class="actions-dropdown" id="actionsDropdown">
                        <div class="actions-dropdown-header">Exportar</div>
                        <a onclick="exportarPDFGlobal()" class="actions-dropdown-item">
                            <i class="fas fa-file-pdf"></i>
                            <span>Exportar a PDF</span>
                        </a>
                        <a onclick="exportarExcelGlobal()" class="actions-dropdown-item">
                            <i class="fas fa-file-excel"></i>
                            <span>Exportar a Excel</span>
                        </a>
                        <div class="actions-dropdown-divider"></div>
                        <div class="actions-dropdown-header">Acciones</div>
                        <a onclick="imprimirPagina()" class="actions-dropdown-item">
                            <i class="fas fa-print"></i>
                            <span>Imprimir Página</span>
                        </a>
                        <a onclick="toggleColumnasVisibilidad()" class="actions-dropdown-item">
                            <i class="fas fa-columns"></i>
                            <span>Mostrar/Ocultar Columnas</span>
                        </a>
                        <div class="actions-dropdown-divider"></div>
                        <a onclick="abrirConfiguracion()" class="actions-dropdown-item">
                            <i class="fas fa-cog"></i>
                            <span>Configuración</span>
                        </a>
                    </div>
                </div>

                <div class="sidebar-divider" style="margin-top: 0.5rem; margin-bottom: 0.75rem;"></div>

                <!-- DASHBOARD PRINCIPAL -->
                <a href="{{ url('/dashboard-gray') }}" class="sidebar-nav-item {{ request()->is('dashboard-gray') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-home"></i>
                    Dashboard Principal
                </a>

                <div class="sidebar-divider"></div>

                <!-- 💰 SISTEMA BANCARIO -->
                <a href="#" onclick="toggleSubmenu('sistema-bancario'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('auxiliar-gray*') || request()->is('bancos-gray*') || request()->is('cuentas-gray*') || request()->is('conciliaciones-gray*') || request()->is('flujo-proyecciones*') || request()->is('movimientos*') || request()->is('auxiliar-mejorado/create*') ? 'active' : '' }}">
                    <i class="fas fa-university"></i>
                    💰 Sistema Bancario
                    <span id="sistema-bancario-arrow" class="submenu-arrow {{ request()->is('auxiliar-gray*') || request()->is('bancos-gray*') || request()->is('cuentas-gray*') || request()->is('conciliaciones-gray*') || request()->is('flujo-proyecciones*') || request()->is('movimientos*') || request()->is('auxiliar-mejorado/create*') ? 'open' : 'closed' }}"></span>
                </a>

                <!-- Submenú de Sistema Bancario -->
                <div id="sistema-bancario-submenu" class="sidebar-submenu" style="display: {{ request()->is('auxiliar-gray*') || request()->is('bancos-gray*') || request()->is('cuentas-gray*') || request()->is('conciliaciones-gray*') || request()->is('flujo-proyecciones*') || request()->is('movimientos*') || request()->is('auxiliar-mejorado/create*') ? 'block' : 'none' }};">
                    <div>
                        <!-- Operaciones Bancarias -->
                        <div style="padding: 0.5rem 1rem; font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">
                            💰 Operaciones Bancarias
                        </div>

                        <!-- AUXILIAR BANCARIO CON SUBMENÚ -->
                        <a href="#" onclick="toggleSubmenu('auxiliar-bancario'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('auxiliar-gray*') || request()->is('movimientos/create*') || request()->is('auxiliar-mejorado/create*') ? 'active' : '' }}">
                            Auxiliar Bancario
                            <span id="auxiliar-bancario-arrow" class="submenu-arrow {{ request()->is('auxiliar-gray*') || request()->is('movimientos/create*') || request()->is('auxiliar-mejorado/create*') ? 'open' : 'closed' }}"></span>
                        </a>

                        <!-- Submenú de Auxiliar Bancario -->
                        <div id="auxiliar-bancario-submenu" class="sidebar-submenu" style="display: {{ request()->is('auxiliar-gray*') || request()->is('movimientos/create*') || request()->is('auxiliar-mejorado/create*') ? 'block' : 'none' }};">
                            <div>
                                <a href="{{ url('/auxiliar-gray') }}" class="sidebar-nav-item {{ request()->is('auxiliar-gray*') && !request()->is('movimientos/create*') && !request()->is('auxiliar-mejorado/create*') ? 'active' : '' }}">
                                    <i class="fas fa-table"></i>
                                    Ver Auxiliar
                                </a>

                                <!-- SUBPESTAÑA DORADA ESPECIAL -->
                                <a href="{{ url('/movimientos/create') }}" class="sidebar-nav-item golden-submenu {{ request()->is('movimientos/create*') ? 'active' : '' }}">
                                    <i class="fas fa-coins"></i>
                                    Agregar Movimiento
                                </a>

                                <!-- SUBPESTAÑA DORADA ESPECIAL - OPCIÓN 2 -->
                                <a href="{{ url('/auxiliar-mejorado/create') }}" class="sidebar-nav-item golden-submenu {{ request()->is('auxiliar-mejorado/create*') ? 'active' : '' }}">
                                    <i class="fas fa-plus-circle"></i>
                                    Nuevo Movimiento (Opción 2)
                                </a>
                            </div>
                        </div>

                        <a href="{{ url('/importar-auxiliar') }}" class="sidebar-nav-item {{ request()->is('importar-auxiliar*') ? 'active' : '' }}">
                            <i class="fas fa-file-import"></i>
                            Importar Auxiliar
                        </a>
                        <a href="{{ url('/bancos-gray') }}" class="sidebar-nav-item {{ request()->is('bancos-gray*') ? 'active' : '' }}">
                            <i class="fas fa-university"></i>
                            Bancos
                        </a>
                        <a href="{{ url('/cuentas-gray') }}" class="sidebar-nav-item {{ request()->is('cuentas-gray*') ? 'active' : '' }}">
                            <i class="fas fa-credit-card"></i>
                            Cuentas Bancarias
                        </a>
                        <a href="{{ url('/movimientos-gray') }}" class="sidebar-nav-item {{ request()->is('movimientos-gray*') ? 'active' : '' }}">
                            <i class="fas fa-exchange-alt"></i>
                            Movimientos
                        </a>
                        <a href="{{ url('/conciliaciones-gray') }}" class="sidebar-nav-item {{ request()->is('conciliaciones-gray*') ? 'active' : '' }}">
                            <i class="fas fa-check-circle"></i>
                            Conciliaciones
                        </a>
                        <a href="{{ url('/flujo-proyecciones') }}" class="sidebar-nav-item {{ request()->is('flujo-proyecciones*') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i>
                            Flujo y Proyecciones
                        </a>
                    </div>
                </div>

                <div class="sidebar-divider"></div>

                <!-- 💸 DEPÓSITOS Y GASTOS -->
                <a href="#" onclick="toggleSubmenu('depositos-gastos'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('depositos-gastos*') ? 'active' : '' }}">
                    <i class="fas fa-money-bill-wave"></i>
                    💸 Depósitos y Gastos
                    <span id="depositos-gastos-arrow" class="submenu-arrow {{ request()->is('depositos-gastos*') ? 'open' : 'closed' }}"></span>
                </a>

                <div id="depositos-gastos-submenu" class="sidebar-submenu" style="display: {{ request()->is('depositos-gastos*') ? 'block' : 'none' }};">
                    <div>
                        <a href="{{ url('/depositos-gastos/resumen') }}" class="sidebar-nav-item {{ request()->is('depositos-gastos/resumen') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i>
                            Resumen General
                        </a>
                        <a href="{{ url('/depositos-gastos/ingresos-por-recibir') }}" class="sidebar-nav-item {{ request()->is('depositos-gastos/ingresos-por-recibir*') ? 'active' : '' }}">
                            <i class="fas fa-hand-holding-usd"></i>
                            Ingresos por Recibir
                        </a>
                        <a href="{{ url('/depositos-gastos/pagos-por-realizar') }}" class="sidebar-nav-item {{ request()->is('depositos-gastos/pagos-por-realizar*') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice-dollar"></i>
                            Pagos por Realizar
                        </a>
                        <a href="{{ url('/depositos-gastos/sugerencias-ia') }}" class="sidebar-nav-item {{ request()->is('depositos-gastos/sugerencias-ia') ? 'active' : '' }}">
                            <i class="fas fa-brain"></i>
                            Sugerencias IA
                        </a>
                    </div>
                </div>


                <!-- 👥 CLIENTES Y SERVICIOS -->
                <a href="#" onclick="toggleSubmenu('clientes-servicios'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('clientes*') || request()->is('servicios*') || request()->is('portal-cliente*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    👥 Clientes y Servicios
                    <span id="clientes-servicios-arrow" class="submenu-arrow {{ request()->is('clientes*') || request()->is('servicios*') || request()->is('portal-cliente*') ? 'open' : 'closed' }}"></span>
                </a>

                <div id="clientes-servicios-submenu" class="sidebar-submenu" style="display: {{ request()->is('clientes*') || request()->is('servicios*') || request()->is('portal-cliente*') ? 'block' : 'none' }};">
                    <div>
                        <a href="{{ url('/clientes') }}" class="sidebar-nav-item {{ request()->is('clientes*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            Clientes
                        </a>
                        <a href="{{ url('/servicios') }}" class="sidebar-nav-item {{ request()->is('servicios*') ? 'active' : '' }}">
                            <i class="fas fa-concierge-bell"></i>
                            Servicios
                        </a>
                        <a href="{{ url('/portal-cliente/login') }}" class="sidebar-nav-item {{ request()->is('portal-cliente*') ? 'active' : '' }}">
                            <i class="fas fa-user-circle"></i>
                            Portal del Cliente
                        </a>
                    </div>
                </div>

                <div class="sidebar-divider"></div>

                <!-- 🏠 PROPIEDADES Y RENTAS -->
                <a href="#" onclick="toggleSubmenu('propiedades-rentas'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('propiedades*') || request()->is('inquilinos*') || request()->is('tareas*') || request()->is('rentas*') || request()->is('notas-icloud*') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    🏠 Propiedades y Rentas
                    <span id="propiedades-rentas-arrow" class="submenu-arrow {{ request()->is('propiedades*') || request()->is('inquilinos*') || request()->is('tareas*') || request()->is('rentas*') || request()->is('notas-icloud*') ? 'open' : 'closed' }}"></span>
                </a>

                <div id="propiedades-rentas-submenu" class="sidebar-submenu" style="display: {{ (request()->is('propiedades*') || request()->is('inquilinos*') || request()->is('tareas*') || request()->is('rentas*') || request()->is('notas-icloud*')) ? 'block' : 'none' }};">
                    <div>
                        <a href="{{ url('/rentas') }}" class="sidebar-nav-item {{ request()->is('rentas') && !request()->is('rentas/configuracion*') && !request()->is('rentas/gestion*') && !request()->is('rentas/adeudos*') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice-dollar"></i>
                            Gestión de Rentas
                        </a>
                        <a href="{{ url('/rentas/configuracion') }}" class="sidebar-nav-item {{ request()->is('rentas/configuracion*') ? 'active' : '' }}">
                            <i class="fas fa-cog"></i>
                            Configuración de Rentas
                        </a>
                        <a href="{{ url('/rentas/adeudos') }}" class="sidebar-nav-item {{ request()->is('rentas/adeudos*') ? 'active' : '' }}">
                            <i class="fas fa-exclamation-triangle"></i>
                            Adeudos
                        </a>
                        <a href="{{ url('/propiedades') }}" class="sidebar-nav-item {{ request()->is('propiedades*') ? 'active' : '' }}">
                            <i class="fas fa-building"></i>
                            Propiedades
                        </a>
                        <a href="{{ url('/inquilinos') }}" class="sidebar-nav-item {{ request()->is('inquilinos*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            Inquilinos
                        </a>
                        <a href="{{ url('/tareas') }}" class="sidebar-nav-item {{ request()->is('tareas*') ? 'active' : '' }}">
                            <i class="fas fa-tasks"></i>
                            Tareas
                        </a>
                        <a href="{{ url('/notas-icloud') }}" class="sidebar-nav-item {{ request()->is('notas-icloud*') ? 'active' : '' }}">
                            <i class="fas fa-sticky-note"></i>
                            Notas
                        </a>
                    </div>
                </div>

                <div class="sidebar-divider"></div>

                <!-- ⚠️ ADEUDOS CONSOLIDADOS -->
                <a href="{{ url('/adeudos') }}" class="sidebar-nav-item {{ request()->is('adeudos*') ? 'active' : '' }}">
                    <i class="fas fa-exclamation-circle"></i>
                    ⚠️ Adeudos Consolidados
                </a>

                <div class="sidebar-divider"></div>

                <!-- 📊 ADMINISTRACIÓN Y HONORARIOS -->
                <a href="#" onclick="toggleSubmenu('administracion'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('honorarios-administracion*') || request()->is('dashboard-honorarios*') ? 'active' : '' }}">
                    <i class="fas fa-percent"></i>
                    📊 Administración y Honorarios
                    <span id="administracion-arrow" class="submenu-arrow {{ request()->is('honorarios-administracion*') || request()->is('dashboard-honorarios*') ? 'open' : 'closed' }}"></span>
                </a>

                <div id="administracion-submenu" class="sidebar-submenu" style="display: {{ request()->is('honorarios-administracion*') || request()->is('dashboard-honorarios*') ? 'block' : 'none' }};">
                    <div>
                        <a href="{{ url('/dashboard-honorarios') }}" class="sidebar-nav-item {{ request()->is('dashboard-honorarios*') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie"></i>
                            Dashboard Honorarios
                        </a>
                        <a href="{{ url('/honorarios-administracion') }}" class="sidebar-nav-item {{ request()->is('honorarios-administracion') && !request()->is('dashboard-honorarios*') ? 'active' : '' }}">
                            <i class="fas fa-percent"></i>
                            Gestión de Honorarios
                        </a>
                        <a href="{{ url('/reportes/honorarios-administracion') }}" class="sidebar-nav-item {{ request()->is('reportes/honorarios-administracion*') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i>
                            Reportes
                        </a>
                    </div>
                </div>

                <div class="sidebar-divider"></div>

                <!-- 📈 REPORTES -->
                <a href="#" onclick="toggleSubmenu('reportes'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('reportes*') || request()->is('movimientos/trashed*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    📈 Reportes
                    <span id="reportes-arrow" class="submenu-arrow {{ request()->is('reportes*') || request()->is('movimientos/trashed*') ? 'open' : 'closed' }}"></span>
                </a>

                <div id="reportes-submenu" class="sidebar-submenu" style="display: {{ (request()->is('reportes*') || request()->is('movimientos/trashed*')) ? 'block' : 'none' }};">
                    <div>
                        <!-- Dashboard General -->
                        <a href="{{ url('/reportes') }}" class="sidebar-nav-item {{ request()->is('reportes') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar"></i>
                            Dashboard Reportes
                        </a>

                        <!-- Separador de categoría -->
                        <div style="padding: 0.5rem 1rem; font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 0.5rem;">
                            💰 Finanzas y Bancos
                        </div>

                        <a href="{{ url('/movimientos/trashed') }}" class="sidebar-nav-item {{ request()->is('movimientos/trashed*') ? 'active' : '' }}">
                            <i class="fas fa-trash-restore"></i>
                            Movimientos Eliminados
                        </a>
                        <a href="{{ url('/reportes/liquidaciones') }}" class="sidebar-nav-item {{ request()->is('reportes/liquidaciones*') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice-dollar"></i>
                            Liquidaciones
                        </a>
                        <a href="{{ url('/reportes/prestamo-socios') }}" class="sidebar-nav-item {{ request()->is('reportes/prestamo-socios*') ? 'active' : '' }}">
                            <i class="fas fa-handshake"></i>
                            Préstamo Socios
                        </a>

                        <!-- Separador de categoría -->
                        <div style="padding: 0.5rem 1rem; font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 0.5rem;">
                            🏠 Inmuebles y Rentas
                        </div>

                        <a href="{{ url('/reportes/honorarios-administracion') }}" class="sidebar-nav-item {{ request()->is('reportes/honorarios-administracion*') ? 'active' : '' }}">
                            <i class="fas fa-percent"></i>
                            % Gestión Honorarios
                        </a>
                    </div>
                </div>

                <div class="sidebar-divider"></div>

                <!-- 🧾 CONTABILIDAD Y FISCAL -->
                <a href="#" onclick="toggleSubmenu('contabilidad-fiscal'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('contabilidad*') || request()->is('sat*') ? 'active' : '' }}">
                    <i class="fas fa-calculator"></i>
                    🧾 Contabilidad y Fiscal
                    <span id="contabilidad-fiscal-arrow" class="submenu-arrow {{ request()->is('contabilidad*') || request()->is('sat*') ? 'open' : 'closed' }}"></span>
                </a>

                <div id="contabilidad-fiscal-submenu" class="sidebar-submenu" style="display: {{ request()->is('contabilidad*') || request()->is('sat*') ? 'block' : 'none' }};">
                    <div>
                        <a href="{{ url('/contabilidad/dashboard') }}" class="sidebar-nav-item {{ request()->is('contabilidad/dashboard') ? 'active' : '' }}">
                            <i class="fas fa-calculator"></i>
                            Dashboard Contable
                        </a>
                        <a href="{{ url('/contabilidad/balanza') }}" class="sidebar-nav-item {{ request()->is('contabilidad/balanza*') ? 'active' : '' }}">
                            <i class="fas fa-balance-scale"></i>
                            Balanza de Comprobación
                        </a>
                        <a href="{{ url('/contabilidad/polizas') }}" class="sidebar-nav-item {{ request()->is('contabilidad/polizas*') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice"></i>
                            Pólizas Contables
                        </a>
                        <a href="{{ url('/contabilidad/cuentas') }}" class="sidebar-nav-item {{ request()->is('contabilidad/cuentas*') ? 'active' : '' }}">
                            <i class="fas fa-list"></i>
                            Catálogo de Cuentas
                        </a>
                        <a href="{{ url('/sat/facturas') }}" class="sidebar-nav-item {{ request()->is('sat/facturas*') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i>
                            Facturas CFDI (SAT)
                        </a>
                        <a href="{{ url('/sat/certificados') }}" class="sidebar-nav-item {{ request()->is('sat/certificados*') ? 'active' : '' }}">
                            <i class="fas fa-certificate"></i>
                            Certificados SAT
                        </a>
                        <a href="{{ url('/sat/complementos-pago') }}" class="sidebar-nav-item {{ request()->is('sat/complementos-pago*') ? 'active' : '' }}">
                            <i class="fas fa-receipt"></i>
                            Complementos de Pago
                        </a>
                    </div>
                </div>

                <div class="sidebar-divider"></div>

                <!-- 🔗 INTEGRACIONES -->
                <a href="#" onclick="toggleSubmenu('integraciones'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('sistema-integrado*') || request()->is('mercadopago*') ? 'active' : '' }}">
                    <i class="fas fa-plug"></i>
                    🔗 Integraciones
                    <span id="integraciones-arrow" class="submenu-arrow {{ request()->is('sistema-integrado*') || request()->is('mercadopago*') ? 'open' : 'closed' }}"></span>
                </a>

                <div id="integraciones-submenu" class="sidebar-submenu" style="display: {{ request()->is('sistema-integrado*') || request()->is('mercadopago*') ? 'block' : 'none' }};">
                    <div>
                        <a href="{{ url('/sistema-integrado-gray') }}" class="sidebar-nav-item {{ request()->is('sistema-integrado-gray*') ? 'active' : '' }}">
                            <i class="fas fa-cogs"></i>
                            Sistema Integrado
                        </a>
                        <a href="{{ url('/sistema-integrado-pro') }}" class="sidebar-nav-item {{ request()->is('sistema-integrado-pro*') ? 'active' : '' }}">
                            <i class="fas fa-rocket"></i>
                            Sistema Integrado Pro
                        </a>

                        <!-- Separador de categoría -->
                        <div style="padding: 0.5rem 1rem; font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 0.5rem;">
                            💳 Pasarelas de Pago
                        </div>

                        <a href="{{ url('/mercadopago/dashboard') }}" class="sidebar-nav-item {{ request()->is('mercadopago/dashboard') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i>
                            Mercado Pago Dashboard
                        </a>
                        <a href="{{ url('/mercadopago/crear-link') }}" class="sidebar-nav-item {{ request()->is('mercadopago/crear-link*') ? 'active' : '' }}">
                            <i class="fas fa-link"></i>
                            Crear Link de Pago
                        </a>
                        <a href="{{ url('/mercadopago/pagos') }}" class="sidebar-nav-item {{ request()->is('mercadopago/pagos*') ? 'active' : '' }}">
                            <i class="fas fa-money-check-alt"></i>
                            Pagos Recibidos
                        </a>
                        <a href="{{ url('/mercadopago/configuracion') }}" class="sidebar-nav-item {{ request()->is('mercadopago/configuracion*') ? 'active' : '' }}">
                            <i class="fas fa-cog"></i>
                            Configuración MP
                        </a>
                    </div>
                </div>

                <div class="sidebar-divider"></div>

                <!-- ⚙️ CONFIGURACIÓN Y DATOS GENERALES -->
                <a href="#" onclick="toggleSubmenu('configuracion'); return false;" class="sidebar-nav-item has-submenu {{ request()->is('configuracion*') || request()->is('usuarios*') || request()->is('socios*') || request()->is('agua-generada*') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i>
                    ⚙️ Configuración y Datos
                    <span id="configuracion-arrow" class="submenu-arrow {{ request()->is('configuracion*') || request()->is('usuarios*') || request()->is('socios*') || request()->is('agua-generada*') ? 'open' : 'closed' }}"></span>
                </a>

                <div id="configuracion-submenu" class="sidebar-submenu" style="display: {{ request()->is('configuracion*') || request()->is('usuarios*') || request()->is('socios*') || request()->is('agua-generada*') ? 'block' : 'none' }};">
                    <div>
                        <a href="{{ url('/configuracion') }}" class="sidebar-nav-item {{ request()->is('configuracion') && !request()->is('usuarios*') ? 'active' : '' }}">
                            <i class="fas fa-sliders-h"></i>
                            Configuración General
                        </a>
                        <a href="{{ url('/usuarios') }}" class="sidebar-nav-item {{ request()->is('usuarios*') ? 'active' : '' }}">
                            <i class="fas fa-users-cog"></i>
                            Usuarios y Permisos
                        </a>
                        <a href="{{ url('/socios') }}" class="sidebar-nav-item {{ request()->is('socios*') ? 'active' : '' }}">
                            <i class="fas fa-handshake"></i>
                            Gestión de Socios
                        </a>
                        <a href="{{ url('/agua-generada') }}" class="sidebar-nav-item {{ request()->is('agua-generada*') ? 'active' : '' }}">
                            <i class="fas fa-tint"></i>
                            Agua Generada
                        </a>
                    </div>
                </div>

            </nav>
        </aside>

        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Botón de Regresar Global -->
        <button onclick="window.history.back()" class="btn-back-global" title="Regresar">
            <i class="fas fa-arrow-left"></i>
        </button>

        <!-- Main Content Area -->
        <main class="app-content">
            <!-- Page Header -->
            @isset($header)
                <div class="content-header">
                    <h1>{{ $header }}</h1>
                </div>
            @endisset

            <!-- Page Content -->
            <div class="content-body">
                @yield('content')
                {{ $slot ?? '' }}
            </div>
        </main>
    </div>

    <!-- Theme Manager Script -->
    <script>
        // Function to toggle submenus
        function toggleSubmenu(menuName) {
            const submenu = document.getElementById(menuName + '-submenu');
            const arrow = document.getElementById(menuName + '-arrow');

            if (submenu.style.display === 'none' || submenu.style.display === '') {
                submenu.style.display = 'block';
                arrow.classList.remove('closed');
                arrow.classList.add('open');

                // Save state to localStorage
                localStorage.setItem('submenu-' + menuName, 'open');
            } else {
                submenu.style.display = 'none';
                arrow.classList.remove('open');
                arrow.classList.add('closed');

                // Save state to localStorage
                localStorage.setItem('submenu-' + menuName, 'closed');
            }
        }
        
        // Restore submenu states on page load
        document.addEventListener('DOMContentLoaded', function() {
            const reportesState = localStorage.getItem('submenu-reportes');
            
            // Only restore state if not on a page that should show the submenu
            if (reportesState === 'closed' && !window.location.href.includes('reportes') && !window.location.href.includes('movimientos-gray')) {
                const submenu = document.getElementById('reportes-submenu');
                const arrow = document.getElementById('reportes-arrow');
                if (submenu && arrow) {
                    submenu.style.display = 'none';
                    arrow.style.transform = 'rotate(0deg)';
                }
            }
        });
        
        // Simple theme manager for gray themes
        class GrayThemeManager {
            constructor() {
                this.themes = [
                    'chanel-gray',
                    'gucci-gray', 
                    'steel-gray',
                    'charcoal',
                    'platinum',
                    'slate',
                    'coffee-beige',
                    'golden',
                    'light-blue',
                    'navy-blue'
                ];
                
                this.currentTheme = this.loadTheme();
                this.init();
            }

            init() {
                this.applyTheme(this.currentTheme);
                
                const selector = document.getElementById('theme-selector');
                if (selector) {
                    selector.value = this.currentTheme;
                    selector.addEventListener('change', (e) => {
                        this.switchTheme(e.target.value);
                    });
                }
            }

            loadTheme() {
                return localStorage.getItem('gray-theme') || 'chanel-gray';
            }

            saveTheme(theme) {
                localStorage.setItem('gray-theme', theme);
                this.currentTheme = theme;
            }

            applyTheme(theme) {
                document.documentElement.setAttribute('data-theme', theme);
                this.currentTheme = theme;
            }

            switchTheme(theme) {
                this.applyTheme(theme);
                this.saveTheme(theme);
            }
        }

        // Initialize theme manager when DOM is ready
        document.addEventListener('DOMContentLoaded', () => {
            window.grayThemeManager = new GrayThemeManager();
        });
    </script>

    <!-- Sistema Global de Formato Contable -->
    <script src="{{ asset('js/accounting-format.js') }}"></script>

    <!-- Sistema Global de Acciones para Tablas -->
    <script src="{{ asset('js/table-actions.js') }}"></script>

    <!-- Table Enhancements JS -->
    <script src="{{ asset('js/table-enhancements.js') }}"></script>

    <!-- Sistema Universal de Totales Automáticos -->
    <script src="{{ asset('js/table-totals-auto.js') }}"></script>

    <!-- Sistema Universal de Edición Inline -->
    <script src="{{ asset('js/inline-edit-system.js') }}"></script>

    @stack('scripts')
    
    <!-- Global Search -->
    <div id="global-search" class="search-overlay" style="display: none;">
        <div class="search-container-global">
            <div class="search-header">
                <i class="fas fa-search"></i>
                <input type="text" id="global-search-input" placeholder="Buscar en todo el sistema..." autofocus>
                <button onclick="closeGlobalSearch()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="search-results" id="search-results">
                <div class="search-category">
                    <h4>Búsquedas Recientes</h4>
                    <div class="search-item">
                        <i class="fas fa-clock"></i>
                        <span>Movimientos del mes</span>
                    </div>
                    <div class="search-item">
                        <i class="fas fa-clock"></i>
                        <span>Reportes de flujo</span>
                    </div>
                </div>
                <div class="search-category">
                    <h4>Acciones Rápidas</h4>
                    <div class="search-item" onclick="window.location.href='/movimientos-gray'">
                        <i class="fas fa-plus"></i>
                        <span>Crear nuevo movimiento</span>
                    </div>
                    <div class="search-item" onclick="window.location.href='/cuentas-gray'">
                        <i class="fas fa-credit-card"></i>
                        <span>Agregar cuenta bancaria</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    /* Global Search Styles */
    .search-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 11, 14, 0.9);
        backdrop-filter: blur(10px);
        z-index: 10000;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding-top: 10vh;
    }
    
    .search-container-global {
        background: var(--dark-bg-secondary);
        border: 1px solid var(--dark-border-medium);
        border-radius: 16px;
        width: 90%;
        max-width: 600px;
        box-shadow: var(--dark-shadow-xl);
        overflow: hidden;
    }
    
    .search-header {
        display: flex;
        align-items: center;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--dark-border-light);
        gap: 1rem;
    }
    
    .search-header i.fa-search {
        color: var(--dark-text-muted);
        font-size: 1.125rem;
    }
    
    .search-header input {
        flex: 1;
        background: none;
        border: none;
        color: var(--dark-text-primary);
        font-size: 1.125rem;
        outline: none;
    }
    
    .search-header input::placeholder {
        color: var(--dark-text-muted);
    }
    
    .search-header button {
        background: none;
        border: none;
        color: var(--dark-text-muted);
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .search-header button:hover {
        background: var(--dark-glass-hover);
        color: var(--dark-text-primary);
    }
    
    .search-results {
        max-height: 400px;
        overflow-y: auto;
        padding: 1rem;
    }
    
    .search-category {
        margin-bottom: 1.5rem;
    }
    
    .search-category:last-child {
        margin-bottom: 0;
    }
    
    .search-category h4 {
        color: var(--dark-text-muted);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.75rem;
        padding: 0 0.5rem;
    }
    
    .search-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--dark-text-secondary);
    }
    
    .search-item:hover {
        background: var(--dark-glass-hover);
        color: var(--dark-text-primary);
    }
    
    .search-item i {
        color: var(--dark-accent-primary);
        width: 16px;
    }
    
    /* Help Button Hover Effects */
    .help-btn:hover {
        background: rgba(255,255,255,0.1) !important;
        border-color: var(--accent-color) !important;
        color: var(--accent-color) !important;
    }
    
    /* ============================================
       ESTILOS MEJORADOS PARA PESTAÑAS PRINCIPALES
       ============================================ */

    /* Auxiliar Bancario Tab Styles */
    .auxiliar-bancario-tab {
        transition: all 0.3s ease !important;
    }

    .auxiliar-bancario-tab:hover {
        transform: translateX(4px) !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2) !important;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.12)) !important;
    }

    .auxiliar-bancario-tab.active {
        background: linear-gradient(135deg, #ffffff, #f0f4f8) !important;
        border-left: 6px solid var(--accent) !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.5) !important;
        transform: translateX(2px) !important;
    }

    .auxiliar-bancario-tab.active span {
        color: #1a1a1a !important;
        font-weight: 800 !important;
        text-shadow: none !important;
    }

    .auxiliar-bancario-tab.active i {
        color: var(--accent) !important;
        filter: drop-shadow(0 0 8px var(--accent)) !important;
        transform: scale(1.1) !important;
        display: inline-block;
    }

    .auxiliar-bancario-tab.active .selection-indicator-auxiliar {
        opacity: 1 !important;
        animation: glow-pulse 2s infinite !important;
    }

    /* Nuevo Movimiento Tab Special Styles */
    .nuevo-movimiento-tab {
        transition: all 0.3s ease !important;
    }

    .nuevo-movimiento-tab:hover {
        transform: translateY(-2px) translateX(2px) !important;
        box-shadow: 0 4px 12px rgba(96, 165, 250, 0.3) !important;
        background: rgba(255, 255, 255, 0.25) !important;
        border-left: 3px solid #60a5fa !important;
    }

    .nuevo-movimiento-tab.active {
        background: #ffffff !important;
        color: #1a1a1a !important;
        border-left: 4px solid #3b82f6 !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.8) !important;
        transform: translateX(2px) !important;
        font-weight: 700 !important;
    }

    .nuevo-movimiento-tab.active i {
        color: #1e40af !important;
        filter: drop-shadow(0 0 4px rgba(30, 64, 175, 0.5)) !important;
        transform: scale(1.15) !important;
        display: inline-block;
    }

    .nuevo-movimiento-tab.active .selection-indicator-nuevo {
        opacity: 1 !important;
        background: #3b82f6 !important;
        animation: glow-pulse-blue 2s infinite !important;
    }

    /* Glow Pulse Animations */
    @keyframes glow-pulse {
        0% {
            box-shadow: 0 0 10px var(--accent);
            opacity: 1;
        }
        50% {
            box-shadow: 0 0 20px var(--accent), 0 0 30px var(--accent);
            opacity: 1;
        }
        100% {
            box-shadow: 0 0 10px var(--accent);
            opacity: 1;
        }
    }

    @keyframes glow-pulse-white {
        0% {
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
            opacity: 1;
        }
        50% {
            box-shadow: 0 0 16px rgba(255, 255, 255, 1), 0 0 24px rgba(255, 255, 255, 0.8);
            opacity: 1;
        }
        100% {
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
            opacity: 1;
        }
    }

    @keyframes glow-pulse-blue {
        0% {
            box-shadow: 0 0 8px rgba(59, 130, 246, 0.8);
            opacity: 1;
        }
        50% {
            box-shadow: 0 0 16px rgba(59, 130, 246, 1), 0 0 24px rgba(59, 130, 246, 0.8);
            opacity: 1;
        }
        100% {
            box-shadow: 0 0 8px rgba(59, 130, 246, 0.8);
            opacity: 1;
        }
    }

    /* Subtle pulse animation for inactive buttons */
    @keyframes pulse-border {
        0% { box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 0 0 0 rgba(96, 165, 250, 0.7); }
        70% { box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 0 0 4px rgba(96, 165, 250, 0); }
        100% { box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 0 0 0 rgba(96, 165, 250, 0); }
    }

    .nuevo-movimiento-tab:not(.active) {
        animation: pulse-border 4s infinite;
    }

    /* Nuevo Sistema de Rentas Tab Styles */
    .sidebar-nav-item[href*="/rentas"] {
        transition: all 0.3s ease !important;
    }

    .sidebar-nav-item[href*="/rentas"]:hover {
        transform: translateX(4px) !important;
        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3) !important;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.3), rgba(16, 185, 129, 0.15)) !important;
    }

    .sidebar-nav-item[href*="/rentas"].active {
        background: linear-gradient(135deg, #ffffff, #f0fdf4) !important;
        border-left: 6px solid #10b981 !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.5) !important;
        transform: translateX(2px) !important;
    }

    .sidebar-nav-item[href*="/rentas"].active span {
        color: #1a1a1a !important;
        font-weight: 800 !important;
        text-shadow: none !important;
    }

    .sidebar-nav-item[href*="/rentas"].active i {
        color: #10b981 !important;
        filter: drop-shadow(0 0 8px #10b981) !important;
        transform: scale(1.1) !important;
        display: inline-block;
    }

    /* Glow pulse para rentas */
    @keyframes glow-pulse-green {
        0% {
            box-shadow: 0 0 10px #10b981;
            opacity: 1;
        }
        50% {
            box-shadow: 0 0 20px #10b981, 0 0 30px #10b981;
            opacity: 1;
        }
        100% {
            box-shadow: 0 0 10px #10b981;
            opacity: 1;
        }
    }
    </style>
    
    <script>
    // Global Search Functions
    function openGlobalSearch() {
        document.getElementById('global-search').style.display = 'flex';
        document.getElementById('global-search-input').focus();
    }
    
    function closeGlobalSearch() {
        document.getElementById('global-search').style.display = 'none';
    }
    
    // Global Keyboard Shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+/ or Cmd+/ for global search
        if ((e.ctrlKey || e.metaKey) && e.key === '/') {
            e.preventDefault();
            openGlobalSearch();
        }
        
        // Escape to close search
        if (e.key === 'Escape' && document.getElementById('global-search').style.display === 'flex') {
            closeGlobalSearch();
        }
        
    });
    
    // Enhanced Theme Manager with Dark Mode Support
    class EnhancedThemeManager extends GrayThemeManager {
        constructor() {
            super();
            this.themes.push('dark');
        }
        
        applyTheme(theme) {
            super.applyTheme(theme);
            
            // Apply dark mode specific styles
            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.body.classList.add('dark-mode');
                
                // Update meta theme color for mobile browsers
                const metaThemeColor = document.querySelector('meta[name="theme-color"]');
                if (metaThemeColor) {
                    metaThemeColor.setAttribute('content', '#0a0b0e');
                }
                
                // Apply smooth transitions to all elements
                if (!document.querySelector('#dark-mode-transitions')) {
                    const style = document.createElement('style');
                    style.id = 'dark-mode-transitions';
                    style.textContent = `
                        * {
                            transition: background-color 0.3s ease, 
                                       border-color 0.3s ease, 
                                       color 0.3s ease,
                                       box-shadow 0.3s ease !important;
                        }
                    `;
                    document.head.appendChild(style);
                }
            } else {
                document.body.classList.remove('dark-mode');
                const metaThemeColor = document.querySelector('meta[name="theme-color"]');
                if (metaThemeColor) {
                    metaThemeColor.setAttribute('content', '#1a1a1a');
                }
            }
        }
    }
    
    // Replace the existing theme manager
    document.addEventListener('DOMContentLoaded', () => {
        window.grayThemeManager = new EnhancedThemeManager();
        
        // Auto-detect user preference for dark mode
        if (!localStorage.getItem('gray-theme')) {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (prefersDark) {
                window.grayThemeManager.switchTheme('dark');
            }
        }
        
        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('gray-theme')) {
                const theme = e.matches ? 'dark' : 'chanel-gray';
                window.grayThemeManager.switchTheme(theme);
            }
        });
    });
    
    // Performance optimizations
    document.addEventListener('DOMContentLoaded', function() {
        // Lazy load animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '50px'
        };
        
        const animationObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-modern');
                    animationObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        // Observe all cards for animation
        document.querySelectorAll('.gray-card, .modern-card').forEach(card => {
            animationObserver.observe(card);
        });
        
        // Preload critical resources
        const preloadLinks = [
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
            'https://cdn.jsdelivr.net/npm/chart.js'
        ];
        
        preloadLinks.forEach(href => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'style';
            link.href = href;
            document.head.appendChild(link);
        });
    });

    // Función para toggle menú de acciones
    function toggleActionsMenu(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('actionsDropdown');
        dropdown.classList.toggle('show');
    }

    // Cerrar dropdown al hacer click fuera
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('actionsDropdown');
        const button = document.getElementById('actionsMenuBtn');
        if (dropdown && !dropdown.contains(event.target) && event.target !== button) {
            dropdown.classList.remove('show');
        }
    });

    // Funciones de acciones globales
    function exportarPDFGlobal() {
        document.getElementById('actionsDropdown').classList.remove('show');
        // Verificar si existe función específica de exportar PDF en la página
        if (typeof exportarPDF === 'function') {
            exportarPDF();
        } else {
            window.print();
        }
    }

    function exportarExcelGlobal() {
        document.getElementById('actionsDropdown').classList.remove('show');
        // Verificar si existe función específica de exportar Excel en la página
        if (typeof exportarExcel === 'function') {
            exportarExcel();
        } else {
            alert('La exportación a Excel no está disponible en esta página.');
        }
    }

    function imprimirPagina() {
        document.getElementById('actionsDropdown').classList.remove('show');
        window.print();
    }

    function toggleColumnasVisibilidad() {
        document.getElementById('actionsDropdown').classList.remove('show');
        // Verificar si existe función específica en la página
        if (typeof toggleColumnsPanel === 'function') {
            toggleColumnsPanel();
        } else {
            alert('Las opciones de columnas están disponibles en las páginas de reporte.');
        }
    }

    function abrirConfiguracion() {
        document.getElementById('actionsDropdown').classList.remove('show');
        // Redirigir a configuración o mostrar modal
        if (confirm('¿Desea ir a la página de configuración?')) {
            window.location.href = '/configuracion';
        }
    }

    // ========================================
    // SISTEMA GLOBAL DE CIERRE DE MODALES
    // ========================================

    /**
     * Detecta y cierra modales cuando:
     * 1. Se presiona la tecla ESC
     * 2. Se hace click fuera del contenido del modal
     */
    (function() {
        console.log('🔧 Sistema global de cierre de modales inicializado');

        // Función para encontrar y cerrar modales visibles
        function cerrarModalesVisibles() {
            // Selectores comunes de modales
            const selectoresModales = [
                '.modal-overlay[style*="display: flex"]',
                '.modal-overlay[style*="display: block"]',
                '.modal[style*="display: flex"]',
                '.modal[style*="display: block"]',
                '[id*="modal"][style*="display: flex"]',
                '[id*="modal"][style*="display: block"]',
                '[id*="Modal"][style*="display: flex"]',
                '[id*="Modal"][style*="display: block"]'
            ];

            let modalCerrado = false;

            selectoresModales.forEach(selector => {
                const modales = document.querySelectorAll(selector);
                modales.forEach(modal => {
                    // Verificar que el modal esté realmente visible
                    if (modal.style.display === 'flex' || modal.style.display === 'block') {
                        modal.style.display = 'none';
                        modalCerrado = true;
                        console.log('✅ Modal cerrado:', modal.id || modal.className);

                        // Restaurar scroll del body si estaba bloqueado
                        document.body.style.overflow = '';
                    }
                });
            });

            return modalCerrado;
        }

        // 1. CERRAR CON TECLA ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                const cerrado = cerrarModalesVisibles();
                if (cerrado) {
                    console.log('🔑 Modal cerrado con tecla ESC');
                }
            }
        });

        // 2. CERRAR AL HACER CLICK FUERA DEL MODAL
        document.addEventListener('click', function(e) {
            // Buscar todos los overlays de modales visibles
            const overlays = document.querySelectorAll(
                '.modal-overlay[style*="display: flex"], ' +
                '.modal-overlay[style*="display: block"]'
            );

            overlays.forEach(overlay => {
                // Verificar si el click fue directamente en el overlay (no en su contenido)
                if (e.target === overlay) {
                    // Buscar el contenido del modal dentro del overlay
                    const modalContent = overlay.querySelector(
                        '.modal-content, ' +
                        '.modal-body, ' +
                        '[class*="modal"][class*="content"]'
                    );

                    // Si existe el contenido y el click no fue en él, cerrar modal
                    if (modalContent && !modalContent.contains(e.target)) {
                        overlay.style.display = 'none';
                        document.body.style.overflow = '';
                        console.log('🖱️ Modal cerrado con click fuera');
                    } else if (!modalContent) {
                        // Si no hay contenido específico, cerrar directamente
                        overlay.style.display = 'none';
                        document.body.style.overflow = '';
                        console.log('🖱️ Modal cerrado con click fuera (sin contenido)');
                    }
                }
            });
        });

        // 3. OBSERVADOR PARA DETECTAR NUEVOS MODALES DINÁMICOS
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList') {
                    mutation.addedNodes.forEach(function(node) {
                        // Si se agrega un nuevo modal
                        if (node.nodeType === 1 &&
                            (node.classList &&
                             (node.classList.contains('modal-overlay') ||
                              node.classList.contains('modal') ||
                              node.id && (node.id.toLowerCase().includes('modal'))))) {
                            console.log('🆕 Nuevo modal detectado:', node.id || node.className);
                        }
                    });
                }
            });
        });

        // Observar cambios en el body
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });

        console.log('✅ Sistema de cierre de modales listo (ESC + Click fuera)');
    })();

    // ========================================
    // SCROLL AUTOMÁTICO A LA PESTAÑA ACTIVA
    // ========================================

    /**
     * Sistema para hacer scroll automáticamente a la pestaña activa
     * y mantenerla visible en la parte superior del sidebar
     */
    (function() {
        console.log('🔧 Sistema de scroll automático a pestaña activa inicializado');

        const sidebar = document.getElementById('sidebar');

        // Scroll a la pestaña activa al cargar la página
        window.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                const activeLink = sidebar.querySelector('a.sidebar-nav-item.active');
                if (activeLink) {
                    // Hacer scroll para que la pestaña activa esté visible en la parte superior
                    const sidebarTop = sidebar.getBoundingClientRect().top;
                    const linkTop = activeLink.getBoundingClientRect().top;
                    const offset = linkTop - sidebarTop - 20; // 20px de margen superior

                    sidebar.scrollTo({
                        top: sidebar.scrollTop + offset,
                        behavior: 'smooth'
                    });

                    console.log('📜 Scroll a pestaña activa:', activeLink.textContent.trim());
                }
            }, 100);
        });

        // También al hacer load completo por si hay retrasos
        window.addEventListener('load', function() {
            setTimeout(() => {
                const activeLink = sidebar.querySelector('a.sidebar-nav-item.active');
                if (activeLink) {
                    const sidebarTop = sidebar.getBoundingClientRect().top;
                    const linkTop = activeLink.getBoundingClientRect().top;
                    const offset = linkTop - sidebarTop - 20;

                    if (Math.abs(offset) > 10) { // Solo hacer scroll si no está ya visible
                        sidebar.scrollTo({
                            top: sidebar.scrollTop + offset,
                            behavior: 'smooth'
                        });
                    }
                }
            }, 100);
        });

        console.log('✅ Sistema de scroll automático a pestaña activa listo');
    })();

    // ========================================
    // BOTÓN FLOTANTE (FAB) - Acciones Rápidas
    // ========================================

    function toggleFABMenu() {
        const fabMenu = document.getElementById('fab-menu');
        const fabButton = document.getElementById('fab-button');

        if (fabMenu.classList.contains('show')) {
            fabMenu.classList.remove('show');
            fabButton.classList.remove('active');
        } else {
            fabMenu.classList.add('show');
            fabButton.classList.add('active');
        }
    }

    // Cerrar menú FAB al hacer click fuera
    document.addEventListener('click', function(event) {
        const fabContainer = document.getElementById('fab-container');
        const fabMenu = document.getElementById('fab-menu');
        const fabButton = document.getElementById('fab-button');

        if (fabContainer && !fabContainer.contains(event.target)) {
            fabMenu.classList.remove('show');
            fabButton.classList.remove('active');
        }
    });

    // Funciones de acciones rápidas del FAB
    function irAuxiliarBancario() {
        window.location.href = '/auxiliar-gray';
    }

    function nuevoMovimientoFast() {
        // Redirigir al formulario con parámetro fast
        window.location.href = '/movimientos/create?mode=fast';
    }

    function nuevoMovimientoNormal() {
        // Redirigir al formulario normal
        window.location.href = '/movimientos/create';
    }

    </script>

    <!-- Botón Flotante (FAB) -->
    <div id="fab-container" style="position: fixed; bottom: 2rem; right: 2rem; z-index: 9999;">
        <!-- Menú de opciones -->
        <div id="fab-menu" class="fab-menu">
            <div class="fab-menu-item" onclick="irAuxiliarBancario()">
                <div class="fab-menu-icon" style="background: linear-gradient(135deg, var(--accent), #2563eb);">
                    <i class="fas fa-book"></i>
                </div>
                <span class="fab-menu-label">Auxiliar Bancario</span>
            </div>
            <div class="fab-menu-item" onclick="nuevoMovimientoFast()">
                <div class="fab-menu-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="fas fa-bolt"></i>
                </div>
                <span class="fab-menu-label">Movimiento Fast</span>
            </div>
            <div class="fab-menu-item" onclick="nuevoMovimientoNormal()">
                <div class="fab-menu-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                    <i class="fas fa-edit"></i>
                </div>
                <span class="fab-menu-label">Movimiento Normal</span>
            </div>
        </div>

        <!-- Botón principal -->
        <button id="fab-button" onclick="toggleFABMenu()" class="fab-main-button" title="Acciones Rápidas">
            <i class="fas fa-coins"></i>
        </button>
    </div>

    <style>
    /* ============================================
       BOTÓN FLOTANTE (FAB) - ESTILOS
       ============================================ */

    .fab-main-button {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border: none;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4), 0 8px 24px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        z-index: 10001;
    }

    .fab-main-button i {
        color: white;
        font-size: 1.75rem;
        transition: transform 0.3s ease;
    }

    .fab-main-button:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.5), 0 12px 32px rgba(0, 0, 0, 0.3);
    }

    .fab-main-button.active {
        transform: scale(1) rotate(135deg);
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .fab-main-button.active i {
        transform: rotate(-135deg);
    }

    /* Menú FAB */
    .fab-menu {
        position: absolute;
        bottom: 80px;
        right: 0;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .fab-menu.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .fab-menu-item {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 1rem;
        cursor: pointer;
        animation: fadeInUp 0.3s ease forwards;
        opacity: 0;
    }

    .fab-menu.show .fab-menu-item:nth-child(1) {
        animation-delay: 0.05s;
    }

    .fab-menu.show .fab-menu-item:nth-child(2) {
        animation-delay: 0.1s;
    }

    .fab-menu.show .fab-menu-item:nth-child(3) {
        animation-delay: 0.15s;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fab-menu-label {
        background: rgba(0, 0, 0, 0.85);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(10px);
        transition: all 0.2s ease;
    }

    .fab-menu-item:hover .fab-menu-label {
        background: rgba(0, 0, 0, 0.95);
        transform: translateX(-4px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }

    .fab-menu-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .fab-menu-icon i {
        color: white;
        font-size: 1.25rem;
    }

    .fab-menu-item:hover .fab-menu-icon {
        transform: scale(1.15) rotate(5deg);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    /* Animación de pulso sutil en el botón principal */
    @keyframes fab-pulse {
        0% {
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4), 0 8px 24px rgba(0, 0, 0, 0.2), 0 0 0 0 rgba(59, 130, 246, 0.7);
        }
        70% {
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4), 0 8px 24px rgba(0, 0, 0, 0.2), 0 0 0 10px rgba(59, 130, 246, 0);
        }
        100% {
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4), 0 8px 24px rgba(0, 0, 0, 0.2), 0 0 0 0 rgba(59, 130, 246, 0);
        }
    }

    .fab-main-button {
        animation: fab-pulse 3s infinite;
    }

    .fab-main-button:hover,
    .fab-main-button.active {
        animation: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        #fab-container {
            bottom: 1.5rem;
            right: 1.5rem;
        }

        .fab-main-button {
            width: 56px;
            height: 56px;
        }

        .fab-main-button i {
            font-size: 1.5rem;
        }

        .fab-menu-icon {
            width: 44px;
            height: 44px;
        }

        .fab-menu-label {
            font-size: 0.8125rem;
            padding: 0.4rem 0.875rem;
        }
    }

    /* Ocultar en impresión */
    @media print {
        #fab-container {
            display: none !important;
        }
    }
    </style>
</body>
</html>