<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistema Auxiliar de Bancos') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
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

            .theme-dark {
                --primary: 147, 51, 234; /* purple-500 */
                --primary-dark: 107, 33, 168; /* purple-700 */
                --secondary: 100, 116, 139; /* slate-500 */
                --accent: 168, 85, 247; /* purple-400 */
                --background: 15, 23, 42; /* slate-900 */
                --surface: 30, 41, 59; /* slate-800 */
                --text: 241, 245, 249; /* slate-100 */
                --text-light: 148, 163, 184; /* slate-400 */
            }

            body {
                background: rgb(var(--background));
                color: rgb(var(--text));
                transition: all 0.3s ease;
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

            .sidebar {
                transition: all 0.3s ease;
                box-shadow: 4px 0 6px rgba(0, 0, 0, 0.1);
            }

            .sidebar-collapsed {
                width: 4rem;
            }

            .sidebar-expanded {
                width: 16rem;
            }

            .menu-item {
                transition: all 0.2s ease;
                position: relative;
                overflow: hidden;
            }

            .menu-item::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                height: 100%;
                width: 4px;
                background: rgb(var(--accent));
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .menu-item:hover::before,
            .menu-item.active::before {
                transform: translateX(0);
            }

            .menu-item:hover {
                background: rgba(var(--primary), 0.1);
                padding-left: 1.25rem;
            }

            .menu-item.active {
                background: rgba(var(--primary), 0.15);
                padding-left: 1.25rem;
            }

            .glass-effect {
                background: rgba(var(--surface), 0.8);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(var(--primary), 0.1);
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

            .fade-in {
                animation: fadeIn 0.5s ease-in;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body class="font-sans antialiased" x-data="{ 
        sidebarOpen: true, 
        theme: localStorage.getItem('theme') || 'default',
        toggleSidebar() {
            this.sidebarOpen = !this.sidebarOpen;
            localStorage.setItem('sidebarOpen', this.sidebarOpen);
        },
        setTheme(newTheme) {
            this.theme = newTheme;
            localStorage.setItem('theme', newTheme);
            document.body.className = 'font-sans antialiased ' + (newTheme !== 'default' ? 'theme-' + newTheme : '');
        }
    }" 
    x-init="
        sidebarOpen = localStorage.getItem('sidebarOpen') !== 'false';
        setTheme(theme);
    "
    :class="theme !== 'default' ? 'theme-' + theme : ''">
        
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            <aside :class="sidebarOpen ? 'sidebar-expanded' : 'sidebar-collapsed'" 
                   class="sidebar bg-surface fixed left-0 top-0 h-full z-30 flex flex-col">
                
                <!-- Logo and Toggle -->
                <div class="flex items-center justify-between p-4 gradient-header">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-university text-gray-900 text-2xl"></i>
                        <span x-show="sidebarOpen" x-transition class="text-gray-900 font-bold text-lg">
                            SAB
                        </span>
                    </div>
                    <button @click="toggleSidebar()" class="text-gray-900 hover:bg-white/20 p-2 rounded-lg transition">
                        <i :class="sidebarOpen ? 'fa-chevron-left' : 'fa-chevron-right'" class="fas"></i>
                    </button>
                </div>

                <!-- Navigation Menu -->
                <nav class="flex-1 overflow-y-auto py-4">
                    <a href="{{ route('dashboard') }}" 
                       class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home w-6"></i>
                        <span x-show="sidebarOpen" x-transition class="ml-3">Dashboard</span>
                    </a>
                    
                    <a href="{{ route('bancos.index') }}" 
                       class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('bancos.*') ? 'active' : '' }}">
                        <i class="fas fa-building-columns w-6"></i>
                        <span x-show="sidebarOpen" x-transition class="ml-3">Bancos</span>
                    </a>
                    
                    <a href="{{ route('cuentas.index') }}" 
                       class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('cuentas.*') ? 'active' : '' }}">
                        <i class="fas fa-credit-card w-6"></i>
                        <span x-show="sidebarOpen" x-transition class="ml-3">Cuentas</span>
                    </a>
                    
                    <a href="{{ route('movimientos.index') }}" 
                       class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('movimientos.*') ? 'active' : '' }}">
                        <i class="fas fa-exchange-alt w-6"></i>
                        <span x-show="sidebarOpen" x-transition class="ml-3">Movimientos</span>
                    </a>
                    
                    <a href="{{ route('conciliaciones.index') }}" 
                       class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('conciliaciones.*') ? 'active' : '' }}">
                        <i class="fas fa-balance-scale w-6"></i>
                        <span x-show="sidebarOpen" x-transition class="ml-3">Conciliaciones</span>
                    </a>
                    
                    <a href="{{ route('tipos-movimiento.index') }}" 
                       class="menu-item flex items-center px-4 py-3 text-gray-700 hover:text-primary {{ request()->routeIs('tipos-movimiento.*') ? 'active' : '' }}">
                        <i class="fas fa-tags w-6"></i>
                        <span x-show="sidebarOpen" x-transition class="ml-3">Tipos de Movimiento</span>
                    </a>
                </nav>

                <!-- Theme Selector -->
                <div class="p-4 border-t border-gray-200">
                    <div x-show="sidebarOpen" x-transition>
                        <p class="text-sm text-gray-600 mb-3">Tema de Color</p>
                        <div class="grid grid-cols-2 gap-2">
                            <button @click="setTheme('default')" 
                                    :class="theme === 'default' ? 'ring-2 ring-blue-500' : ''"
                                    class="flex items-center justify-center p-2 rounded-lg bg-blue-500 text-gray-900 text-xs hover:opacity-90 transition">
                                Azul
                            </button>
                            <button @click="setTheme('ocean')" 
                                    :class="theme === 'ocean' ? 'ring-2 ring-cyan-500' : ''"
                                    class="flex items-center justify-center p-2 rounded-lg bg-cyan-500 text-gray-900 text-xs hover:opacity-90 transition">
                                Océano
                            </button>
                            <button @click="setTheme('forest')" 
                                    :class="theme === 'forest' ? 'ring-2 ring-green-500' : ''"
                                    class="flex items-center justify-center p-2 rounded-lg bg-green-500 text-gray-900 text-xs hover:opacity-90 transition">
                                Bosque
                            </button>
                            <button @click="setTheme('sunset')" 
                                    :class="theme === 'sunset' ? 'ring-2 ring-orange-500' : ''"
                                    class="flex items-center justify-center p-2 rounded-lg bg-orange-400 text-gray-900 text-xs hover:opacity-90 transition">
                                Atardecer
                            </button>
                        </div>
                    </div>
                    <div x-show="!sidebarOpen" x-transition class="flex flex-col space-y-2">
                        <button @click="setTheme('default')" class="w-8 h-8 rounded-full bg-blue-500"></button>
                        <button @click="setTheme('ocean')" class="w-8 h-8 rounded-full bg-cyan-500"></button>
                        <button @click="setTheme('forest')" class="w-8 h-8 rounded-full bg-green-500"></button>
                        <button @click="setTheme('sunset')" class="w-8 h-8 rounded-full bg-orange-400"></button>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <div :class="sidebarOpen ? 'ml-64' : 'ml-16'" class="flex-1 flex flex-col transition-all duration-300">
                <!-- Top Header -->
                <header class="bg-surface glass-effect shadow-sm z-20">
                    <div class="px-4 sm:px-6 lg:px-8 py-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-2xl font-bold text-gray-800">
                                @yield('header', 'Sistema Auxiliar de Bancos')
                            </h2>
                            <div class="flex items-center space-x-4">
                                <span class="text-sm text-gray-600">
                                    <i class="far fa-clock mr-2"></i>
                                    {{ now()->format('d/m/Y H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-6">
                    <div class="fade-in">
                        @yield('content')
                    </div>
                </main>
            </div>
        </div>

        <!-- Alpine.js -->
        <script src="//unpkg.com/alpinejs" defer></script>
    </body>
</html>