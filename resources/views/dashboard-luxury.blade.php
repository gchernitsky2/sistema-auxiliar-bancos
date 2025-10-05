@extends('layouts.luxury')

@section('content')
    <x-slot name="header">
        Dashboard Ejecutivo
    </x-slot>

    <div class="space-y-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="luxury-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm" style="color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">
                            Total Cuentas
                        </p>
                        <p class="text-3xl font-bold mt-2" style="color: var(--accent);">
                            {{ \App\Models\CuentaBancaria::count() ?? 0 }}
                        </p>
                    </div>
                    <div style="font-size: 2rem; color: var(--accent);">
                        💼
                    </div>
                </div>
            </div>

            <div class="luxury-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm" style="color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">
                            Movimientos Hoy
                        </p>
                        <p class="text-3xl font-bold mt-2" style="color: var(--accent);">
                            {{ \App\Models\Movimiento::whereDate('fecha', today())->count() ?? 0 }}
                        </p>
                    </div>
                    <div style="font-size: 2rem; color: var(--accent);">
                        📊
                    </div>
                </div>
            </div>

            <div class="luxury-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm" style="color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">
                            Balance Total
                        </p>
                        <p class="text-3xl font-bold mt-2" style="color: var(--accent);">
                            ${{ number_format(\App\Models\CuentaBancaria::sum('saldo_inicial') ?? 0, 2) }}
                        </p>
                    </div>
                    <div style="font-size: 2rem; color: var(--accent);">
                        💰
                    </div>
                </div>
            </div>

            <div class="luxury-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm" style="color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">
                            Tipos de Movimiento
                        </p>
                        <p class="text-3xl font-bold mt-2" style="color: var(--accent);">
                            {{ \App\Models\TipoMovimiento::count() ?? 0 }}
                        </p>
                    </div>
                    <div style="font-size: 2rem; color: var(--accent);">
                        📋
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="luxury-card">
            <h3 class="text-xl font-semibold mb-4" style="font-family: var(--font-primary); color: var(--text-primary);">
                Actividad Reciente
            </h3>
            
            @php
                $recentMovimientos = \App\Models\Movimiento::with(['cuentaBancaria', 'tipoMovimiento'])
                    ->latest()
                    ->limit(5)
                    ->get();
            @endphp

            @if($recentMovimientos->count() > 0)
                <div class="overflow-x-auto">
                    <table class="luxury-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Cuenta</th>
                                <th>Tipo</th>
                                <th>Monto</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentMovimientos as $movimiento)
                                <tr>
                                    <td>{{ $movimiento->fecha ? \Carbon\Carbon::parse($movimiento->fecha)->format('d/m/Y') : 'N/A' }}</td>
                                    <td>{{ $movimiento->cuentaBancaria->nombre ?? 'N/A' }}</td>
                                    <td>{{ $movimiento->tipoMovimiento->nombre ?? 'N/A' }}</td>
                                    <td style="color: {{ optional($movimiento->tipoMovimiento)->tipo == 'ingreso' ? 'var(--accent)' : 'var(--secondary)' }};">
                                        ${{ number_format($movimiento->monto ?? 0, 2) }}
                                    </td>
                                    <td>
                                        <span class="luxury-badge">
                                            Completado
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">
                    No hay movimientos recientes
                </p>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="luxury-card">
            <h3 class="text-xl font-semibold mb-4" style="font-family: var(--font-primary); color: var(--text-primary);">
                Acciones Rápidas
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ url('/cuentas/create') }}" class="luxury-button text-center">
                    Nueva Cuenta
                </a>
                <a href="{{ url('/movimientos/create') }}" class="luxury-button-secondary text-center">
                    Nuevo Movimiento
                </a>
                <a href="{{ url('/tipos-movimiento/create') }}" class="luxury-button-secondary text-center">
                    Nuevo Tipo
                </a>
            </div>
        </div>

        <!-- Theme Demo -->
        <div class="luxury-card">
            <h3 class="text-xl font-semibold mb-4" style="font-family: var(--font-primary); color: var(--text-primary);">
                Personalización de Tema
            </h3>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">
                Experimente con diferentes temas de lujo inspirados en marcas icónicas. Haga clic en el botón de paleta 🎨 en la esquina inferior derecha o use los atajos de teclado:
            </p>
            <ul style="color: var(--text-secondary); list-style: none; padding: 0;">
                <li style="margin-bottom: 0.5rem;">• <kbd style="background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 4px;">Alt + T</kbd> - Abrir selector de temas</li>
                <li style="margin-bottom: 0.5rem;">• <kbd style="background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 4px;">Alt + 1</kbd> - Tema Chanel</li>
                <li style="margin-bottom: 0.5rem;">• <kbd style="background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 4px;">Alt + 2</kbd> - Tema Gucci</li>
                <li style="margin-bottom: 0.5rem;">• <kbd style="background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 4px;">Alt + 3</kbd> - Tema Blue Elegance</li>
                <li style="margin-bottom: 0.5rem;">• <kbd style="background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 4px;">Alt + 4</kbd> - Tema Coffee & Beige</li>
                <li style="margin-bottom: 0.5rem;">• <kbd style="background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 4px;">Alt + 5</kbd> - Tema Emerald Luxury</li>
                <li style="margin-bottom: 0.5rem;">• <kbd style="background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 4px;">Alt + 6</kbd> - Tema Rose Gold</li>
            </ul>
        </div>
    </div>
@endsection