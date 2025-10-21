@extends('layouts.app-gray')

@section('content')
    @php
        $header = 'Gestión de Usuarios';
    @endphp

    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-users mr-2" style="color: var(--accent);"></i>
                Usuarios del Sistema
            </h2>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Administra usuarios, roles y permisos
            </p>
        </div>
        <div>
            <a href="{{ route('usuarios.create') }}" class="btn-gray">
                <i class="fas fa-plus mr-2"></i>
                Nuevo Usuario
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        @php
            $totalUsuarios = \App\Models\User::count();
            $usuariosActivos = \App\Models\User::where('activo', true)->count();
            $totalRoles = \App\Models\Rol::count();
            $totalPermisos = \App\Models\Permiso::count();
        @endphp

        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Total Usuarios</p>
                    <p style="color: var(--text-primary); font-size: 2rem; font-weight: 600;">{{ $totalUsuarios }}</p>
                </div>
                <i class="fas fa-users" style="color: var(--accent); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>

        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Usuarios Activos</p>
                    <p style="color: #22c55e; font-size: 2rem; font-weight: 600;">{{ $usuariosActivos }}</p>
                </div>
                <i class="fas fa-user-check" style="color: #22c55e; font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>

        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Roles</p>
                    <p style="color: var(--text-primary); font-size: 2rem; font-weight: 600;">{{ $totalRoles }}</p>
                </div>
                <i class="fas fa-user-tag" style="color: var(--accent); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>

        <div class="gray-card">
            <div class="flex items-center justify-between">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Permisos</p>
                    <p style="color: var(--primary); font-size: 2rem; font-weight: 600;">{{ $totalPermisos }}</p>
                </div>
                <i class="fas fa-shield-alt" style="color: var(--primary); font-size: 2rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="gray-card">
        @if($usuarios->count() > 0)
            <div class="overflow-x-auto">
                <table class="gray-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Teléfono</th>
                            <th>Último Acceso</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->id }}</td>
                                <td style="font-weight: 600;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="width: 40px; height: 40px; background: var(--bg-tertiary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-user" style="color: var(--accent);"></i>
                                        </div>
                                        <div>
                                            <div>{{ $usuario->name }}</div>
                                            @if($usuario->id == auth()->id())
                                                <span class="badge-gray" style="font-size: 0.75rem; background: var(--accent); color: white;">
                                                    Tú
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $usuario->email }}</td>
                                <td>
                                    @if($usuario->rol)
                                        <span class="badge-gray" style="background: linear-gradient(135deg, var(--accent), var(--primary)); color: white;">
                                            {{ $usuario->rol->nombre }}
                                        </span>
                                    @else
                                        <span style="color: var(--text-muted);">Sin rol</span>
                                    @endif
                                </td>
                                <td>{{ $usuario->telefono ?? '-' }}</td>
                                <td>
                                    @if($usuario->ultimo_acceso)
                                        <span style="font-size: 0.875rem;">{{ $usuario->ultimo_acceso->diffForHumans() }}</span>
                                    @else
                                        <span style="color: var(--text-muted);">Nunca</span>
                                    @endif
                                </td>
                                <td>
                                    @if($usuario->activo)
                                        <span style="color: #22c55e; font-weight: 500;">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Activo
                                        </span>
                                    @else
                                        <span style="color: #ef4444; font-weight: 500;">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td class="actions">
                                    <div class="flex gap-2">
                                        <button onclick="verUsuario({{ $usuario->id }})"
                                                class="text-blue-600 hover:text-blue-800"
                                                title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="{{ route('usuarios.edit', $usuario->id) }}"
                                                class="text-green-600 hover:text-green-800"
                                                title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="toggleActivo({{ $usuario->id }})"
                                                class="text-yellow-600 hover:text-yellow-800"
                                                title="{{ $usuario->activo ? 'Desactivar' : 'Activar' }}"
                                                @if($usuario->id == auth()->id()) disabled style="opacity: 0.5; cursor: not-allowed;" @endif>
                                            <i class="fas fa-power-off"></i>
                                        </button>
                                        <a href="{{ route('usuarios.permisos', $usuario->id) }}"
                                                class="text-purple-600 hover:text-purple-800"
                                                title="Gestionar permisos">
                                            <i class="fas fa-key"></i>
                                        </a>
                                        <button onclick="eliminarUsuario({{ $usuario->id }})"
                                                class="text-red-600 hover:text-red-800"
                                                title="Eliminar"
                                                @if($usuario->id == auth()->id()) disabled style="opacity: 0.5; cursor: not-allowed;" @endif>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-primary);">
                {{ $usuarios->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 0; color: var(--text-muted);">
                <i class="fas fa-users" style="font-size: 4rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.125rem;">No hay usuarios registrados</p>
                <a href="{{ route('usuarios.create') }}" class="btn-gray" style="margin-top: 1rem; display: inline-block;">
                    <i class="fas fa-plus mr-2"></i>
                    Agregar Primer Usuario
                </a>
            </div>
        @endif
    </div>

    <!-- Modal de detalles (se llenará dinámicamente) -->
    <div id="modalDetalles" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3>Detalles del Usuario</h3>
                <button onclick="cerrarModal()" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="modalDetallesContent">
                <!-- Se llenará dinámicamente -->
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function verUsuario(id) {
            fetch(`/usuarios/${id}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const usuario = data.usuario;
                        const modal = document.getElementById('modalDetalles');
                        const content = document.getElementById('modalDetallesContent');

                        content.innerHTML = `
                            <div style="display: grid; gap: 1rem;">
                                <div>
                                    <label style="font-weight: 600; color: var(--text-muted); font-size: 0.875rem;">ID</label>
                                    <p style="font-size: 1.125rem;">${usuario.id}</p>
                                </div>
                                <div>
                                    <label style="font-weight: 600; color: var(--text-muted); font-size: 0.875rem;">Nombre</label>
                                    <p style="font-size: 1.125rem;">${usuario.name}</p>
                                </div>
                                <div>
                                    <label style="font-weight: 600; color: var(--text-muted); font-size: 0.875rem;">Email</label>
                                    <p style="font-size: 1.125rem;">${usuario.email}</p>
                                </div>
                                <div>
                                    <label style="font-weight: 600; color: var(--text-muted); font-size: 0.875rem;">Rol</label>
                                    <p style="font-size: 1.125rem;">${usuario.rol ? usuario.rol.nombre : 'Sin rol'}</p>
                                </div>
                                <div>
                                    <label style="font-weight: 600; color: var(--text-muted); font-size: 0.875rem;">Teléfono</label>
                                    <p style="font-size: 1.125rem;">${usuario.telefono || 'No especificado'}</p>
                                </div>
                                <div>
                                    <label style="font-weight: 600; color: var(--text-muted); font-size: 0.875rem;">Estado</label>
                                    <p style="font-size: 1.125rem;">${usuario.activo ? '<span style="color: #22c55e;">✓ Activo</span>' : '<span style="color: #ef4444;">✗ Inactivo</span>'}</p>
                                </div>
                                <div>
                                    <label style="font-weight: 600; color: var(--text-muted); font-size: 0.875rem;">Registrado</label>
                                    <p style="font-size: 1.125rem;">${new Date(usuario.created_at).toLocaleDateString('es-ES')}</p>
                                </div>
                            </div>
                        `;

                        modal.style.display = 'flex';
                        document.body.style.overflow = 'hidden';
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Error al cargar detalles del usuario');
                });
        }

        function cerrarModal() {
            const modal = document.getElementById('modalDetalles');
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }

        function toggleActivo(id) {
            if (!confirm('¿Estás seguro de cambiar el estado de este usuario?')) {
                return;
            }

            fetch(`/usuarios/${id}/toggle-activo`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al cambiar estado del usuario');
            });
        }

        function eliminarUsuario(id) {
            if (!confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')) {
                return;
            }

            fetch(`/usuarios/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error al eliminar usuario');
            });
        }
    </script>
    @endpush
@endsection
