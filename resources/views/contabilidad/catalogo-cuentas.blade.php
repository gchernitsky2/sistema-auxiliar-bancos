@extends('layouts.app-gray')

@section('content')
    <div class="mb-4">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold" style="color: var(--text-primary);">
                <i class="fas fa-book mr-2" style="color: var(--accent);"></i>
                Catálogo de Cuentas
            </h2>
            <button id="btnNuevaCuenta" class="btn-primary" style="padding: 0.6rem 1.2rem;">
                <i class="fas fa-plus mr-2"></i>
                Nueva Cuenta
            </button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="gray-card mb-4" style="padding: 1rem;">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Buscar</label>
                <input type="text" id="searchCuenta" placeholder="Código o nombre..." class="form-input" style="width: 100%;">
            </div>
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Tipo</label>
                <select id="filterTipo" class="form-input" style="width: 100%;">
                    <option value="">Todos</option>
                    <option value="activo">Activo</option>
                    <option value="pasivo">Pasivo</option>
                    <option value="capital">Capital</option>
                    <option value="ingreso">Ingreso</option>
                    <option value="egreso">Egreso</option>
                </select>
            </div>
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Naturaleza</label>
                <select id="filterNaturaleza" class="form-input" style="width: 100%;">
                    <option value="">Todas</option>
                    <option value="deudora">Deudora</option>
                    <option value="acreedora">Acreedora</option>
                </select>
            </div>
            <div>
                <label style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">Afectable</label>
                <select id="filterAfectable" class="form-input" style="width: 100%;">
                    <option value="">Todas</option>
                    <option value="1">Sí</option>
                    <option value="0">No</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tabla de Catálogo -->
    <div class="gray-card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="w-full" style="border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--card-bg); border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">CÓDIGO</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">NOMBRE</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">TIPO</th>
                        <th style="padding: 0.8rem; text-align: left; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">NATURALEZA</th>
                        <th style="padding: 0.8rem; text-align: right; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">SALDO INICIAL</th>
                        <th style="padding: 0.8rem; text-align: center; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">AFECTABLE</th>
                        <th style="padding: 0.8rem; text-align: center; color: var(--text-muted); font-size: 0.85rem; font-weight: 600;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="tablaCatalogo">
                    @php
                        $cuentas = \App\Models\CatalogoCuenta::orderBy('codigo')->get();
                    @endphp

                    @forelse($cuentas as $cuenta)
                        <tr style="border-bottom: 1px solid var(--border-color);" class="hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td style="padding: 0.8rem; color: var(--accent); font-family: monospace; font-weight: 600;">
                                {{ $cuenta->codigo }}
                            </td>
                            <td style="padding: 0.8rem; color: var(--text-primary); padding-left: {{ strlen($cuenta->codigo) * 0.5 }}rem;">
                                {{ $cuenta->nombre }}
                            </td>
                            <td style="padding: 0.8rem;">
                                <span class="badge badge-{{ $cuenta->tipo }}">{{ ucfirst($cuenta->tipo) }}</span>
                            </td>
                            <td style="padding: 0.8rem;">
                                <span class="badge badge-{{ $cuenta->naturaleza }}">{{ ucfirst($cuenta->naturaleza) }}</span>
                            </td>
                            <td style="padding: 0.8rem; text-align: right; color: var(--text-primary); font-weight: 500;">
                                ${{ number_format($cuenta->saldo_inicial, 2) }}
                            </td>
                            <td style="padding: 0.8rem; text-align: center;">
                                @if($cuenta->afectable)
                                    <i class="fas fa-check-circle" style="color: #22c55e;"></i>
                                @else
                                    <i class="fas fa-times-circle" style="color: var(--text-muted);"></i>
                                @endif
                            </td>
                            <td style="padding: 0.8rem; text-align: center;">
                                <button class="btn-icon" onclick="editarCuenta({{ $cuenta->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-icon" style="color: #ef4444;" onclick="eliminarCuenta({{ $cuenta->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 2rem; text-align: center; color: var(--text-muted);">
                                <i class="fas fa-inbox fa-3x mb-3" style="color: var(--text-muted); opacity: 0.3;"></i>
                                <p>No hay cuentas registradas. Comienza creando tu catálogo de cuentas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-activo { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .badge-pasivo { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
        .badge-capital { background: rgba(168, 85, 247, 0.1); color: #a855f7; }
        .badge-ingreso { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
        .badge-egreso { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .badge-deudora { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .badge-acreedora { background: rgba(34, 197, 94, 0.1); color: #22c55e; }

        .btn-icon {
            background: none;
            border: none;
            color: var(--accent);
            cursor: pointer;
            padding: 0.4rem;
            margin: 0 0.2rem;
            transition: all 0.2s;
        }
        .btn-icon:hover {
            transform: scale(1.1);
        }
    </style>

    <script>
        // Funcionalidad de búsqueda y filtros
        document.getElementById('searchCuenta').addEventListener('input', filtrarTabla);
        document.getElementById('filterTipo').addEventListener('change', filtrarTabla);
        document.getElementById('filterNaturaleza').addEventListener('change', filtrarTabla);
        document.getElementById('filterAfectable').addEventListener('change', filtrarTabla);

        function filtrarTabla() {
            // Implementar filtrado
            console.log('Filtrando...');
        }

        function editarCuenta(id) {
            // Implementar edición
            alert('Editar cuenta ' + id);
        }

        function eliminarCuenta(id) {
            if(confirm('¿Estás seguro de eliminar esta cuenta?')) {
                // Implementar eliminación
                alert('Eliminar cuenta ' + id);
            }
        }

        document.getElementById('btnNuevaCuenta').addEventListener('click', function() {
            // Implementar modal de nueva cuenta
            alert('Crear nueva cuenta');
        });
    </script>
@endsection
