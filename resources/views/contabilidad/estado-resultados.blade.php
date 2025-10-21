@extends('layouts.app-gray')

@section('content')
    <div class="mb-4">
        <h2 class="text-2xl font-bold" style="color: var(--text-primary);">
            <i class="fas fa-chart-line mr-2" style="color: var(--accent);"></i>
            Estado de Resultados
        </h2>
    </div>

    <!-- Selector de Período -->
    <div class="gray-card mb-4" style="padding: 1rem;">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Período Contable</label>
                <select id="periodoSelect" class="form-input" style="width: 100%;">
                    @php
                        $periodos = \App\Models\PeriodoContable::orderBy('fecha_inicio', 'desc')->get();
                    @endphp
                    @foreach($periodos as $p)
                        <option value="{{ $p->id }}" {{ isset($periodo) && $periodo->id == $p->id ? 'selected' : '' }}>
                            {{ $p->nombre }} ({{ \Carbon\Carbon::parse($p->fecha_inicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($p->fecha_fin)->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button onclick="exportarPDF()" class="btn-secondary mr-2" style="padding: 0.6rem 1.2rem;">
                    <i class="fas fa-file-pdf mr-2"></i>
                    PDF
                </button>
                <button onclick="exportarExcel()" class="btn-secondary" style="padding: 0.6rem 1.2rem;">
                    <i class="fas fa-file-excel mr-2"></i>
                    Excel
                </button>
            </div>
        </div>
    </div>

    @if(isset($ingresos) && isset($egresos))
        <!-- Estado de Resultados -->
        <div class="gray-card mb-4" style="padding: 0; overflow: hidden;">
            <div style="padding: 1.5rem; background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(var(--card-bg-rgb), 1) 100%); border-bottom: 2px solid var(--border-color);">
                <h3 style="color: var(--text-primary); font-size: 1.3rem; font-weight: 700; text-align: center;">
                    Estado de Resultados
                </h3>
                <p style="color: var(--text-muted); text-align: center; margin-top: 0.5rem;">
                    Del {{ \Carbon\Carbon::parse($periodo->fecha_inicio)->format('d/m/Y') }}
                    al {{ \Carbon\Carbon::parse($periodo->fecha_fin)->format('d/m/Y') }}
                </p>
            </div>

            <div style="padding: 2rem;">
                <!-- INGRESOS -->
                <div class="mb-6">
                    <h4 style="color: #22c55e; font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #22c55e;">
                        <i class="fas fa-arrow-up mr-2"></i>
                        INGRESOS
                    </h4>
                    @foreach($ingresos as $ingreso)
                        <div class="flex justify-between items-center mb-2" style="padding: 0.5rem 0; border-bottom: 1px dotted var(--border-color);">
                            <span style="color: var(--text-primary);">{{ $ingreso->cuenta_nombre }}</span>
                            <span style="color: #22c55e; font-weight: 600; font-family: monospace;">
                                ${{ number_format($ingreso->abonos, 2) }}
                            </span>
                        </div>
                    @endforeach
                    <div class="flex justify-between items-center mt-3" style="padding: 0.8rem; background: rgba(34, 197, 94, 0.05); border-radius: 0.5rem;">
                        <span style="color: var(--text-primary); font-weight: 700;">TOTAL INGRESOS</span>
                        <span style="color: #22c55e; font-size: 1.3rem; font-weight: 700; font-family: monospace;">
                            ${{ number_format($totalIngresos, 2) }}
                        </span>
                    </div>
                </div>

                <!-- EGRESOS -->
                <div class="mb-6">
                    <h4 style="color: #ef4444; font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #ef4444;">
                        <i class="fas fa-arrow-down mr-2"></i>
                        EGRESOS / GASTOS
                    </h4>
                    @foreach($egresos as $egreso)
                        <div class="flex justify-between items-center mb-2" style="padding: 0.5rem 0; border-bottom: 1px dotted var(--border-color);">
                            <span style="color: var(--text-primary);">{{ $egreso->cuenta_nombre }}</span>
                            <span style="color: #ef4444; font-weight: 600; font-family: monospace;">
                                ${{ number_format($egreso->cargos, 2) }}
                            </span>
                        </div>
                    @endforeach
                    <div class="flex justify-between items-center mt-3" style="padding: 0.8rem; background: rgba(239, 68, 68, 0.05); border-radius: 0.5rem;">
                        <span style="color: var(--text-primary); font-weight: 700;">TOTAL EGRESOS</span>
                        <span style="color: #ef4444; font-size: 1.3rem; font-weight: 700; font-family: monospace;">
                            ${{ number_format($totalEgresos, 2) }}
                        </span>
                    </div>
                </div>

                <!-- UTILIDAD NETA -->
                <div style="padding: 1.5rem; background: linear-gradient(135deg, rgba({{ $utilidadNeta >= 0 ? '16, 185, 129' : '239, 68, 68' }}, 0.1) 0%, rgba(var(--card-bg-rgb), 1) 100%); border-radius: 0.5rem; border: 2px solid {{ $utilidadNeta >= 0 ? '#10b981' : '#ef4444' }};">
                    <div class="flex justify-between items-center">
                        <div>
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">
                                {{ $utilidadNeta >= 0 ? 'UTILIDAD NETA' : 'PÉRDIDA NETA' }}
                            </p>
                            <p style="color: {{ $utilidadNeta >= 0 ? '#10b981' : '#ef4444' }}; font-size: 2.5rem; font-weight: 700; font-family: monospace;">
                                ${{ number_format($utilidadNeta, 2) }}
                            </p>
                        </div>
                        <div style="background: rgba({{ $utilidadNeta >= 0 ? '16, 185, 129' : '239, 68, 68' }}, 0.1); padding: 1.5rem; border-radius: 50%;">
                            <i class="fas fa-{{ $utilidadNeta >= 0 ? 'smile' : 'frown' }}"
                               style="color: {{ $utilidadNeta >= 0 ? '#10b981' : '#ef4444' }}; font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico Visual -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="gray-card" style="padding: 1.5rem;">
                <h4 style="color: var(--text-primary); font-weight: 700; margin-bottom: 1rem;">Comparativa</h4>
                <div style="height: 200px; position: relative;">
                    @php
                        $maxMonto = max($totalIngresos, $totalEgresos);
                        $ingresosPercent = $maxMonto > 0 ? ($totalIngresos / $maxMonto) * 100 : 0;
                        $egresosPercent = $maxMonto > 0 ? ($totalEgresos / $maxMonto) * 100 : 0;
                    @endphp
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span style="color: var(--text-muted); font-size: 0.85rem;">Ingresos</span>
                            <span style="color: #22c55e; font-weight: 600;">${{ number_format($totalIngresos, 2) }}</span>
                        </div>
                        <div style="width: 100%; background: var(--border-color); height: 30px; border-radius: 0.5rem; overflow: hidden;">
                            <div style="width: {{ $ingresosPercent }}%; background: linear-gradient(90deg, #22c55e 0%, #10b981 100%); height: 100%;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span style="color: var(--text-muted); font-size: 0.85rem;">Egresos</span>
                            <span style="color: #ef4444; font-weight: 600;">${{ number_format($totalEgresos, 2) }}</span>
                        </div>
                        <div style="width: 100%; background: var(--border-color); height: 30px; border-radius: 0.5rem; overflow: hidden;">
                            <div style="width: {{ $egresosPercent }}%; background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%); height: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="gray-card" style="padding: 1.5rem;">
                <h4 style="color: var(--text-primary); font-weight: 700; margin-bottom: 1rem;">Métricas</h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-muted);">Margen de Utilidad</span>
                        <span style="color: var(--accent); font-weight: 700;">
                            {{ $totalIngresos > 0 ? number_format(($utilidadNeta / $totalIngresos) * 100, 2) : 0 }}%
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-muted);">Relación Ingreso/Egreso</span>
                        <span style="color: var(--accent); font-weight: 700;">
                            {{ $totalEgresos > 0 ? number_format($totalIngresos / $totalEgresos, 2) : 0 }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-muted);">Total Cuentas de Ingreso</span>
                        <span style="color: var(--accent); font-weight: 700;">{{ $ingresos->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span style="color: var(--text-muted);">Total Cuentas de Egreso</span>
                        <span style="color: var(--accent); font-weight: 700;">{{ $egresos->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="gray-card" style="padding: 3rem; text-align: center;">
            <i class="fas fa-chart-line fa-4x mb-4" style="color: var(--text-muted); opacity: 0.3;"></i>
            <h3 style="color: var(--text-primary); font-size: 1.2rem; margin-bottom: 1rem;">Selecciona un período</h3>
            <p style="color: var(--text-muted);">Selecciona un período contable para ver el estado de resultados.</p>
        </div>
    @endif

    <script>
        function exportarPDF() {
            alert('Exportar a PDF (próximamente)');
        }

        function exportarExcel() {
            alert('Exportar a Excel (próximamente)');
        }

        document.getElementById('periodoSelect')?.addEventListener('change', function() {
            window.location.href = '{{ route('contabilidad.estado-resultados') }}?periodo_id=' + this.value;
        });
    </script>
@endsection
