@extends('layouts.app-modern')

@section('header', 'Tipos de Movimiento')

@section('content')
    <div class="space-y-6">
        <!-- Encabezado -->
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Catálogo de Tipos de Movimiento</h2>
                <p class="text-gray-600 mt-1">Configure las categorías y tipos de movimientos bancarios</p>
            </div>
            <a href="{{ route('tipos-movimiento.create') }}" class="btn-primary flex items-center">
                <i class="fas fa-plus-circle mr-2"></i>
                Nuevo Tipo
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg fade-in">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
        @endif

        <!-- Panel Informativo -->
        <div class="bg-gradient-to-r from-orange-500 to-red-600 text-gray-900 rounded-xl p-6 shadow-xl">
            <div class="flex items-center">
                <div class="flex-1">
                    <h3 class="text-xl font-bold mb-2">
                        <i class="fas fa-tags mr-2"></i>
                        Gestión de Tipos de Movimiento
                    </h3>
                    <p class="text-gray-800">
                        Organice y categorice los movimientos bancarios para un mejor control y análisis. 
                        Defina tipos como transferencias, depósitos, pagos de servicios, nómina, etc.
                    </p>
                </div>
                <div class="ml-6">
                    <i class="fas fa-layer-group text-6xl text-gray-700"></i>
                </div>
            </div>
        </div>

        <!-- Categorías Predefinidas -->
        <div class="bg-surface card-shadow rounded-xl overflow-hidden">
            <div class="gradient-header p-4">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list mr-2"></i>
                    Tipos de Movimiento Disponibles
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Tipo: Transferencia -->
                    <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-blue-500 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-exchange-alt text-blue-600"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800">Transferencia</h4>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Activo</span>
                        </div>
                        <p class="text-sm text-gray-600">Transferencias entre cuentas propias o a terceros</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="text-xs bg-gray-200 px-2 py-1 rounded">15 movimientos</span>
                            <span class="text-xs bg-blue-200 px-2 py-1 rounded">Cargo/Abono</span>
                        </div>
                    </div>

                    <!-- Tipo: Depósito -->
                    <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-green-500 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-arrow-down text-green-600"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800">Depósito</h4>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Activo</span>
                        </div>
                        <p class="text-sm text-gray-600">Depósitos en efectivo o cheques</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="text-xs bg-gray-200 px-2 py-1 rounded">8 movimientos</span>
                            <span class="text-xs bg-green-200 px-2 py-1 rounded">Solo Abono</span>
                        </div>
                    </div>

                    <!-- Tipo: Pago de Servicios -->
                    <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-red-500 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-file-invoice-dollar text-red-600"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800">Pago de Servicios</h4>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Activo</span>
                        </div>
                        <p class="text-sm text-gray-600">Pagos de luz, agua, internet, etc.</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="text-xs bg-gray-200 px-2 py-1 rounded">23 movimientos</span>
                            <span class="text-xs bg-red-200 px-2 py-1 rounded">Solo Cargo</span>
                        </div>
                    </div>

                    <!-- Tipo: Nómina -->
                    <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-purple-500 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-users text-purple-600"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800">Nómina</h4>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Activo</span>
                        </div>
                        <p class="text-sm text-gray-600">Pagos de sueldos y salarios</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="text-xs bg-gray-200 px-2 py-1 rounded">45 movimientos</span>
                            <span class="text-xs bg-purple-200 px-2 py-1 rounded">Cargo/Abono</span>
                        </div>
                    </div>

                    <!-- Tipo: Comisiones -->
                    <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-yellow-500 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-percentage text-yellow-600"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800">Comisiones Bancarias</h4>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Activo</span>
                        </div>
                        <p class="text-sm text-gray-600">Comisiones y cargos bancarios</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="text-xs bg-gray-200 px-2 py-1 rounded">12 movimientos</span>
                            <span class="text-xs bg-yellow-200 px-2 py-1 rounded">Solo Cargo</span>
                        </div>
                    </div>

                    <!-- Tipo: Otros -->
                    <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-gray-500 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-ellipsis-h text-gray-600"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800">Otros</h4>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Activo</span>
                        </div>
                        <p class="text-sm text-gray-600">Otros tipos de movimientos</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="text-xs bg-gray-200 px-2 py-1 rounded">5 movimientos</span>
                            <span class="text-xs bg-gray-200 px-2 py-1 rounded">Cargo/Abono</span>
                        </div>
                    </div>
                </div>

                <!-- Botón para agregar más -->
                <div class="mt-6 text-center">
                    <a href="{{ route('movimientos.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-gray-900 rounded-lg hover:from-blue-600 hover:to-blue-700 transition">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Volver a Movimientos
                    </a>
                </div>
            </div>
        </div>

        <!-- Información -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
            <p class="text-sm text-yellow-800">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Nota:</strong> Los tipos de movimiento ayudan a categorizar y organizar mejor sus transacciones bancarias. 
                Puede asignar un tipo a cada movimiento para facilitar los reportes y análisis.
            </p>
        </div>
    </div>
@endsection