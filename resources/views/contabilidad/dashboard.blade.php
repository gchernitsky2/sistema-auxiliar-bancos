@extends('layouts.app-gray')

@section('content')
    <div class="mb-4">
        <h2 class="text-2xl font-bold mb-2" style="color: var(--text-primary);">
            <i class="fas fa-calculator mr-2" style="color: var(--accent);"></i>
            Dashboard de Contabilidad
        </h2>

        @if($periodoActual)
            <p style="color: var(--text-muted); font-size: 0.9rem;">
                Período Activo: <strong>{{ $periodoActual->nombre }}</strong>
                ({{ \Carbon\Carbon::parse($periodoActual->fecha_inicio)->format('d/m/Y') }} -
                {{ \Carbon\Carbon::parse($periodoActual->fecha_fin)->format('d/m/Y') }})
            </p>
        @else
            <div class="gray-card" style="border-left: 4px solid #ef4444; padding: 1rem;">
                <p style="color: #ef4444;">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    No hay un período contable activo. Por favor, crea uno para comenzar.
                </p>
            </div>
        @endif
    </div>

    <!-- Estadísticas Principales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total Pólizas -->
        <div class="gray-card" style="border-left: 4px solid #3b82f6; padding: 1rem;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">TOTAL PÓLIZAS</p>
                    <p style="color: #3b82f6; font-size: 2rem; font-weight: 700;">
                        {{ $estadisticas['total_polizas'] ?? 0 }}
                    </p>
                </div>
                <div style="background: rgba(59, 130, 246, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-file-invoice" style="color: #3b82f6; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <!-- Pólizas Aprobadas -->
        <div class="gray-card" style="border-left: 4px solid #22c55e; padding: 1rem;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">APROBADAS</p>
                    <p style="color: #22c55e; font-size: 2rem; font-weight: 700;">
                        {{ $estadisticas['polizas_aprobadas'] ?? 0 }}
                    </p>
                </div>
                <div style="background: rgba(34, 197, 94, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-check-circle" style="color: #22c55e; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <!-- Total Ingresos -->
        <div class="gray-card" style="border-left: 4px solid #10b981; padding: 1rem;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">TOTAL INGRESOS</p>
                    <p style="color: #10b981; font-size: 1.5rem; font-weight: 700;">
                        ${{ number_format($estadisticas['total_ingresos'] ?? 0, 2) }}
                    </p>
                </div>
                <div style="background: rgba(16, 185, 129, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-arrow-up" style="color: #10b981; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <!-- Total Egresos -->
        <div class="gray-card" style="border-left: 4px solid #ef4444; padding: 1rem;">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">TOTAL EGRESOS</p>
                    <p style="color: #ef4444; font-size: 1.5rem; font-weight: 700;">
                        ${{ number_format($estadisticas['total_egresos'] ?? 0, 2) }}
                    </p>
                </div>
                <div style="background: rgba(239, 68, 68, 0.1); padding: 1rem; border-radius: 50%;">
                    <i class="fas fa-arrow-down" style="color: #ef4444; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Utilidad Neta -->
    <div class="gray-card mb-6" style="border-left: 4px solid {{ $utilidadNeta >= 0 ? '#10b981' : '#ef4444' }}; padding: 1.5rem;">
        <div class="flex items-center justify-between">
            <div>
                <h3 style="color: var(--text-primary); font-size: 1.2rem; font-weight: 600; margin-bottom: 0.5rem;">
                    Utilidad Neta del Período
                </h3>
                <p style="color: {{ $utilidadNeta >= 0 ? '#10b981' : '#ef4444' }}; font-size: 2.5rem; font-weight: 700;">
                    ${{ number_format($utilidadNeta, 2) }}
                </p>
            </div>
            <div style="background: rgba({{ $utilidadNeta >= 0 ? '16, 185, 129' : '239, 68, 68' }}, 0.1); padding: 1.5rem; border-radius: 50%;">
                <i class="fas fa-{{ $utilidadNeta >= 0 ? 'trophy' : 'exclamation-triangle' }}"
                   style="color: {{ $utilidadNeta >= 0 ? '#10b981' : '#ef4444' }}; font-size: 2rem;"></i>
            </div>
        </div>
    </div>

    <!-- Accesos Rápidos -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-3" style="color: var(--text-primary);">
            <i class="fas fa-bolt mr-2" style="color: var(--accent);"></i>
            Accesos Rápidos
        </h3>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
            <!-- Catálogo de Cuentas -->
            <a href="{{ route('contabilidad.catalogo-cuentas') }}" class="gray-card hover-card" style="padding: 1rem; text-align: center;">
                <div style="background: rgba(59, 130, 246, 0.1); padding: 0.8rem; border-radius: 50%; display: inline-block; margin-bottom: 0.5rem;">
                    <i class="fas fa-book" style="color: #3b82f6; font-size: 1.5rem;"></i>
                </div>
                <p style="color: var(--text-primary); font-size: 0.85rem; font-weight: 500;">Catálogo de Cuentas</p>
            </a>

            <!-- Pólizas -->
            <a href="{{ route('contabilidad.polizas') }}" class="gray-card hover-card" style="padding: 1rem; text-align: center;">
                <div style="background: rgba(34, 197, 94, 0.1); padding: 0.8rem; border-radius: 50%; display: inline-block; margin-bottom: 0.5rem;">
                    <i class="fas fa-file-invoice" style="color: #22c55e; font-size: 1.5rem;"></i>
                </div>
                <p style="color: var(--text-primary); font-size: 0.85rem; font-weight: 500;">Pólizas</p>
            </a>

            <!-- Balanza -->
            <a href="{{ route('contabilidad.balanza') }}" class="gray-card hover-card" style="padding: 1rem; text-align: center;">
                <div style="background: rgba(168, 85, 247, 0.1); padding: 0.8rem; border-radius: 50%; display: inline-block; margin-bottom: 0.5rem;">
                    <i class="fas fa-balance-scale" style="color: #a855f7; font-size: 1.5rem;"></i>
                </div>
                <p style="color: var(--text-primary); font-size: 0.85rem; font-weight: 500;">Balanza</p>
            </a>

            <!-- Estado de Resultados -->
            <a href="{{ route('contabilidad.estado-resultados') }}" class="gray-card hover-card" style="padding: 1rem; text-align: center;">
                <div style="background: rgba(245, 158, 11, 0.1); padding: 0.8rem; border-radius: 50%; display: inline-block; margin-bottom: 0.5rem;">
                    <i class="fas fa-chart-line" style="color: #f59e0b; font-size: 1.5rem;"></i>
                </div>
                <p style="color: var(--text-primary); font-size: 0.85rem; font-weight: 500;">Estado de Resultados</p>
            </a>

            <!-- Balance General -->
            <a href="{{ route('contabilidad.balance-general') }}" class="gray-card hover-card" style="padding: 1rem; text-align: center;">
                <div style="background: rgba(236, 72, 153, 0.1); padding: 0.8rem; border-radius: 50%; display: inline-block; margin-bottom: 0.5rem;">
                    <i class="fas fa-chart-pie" style="color: #ec4899; font-size: 1.5rem;"></i>
                </div>
                <p style="color: var(--text-primary); font-size: 0.85rem; font-weight: 500;">Balance General</p>
            </a>

            <!-- Períodos -->
            <a href="{{ route('contabilidad.periodos') }}" class="gray-card hover-card" style="padding: 1rem; text-align: center;">
                <div style="background: rgba(20, 184, 166, 0.1); padding: 0.8rem; border-radius: 50%; display: inline-block; margin-bottom: 0.5rem;">
                    <i class="fas fa-calendar-alt" style="color: #14b8a6; font-size: 1.5rem;"></i>
                </div>
                <p style="color: var(--text-primary); font-size: 0.85rem; font-weight: 500;">Períodos</p>
            </a>
        </div>
    </div>

    <!-- Instrucciones -->
    @if(!$periodoActual)
        <div class="gray-card" style="padding: 1.5rem; border-left: 4px solid var(--accent);">
            <h3 style="color: var(--text-primary); font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem;">
                <i class="fas fa-info-circle mr-2" style="color: var(--accent);"></i>
                Primeros Pasos
            </h3>
            <ol style="color: var(--text-muted); padding-left: 1.5rem;">
                <li class="mb-2">Crea un nuevo período contable desde el módulo de Períodos</li>
                <li class="mb-2">Configura tu Catálogo de Cuentas</li>
                <li class="mb-2">Comienza a registrar pólizas contables</li>
                <li class="mb-2">Genera reportes financieros automáticamente</li>
            </ol>
        </div>
    @endif
@endsection
