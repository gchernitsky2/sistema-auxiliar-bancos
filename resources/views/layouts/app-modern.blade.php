<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistema Auxiliar de Bancos') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Sistema de fuentes Calibri */
            body, * {
                font-family: 'Calibri', 'Segoe UI', 'Roboto', 'Helvetica Neue', sans-serif !important;
            }
            
            :root {
                --primary: 59, 130, 246; /* blue-500 */
                --primary-dark: 29, 78, 216; /* blue-700 */
                --secondary: 156, 163, 175; /* gray-400 */
                --accent: 99, 102, 241; /* indigo-500 */
                --background: 249, 250, 251; /* gray-50 */
                --surface: 255, 255, 255;
                --text: 17, 24, 39; /* gray-900 */
                --text-light: 107, 114, 128; /* gray-500 */
            }

            /* Tema Océano */
            .theme-ocean {
                --primary: 6, 182, 212; /* cyan-500 */
                --primary-dark: 8, 145, 178; /* cyan-600 */
                --secondary: 14, 165, 233; /* sky-500 */
                --accent: 59, 130, 246; /* blue-500 */
                --background: 240, 249, 255; /* sky-50 */
                --surface: 255, 255, 255;
                --text: 7, 89, 133; /* sky-800 */
                --text-light: 2, 132, 199; /* sky-600 */
            }

            /* Tema Bosque */
            .theme-forest {
                --primary: 34, 197, 94; /* green-500 */
                --primary-dark: 21, 128, 61; /* green-700 */
                --secondary: 134, 239, 172; /* green-300 */
                --accent: 16, 185, 129; /* emerald-500 */
                --background: 240, 253, 244; /* green-50 */
                --surface: 255, 255, 255;
                --text: 20, 83, 45; /* green-800 */
                --text-light: 34, 197, 94; /* green-500 */
            }

            /* Tema Atardecer */
            .theme-sunset {
                --primary: 251, 146, 60; /* orange-400 */
                --primary-dark: 234, 88, 12; /* orange-600 */
                --secondary: 252, 211, 77; /* amber-300 */
                --accent: 239, 68, 68; /* red-500 */
                --background: 255, 251, 235; /* amber-50 */
                --surface: 255, 255, 255;
                --text: 124, 45, 18; /* orange-800 */
                --text-light: 217, 119, 6; /* amber-600 */
            }

            /* Tema Púrpura Real */
            .theme-royal {
                --primary: 147, 51, 234; /* purple-500 */
                --primary-dark: 107, 33, 168; /* purple-700 */
                --secondary: 196, 181, 253; /* purple-300 */
                --accent: 168, 85, 247; /* purple-400 */
                --background: 250, 245, 255; /* purple-50 */
                --surface: 255, 255, 255;
                --text: 88, 28, 135; /* purple-800 */
                --text-light: 147, 51, 234; /* purple-500 */
            }

            /* Tema Rosa Suave */
            .theme-rose {
                --primary: 244, 114, 182; /* pink-400 */
                --primary-dark: 219, 39, 119; /* pink-600 */
                --secondary: 251, 207, 232; /* pink-200 */
                --accent: 236, 72, 153; /* pink-500 */
                --background: 253, 242, 248; /* pink-50 */
                --surface: 255, 255, 255;
                --text: 131, 24, 67; /* pink-800 */
                --text-light: 219, 39, 119; /* pink-600 */
            }

            /* Tema Oscuro */
            .theme-dark {
                --primary: 99, 102, 241; /* indigo-400 */
                --primary-dark: 67, 56, 202; /* indigo-600 */
                --secondary: 100, 116, 139; /* slate-500 */
                --accent: 129, 140, 248; /* indigo-300 */
                --background: 15, 23, 42; /* slate-900 */
                --surface: 30, 41, 59; /* slate-800 */
                --text: 241, 245, 249; /* slate-100 */
                --text-light: 148, 163, 184; /* slate-400 */
            }

            /* Tema Noche */
            .theme-midnight {
                --primary: 56, 189, 248; /* sky-400 */
                --primary-dark: 2, 132, 199; /* sky-600 */
                --secondary: 71, 85, 105; /* slate-600 */
                --accent: 125, 211, 252; /* sky-300 */
                --background: 2, 6, 23; /* slate-950 */
                --surface: 15, 23, 42; /* slate-900 */
                --text: 226, 232, 240; /* slate-200 */
                --text-light: 100, 116, 139; /* slate-500 */
            }

            body {
                background: rgb(var(--background));
                color: rgb(var(--text));
                transition: all 0.3s ease;
                font-family: 'Inter', sans-serif;
            }

            /* Botón tipo iPhone */
            .iphone-menu-btn {
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 9999;
                width: 50px;
                height: 50px;
                background: rgba(var(--surface), 0.95);
                backdrop-filter: blur(20px);
                border-radius: 15px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1),
                           0 1px 3px rgba(0, 0, 0, 0.08);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: 1px solid rgba(var(--primary), 0.1);
            }

            .iphone-menu-btn:hover {
                transform: scale(1.05);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15),
                           0 2px 4px rgba(0, 0, 0, 0.1);
                background: rgba(var(--primary), 0.1);
            }

            .iphone-menu-btn:active {
                transform: scale(0.98);
            }

            .iphone-menu-btn .bar {
                width: 22px;
                height: 2px;
                background: rgb(var(--primary));
                margin: 3px 0;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border-radius: 2px;
            }

            .iphone-menu-btn.active .bar:nth-child(1) {
                transform: rotate(45deg) translate(5px, 5px);
            }

            .iphone-menu-btn.active .bar:nth-child(2) {
                opacity: 0;
            }

            .iphone-menu-btn.active .bar:nth-child(3) {
                transform: rotate(-45deg) translate(5px, -5px);
            }

            /* Sidebar Overlay */
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 40;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
                backdrop-filter: blur(4px);
            }

            .sidebar-overlay.active {
                opacity: 1;
                visibility: visible;
            }

            /* Sidebar mejorado */
            .sidebar {
                position: fixed;
                top: 0;
                left: -320px;
                width: 300px;
                height: 100%;
                background: rgba(var(--surface), 0.98);
                backdrop-filter: blur(20px);
                z-index: 50;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 4px 0 25px rgba(0, 0, 0, 0.1);
                overflow-y: auto;
                border-right: 1px solid rgba(var(--primary), 0.1);
            }

            .sidebar.active {
                left: 0;
            }

            .bg-primary {
                background: rgb(var(--primary));
            }

            .bg-primary-dark {
                background: rgb(var(--primary-dark));
            }

            .bg-surface {
                background: rgb(var(--surface));
            }

            .text-primary {
                color: rgb(var(--primary));
            }

            .text-light {
                color: rgb(var(--text-light));
            }

            .menu-item {
                transition: all 0.2s ease;
                position: relative;
                overflow: hidden;
                margin: 4px 8px;
                border-radius: 12px;
            }

            .menu-item::before {
                content: '';
                position: absolute;
                left: 0;
                top: 50%;
                transform: translateY(-50%);
                height: 70%;
                width: 4px;
                background: rgb(var(--accent));
                opacity: 0;
                transition: all 0.3s ease;
                border-radius: 0 4px 4px 0;
            }

            .menu-item:hover::before,
            .menu-item.active::before {
                opacity: 1;
            }

            .menu-item:hover {
                background: rgba(var(--primary), 0.1);
                padding-left: 1.25rem;
            }

            .menu-item.active {
                background: rgba(var(--primary), 0.15);
                padding-left: 1.25rem;
            }

            .gradient-header {
                background: linear-gradient(135deg, rgb(var(--primary)), rgb(var(--primary-dark)));
            }

            .card-shadow {
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07), 
                           0 1px 3px rgba(0, 0, 0, 0.06);
                transition: all 0.3s ease;
            }

            .card-shadow:hover {
                box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1), 
                           0 4px 6px rgba(0, 0, 0, 0.05);
                transform: translateY(-2px);
            }

            .btn-primary {
                background: linear-gradient(135deg, rgb(var(--primary)), rgb(var(--primary-dark)));
                color: white;
                padding: 0.5rem 1.5rem;
                border-radius: 0.5rem;
                font-weight: 600;
                transition: all 0.3s ease;
                box-shadow: 0 4px 6px rgba(var(--primary), 0.3);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 12px rgba(var(--primary), 0.4);
            }

            .theme-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }

            .theme-btn {
                padding: 8px;
                border-radius: 10px;
                font-size: 12px;
                font-weight: 600;
                text-align: center;
                cursor: pointer;
                transition: all 0.3s ease;
                border: 2px solid transparent;
                color: white;
            }

            .theme-btn:hover {
                transform: scale(1.05);
            }

            .theme-btn.active {
                border-color: rgba(255, 255, 255, 0.5);
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            }

            .fade-in {
                animation: fadeIn 0.5s ease-in;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            @keyframes slideDown {
                from {
                    opacity: 0;
                    max-height: 0;
                    transform: translateY(-20px);
                }
                to {
                    opacity: 1;
                    max-height: 500px;
                    transform: translateY(0);
                }
            }
            
            @keyframes slideUp {
                from {
                    opacity: 1;
                    max-height: 500px;
                    transform: translateY(0);
                }
                to {
                    opacity: 0;
                    max-height: 0;
                    transform: translateY(-20px);
                }
            }
            
            .detail-row {
                animation: slideDown 0.3s ease;
            }
            
            .detail-row.hidden {
                animation: slideUp 0.3s ease;
            }
            
            /* Estilos para el botón flotante */
            @keyframes subtle-glow {
                0%, 100% {
                    box-shadow: 0 8px 32px rgba(34, 197, 94, 0.3);
                }
                50% {
                    box-shadow: 0 12px 48px rgba(34, 197, 94, 0.5);
                }
            }
            
            .floating-button-glow {
                animation: subtle-glow 3s ease-in-out infinite;
            }

            /* Main content con padding para el botón */
            .main-content {
                padding-top: 80px;
                min-height: 100vh;
                transition: all 0.3s ease;
            }
        </style>
    </head>
    <body class="font-sans antialiased" x-data="{ 
        sidebarOpen: false, 
        theme: localStorage.getItem('theme') || 'default',
        setTheme(newTheme) {
            this.theme = newTheme;
            localStorage.setItem('theme', newTheme);
            document.body.className = 'font-sans antialiased ' + (newTheme !== 'default' ? 'theme-' + newTheme : '');
            this.sidebarOpen = false;
        }
    }" 
    x-init="setTheme(theme)"
    :class="theme !== 'default' ? 'theme-' + theme : ''">
        
        <!-- Botón tipo iPhone siempre visible -->
        <button @click="sidebarOpen = !sidebarOpen" 
                :class="{'active': sidebarOpen}"
                class="iphone-menu-btn">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
        
        <!-- Botón flotante de Nuevo Movimiento -->
        <a href="{{ route('movimientos.create-multiple') }}" 
           class="fixed left-24 top-5 z-40 group hover:z-50">
            <div class="relative">
                <!-- Efecto de pulso sutil -->
                <div class="absolute inset-0 bg-gradient-to-r from-green-400 to-emerald-400 rounded-2xl animate-pulse opacity-30 blur-xl"></div>
                
                <!-- Botón principal con glassmorphism -->
                <div class="relative flex items-center space-x-3 px-4 py-3 
                           bg-gradient-to-r from-green-500/90 to-emerald-500/90 
                           backdrop-blur-xl backdrop-saturate-150 
                           text-white rounded-2xl 
                           shadow-[0_8px_32px_rgba(34,197,94,0.3)] 
                           hover:shadow-[0_12px_48px_rgba(34,197,94,0.4)] 
                           border border-white/20
                           transform hover:scale-105 hover:-translate-y-0.5
                           transition-all duration-300">
                    
                    <!-- Icono con fondo -->
                    <div class="flex items-center justify-center w-9 h-9 
                               bg-white/20 backdrop-blur-sm rounded-xl 
                               shadow-inner border border-white/30">
                        <i class="fas fa-plus text-xl drop-shadow-sm"></i>
                    </div>
                    
                    <!-- Texto -->
                    <div class="pr-2">
                        <p class="font-bold text-sm leading-tight drop-shadow-sm">Nuevo Movimiento</p>
                        <p class="text-[10px] text-white/90 leading-tight">Registrar transacción</p>
                    </div>
                    
                    <!-- Flecha animada -->
                    <i class="fas fa-arrow-right text-sm opacity-70 
                             group-hover:translate-x-1 transition-transform"></i>
                </div>
                
                <!-- Tooltip mejorado -->
                <div class="absolute top-full left-1/2 transform -translate-x-1/2 mt-2 
                           px-3 py-2 bg-gray-900/95 backdrop-blur-sm text-white text-xs 
                           rounded-lg opacity-0 group-hover:opacity-100 
                           transition-all duration-200 whitespace-nowrap pointer-events-none
                           shadow-xl border border-white/10">
                    <div class="absolute -top-1 left-1/2 transform -translate-x-1/2 
                               w-2 h-2 bg-gray-900/95 rotate-45 border-l border-t border-white/10"></div>
                    💳 Agregar movimiento bancario rápidamente
                </div>
            </div>
        </a>

        <!-- Overlay -->
        <div @click="sidebarOpen = false" 
             :class="{'active': sidebarOpen}"
             class="sidebar-overlay"></div>

        <!-- Sidebar -->
        <aside :class="{'active': sidebarOpen}" 
               class="sidebar">
            
            <!-- Header del Sidebar -->
            <div class="gradient-header p-6">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-university text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-white font-bold text-lg">SAB System</h2>
                        <p class="text-white/70 text-xs">Sistema Auxiliar de Bancos</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="p-4">
                <!-- Botón destacado de Nuevo Movimiento -->
                <div class="mb-4 p-2 bg-gradient-to-r from-green-500/10 to-emerald-500/10 rounded-xl border-2 border-green-500/20">
                    <a href="{{ route('movimientos.create-multiple') }}" 
                       @click="sidebarOpen = false"
                       class="flex items-center px-4 py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-lg shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-plus-circle text-2xl"></i>
                        </div>
                        <div class="ml-3">
                            <span class="font-bold text-base">Nuevo Movimiento</span>
                            <p class="text-xs text-white/80">Registrar transacción bancaria</p>
                        </div>
                        <i class="fas fa-arrow-right ml-auto"></i>
                    </a>
                </div>
                
                <!-- Separador -->
                <div class="mb-4 border-t border-gray-200"></div>
                
                <a href="{{ route('dashboard') }}" 
                   @click="sidebarOpen = false"
                   class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home w-6 text-center"></i>
                    <span class="ml-3 font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('bancos.index') }}" 
                   @click="sidebarOpen = false"
                   class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('bancos.*') ? 'active' : '' }}">
                    <i class="fas fa-building-columns w-6 text-center"></i>
                    <span class="ml-3 font-medium">Bancos</span>
                </a>
                
                <a href="{{ route('cuentas.index') }}" 
                   @click="sidebarOpen = false"
                   class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('cuentas.*') ? 'active' : '' }}">
                    <i class="fas fa-credit-card w-6 text-center"></i>
                    <span class="ml-3 font-medium">Cuentas</span>
                </a>
                
                <a href="{{ route('movimientos.index') }}" 
                   @click="sidebarOpen = false"
                   class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('movimientos.*') ? 'active' : '' }}">
                    <i class="fas fa-exchange-alt w-6 text-center"></i>
                    <span class="ml-3 font-medium">Movimientos</span>
                </a>
                
                <a href="{{ route('auxiliar.index') }}" 
                   @click="sidebarOpen = false"
                   class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('auxiliar.*') ? 'active' : '' }}">
                    <i class="fas fa-book-open w-6 text-center"></i>
                    <span class="ml-3 font-medium">Auxiliar Bancario</span>
                </a>
                
                <a href="{{ route('conciliaciones.index') }}" 
                   @click="sidebarOpen = false"
                   class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('conciliaciones.*') ? 'active' : '' }}">
                    <i class="fas fa-balance-scale w-6 text-center"></i>
                    <span class="ml-3 font-medium">Conciliaciones</span>
                </a>
                
                <a href="{{ route('tipos-movimiento.index') }}" 
                   @click="sidebarOpen = false"
                   class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('tipos-movimiento.*') ? 'active' : '' }}">
                    <i class="fas fa-tags w-6 text-center"></i>
                    <span class="ml-3 font-medium">Tipos de Movimiento</span>
                </a>

                <!-- Acciones Rápidas -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 mb-3">
                        Acciones Rápidas
                    </p>
                    <a href="{{ route('movimientos.create') }}" 
                       @click="sidebarOpen = false"
                       class="menu-item flex items-center px-4 py-3 text-green-600 hover:text-green-700">
                        <i class="fas fa-plus-circle w-6 text-center"></i>
                        <span class="ml-3 font-medium">Nuevo Movimiento</span>
                    </a>
                    <a href="{{ route('bancos.create') }}" 
                       @click="sidebarOpen = false"
                       class="menu-item flex items-center px-4 py-3 text-blue-600 hover:text-blue-700">
                        <i class="fas fa-plus w-6 text-center"></i>
                        <span class="ml-3 font-medium">Nuevo Banco</span>
                    </a>
                </div>
            </nav>

            <!-- Theme Selector -->
            <div class="p-4 mt-auto border-t border-gray-200">
                <p class="text-sm font-semibold text-gray-600 mb-3">
                    <i class="fas fa-palette mr-2"></i>
                    Temas de Color
                </p>
                <div class="theme-grid">
                    <button @click="setTheme('default')" 
                            :class="theme === 'default' ? 'active' : ''"
                            class="theme-btn bg-blue-500">
                        Azul
                    </button>
                    <button @click="setTheme('ocean')" 
                            :class="theme === 'ocean' ? 'active' : ''"
                            class="theme-btn bg-cyan-500">
                        Océano
                    </button>
                    <button @click="setTheme('forest')" 
                            :class="theme === 'forest' ? 'active' : ''"
                            class="theme-btn bg-green-500">
                        Bosque
                    </button>
                    <button @click="setTheme('sunset')" 
                            :class="theme === 'sunset' ? 'active' : ''"
                            class="theme-btn bg-orange-400">
                        Atardecer
                    </button>
                    <button @click="setTheme('royal')" 
                            :class="theme === 'royal' ? 'active' : ''"
                            class="theme-btn bg-purple-500">
                        Púrpura Real
                    </button>
                    <button @click="setTheme('rose')" 
                            :class="theme === 'rose' ? 'active' : ''"
                            class="theme-btn bg-pink-400">
                        Rosa
                    </button>
                    <button @click="setTheme('dark')" 
                            :class="theme === 'dark' ? 'active' : ''"
                            class="theme-btn bg-gray-800">
                        Oscuro
                    </button>
                    <button @click="setTheme('midnight')" 
                            :class="theme === 'midnight' ? 'active' : ''"
                            class="theme-btn bg-slate-900">
                        Medianoche
                    </button>
                </div>
            </div>

            <!-- Footer del Sidebar -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold">Sistema SAB</p>
                        <p class="text-xs text-gray-500">v1.0.0</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header Bar -->
            <header class="fixed top-0 right-0 left-0 h-20 bg-surface/80 backdrop-filter backdrop-blur-lg border-b border-gray-200 z-30">
                <div class="h-full px-6 lg:px-8 flex items-center justify-between" style="padding-left: 80px;">
                    <h1 class="text-2xl font-bold text-gray-800">
                        @yield('header', 'Sistema Auxiliar de Bancos')
                    </h1>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600 hidden sm:block">
                            <i class="far fa-calendar mr-2"></i>
                            {{ now()->format('d/m/Y') }}
                        </span>
                        <span class="text-sm text-gray-600 hidden sm:block">
                            <i class="far fa-clock mr-2"></i>
                            {{ now()->format('H:i') }}
                        </span>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6 lg:p-8">
                <div class="fade-in max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>

        <!-- Alpine.js -->
        <script src="//unpkg.com/alpinejs" defer></script>
        
        <!-- Modal de edición rápida -->
        <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
            <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 transform transition-all">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Editar Campo</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="editModalContent">
                    <!-- Contenido dinámico -->
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button onclick="closeEditModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Cancelar
                    </button>
                    <button onclick="saveEditModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-save mr-2"></i>Guardar
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Script global para funcionalidad de hover/click en tablas -->
        <script>
        // Función para hacer cualquier fila de tabla expandible
        document.addEventListener('DOMContentLoaded', function() {
            // Agregar funcionalidad a todas las filas de tablas para mostrar detalles al hacer clic
            const addExpandableRows = () => {
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    // Solo aplicar a filas principales (no a filas de detalles)
                    if (!row.classList.contains('detail-row') && !row.id?.startsWith('detail-') && !row.id?.startsWith('mov-') && !row.dataset.expandable) {
                        row.dataset.expandable = 'true';
                        row.style.cursor = 'pointer';
                        row.style.transition = 'all 0.2s ease';
                        row.title = 'Haz clic para ver más detalles';
                        
                        row.addEventListener('click', function(e) {
                            // No expandir si se hace clic en un botón o enlace
                            if (e.target.closest('a, button, form, input, select, textarea')) return;
                            
                            // Buscar si hay una fila de detalles siguiente
                            const nextRow = this.nextElementSibling;
                            if (nextRow && (nextRow.classList.contains('detail-row') || nextRow.id?.startsWith('detail-') || nextRow.id?.startsWith('mov-'))) {
                                // Toggle la fila de detalles
                                nextRow.classList.toggle('hidden');
                                
                                // Efecto visual en la fila principal
                                this.classList.toggle('bg-blue-50');
                                this.classList.toggle('shadow-lg');
                                this.style.transform = this.classList.contains('bg-blue-50') ? 'scale(1.01)' : 'scale(1)';
                                
                                // Animación de apertura
                                if (!nextRow.classList.contains('hidden')) {
                                    nextRow.style.animation = 'slideDown 0.3s ease';
                                } else {
                                    nextRow.style.animation = 'slideUp 0.3s ease';
                                }
                            } else {
                                // Si no hay fila de detalles, mostrar un tooltip temporal
                                showQuickInfo(this);
                            }
                        });
                        
                        // Efecto hover mejorado
                        row.addEventListener('mouseenter', function() {
                            if (!this.classList.contains('bg-blue-50')) {
                                this.style.backgroundColor = 'rgba(243, 244, 246, 0.8)';
                                this.style.transform = 'scale(1.005)';
                                this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
                            }
                        });
                        
                        row.addEventListener('mouseleave', function() {
                            if (!this.classList.contains('bg-blue-50')) {
                                this.style.backgroundColor = '';
                                this.style.transform = 'scale(1)';
                                this.style.boxShadow = 'none';
                            }
                        });
                    }
                });
            };
            
            // Función para mostrar información rápida
            window.showQuickInfo = function(row) {
                const cells = row.querySelectorAll('td');
                if (cells.length > 0) {
                    const info = Array.from(cells).map(cell => cell.innerText.trim()).filter(text => text).join(' | ');
                    
                    // Crear tooltip
                    const tooltip = document.createElement('div');
                    tooltip.className = 'fixed z-50 bg-gray-800 text-white text-sm rounded-lg py-3 px-4 shadow-xl max-w-md';
                    tooltip.innerHTML = `
                        <div class="font-semibold mb-1">Información Completa:</div>
                        <div class="text-xs">${info}</div>
                    `;
                    
                    // Posicionar tooltip
                    const rect = row.getBoundingClientRect();
                    tooltip.style.top = `${rect.top + window.scrollY - 60}px`;
                    tooltip.style.left = `${rect.left + rect.width / 2}px`;
                    tooltip.style.transform = 'translateX(-50%)';
                    
                    document.body.appendChild(tooltip);
                    
                    // Remover después de 3 segundos
                    setTimeout(() => {
                        tooltip.style.opacity = '0';
                        tooltip.style.transition = 'opacity 0.3s';
                        setTimeout(() => tooltip.remove(), 300);
                    }, 3000);
                }
            };
            
            // Aplicar a las filas existentes
            addExpandableRows();
            
            // Observar cambios en el DOM para nuevas filas
            const observer = new MutationObserver(() => {
                addExpandableRows();
            });
            
            // Observar todos los tbody en la página
            document.querySelectorAll('tbody').forEach(tbody => {
                observer.observe(tbody, { childList: true, subtree: true });
            });
        });
        
        // Función global para toggle de detalles (usada en vistas específicas)
        window.toggleMovimientoDetails = function(id) {
            const element = document.getElementById(id);
            if (element) {
                element.classList.toggle('hidden');
            }
        };
        
        // Sistema de edición inline y tooltips mejorados
        let currentEditData = {};
        
        // Hacer celdas editables
        function makeEditable() {
            const cells = document.querySelectorAll('td[data-editable="true"], .editable-field');
            
            cells.forEach(cell => {
                // Agregar indicador visual
                cell.style.cursor = 'text';
                cell.classList.add('hover:bg-yellow-50', 'transition-colors');
                
                // Tooltip al hover
                cell.addEventListener('mouseenter', function(e) {
                    if (!this.querySelector('.edit-tooltip')) {
                        const tooltip = document.createElement('div');
                        tooltip.className = 'edit-tooltip absolute z-40 bg-gray-800 text-white text-xs rounded py-1 px-2 -top-8 left-1/2 transform -translate-x-1/2';
                        tooltip.innerHTML = '<i class="fas fa-edit mr-1"></i>Clic para editar';
                        this.style.position = 'relative';
                        this.appendChild(tooltip);
                    }
                });
                
                cell.addEventListener('mouseleave', function() {
                    const tooltip = this.querySelector('.edit-tooltip');
                    if (tooltip) tooltip.remove();
                });
                
                // Edición al hacer clic
                cell.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (e.target.closest('a, button, form')) return;
                    
                    const field = this.dataset.field;
                    const type = this.dataset.type || 'text';
                    const value = this.dataset.value || this.innerText.trim();
                    const entity = this.dataset.entity;
                    const id = this.dataset.id;
                    
                    if (type === 'inline') {
                        // Edición inline directa
                        makeInlineEdit(this, field, value, entity, id);
                    } else {
                        // Abrir modal para edición
                        openEditModal(field, type, value, entity, id, this);
                    }
                });
            });
        }
        
        // Edición inline directa en la celda
        function makeInlineEdit(cell, field, value, entity, id) {
            const originalContent = cell.innerHTML;
            const input = document.createElement('input');
            input.type = 'text';
            input.value = value;
            input.className = 'w-full px-2 py-1 border-2 border-blue-400 rounded focus:outline-none focus:border-blue-600';
            
            cell.innerHTML = '';
            cell.appendChild(input);
            input.focus();
            input.select();
            
            const save = () => {
                const newValue = input.value;
                if (newValue !== value) {
                    // Guardar cambios vía AJAX
                    updateField(entity, id, field, newValue, cell, originalContent);
                } else {
                    cell.innerHTML = originalContent;
                }
            };
            
            input.addEventListener('blur', save);
            input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') save();
                if (e.key === 'Escape') {
                    cell.innerHTML = originalContent;
                }
            });
        }
        
        // Abrir modal de edición
        function openEditModal(field, type, value, entity, id, cell) {
            currentEditData = { field, type, value, entity, id, cell };
            const modal = document.getElementById('editModal');
            const content = document.getElementById('editModalContent');
            
            // Generar contenido según el tipo
            let inputHtml = '';
            const fieldLabel = field.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
            
            switch(type) {
                case 'number':
                    inputHtml = `
                        <label class="block text-sm font-medium text-gray-700 mb-2">${fieldLabel}</label>
                        <input type="number" id="editInput" value="${value}" step="0.01"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    `;
                    break;
                case 'select':
                    const options = cell.dataset.options ? JSON.parse(cell.dataset.options) : [];
                    inputHtml = `
                        <label class="block text-sm font-medium text-gray-700 mb-2">${fieldLabel}</label>
                        <select id="editInput" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            ${options.map(opt => `<option value="${opt.value}" ${opt.value === value ? 'selected' : ''}>${opt.label}</option>`).join('')}
                        </select>
                    `;
                    break;
                case 'textarea':
                    inputHtml = `
                        <label class="block text-sm font-medium text-gray-700 mb-2">${fieldLabel}</label>
                        <textarea id="editInput" rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">${value}</textarea>
                    `;
                    break;
                default:
                    inputHtml = `
                        <label class="block text-sm font-medium text-gray-700 mb-2">${fieldLabel}</label>
                        <input type="text" id="editInput" value="${value}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    `;
            }
            
            content.innerHTML = inputHtml;
            modal.classList.remove('hidden');
            
            setTimeout(() => {
                document.getElementById('editInput')?.focus();
            }, 100);
        }
        
        // Cerrar modal
        window.closeEditModal = function() {
            document.getElementById('editModal').classList.add('hidden');
            currentEditData = {};
        };
        
        // Guardar cambios del modal
        window.saveEditModal = function() {
            const newValue = document.getElementById('editInput').value;
            if (newValue !== currentEditData.value) {
                updateField(
                    currentEditData.entity,
                    currentEditData.id,
                    currentEditData.field,
                    newValue,
                    currentEditData.cell,
                    currentEditData.cell.innerHTML
                );
            }
            closeEditModal();
        };
        
        // Actualizar campo vía AJAX
        function updateField(entity, id, field, value, cell, originalContent) {
            // Mostrar indicador de carga
            const originalHtml = cell.innerHTML;
            cell.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-500"></i> Guardando...';
            
            // Crear token CSRF
            const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
            
            fetch(`/${entity}/${id}/update-field`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ field, value })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Actualizar celda con nuevo valor
                    cell.innerHTML = `<span class="text-green-600"><i class="fas fa-check mr-1"></i></span>${data.display_value || value}`;
                    cell.dataset.value = value;
                    
                    // Mostrar notificación de éxito
                    showNotification('¡Guardado exitosamente!', 'success');
                    
                    setTimeout(() => {
                        cell.innerHTML = data.display_value || value;
                        makeEditable(); // Re-aplicar eventos
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Error al guardar');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                cell.innerHTML = originalContent;
                showNotification('Error al guardar: ' + error.message, 'error');
            });
        }
        
        // Mostrar notificación
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-20 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 ${
                type === 'success' ? 'bg-green-500 text-white' :
                type === 'error' ? 'bg-red-500 text-white' :
                'bg-blue-500 text-white'
            }`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} mr-3"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Animación de entrada
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 10);
            
            // Remover después de 3 segundos
            setTimeout(() => {
                notification.style.transform = 'translateX(400px)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        // Inicializar edición al cargar
        setTimeout(() => {
            makeEditable();
        }, 500);
        
        // Agregar meta tag CSRF si no existe
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = '{{ csrf_token() }}';
            document.head.appendChild(meta);
        }
        </script>
        
        <!-- Modal de Detalles Universal -->
        <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
            <div class="bg-white rounded-xl shadow-2xl p-6 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 sticky top-0 bg-white pb-2 border-b">
                    <h3 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                        Detalles
                    </h3>
                    <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="detailModalContent" class="space-y-4">
                    <!-- Contenido dinámico -->
                </div>
            </div>
        </div>
        
        <!-- Script para detalles al hacer clic -->
        <script>
            // Función para obtener el ícono/logo del banco
            function getBankIcon(bankName) {
                const bankIcons = {
                    'BANAMEX': '🏛️ Banamex',
                    'CITIBANAMEX': '🏛️ Citibanamex',
                    'BBVA': '🏦 BBVA',
                    'BANCOMER': '🏦 Bancomer',
                    'SANTANDER': '🏧 Santander',
                    'HSBC': '🌐 HSBC',
                    'SCOTIABANK': '🏴󐁧󐁢󐁳󐁣󐁴󐁿 Scotiabank',
                    'BANORTE': '🏪 Banorte',
                    'MIFEL': '💼 Mifel',
                    'INBURSA': '🏬 Inbursa',
                    'AZTECA': '⚡ Azteca',
                    'EFECTIVO': '💵 Efectivo',
                    'CAJA': '💰 Caja',
                    'WWW': '🌐 WWW',
                    'DIGITAL': '💻 Digital',
                    'PAYPAL': '💳 PayPal',
                    'MERCADO PAGO': '🛒 Mercado Pago'
                };
                
                const upperName = bankName.toUpperCase();
                for (let key in bankIcons) {
                    if (upperName.includes(key)) {
                        return bankIcons[key];
                    }
                }
                return '🏦 ' + bankName;
            }
            
            // Función para mostrar detalles en modal
            function showDetailModal(element) {
                const modal = document.getElementById('detailModal');
                const content = document.getElementById('detailModalContent');
                
                // Extraer información del elemento
                const data = extractDataFromElement(element);
                
                // Construir contenido HTML
                let html = '<div class="grid grid-cols-1 gap-4">';
                
                for (let key in data) {
                    if (data[key]) {
                        html += `
                            <div class="border-l-4 border-blue-500 pl-4 py-2">
                                <p class="text-sm text-gray-600 font-medium">${key}</p>
                                <p class="text-lg text-gray-800">${data[key]}</p>
                            </div>
                        `;
                    }
                }
                
                html += '</div>';
                
                content.innerHTML = html;
                modal.classList.remove('hidden');
            }
            
            function closeDetailModal() {
                document.getElementById('detailModal').classList.add('hidden');
            }
            
            // Función para extraer datos del elemento clicado
            function extractDataFromElement(element) {
                const data = {};
                
                // Si es una celda de tabla
                if (element.tagName === 'TD') {
                    const row = element.closest('tr');
                    const headers = row.closest('table').querySelectorAll('thead th');
                    const cells = row.querySelectorAll('td');
                    
                    headers.forEach((header, index) => {
                        if (cells[index]) {
                            const headerText = header.textContent.trim();
                            const cellText = cells[index].textContent.trim();
                            if (cellText && cellText !== '-') {
                                data[headerText] = cellText;
                            }
                        }
                    });
                }
                
                // Si tiene data attributes
                if (element.dataset) {
                    Object.keys(element.dataset).forEach(key => {
                        if (element.dataset[key]) {
                            data[key.charAt(0).toUpperCase() + key.slice(1)] = element.dataset[key];
                        }
                    });
                }
                
                return data;
            }
            
            // Aplicar click handlers a todos los elementos con datos
            document.addEventListener('DOMContentLoaded', function() {
                // Para todas las celdas de tabla
                document.querySelectorAll('td').forEach(td => {
                    if (!td.querySelector('button, a, input, select')) {
                        td.style.cursor = 'pointer';
                        td.addEventListener('click', function(e) {
                            if (!e.target.closest('button, a, input, select')) {
                                showDetailModal(this);
                            }
                        });
                    }
                });
                
                // Para elementos con clase clickable-detail
                document.querySelectorAll('.clickable-detail').forEach(elem => {
                    elem.style.cursor = 'pointer';
                    elem.addEventListener('click', function(e) {
                        if (!e.target.closest('button, a, input, select')) {
                            showDetailModal(this);
                        }
                    });
                });
            });
            
            // Cerrar modal con ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeDetailModal();
                }
            });
            
            // Cerrar modal al hacer clic fuera
            document.getElementById('detailModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeDetailModal();
                }
            });
        </script>
    </body>
</html>