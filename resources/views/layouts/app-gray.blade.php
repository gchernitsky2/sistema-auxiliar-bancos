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
                <a href="{{ url('/dashboard-gray') }}" class="sidebar-nav-item {{ request()->is('dashboard-gray') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-home"></i>
                    Dashboard
                    <span class="new-feature-dot" title="Estadísticas compactas"></span>
                </a>

                <a href="{{ url('/dashboard-new') }}" class="sidebar-nav-item {{ request()->is('dashboard-new') ? 'active' : '' }}" style="margin: 0.5rem 1rem; border: 2px solid #10b981; background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05)); color: #10b981 !important; font-weight: 600; border-radius: 12px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2); position: relative; overflow: hidden;">
                    <i class="fas fa-chart-line" style="color: #10b981;"></i>
                    🚀 Dashboard Completo
                    <!-- Indicador de selección -->
                    <div class="selection-indicator" style="position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 4px; height: 60%; background: #10b981; border-radius: 0 2px 2px 0; opacity: {{ request()->is('dashboard-new') ? '1' : '0' }}; transition: opacity 0.3s ease;"></div>
                    <span class="new-feature-dot" title="Incluye adeudos, rentas, tareas y más" style="background: #10b981; box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.3);"></span>
                </a>

                <div class="sidebar-divider"></div>

                <a href="{{ url('/auxiliar-gray') }}" class="sidebar-nav-item {{ request()->is('auxiliar-gray*') && !request()->is('movimientos/create*') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-book"></i>
                    Auxiliar Bancario
                    <span class="new-feature-dot" title="Nueva función"></span>
                </a>
                
                <a href="{{ url('/movimientos/create') }}" class="sidebar-nav-item {{ request()->is('movimientos/create*') ? 'active' : '' }}" style="margin: 0.5rem 1rem; border: 2px solid var(--accent); background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(248, 250, 252, 0.95)); color: var(--accent) !important; font-weight: 600; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); position: relative; overflow: hidden;">
                    <i class="fas fa-plus-circle" style="color: var(--accent);"></i>
                    ✨ Nuevo Movimiento
                    <!-- Indicador de selección -->
                    <div class="selection-indicator" style="position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 4px; height: 60%; background: var(--accent); border-radius: 0 2px 2px 0; opacity: {{ request()->is('movimientos/create*') ? '1' : '0' }}; transition: opacity 0.3s ease;"></div>
                </a>
                
                <div class="sidebar-divider"></div>
                
                <a href="{{ url('/bancos-gray') }}" class="sidebar-nav-item {{ request()->is('bancos-gray*') ? 'active' : '' }}">
                    <i class="fas fa-building"></i>
                    Bancos
                </a>
                
                <div class="sidebar-divider"></div>
                
                <a href="{{ url('/cuentas-gray') }}" class="sidebar-nav-item {{ request()->is('cuentas-gray*') ? 'active' : '' }}">
                    <i class="fas fa-wallet"></i>
                    Cuentas Bancarias
                </a>
                
                <div class="sidebar-divider"></div>
                
                <a href="{{ url('/pagos-gray') }}" class="sidebar-nav-item {{ request()->is('pagos-gray*') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-calendar-check"></i>
                    Pagos por Realizar
                    <span class="new-feature-dot" title="Nueva función"></span>
                </a>
                
                <div class="sidebar-divider"></div>
                
                <a href="javascript:void(0)" onclick="toggleSubmenu('reportes')" class="sidebar-nav-item {{ request()->is('reportes*') || request()->is('movimientos-gray*') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-chart-pie"></i>
                    Reportes
                    <i class="fas fa-chevron-down submenu-arrow" id="reportes-arrow" style="position: absolute; right: 1rem; transition: transform 0.3s; transform: {{ (request()->is('reportes*') || request()->is('movimientos-gray*')) ? 'rotate(180deg)' : 'rotate(0deg)' }};"></i>
                </a>
                
                <!-- Sub-menu for Reportes -->
                <div id="reportes-submenu" class="sidebar-submenu" style="display: {{ (request()->is('reportes*') || request()->is('movimientos-gray*')) ? 'block' : 'none' }}; overflow: hidden; transition: all 0.3s;">
                    <div style="margin-left: 1.5rem; border-left: 2px solid var(--accent-color);">
                        <a href="{{ url('/reportes') }}" class="sidebar-nav-item {{ request()->is('reportes') ? 'active' : '' }}" style="padding-left: 1rem;">
                            <i class="fas fa-chart-bar" style="font-size: 0.875rem;"></i>
                            Dashboard Reportes
                        </a>
                        <a href="{{ url('/movimientos-gray') }}" class="sidebar-nav-item {{ request()->is('movimientos-gray*') ? 'active' : '' }}" style="padding-left: 1rem;">
                            <i class="fas fa-exchange-alt" style="font-size: 0.875rem;"></i>
                            Movimientos
                        </a>
                    </div>
                </div>
                
                <div class="sidebar-divider"></div>
                
                <a href="{{ url('/flujo-proyecciones') }}" class="sidebar-nav-item {{ request()->is('flujo-proyecciones*') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-chart-line"></i>
                    Flujo y Proyecciones
                    <span class="new-feature-dot" title="Nueva función"></span>
                </a>
                
                <div class="sidebar-divider"></div>
                
                <a href="{{ url('/tipos-movimiento-gray') }}" class="sidebar-nav-item {{ request()->is('tipos-movimiento-gray*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i>
                    Tipos de Movimiento
                </a>
                
                <div class="sidebar-divider"></div>
                
                <a href="{{ url('/conciliaciones-gray') }}" class="sidebar-nav-item {{ request()->is('conciliaciones-gray*') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-check-circle"></i>
                    Conciliaciones
                    <span class="new-feature-dot" title="Matching automático"></span>
                </a>
                
                <div class="sidebar-divider"></div>
                
                <a href="{{ url('/sistema-integrado-gray') }}" class="sidebar-nav-item {{ request()->is('sistema-integrado-gray*') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-cogs"></i>
                    Sistema Integrado
                    <span class="new-feature-dot" title="APIs y Webhooks"></span>
                </a>
                
                <div class="sidebar-divider"></div>
                
                <a href="{{ url('/sistema-integrado-pro') }}" class="sidebar-nav-item {{ request()->is('sistema-integrado-pro*') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-rocket"></i>
                    💰 Sistema Integrado Pro
                    <span class="new-feature-dot" title="Nueva función"></span>
                </a>

                <div class="sidebar-divider"></div>

                <!-- Property Management Section -->
                <a href="javascript:void(0)" onclick="toggleSubmenu('property')" class="sidebar-nav-item {{ request()->is('propiedades*') || request()->is('inquilinos*') || request()->is('tareas*') ? 'active' : '' }}" style="position: relative;">
                    <i class="fas fa-home"></i>
                    Property Management
                    <i class="fas fa-chevron-down submenu-arrow" id="property-arrow" style="position: absolute; right: 1rem; transition: transform 0.3s; transform: {{ (request()->is('propiedades*') || request()->is('inquilinos*') || request()->is('tareas*')) ? 'rotate(180deg)' : 'rotate(0deg)' }};"></i>
                    <span class="new-feature-dot" title="Nuevo módulo"></span>
                </a>

                <!-- Sub-menu for Property Management -->
                <div id="property-submenu" class="sidebar-submenu" style="display: {{ (request()->is('propiedades*') || request()->is('inquilinos*') || request()->is('tareas*')) ? 'block' : 'none' }}; overflow: hidden; transition: all 0.3s;">
                    <div style="margin-left: 1.5rem; border-left: 2px solid var(--accent-color);">
                        <a href="{{ url('/propiedades') }}" class="sidebar-nav-item {{ request()->is('propiedades*') ? 'active' : '' }}" style="padding-left: 1rem;">
                            <i class="fas fa-building" style="font-size: 0.875rem;"></i>
                            Propiedades
                        </a>
                        <a href="{{ url('/inquilinos') }}" class="sidebar-nav-item {{ request()->is('inquilinos*') ? 'active' : '' }}" style="padding-left: 1rem;">
                            <i class="fas fa-users" style="font-size: 0.875rem;"></i>
                            Inquilinos
                        </a>
                        <a href="{{ url('/tareas') }}" class="sidebar-nav-item {{ request()->is('tareas*') ? 'active' : '' }}" style="padding-left: 1rem;">
                            <i class="fas fa-tasks" style="font-size: 0.875rem;"></i>
                            Tareas
                        </a>
                    </div>
                </div>

                <div class="sidebar-divider"></div>

                <a href="{{ url('/configuracion') }}" class="sidebar-nav-item {{ request()->is('configuracion*') ? 'active' : '' }}">
                    <i class="fas fa-sliders-h"></i>
                    Configuración
                </a>
                
                <div class="sidebar-divider"></div>
                
                <!-- Theme Section -->
                <div style="padding: 1rem 1.5rem;">
                    <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; display: block; margin-bottom: 0.5rem;">
                        Tema Visual
                    </label>
                    <select id="theme-selector" class="theme-select" style="width: 100%; padding: 0.5rem; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: var(--text-sidebar); border-radius: 4px;">
                        <optgroup label="Temas Grises">
                            <option value="chanel-gray">Chanel Gray</option>
                            <option value="gucci-gray">Gucci Gray</option>
                            <option value="steel-gray">Steel Gray</option>
                            <option value="charcoal">Charcoal</option>
                            <option value="platinum">Platinum</option>
                            <option value="slate">Slate</option>
                        </optgroup>
                        <optgroup label="Temas de Color">
                            <option value="coffee-beige">☕ Café y Beige</option>
                            <option value="golden">✨ Dorado</option>
                            <option value="light-blue">💧 Azul Claro</option>
                            <option value="navy-blue">🌊 Azul Marino</option>
                        </optgroup>
                        <optgroup label="Modo Oscuro">
                            <option value="dark">🌙 Modo Oscuro</option>
                        </optgroup>
                    </select>
                </div>
                
                <!-- Quick Actions -->
                <div style="padding: 1rem 1.5rem;">
                    <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.7; display: block; margin-bottom: 0.75rem;">
                        Acciones Rápidas
                    </label>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <button onclick="window.location.href='/bancos-gray'" class="btn-modern" style="width: 100%; justify-content: flex-start; gap: 0.75rem; font-size: 0.875rem; padding: 0.5rem 0.75rem;">
                            <i class="fas fa-plus"></i>
                            Nuevo Banco
                        </button>
                        <button onclick="window.location.href='/cuentas-gray'" class="btn-modern" style="width: 100%; justify-content: flex-start; gap: 0.75rem; font-size: 0.875rem; padding: 0.5rem 0.75rem;">
                            <i class="fas fa-credit-card"></i>
                            Nueva Cuenta
                        </button>
                        <button onclick="window.location.href='/movimientos/create'" class="btn-modern" style="width: 100%; justify-content: flex-start; gap: 0.75rem; font-size: 0.875rem; padding: 0.5rem 0.75rem; background: linear-gradient(135deg, var(--accent), var(--primary)); color: white; border: none; font-weight: 600; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);">
                            <i class="fas fa-plus-circle" style="color: white;"></i>
                            ✨ Nuevo Movimiento
                        </button>
                    </div>
                </div>
                
            </nav>
        </aside>

        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
            <i class="fas fa-bars"></i>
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
                arrow.style.transform = 'rotate(180deg)';
                
                // Save state to localStorage
                localStorage.setItem('submenu-' + menuName, 'open');
            } else {
                submenu.style.display = 'none';
                arrow.style.transform = 'rotate(0deg)';
                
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
    
    /* Nuevo Movimiento Button Special Styles */
    .sidebar-nav-item[href*="movimientos/create"] {
        transition: all 0.3s ease !important;
    }
    
    .sidebar-nav-item[href*="movimientos/create"]:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2) !important;
        border-color: var(--primary) !important;
    }
    
    .sidebar-nav-item[href*="movimientos/create"].active {
        background: linear-gradient(135deg, rgba(255, 255, 255, 1), rgba(240, 248, 255, 1)) !important;
        border-color: var(--primary) !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15) !important;
    }
    
    .sidebar-nav-item[href*="movimientos/create"].active .selection-indicator {
        opacity: 1 !important;
        background: var(--primary) !important;
        width: 6px !important;
        box-shadow: 2px 0 4px rgba(0, 0, 0, 0.2) !important;
    }
    
    /* Pulse animation for new movement button */
    @keyframes pulse-border {
        0% { box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 0 0 0 rgba(var(--accent-rgb), 0.7); }
        70% { box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 0 0 6px rgba(var(--accent-rgb), 0); }
        100% { box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 0 0 0 rgba(var(--accent-rgb), 0); }
    }
    
    .sidebar-nav-item[href*="movimientos/create"]:not(.active) {
        animation: pulse-border 3s infinite;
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
    </script>
</body>
</html>