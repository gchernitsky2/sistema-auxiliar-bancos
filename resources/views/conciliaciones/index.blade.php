@extends('layouts.app-modern')

@section('header', 'Conciliaciones Bancarias')

@section('content')
    <div class="space-y-6">
        <!-- Botón de Nueva Conciliación -->
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Gestión de Conciliaciones</h2>
                <p class="text-gray-600 mt-1">Administre las conciliaciones bancarias del sistema</p>
            </div>
            <a href="{{ route('conciliaciones.create') }}" class="btn-primary flex items-center">
                <i class="fas fa-plus-circle mr-2"></i>
                Nueva Conciliación
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg fade-in">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
        @endif

        <!-- Panel Informativo -->
        <div class="bg-gradient-to-r from-purple-500 to-indigo-600 text-gray-900 rounded-xl p-6 shadow-xl">
            <div class="flex items-center">
                <div class="flex-1">
                    <h3 class="text-xl font-bold mb-2">
                        <i class="fas fa-balance-scale mr-2"></i>
                        Módulo de Conciliaciones
                    </h3>
                    <p class="text-gray-800">
                        Este módulo le permite conciliar los movimientos bancarios con los estados de cuenta bancarios, 
                        asegurando que los saldos coincidan y marcando los movimientos como conciliados.
                    </p>
                </div>
                <div class="ml-6">
                    <i class="fas fa-check-double text-6xl text-gray-700"></i>
                </div>
            </div>
        </div>

        <!-- Tabla de Conciliaciones -->
        <div class="bg-surface card-shadow rounded-xl overflow-hidden">
            <div class="gradient-header p-4">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list-check mr-2"></i>
                    Lista de Conciliaciones
                </h3>
            </div>
            <div class="p-6">
                <div class="text-center py-12">
                    <i class="fas fa-clipboard-check text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">Módulo en Desarrollo</h3>
                    <p class="text-gray-500 mb-6">
                        El sistema de conciliaciones bancarias estará disponible próximamente.
                    </p>
                    <div class="flex justify-center space-x-4">
                        <a href="{{ route('movimientos.index') }}" class="btn-primary flex items-center">
                            <i class="fas fa-exchange-alt mr-2"></i>
                            Ver Movimientos
                        </a>
                        <a href="{{ route('cuentas.index') }}" class="btn-secondary flex items-center">
                            <i class="fas fa-credit-card mr-2"></i>
                            Ver Cuentas
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <div class="flex items-center mb-3">
                    <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-import text-gray-900 text-xl"></i>
                    </div>
                    <h4 class="ml-3 font-semibold text-blue-900">Importar Estados</h4>
                </div>
                <p class="text-blue-700 text-sm">
                    Importe estados de cuenta bancarios en formato Excel o CSV para conciliar automáticamente.
                </p>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                <div class="flex items-center mb-3">
                    <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-gray-900 text-xl"></i>
                    </div>
                    <h4 class="ml-3 font-semibold text-green-900">Conciliación Automática</h4>
                </div>
                <p class="text-green-700 text-sm">
                    El sistema detectará y emparejará movimientos similares para agilizar el proceso.
                </p>
            </div>

            <div class="bg-purple-50 border border-purple-200 rounded-xl p-6">
                <div class="flex items-center mb-3">
                    <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-line text-gray-900 text-xl"></i>
                    </div>
                    <h4 class="ml-3 font-semibold text-purple-900">Reportes Detallados</h4>
                </div>
                <p class="text-purple-700 text-sm">
                    Genere reportes de conciliación con diferencias, ajustes y movimientos pendientes.
                </p>
            </div>
        </div>
    </div>
@endsection