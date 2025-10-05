<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="chanel">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#000000">

    <title>{{ config('app.name', 'Sistema Auxiliar Bancos') }} - Luxury Edition</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans antialiased luxury-animate">
    <div class="min-h-screen" style="background-color: var(--bg-primary); color: var(--text-primary);">
        
        <!-- Luxury Navigation -->
        <nav class="luxury-nav" style="background: var(--bg-secondary); border-bottom: 1px solid var(--border-primary);">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center">
                            <h1 class="text-2xl font-bold" style="font-family: var(--font-primary); letter-spacing: 0.05em; color: var(--text-primary);">
                                SISTEMA BANCARIO
                            </h1>
                        </div>

                        <!-- Primary Navigation -->
                        <div class="hidden sm:ml-8 sm:flex sm:space-x-8">
                            <a href="{{ url('/dashboard-luxury') }}" 
                               class="luxury-nav-link inline-flex items-center px-1 pt-1 text-sm font-medium leading-5 transition duration-150 ease-in-out"
                               style="color: var(--text-secondary); border-bottom: 2px solid transparent;">
                                Dashboard
                            </a>
                            <a href="{{ url('/cuentas') }}" 
                               class="luxury-nav-link inline-flex items-center px-1 pt-1 text-sm font-medium leading-5 transition duration-150 ease-in-out"
                               style="color: var(--text-secondary); border-bottom: 2px solid transparent;">
                                Cuentas
                            </a>
                            <a href="{{ url('/movimientos') }}" 
                               class="luxury-nav-link inline-flex items-center px-1 pt-1 text-sm font-medium leading-5 transition duration-150 ease-in-out"
                               style="color: var(--text-secondary); border-bottom: 2px solid transparent;">
                                Movimientos
                            </a>
                            <a href="{{ url('/tipos-movimiento') }}" 
                               class="luxury-nav-link inline-flex items-center px-1 pt-1 text-sm font-medium leading-5 transition duration-150 ease-in-out"
                               style="color: var(--text-secondary); border-bottom: 2px solid transparent;">
                                Tipos de Movimiento
                            </a>
                        </div>
                    </div>

                    <!-- Settings Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md transition ease-in-out duration-150"
                                style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-primary);">
                            <div>Sistema Bancario</div>
                        </button>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button class="inline-flex items-center justify-center p-2 rounded-md transition duration-150 ease-in-out"
                                style="color: var(--text-secondary);"
                                onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile menu -->
            <div class="hidden" id="mobile-menu">
                <div class="pt-2 pb-3 space-y-1">
                    <a href="{{ url('/dashboard-luxury') }}" 
                       class="block pl-3 pr-4 py-2 text-base font-medium transition duration-150 ease-in-out"
                       style="color: var(--text-secondary); border-left: 4px solid transparent;">
                        Dashboard
                    </a>
                    <a href="{{ url('/cuentas') }}" 
                       class="block pl-3 pr-4 py-2 text-base font-medium transition duration-150 ease-in-out"
                       style="color: var(--text-secondary); border-left: 4px solid transparent;">
                        Cuentas
                    </a>
                    <a href="{{ url('/movimientos') }}" 
                       class="block pl-3 pr-4 py-2 text-base font-medium transition duration-150 ease-in-out"
                       style="color: var(--text-secondary); border-left: 4px solid transparent;">
                        Movimientos
                    </a>
                    <a href="{{ url('/tipos-movimiento') }}" 
                       class="block pl-3 pr-4 py-2 text-base font-medium transition duration-150 ease-in-out"
                       style="color: var(--text-secondary); border-left: 4px solid transparent;">
                        Tipos de Movimiento
                    </a>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        @isset($header)
            <header style="background: var(--bg-secondary); border-bottom: 1px solid var(--border-primary); box-shadow: var(--shadow-sm);">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <h2 style="font-family: var(--font-primary); font-size: 1.875rem; font-weight: 600; letter-spacing: 0.025em; color: var(--text-primary);">
                        {{ $header }}
                    </h2>
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    @yield('content')
                    {{ $slot ?? '' }}
                </div>
            </div>
        </main>
    </div>

    <!-- Theme Switcher -->
    <div id="theme-switcher"></div>
    <button class="theme-switcher-toggle" onclick="document.getElementById('theme-switcher').classList.toggle('open')">
        🎨
    </button>

    <!-- Luxury Styles -->
    <style>
        .luxury-nav-link:hover {
            color: var(--accent) !important;
            border-bottom-color: var(--accent) !important;
        }
        
        .luxury-nav-link.active {
            color: var(--primary) !important;
            border-bottom-color: var(--primary) !important;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-secondary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 6px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        /* Selection color */
        ::selection {
            background: var(--accent);
            color: var(--text-inverse);
        }

        /* Focus styles */
        *:focus {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        /* Animations */
        @keyframes luxury-slide-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .luxury-animate {
            animation: luxury-slide-up 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Card styles */
        .luxury-card {
            background: var(--bg-card);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-primary);
            transition: var(--theme-transition);
        }

        .luxury-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        /* Button styles */
        .luxury-button {
            background: var(--primary);
            color: var(--text-inverse);
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border: 2px solid var(--primary);
            transition: var(--theme-transition);
            cursor: pointer;
        }

        .luxury-button:hover {
            background: transparent;
            color: var(--primary);
            box-shadow: var(--shadow-md);
        }

        .luxury-button-secondary {
            background: transparent;
            color: var(--primary);
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border: 2px solid var(--border-accent);
            transition: var(--theme-transition);
            cursor: pointer;
        }

        .luxury-button-secondary:hover {
            background: var(--accent);
            color: var(--text-inverse);
            border-color: var(--accent);
        }

        /* Input styles */
        .luxury-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--bg-card);
            border: 1px solid var(--border-primary);
            border-radius: 8px;
            color: var(--text-primary);
            transition: var(--theme-transition);
        }

        .luxury-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(var(--accent), 0.1);
            outline: none;
        }

        /* Table styles */
        .luxury-table {
            width: 100%;
            background: var(--bg-card);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .luxury-table th {
            background: var(--bg-secondary);
            color: var(--text-primary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid var(--border-primary);
        }

        .luxury-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-primary);
            color: var(--text-secondary);
        }

        .luxury-table tr:hover {
            background: var(--bg-hover);
        }

        /* Badge styles */
        .luxury-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: var(--accent);
            color: var(--text-inverse);
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* Loading animation */
        .luxury-loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid var(--border-primary);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: luxury-spin 0.8s linear infinite;
        }

        @keyframes luxury-spin {
            to { transform: rotate(360deg); }
        }
    </style>

    @stack('scripts')
</body>
</html>