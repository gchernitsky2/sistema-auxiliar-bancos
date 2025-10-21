<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="appData()" x-init="init()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Sistema Auxiliar de Bancos') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* CSS Variables for Dynamic Theming */
        :root {
            --primary-hue: 240;
            --primary-sat: 100%;
            --primary-light: 60%;
            --bg-primary: hsla(var(--primary-hue), var(--primary-sat), var(--primary-light), 1);
            --bg-primary-50: hsla(var(--primary-hue), var(--primary-sat), 95%, 1);
            --bg-primary-900: hsla(var(--primary-hue), var(--primary-sat), 15%, 1);
            
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            
            --neumorphism-light: #ffffff;
            --neumorphism-shadow: rgba(0, 0, 0, 0.1);
            --neumorphism-inset: inset 0 2px 4px rgba(0, 0, 0, 0.06);
        }
        
        [x-cloak] { display: none !important; }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background: #f5f5f5;
            min-height: 100vh;
            position: relative;
        }
        
        /* Color Schemes */
        body.scheme-gray {
            background: linear-gradient(135deg, #8e9eab 0%, #eef2f3 100%);
        }
        
        body.scheme-brown {
            background: linear-gradient(135deg, #d4a574 0%, #f5e6d3 100%);
        }
        
        body.scheme-gold {
            background: linear-gradient(135deg, #ffd700 0%, #fff8dc 100%);
        }
        
        body.scheme-blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        /* Dark mode styles */
        .dark {
            --glass-bg: rgba(0, 0, 0, 0.2);
            --glass-border: rgba(255, 255, 255, 0.1);
            --neumorphism-light: #1a1a2e;
            --neumorphism-shadow: rgba(0, 0, 0, 0.3);
        }
        
        .dark body {
            background: linear-gradient(135deg, #0f0f23 0%, #16213e 50%, #0f0f23 100%);
        }
        
        /* Animated Background */
        .animated-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .gradient-orb {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, 
                hsla(var(--primary-hue), 80%, 70%, 0.4),
                hsla(calc(var(--primary-hue) + 60), 80%, 70%, 0.4)
            );
            filter: blur(40px);
            animation: float 20s infinite ease-in-out;
        }
        
        .orb-1 {
            width: 300px;
            height: 300px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .orb-2 {
            width: 400px;
            height: 400px;
            top: 60%;
            right: 10%;
            animation-delay: -5s;
        }
        
        .orb-3 {
            width: 200px;
            height: 200px;
            bottom: 20%;
            left: 30%;
            animation-delay: -10s;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(50px, -50px) rotate(90deg); }
            50% { transform: translate(-30px, -80px) rotate(180deg); }
            75% { transform: translate(-50px, 30px) rotate(270deg); }
        }
        
        /* Glassmorphism Effects */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
        }
        
        .glass-strong {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }
        
        /* Neumorphism Effects */
        .neomorphism {
            background: var(--neumorphism-light);
            box-shadow: 
                8px 8px 16px var(--neumorphism-shadow),
                -8px -8px 16px rgba(255, 255, 255, 0.8);
            border: none;
        }
        
        .neomorphism-inset {
            background: var(--neumorphism-light);
            box-shadow: var(--neumorphism-inset);
        }
        
        /* Floating Navigation */
        .floating-nav {
            position: fixed;
            top: 50%;
            left: 30px;
            transform: translateY(-50%);
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .nav-item {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .nav-item:hover {
            transform: scale(1.1) translateX(10px);
            background: var(--bg-primary);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        
        .nav-item.active {
            background: var(--bg-primary);
            transform: scale(1.05) translateX(5px);
        }
        
        .nav-item i {
            font-size: 22px;
            color: white;
            transition: all 0.3s ease;
        }
        
        /* Tooltip for nav items */
        .nav-tooltip {
            position: absolute;
            left: 80px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            pointer-events: none;
        }
        
        .nav-item:hover .nav-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateY(-50%) translateX(10px);
        }
        
        /* Modern Sidebar */
        .modern-sidebar {
            position: fixed;
            top: 0;
            left: -400px;
            width: 380px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 2000;
            transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
            overflow-y: auto;
        }
        
        .modern-sidebar.open {
            left: 0;
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 1500;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        /* Mobile Menu Button */
        .mobile-menu-btn {
            position: fixed;
            top: 25px;
            left: 25px;
            z-index: 3000;
            width: 55px;
            height: 55px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-btn:hover {
            transform: scale(1.05);
            background: rgba(255, 255, 255, 0.2);
        }
        
        .hamburger {
            width: 24px;
            height: 18px;
            position: relative;
        }
        
        .hamburger span {
            display: block;
            position: absolute;
            height: 2px;
            width: 100%;
            background: white;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        
        .hamburger span:nth-child(1) { top: 0; }
        .hamburger span:nth-child(2) { top: 8px; }
        .hamburger span:nth-child(3) { top: 16px; }
        
        .mobile-menu-btn.active .hamburger span:nth-child(1) {
            transform: rotate(45deg);
            top: 8px;
        }
        
        .mobile-menu-btn.active .hamburger span:nth-child(2) {
            opacity: 0;
        }
        
        .mobile-menu-btn.active .hamburger span:nth-child(3) {
            transform: rotate(-45deg);
            top: 8px;
        }
        
        /* Main Content Area */
        .main-content {
            margin-left: 0;
            min-height: 100vh;
            padding: 100px 25px 25px 25px;
            transition: all 0.3s ease;
        }
        
        .content-container {
            max-width: 1400px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        /* Scheme-specific container styles */
        .scheme-gray .content-container {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(142, 158, 171, 0.2);
        }
        
        .scheme-brown .content-container {
            background: rgba(255, 251, 245, 0.95);
            border: 1px solid rgba(212, 165, 116, 0.2);
        }
        
        .scheme-gold .content-container {
            background: rgba(255, 255, 250, 0.95);
            border: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .scheme-blue .content-container {
            background: rgba(250, 252, 255, 0.95);
            border: 1px solid rgba(79, 172, 254, 0.2);
        }
        
        /* Card Styles with 3D Effects */
        .modern-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 25px;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
        }
        
        .modern-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.4), 
                transparent
            );
        }
        
        .modern-card:hover {
            transform: translateY(-8px) rotateX(5deg);
            box-shadow: 
                0 25px 60px rgba(0, 0, 0, 0.15),
                0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        /* Status Indicators with Pulse Animation */
        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            position: relative;
            display: inline-block;
        }
        
        .status-indicator.active {
            background: #10b981;
            animation: pulse-green 2s infinite;
        }
        
        .status-indicator.inactive {
            background: #ef4444;
            animation: pulse-red 2s infinite;
        }
        
        .status-indicator.pending {
            background: #f59e0b;
            animation: pulse-yellow 2s infinite;
        }
        
        @keyframes pulse-green {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
        
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        
        @keyframes pulse-yellow {
            0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); }
            100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
        }
        
        /* Modern Buttons */
        .btn-modern {
            position: relative;
            padding: 12px 24px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            overflow: hidden;
            background: linear-gradient(135deg, var(--bg-primary), hsla(calc(var(--primary-hue) + 20), var(--primary-sat), 65%, 1));
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-modern:hover::before {
            left: 100%;
        }
        
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        /* Dark Mode Toggle */
        .dark-mode-toggle {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 3000;
            width: 55px;
            height: 55px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .dark-mode-toggle:hover {
            transform: scale(1.05);
            background: rgba(255, 255, 255, 0.2);
        }
        
        .dark-mode-toggle i {
            font-size: 22px;
            color: white;
            transition: all 0.3s ease;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .floating-nav {
                display: none;
            }
            
            .main-content {
                padding: 15px;
            }
            
            .content-container {
                padding: 20px;
                border-radius: 15px;
            }
            
            .modern-sidebar {
                width: 100%;
                left: -100%;
            }
        }
        
        /* Micro-interactions */
        .interactive-element {
            transition: all 0.2s ease;
        }
        
        .interactive-element:hover {
            transform: scale(1.02);
        }
        
        .interactive-element:active {
            transform: scale(0.98);
        }
        
        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
        
        /* Loading Animation */
        .loading-shimmer {
            background: linear-gradient(90deg, 
                rgba(255, 255, 255, 0.0) 0%, 
                rgba(255, 255, 255, 0.1) 50%, 
                rgba(255, 255, 255, 0.0) 100%
            );
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        /* Theme Color Variants */
        .theme-blue { --primary-hue: 240; }
        .theme-purple { --primary-hue: 280; }
        .theme-pink { --primary-hue: 320; }
        .theme-green { --primary-hue: 160; }
        .theme-orange { --primary-hue: 30; }
        .theme-teal { --primary-hue: 180; }
        
        /* Notification Toast */
        .toast {
            position: fixed;
            top: 100px;
            right: 25px;
            z-index: 4000;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 15px 20px;
            color: white;
            font-weight: 500;
            transform: translateX(400px);
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        .toast.show {
            transform: translateX(0);
        }
        
        .toast.success {
            border-left: 4px solid #10b981;
        }
        
        .toast.error {
            border-left: 4px solid #ef4444;
        }
        
        .toast.info {
            border-left: 4px solid #3b82f6;
        }
    </style>
</head>

<body :class="{ 'dark': darkMode, [colorScheme]: true }" class="antialiased">
    <!-- Animated Background -->
    <div class="animated-background">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
    </div>

    <!-- Mobile Menu Button -->
    <button @click="toggleSidebar()" 
            :class="{ 'active': sidebarOpen }"
            class="mobile-menu-btn">
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </button>

    <!-- Dark Mode Toggle -->
    <button @click="toggleDarkMode()" class="dark-mode-toggle">
        <i :class="darkMode ? 'fas fa-sun' : 'fas fa-moon'"></i>
    </button>

    <!-- Floating Navigation -->
    <nav class="floating-nav hidden lg:flex">
        <a href="{{ route('dashboard') }}" 
           class="nav-item interactive-element {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <div class="nav-tooltip">Dashboard</div>
        </a>
        <a href="{{ route('bancos.index') }}" 
           class="nav-item interactive-element {{ request()->routeIs('bancos.*') ? 'active' : '' }}">
            <i class="fas fa-university"></i>
            <div class="nav-tooltip">Bancos</div>
        </a>
        <a href="{{ route('cuentas.index') }}" 
           class="nav-item interactive-element {{ request()->routeIs('cuentas.*') ? 'active' : '' }}">
            <i class="fas fa-credit-card"></i>
            <div class="nav-tooltip">Cuentas</div>
        </a>
        <a href="{{ route('movimientos.index') }}" 
           class="nav-item interactive-element {{ request()->routeIs('movimientos.*') ? 'active' : '' }}">
            <i class="fas fa-exchange-alt"></i>
            <div class="nav-tooltip">Movimientos</div>
        </a>
        <a href="{{ route('auxiliar.index') }}" 
           class="nav-item interactive-element {{ request()->routeIs('auxiliar.*') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i>
            <div class="nav-tooltip">Auxiliar</div>
        </a>
        <a href="{{ route('conciliaciones.index') }}" 
           class="nav-item interactive-element {{ request()->routeIs('conciliaciones.*') ? 'active' : '' }}">
            <i class="fas fa-balance-scale"></i>
            <div class="nav-tooltip">Conciliaciones</div>
        </a>
    </nav>

    <!-- Sidebar Overlay -->
    <div @click="sidebarOpen = false" 
         :class="{ 'active': sidebarOpen }"
         class="sidebar-overlay"></div>

    <!-- Modern Sidebar -->
    <aside :class="{ 'open': sidebarOpen }" class="modern-sidebar">
        <!-- Sidebar Header -->
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl glass flex items-center justify-center">
                    <i class="fas fa-landmark text-gray-900 text-xl"></i>
                </div>
                <div>
                    <h1 class="text-gray-900 font-bold text-xl">SAB System</h1>
                    <p class="text-gray-700 text-sm">Sistema Auxiliar de Bancos</p>
                </div>
            </div>
        </div>

        <!-- Quick Action -->
        <div class="p-6">
            <a href="{{ route('movimientos.create-multiple') }}" 
               @click="sidebarOpen = false"
               class="btn-modern w-full justify-center">
                <i class="fas fa-plus"></i>
                Nuevo Movimiento
            </a>
        </div>

        <!-- Navigation Menu -->
        <nav class="px-4 space-y-2">
            <a href="{{ route('dashboard') }}" 
               @click="sidebarOpen = false"
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-800 hover:text-gray-900 hover:bg-white/10 transition-all {{ request()->routeIs('dashboard') ? 'bg-white/15 text-gray-900' : '' }}">
                <i class="fas fa-home text-lg"></i>
                <span class="font-medium">Dashboard</span>
                @if(request()->routeIs('dashboard'))
                    <div class="status-indicator active ml-auto"></div>
                @endif
            </a>
            
            <a href="{{ route('bancos.index') }}" 
               @click="sidebarOpen = false"
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-800 hover:text-gray-900 hover:bg-white/10 transition-all {{ request()->routeIs('bancos.*') ? 'bg-white/15 text-gray-900' : '' }}">
                <i class="fas fa-university text-lg"></i>
                <span class="font-medium">Bancos</span>
                @if(request()->routeIs('bancos.*'))
                    <div class="status-indicator active ml-auto"></div>
                @endif
            </a>
            
            <a href="{{ route('cuentas.index') }}" 
               @click="sidebarOpen = false"
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-800 hover:text-gray-900 hover:bg-white/10 transition-all {{ request()->routeIs('cuentas.*') ? 'bg-white/15 text-gray-900' : '' }}">
                <i class="fas fa-credit-card text-lg"></i>
                <span class="font-medium">Cuentas</span>
                @if(request()->routeIs('cuentas.*'))
                    <div class="status-indicator active ml-auto"></div>
                @endif
            </a>
            
            <a href="{{ route('movimientos.index') }}" 
               @click="sidebarOpen = false"
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-800 hover:text-gray-900 hover:bg-white/10 transition-all {{ request()->routeIs('movimientos.*') ? 'bg-white/15 text-gray-900' : '' }}">
                <i class="fas fa-exchange-alt text-lg"></i>
                <span class="font-medium">Movimientos</span>
                @if(request()->routeIs('movimientos.*'))
                    <div class="status-indicator active ml-auto"></div>
                @endif
            </a>
            
            <a href="{{ route('auxiliar.index') }}" 
               @click="sidebarOpen = false"
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-800 hover:text-gray-900 hover:bg-white/10 transition-all {{ request()->routeIs('auxiliar.*') ? 'bg-white/15 text-gray-900' : '' }}">
                <i class="fas fa-chart-line text-lg"></i>
                <span class="font-medium">Auxiliar Bancario</span>
                @if(request()->routeIs('auxiliar.*'))
                    <div class="status-indicator active ml-auto"></div>
                @endif
            </a>
            
            <a href="{{ route('conciliaciones.index') }}" 
               @click="sidebarOpen = false"
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-800 hover:text-gray-900 hover:bg-white/10 transition-all {{ request()->routeIs('conciliaciones.*') ? 'bg-white/15 text-gray-900' : '' }}">
                <i class="fas fa-balance-scale text-lg"></i>
                <span class="font-medium">Conciliaciones</span>
                @if(request()->routeIs('conciliaciones.*'))
                    <div class="status-indicator active ml-auto"></div>
                @endif
            </a>
            
            <a href="{{ route('tipos-movimiento.index') }}" 
               @click="sidebarOpen = false"
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-800 hover:text-gray-900 hover:bg-white/10 transition-all {{ request()->routeIs('tipos-movimiento.*') ? 'bg-white/15 text-gray-900' : '' }}">
                <i class="fas fa-tags text-lg"></i>
                <span class="font-medium">Tipos de Movimiento</span>
                @if(request()->routeIs('tipos-movimiento.*'))
                    <div class="status-indicator active ml-auto"></div>
                @endif
            </a>
        </nav>

        <!-- Color Scheme Selector -->
        <div class="p-6 border-t border-white/10 mt-auto">
            <h3 class="text-gray-900 font-semibold mb-4">
                <i class="fas fa-palette mr-2"></i>
                Esquema de Colores
            </h3>
            <div class="grid grid-cols-2 gap-3">
                <button @click="setColorScheme('scheme-gray')" 
                        :class="{ 'ring-2 ring-gray-600': colorScheme === 'scheme-gray' }"
                        class="px-3 py-2 rounded-lg bg-gradient-to-r from-gray-500 to-gray-300 text-white text-sm font-medium transition-all hover:scale-105">
                    Grises
                </button>
                <button @click="setColorScheme('scheme-brown')" 
                        :class="{ 'ring-2 ring-amber-600': colorScheme === 'scheme-brown' }"
                        class="px-3 py-2 rounded-lg bg-gradient-to-r from-amber-700 to-amber-200 text-white text-sm font-medium transition-all hover:scale-105">
                    Café/Beige
                </button>
                <button @click="setColorScheme('scheme-gold')" 
                        :class="{ 'ring-2 ring-yellow-600': colorScheme === 'scheme-gold' }"
                        class="px-3 py-2 rounded-lg bg-gradient-to-r from-yellow-500 to-yellow-200 text-gray-800 text-sm font-medium transition-all hover:scale-105">
                    Dorados
                </button>
                <button @click="setColorScheme('scheme-blue')" 
                        :class="{ 'ring-2 ring-blue-600': colorScheme === 'scheme-blue' }"
                        class="px-3 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-cyan-300 text-white text-sm font-medium transition-all hover:scale-105">
                    Azules
                </button>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="content-container">
            <!-- Page Header -->
            <header class="mb-8">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            @yield('header', 'Sistema Auxiliar de Bancos')
                        </h1>
                        <p class="text-gray-700">
                            @yield('subtitle', 'Gestión moderna de transacciones bancarias')
                        </p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="glass rounded-xl px-4 py-2">
                            <span class="text-gray-800 text-sm">
                                <i class="far fa-calendar mr-2"></i>
                                {{ now()->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="glass rounded-xl px-4 py-2">
                            <span class="text-gray-800 text-sm">
                                <i class="far fa-clock mr-2"></i>
                                <span x-text="currentTime"></span>
                            </span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="space-y-6">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- Toast Notifications -->
    <div id="toast-container" class="fixed top-20 right-6 z-50 space-y-3"></div>

    <script>
        function appData() {
            return {
                sidebarOpen: false,
                darkMode: localStorage.getItem('darkMode') === 'true',
                colorScheme: localStorage.getItem('colorScheme') || 'scheme-gray',
                currentTheme: localStorage.getItem('theme') || 'theme-blue',
                currentTime: '',
                
                init() {
                    this.updateTime();
                    setInterval(() => this.updateTime(), 1000);
                    
                    // Apply saved color scheme
                    document.body.classList.add(this.colorScheme);
                },
                
                toggleSidebar() {
                    this.sidebarOpen = !this.sidebarOpen;
                },
                
                toggleDarkMode() {
                    this.darkMode = !this.darkMode;
                    localStorage.setItem('darkMode', this.darkMode);
                },
                
                setColorScheme(scheme) {
                    // Remove old scheme
                    document.body.classList.remove(this.colorScheme);
                    
                    // Add new scheme
                    this.colorScheme = scheme;
                    document.body.classList.add(scheme);
                    localStorage.setItem('colorScheme', scheme);
                    
                    // Close sidebar on mobile
                    if (window.innerWidth < 768) {
                        this.sidebarOpen = false;
                    }
                    
                    this.showToast('Esquema de colores actualizado', 'success');
                },
                
                setTheme(theme) {
                    // Remove old theme
                    document.body.classList.remove(this.currentTheme);
                    
                    // Add new theme
                    this.currentTheme = theme;
                    document.body.classList.add(theme);
                    localStorage.setItem('theme', theme);
                    
                    // Close sidebar on mobile
                    if (window.innerWidth < 768) {
                        this.sidebarOpen = false;
                    }
                    
                    this.showToast('Tema actualizado', 'success');
                },
                
                updateTime() {
                    const now = new Date();
                    this.currentTime = now.toLocaleTimeString('es-ES', { 
                        hour: '2-digit', 
                        minute: '2-digit'
                    });
                },
                
                showToast(message, type = 'info') {
                    const toast = document.createElement('div');
                    toast.className = `toast ${type}`;
                    toast.innerHTML = `
                        <div class="flex items-center space-x-3">
                            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
                            <span>${message}</span>
                        </div>
                    `;
                    
                    document.getElementById('toast-container').appendChild(toast);
                    
                    // Show toast
                    setTimeout(() => {
                        toast.classList.add('show');
                    }, 100);
                    
                    // Hide and remove toast
                    setTimeout(() => {
                        toast.classList.remove('show');
                        setTimeout(() => {
                            toast.remove();
                        }, 400);
                    }, 3000);
                }
            }
        }
        
        // Global functions for compatibility
        window.showToast = function(message, type = 'info') {
            Alpine.store('app')?.showToast(message, type) || 
            console.log(`Toast: ${message} (${type})`);
        };
        
        // Enhanced table interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to table rows
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                if (!row.classList.contains('detail-row')) {
                    row.addEventListener('mouseenter', function() {
                        this.style.transform = 'scale(1.01)';
                        this.style.backgroundColor = 'rgba(255, 255, 255, 0.1)';
                    });
                    
                    row.addEventListener('mouseleave', function() {
                        this.style.transform = 'scale(1)';
                        this.style.backgroundColor = '';
                    });
                }
            });
            
            // Add click-to-expand functionality
            tableRows.forEach(row => {
                if (!row.classList.contains('detail-row')) {
                    row.style.cursor = 'pointer';
                    row.addEventListener('click', function(e) {
                        if (e.target.closest('a, button, input, select')) return;
                        
                        const nextRow = this.nextElementSibling;
                        if (nextRow && nextRow.classList.contains('detail-row')) {
                            nextRow.classList.toggle('hidden');
                            this.classList.toggle('bg-white/10');
                        }
                    });
                }
            });
        });
        
        // Modern loading states
        function showLoading(element) {
            element.classList.add('loading-shimmer');
            element.style.pointerEvents = 'none';
        }
        
        function hideLoading(element) {
            element.classList.remove('loading-shimmer');
            element.style.pointerEvents = '';
        }
        
        // Enhanced form interactions
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-blue-400/50');
                });

                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-blue-400/50');
                });
            });
        });
    </script>

    <!-- Sistema Global de Formato Contable -->
    <script src="{{ asset('js/accounting-format.js') }}"></script>
</body>
</html>