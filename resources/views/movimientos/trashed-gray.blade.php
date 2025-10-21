@extends('layouts.app-gray')

@section('content')
<style>
    .modern-table-container {
        background: var(--bg-primary);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead {
        background: linear-gradient(135deg, var(--bg-secondary), var(--bg-tertiary));
    }

    .modern-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--text-primary);
        border-bottom: 2px solid var(--border-primary);
        white-space: nowrap;
    }

    .modern-table td {
        padding: 0.875rem 1rem;
        font-size: 0.875rem;
        color: var(--text-primary);
        border-bottom: 1px solid var(--border-light);
    }

    .modern-table tbody tr {
        transition: background-color 0.2s ease;
        opacity: 0.7;
    }

    .modern-table tbody tr:hover {
        background: var(--bg-secondary);
        opacity: 1;
    }

    .action-btn {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.813rem;
        font-weight: 500;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .action-btn-success {
        background: #22c55e;
        color: white;
    }

    .action-btn-success:hover {
        background: #16a34a;
        transform: translateY(-1px);
    }

    .action-btn-danger {
        background: #ef4444;
        color: white;
    }

    .action-btn-danger:hover {
        background: #dc2626;
        transform: translateY(-1px);
    }

    .badge-deleted {
        padding: 0.25rem 0.625rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        background: #fee2e2;
        color: #991b1b;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

    <!-- Header -->
    <div style="margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="font-size: 1.875rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.5rem 0;">
                    <i class="fas fa-trash-restore" style="color: #ef4444; margin-right: 0.75rem;"></i>
                    Movimientos Eliminados
                </h2>
                <p style="color: var(--text-muted); font-size: 0.938rem; margin: 0;">
                    Recupera movimientos eliminados o elimínalos permanentemente
                </p>
            </div>
            <a href="{{ url('/auxiliar-gray') }}" class="action-btn" style="background: var(--accent); color: white; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-arrow-left"></i>
                Volver al Auxiliar
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div id="success-message" style="margin-bottom: 1.5rem; padding: 1rem 1.5rem; background: linear-gradient(135deg, #dcfce7, #bbf7d0); border-left: 4px solid #22c55e; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; animation: slideIn 0.3s ease;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-check-circle" style="color: #16a34a; font-size: 1.5rem;"></i>
                <div>
                    <h4 style="margin: 0; color: #166534; font-weight: 600; font-size: 1rem;">¡Éxito!</h4>
                    <p style="margin: 0.25rem 0 0 0; color: #166534; font-size: 0.875rem;">{{ session('success') }}</p>
                </div>
            </div>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #16a34a; cursor: pointer; padding: 0.5rem; font-size: 1.25rem;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <!-- Table -->
    @if($movimientos->count() > 0)
        <div class="modern-table-container">
            <div style="overflow-x: auto;">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cuenta</th>
                            <th>Beneficiario</th>
                            <th>Concepto</th>
                            <th style="text-align: right;">Monto</th>
                            <th>Tipo</th>
                            <th>Eliminado</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movimientos as $movimiento)
                            <tr>
                                <td style="white-space: nowrap;">{{ $movimiento->fecha_movimiento ? \Carbon\Carbon::parse($movimiento->fecha_movimiento)->format('d/m/Y') : 'N/A' }}</td>
                                <td>
                                    <span style="padding: 0.25rem 0.5rem; background: var(--bg-secondary); border-radius: 4px; font-size: 0.813rem; white-space: nowrap;">
                                        {{ $movimiento->cuentaBancaria->nombre ?? 'Sin cuenta' }}
                                    </span>
                                </td>
                                <td>{{ $movimiento->beneficiario ?? '-' }}</td>
                                <td style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $movimiento->concepto ?? 'Sin concepto' }}
                                </td>
                                <td style="text-align: right; font-weight: 600;">
                                    <strong style="color: {{ optional($movimiento->tipoMovimiento)->tipo == 'ingreso' ? '#22c55e' : '#ef4444' }};">
                                        ${{ number_format($movimiento->monto, 2) }}
                                    </strong>
                                </td>
                                <td>
                                    @if(optional($movimiento->tipoMovimiento)->tipo == 'ingreso')
                                        <span style="padding: 0.25rem 0.5rem; background: #dcfce7; color: #166534; border-radius: 4px; font-size: 0.75rem; font-weight: 600;">
                                            <i class="fas fa-arrow-down"></i> Ingreso
                                        </span>
                                    @else
                                        <span style="padding: 0.25rem 0.5rem; background: #fee2e2; color: #991b1b; border-radius: 4px; font-size: 0.75rem; font-weight: 600;">
                                            <i class="fas fa-arrow-up"></i> Egreso
                                        </span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap; font-size: 0.813rem; color: var(--text-muted);">
                                    {{ $movimiento->deleted_at->diffForHumans() }}
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                        <button onclick="restaurarMovimiento({{ $movimiento->id }})"
                                                class="action-btn action-btn-success"
                                                title="Restaurar movimiento">
                                            <i class="fas fa-undo"></i>
                                            Restaurar
                                        </button>
                                        <button onclick="eliminarPermanente({{ $movimiento->id }})"
                                                class="action-btn action-btn-danger"
                                                title="Eliminar permanentemente">
                                            <i class="fas fa-trash"></i>
                                            Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="padding: 1.5rem; border-top: 1px solid var(--border-primary);">
                {{ $movimientos->links() }}
            </div>
        </div>
    @else
        <div class="gray-card" style="text-align: center; padding: 4rem 2rem;">
            <i class="fas fa-inbox" style="font-size: 4rem; color: var(--text-muted); opacity: 0.3; margin-bottom: 1.5rem;"></i>
            <h3 style="color: var(--text-primary); font-size: 1.25rem; font-weight: 600; margin: 0 0 0.5rem 0;">
                No hay movimientos eliminados
            </h3>
            <p style="color: var(--text-muted); margin: 0 0 1.5rem 0;">
                Todos los movimientos eliminados aparecerán aquí
            </p>
            <a href="{{ url('/auxiliar-gray') }}" class="action-btn" style="background: var(--accent); color: white; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-arrow-left"></i>
                Volver al Auxiliar
            </a>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    // Restaurar movimiento
    function restaurarMovimiento(id) {
        if (confirm('¿Estás seguro de que deseas restaurar este movimiento?')) {
            fetch(`/movimientos/${id}/restore`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message || 'Error al restaurar el movimiento');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al restaurar el movimiento');
            });
        }
    }

    // Eliminar permanentemente
    function eliminarPermanente(id) {
        if (confirm('¿Estás COMPLETAMENTE SEGURO de que deseas eliminar este movimiento permanentemente? Esta acción NO se puede deshacer.')) {
            fetch(`/movimientos/${id}/force`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message || 'Error al eliminar el movimiento');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al eliminar el movimiento');
            });
        }
    }

    // Auto-cerrar mensaje de éxito después de 8 segundos
    const successMessage = document.getElementById('success-message');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.opacity = '0';
            successMessage.style.transition = 'opacity 0.5s ease';
            setTimeout(() => successMessage.remove(), 500);
        }, 8000);
    }
</script>
@endpush
