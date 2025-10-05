@extends('layouts.app-modern')

@section('header', 'Nuevo Tipo de Movimiento')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-surface card-shadow rounded-xl overflow-hidden">
        <div class="gradient-header p-6">
            <h3 class="text-xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-plus-circle mr-3"></i>
                Crear Nuevo Tipo de Movimiento
            </h3>
        </div>
        
        <div class="p-6">
            <div class="text-center py-12">
                <i class="fas fa-tools text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Funcionalidad en Desarrollo</h3>
                <p class="text-gray-500 mb-6">
                    La gestión de tipos de movimiento estará disponible próximamente.
                </p>
                <a href="{{ route('movimientos.index') }}" class="btn-primary flex items-center inline-flex">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver a Movimientos
                </a>
            </div>
        </div>
    </div>
</div>
@endsection