@extends('layouts.app-modern')

@section('header', 'Dashboard')

@section('content')
    <div class="space-y-6">
            <!-- Tarjetas de Resumen -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-surface card-shadow rounded-xl overflow-hidden">
                    <div class="gradient-header h-2"></div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="fas fa-wallet text-green-600 text-2xl"></i>
                            </div>
                            <span class="text-sm text-green-600 font-semibold">
                                <i class="fas fa-arrow-up mr-1"></i>+12.5%
                            </span>
                        </div>
                        <h3 class="text-sm font-medium text-light mb-2">Saldo Total</h3>
                        <p class="text-3xl font-bold text-primary">
                            ${{ number_format($totalSaldo, 2) }}
                        </p>
                        <p class="text-xs text-light mt-2">Actualizado hoy</p>
                    </div>
                </div>

                <div class="bg-surface card-shadow rounded-xl overflow-hidden">
                    <div class="gradient-header h-2"></div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fas fa-credit-card text-blue-600 text-2xl"></i>
                            </div>
                            <span class="text-sm text-blue-600 font-semibold">Activas</span>
                        </div>
                        <h3 class="text-sm font-medium text-light mb-2">Cuentas Bancarias</h3>
                        <p class="text-3xl font-bold text-primary">
                            {{ $cuentas->count() }}
                        </p>
                        <p class="text-xs text-light mt-2">{{ $cuentas->where('activa', true)->count() }} activas</p>
                    </div>
                </div>

                <div class="bg-surface card-shadow rounded-xl overflow-hidden">
                    <div class="gradient-header h-2"></div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <i class="fas fa-exchange-alt text-purple-600 text-2xl"></i>
                            </div>
                            <span class="text-sm text-purple-600 font-semibold">Este mes</span>
                        </div>
                        <h3 class="text-sm font-medium text-light mb-2">Movimientos</h3>
                        <p class="text-3xl font-bold text-primary">
                            {{ $movimientosRecientes->count() }}
                        </p>
                        <p class="text-xs text-light mt-2">Últimos 30 días</p>
                    </div>
                </div>
            </div>

            <!-- Acciones Rápidas - Estilo Property Sync -->
            <div class="mt-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Acciones Rápidas</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Nueva Propiedad -->
                    <a href="{{ route('propiedades.create') }}" class="bg-white rounded-xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border-2 border-orange-200 hover:border-orange-400 group">
                        <div class="flex flex-col items-center text-center space-y-4">
                            <div class="w-16 h-16 rounded-full bg-orange-100 group-hover:bg-orange-500 flex items-center justify-center transition-colors duration-300">
                                <i class="fas fa-plus text-orange-600 group-hover:text-white text-2xl transition-colors duration-300"></i>
                            </div>
                            <span class="font-semibold text-gray-900">Nueva Propiedad</span>
                        </div>
                    </a>

                    <!-- Nuevo Inquilino -->
                    <a href="{{ route('inquilinos.create') }}" class="bg-white rounded-xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border-2 border-teal-200 hover:border-teal-400 group">
                        <div class="flex flex-col items-center text-center space-y-4">
                            <div class="w-16 h-16 rounded-full bg-teal-100 group-hover:bg-teal-600 flex items-center justify-center transition-colors duration-300">
                                <i class="fas fa-user-plus text-teal-600 group-hover:text-white text-2xl transition-colors duration-300"></i>
                            </div>
                            <span class="font-semibold text-gray-900">Nuevo Inquilino</span>
                        </div>
                    </a>

                    <!-- Registrar Pago -->
                    <a href="{{ route('movimientos.create') }}" class="bg-white rounded-xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border-2 border-blue-200 hover:border-blue-400 group">
                        <div class="flex flex-col items-center text-center space-y-4">
                            <div class="w-16 h-16 rounded-full bg-blue-100 group-hover:bg-blue-600 flex items-center justify-center transition-colors duration-300">
                                <i class="fas fa-credit-card text-blue-600 group-hover:text-white text-2xl transition-colors duration-300"></i>
                            </div>
                            <span class="font-semibold text-gray-900">Registrar Pago</span>
                        </div>
                    </a>

                    <!-- Nueva Solicitud -->
                    <a href="{{ route('solicitudes.create') }}" class="bg-white rounded-xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border-2 border-amber-200 hover:border-amber-400 group">
                        <div class="flex flex-col items-center text-center space-y-4">
                            <div class="w-16 h-16 rounded-full bg-amber-100 group-hover:bg-amber-600 flex items-center justify-center transition-colors duration-300">
                                <i class="fas fa-wrench text-amber-600 group-hover:text-white text-2xl transition-colors duration-300"></i>
                            </div>
                            <span class="font-semibold text-gray-900">Nueva Solicitud</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Tablas -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
                <!-- Cuentas Bancarias -->
                <div class="bg-surface card-shadow rounded-xl overflow-hidden">
                    <div class="gradient-header p-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-building-columns mr-2"></i>
                            Cuentas Bancarias
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            @forelse($cuentas as $cuenta)
                            <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center">
                                        <i class="fas fa-university text-primary"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-sm">{{ $cuenta->banco->nombre }}</p>
                                        <p class="text-xs text-light">{{ $cuenta->numero_cuenta }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-lg text-primary">${{ number_format($cuenta->saldo_actual, 2) }}</p>
                                    <p class="text-xs text-light">{{ $cuenta->tipo_cuenta }}</p>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-3"></i>
                                <p>No hay cuentas registradas</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Movimientos Recientes -->
                <div class="bg-surface card-shadow rounded-xl overflow-hidden">
                    <div class="gradient-header p-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-clock-rotate-left mr-2"></i>
                            Movimientos Recientes
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            @forelse($movimientosRecientes as $movimiento)
                            <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full {{ $movimiento->tipo == 'cargo' ? 'bg-red-100' : 'bg-green-100' }} flex items-center justify-center">
                                        <i class="fas {{ $movimiento->tipo == 'cargo' ? 'fa-arrow-up text-red-600' : 'fa-arrow-down text-green-600' }}"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-sm">{{ Str::limit($movimiento->concepto, 25) }}</p>
                                        <p class="text-xs text-light">{{ $movimiento->fecha_movimiento->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-lg {{ $movimiento->tipo == 'cargo' ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $movimiento->tipo == 'cargo' ? '-' : '+' }}${{ number_format($movimiento->monto, 2) }}
                                    </p>
                                    <span class="text-xs px-2 py-1 rounded-full {{ $movimiento->estado == 'pendiente' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                        {{ ucfirst($movimiento->estado) }}
                                    </span>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-receipt text-4xl mb-3"></i>
                                <p>No hay movimientos recientes</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
