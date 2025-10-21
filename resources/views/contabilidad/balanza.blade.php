@extends('layouts.app-gray')

@section('content')
    <div class="mb-4">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold" style="color: var(--text-primary);">
                <i class="fas fa-balance-scale mr-2" style="color: var(--accent);"></i>
                Balanza de Comprobación
            </h2>
            <button id="btnGenerarBalanza" class="btn-primary" style="padding: 0.6rem 1.2rem;">
                <i class="fas fa-sync mr-2"></i>
                Generar Balanza
            </button>
        </div>
    </div>

    <!-- Selector de Período -->
    <div class="gray-card mb-4" style="padding: 1rem;">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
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
                    Exportar PDF
                </button>
                <button onclick="exportarExcel()" class="btn-secondary" style="padding: 0.6rem 1.2rem;">
                    <i class="fas fa-file-excel mr-2"></i>
                    Exportar Excel
                </button>
            </div>
        </div>
    </div>

    @if(isset($balanza) && $balanza->count() > 0)
        <!-- Resumen -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div class="gray-card" style="padding: 1rem; border-left: 4px solid #3b82f6;">
                <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">TOTAL CARGOS</p>
                <p style="color: #3b82f6; font-size: 1.8rem; font-weight: 700;">
                    ${{ number_format($balanza->sum('cargos'), 2) }}
                </p>
            </div>
            <div class="gray-card" style="padding: 1rem; border-left: 4px solid #22c55e;">
                <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">TOTAL ABONOS</p>
                <p style="color: #22c55e; font-size: 1.8rem; font-weight: 700;">
                    ${{ number_format($balanza->sum('abonos'), 2) }}
                </p>
            </div>
            <div class="gray-card" style="padding: 1rem; border-left: 4px solid var(--accent);">
                <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">DIFERENCIA</p>
                @php
                    $diferencia = $balanza->sum('cargos') - $balanza->sum('abonos');
                @endphp
                <p style="color: {{ abs($diferencia) < 0.01 ? '#22c55e' : '#ef4444' }}; font-size: 1.8rem; font-weight: 700;">
                    ${{ number_format($diferencia, 2) }}
                    @if(abs($diferencia) < 0.01)
                        <i class="fas fa-check-circle ml-2" style="font-size: 1rem;"></i>
                    @endif
                </p>
            </div>
        </div>

        <!-- Tabla de Balanza -->
        <div class="gray-card" style="padding: 0; overflow: hidden;">
            <div style="overflow-x: auto;">
                <table class="w-full" style="border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--card-bg); border-bottom: 2px solid var(--border-color);">
                            <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">CÓDIGO</th>
                            <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">CUENTA</th>
                            <th style="padding: 0.8rem; text-align: right; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">SALDO INICIAL</th>
                            <th style="padding: 0.8rem; text-align: right; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">CARGOS</th>
                            <th style="padding: 0.8rem; text-align: right; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">ABONOS</th>
                            <th style="padding: 0.8rem; text-align: right; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">SALDO FINAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($balanzaAgrupada as $tipo => $cuentas)
                            <tr style="background: rgba(var(--accent-rgb), 0.05);">
                                <td colspan="6" style="padding: 0.6rem 0.8rem; color: var(--accent); font-weight: 700; text-transform: uppercase;">
                                    {{ ucfirst($tipo) }}
                                </td>
                            </tr>
                            @foreach($cuentas as $cuenta)
                                <tr style="border-bottom: 1px solid var(--border-color);" class="hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <td style="padding: 0.8rem; color: var(--accent); font-family: monospace;">{{ $cuenta->cuenta_codigo }}</td>
                                    <td style="padding: 0.8rem; color: var(--text-primary);">{{ $cuenta->cuenta_nombre }}</td>
                                    <td style="padding: 0.8rem; text-align: right; color: var(--text-muted);">
                                        ${{ number_format($cuenta->saldo_inicial, 2) }}
                                    </td>
                                    <td style="padding: 0.8rem; text-align: right; color: #3b82f6; font-weight: 500;">
                                        ${{ number_format($cuenta->cargos, 2) }}
                                    </td>
                                    <td style="padding: 0.8rem; text-align: right; color: #22c55e; font-weight: 500;">
                                        ${{ number_format($cuenta->abonos, 2) }}
                                    </td>
                                    <td style="padding: 0.8rem; text-align: right; color: var(--text-primary); font-weight: 600;">
                                        ${{ number_format($cuenta->saldo_final, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach

                        <!-- Totales -->
                        <tr style="background: var(--card-bg); border-top: 2px solid var(--border-color); font-weight: 700;">
                            <td colspan="2" style="padding: 1rem 0.8rem; color: var(--text-primary);">TOTALES</td>
                            <td style="padding: 1rem 0.8rem; text-align: right; color: var(--text-primary);">
                                ${{ number_format($balanza->sum('saldo_inicial'), 2) }}
                            </td>
                            <td style="padding: 1rem 0.8rem; text-align: right; color: #3b82f6;">
                                ${{ number_format($balanza->sum('cargos'), 2) }}
                            </td>
                            <td style="padding: 1rem 0.8rem; text-align: right; color: #22c55e;">
                                ${{ number_format($balanza->sum('abonos'), 2) }}
                            </td>
                            <td style="padding: 1rem 0.8rem; text-align: right; color: var(--text-primary);">
                                ${{ number_format($balanza->sum('saldo_final'), 2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="gray-card" style="padding: 3rem; text-align: center;">
            <i class="fas fa-chart-bar fa-4x mb-4" style="color: var(--text-muted); opacity: 0.3;"></i>
            <h3 style="color: var(--text-primary); font-size: 1.2rem; margin-bottom: 1rem;">No hay balanza generada</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                Genera la balanza de comprobación para el período seleccionado.
            </p>
            <button id="btnGenerarBalanzaEmpty" class="btn-primary" style="padding: 0.8rem 1.5rem;">
                <i class="fas fa-sync mr-2"></i>
                Generar Balanza Ahora
            </button>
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
            window.location.href = '{{ route('contabilidad.balanza') }}?periodo_id=' + this.value;
        });

        document.getElementById('btnGenerarBalanza')?.addEventListener('click', function() {
            if(confirm('¿Generar balanza para el período seleccionado?')) {
                const periodoId = document.getElementById('periodoSelect').value;
                fetch('{{ route('contabilidad.balanza.generar', ':id') }}'.replace(':id', periodoId), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                }).then(() => location.reload());
            }
        });
    </script>
@endsection
