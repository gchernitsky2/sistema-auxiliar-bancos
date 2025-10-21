@extends('layouts.app-gray')

@section('content')
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-semibold" style="color: var(--text-primary);">
                <i class="fas fa-sliders-h mr-2" style="color: var(--accent);"></i>
                Configuración
            </h2>
            <!-- Breadcrumb -->
            <nav class="mt-2">
                <ol class="flex items-center space-x-2" style="font-size: 0.875rem;">
                    <li>
                        <span style="color: var(--text-muted);">Configuración</span>
                    </li>
                    <li>
                        <span style="color: var(--text-muted);">/</span>
                    </li>
                    <li>
                        <span id="breadcrumb-current" style="color: var(--accent); font-weight: 600;">Listas Desplegables</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Tabs -->
    <div class="gray-card mb-6">
        <div class="flex gap-4" style="border-bottom: 2px solid var(--border-primary); padding: 0;">
            <button onclick="showTab('listas')" id="tab-listas"
                    class="tab-button active"
                    style="padding: 1rem 1.5rem; background: none; border: none; color: var(--text-secondary);
                           cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
                <i class="fas fa-list mr-2"></i>
                Listas Desplegables
            </button>
            <button onclick="showTab('bancos')" id="tab-bancos"
                    class="tab-button"
                    style="padding: 1rem 1.5rem; background: none; border: none; color: var(--text-secondary);
                           cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
                <i class="fas fa-building mr-2"></i>
                Bancos
            </button>
            <button onclick="showTab('cuentas')" id="tab-cuentas"
                    class="tab-button"
                    style="padding: 1rem 1.5rem; background: none; border: none; color: var(--text-secondary);
                           cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
                <i class="fas fa-wallet mr-2"></i>
                Cuentas Bancarias
            </button>
            <button onclick="showTab('general')" id="tab-general"
                    class="tab-button"
                    style="padding: 1rem 1.5rem; background: none; border: none; color: var(--text-secondary);
                           cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
                <i class="fas fa-cog mr-2"></i>
                General
            </button>
            <button onclick="showTab('usuarios')" id="tab-usuarios"
                    class="tab-button"
                    style="padding: 1rem 1.5rem; background: none; border: none; color: var(--text-secondary);
                           cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
                <i class="fas fa-users mr-2"></i>
                Usuarios
            </button>
            <button onclick="showTab('rentas')" id="tab-rentas"
                    class="tab-button"
                    style="padding: 1rem 1.5rem; background: none; border: none; color: var(--text-secondary);
                           cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
                <i class="fas fa-home mr-2"></i>
                Rentas
            </button>
        </div>
    </div>

    <!-- Tab Content -->
    <div id="tab-content-listas" class="tab-content">
        <div class="flex items-center gap-2 mb-4">
            <i class="fas fa-info-circle" style="color: var(--accent);"></i>
            <p style="color: var(--text-muted); font-size: 0.875rem;">
                Administra las opciones disponibles en los menús desplegables del sistema. Los elementos se ordenan alfabéticamente.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Clases -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-layer-group mr-2" style="color: var(--accent);"></i>
                        Clases
                    </h3>
                    <button onclick="addItem('clase')" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>
                
                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="clases-list">
                        @forelse($clases as $item)
                            <div class="list-item" data-id="{{ $item->id }}">
                                <div class="flex justify-between items-center">
                                    <span class="item-name">{{ $item->valor }}</span>
                                    <div class="flex gap-2">
                                        <button onclick="editItem({{ $item->id }}, 'clase')" class="text-blue-600 hover:text-blue-800" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteItem({{ $item->id }}, 'clase')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay clases registradas
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Categorías -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-tags mr-2" style="color: var(--accent);"></i>
                        Categorías
                    </h3>
                    <button onclick="addItem('categoria')" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>
                
                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="categorias-list">
                        @forelse($categorias as $item)
                            <div class="list-item" data-id="{{ $item->id }}">
                                <div class="flex justify-between items-center">
                                    <span class="item-name">{{ $item->valor }}</span>
                                    <div class="flex gap-2">
                                        <button onclick="editItem({{ $item->id }}, 'categoria')" class="text-blue-600 hover:text-blue-800" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteItem({{ $item->id }}, 'categoria')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay categorías registradas
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Inmuebles -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-building mr-2" style="color: var(--accent);"></i>
                        Inmuebles
                    </h3>
                    <button onclick="addItem('inmueble')" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>
                
                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="inmuebles-list">
                        @forelse($inmuebles as $item)
                            <div class="list-item" data-id="{{ $item->id }}">
                                <div class="flex justify-between items-center">
                                    <span class="item-name">{{ $item->valor }}</span>
                                    <div class="flex gap-2">
                                        <button onclick="editItem({{ $item->id }}, 'inmueble')" class="text-blue-600 hover:text-blue-800" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteItem({{ $item->id }}, 'inmueble')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay inmuebles registrados
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Clientes -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-user-tie mr-2" style="color: var(--accent);"></i>
                        Clientes
                    </h3>
                    <button onclick="addItem('cliente')" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>
                
                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="clientes-list">
                        @forelse($clientes as $item)
                            <div class="list-item" data-id="{{ $item->id }}">
                                <div class="flex justify-between items-center">
                                    <span class="item-name">{{ $item->valor }}</span>
                                    <div class="flex gap-2">
                                        <button onclick="editItem({{ $item->id }}, 'cliente')" class="text-blue-600 hover:text-blue-800" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteItem({{ $item->id }}, 'cliente')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay clientes registrados
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Oficinas/Locales -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-door-open mr-2" style="color: var(--accent);"></i>
                        Oficinas/Locales
                    </h3>
                    <button onclick="addOficinaLocal()" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>
                
                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="oficinas-list">
                        @forelse($oficinasLocales as $inmueble => $oficinas)
                            <div style="margin-bottom: 1rem;">
                                <div style="background: var(--bg-secondary); padding: 0.5rem; border-radius: 4px; margin-bottom: 0.5rem;">
                                    <strong style="color: var(--accent); font-size: 0.875rem;">
                                        <i class="fas fa-building mr-1"></i>
                                        {{ $inmueble }}
                                    </strong>
                                </div>
                                @foreach($oficinas as $item)
                                    <div class="list-item" data-id="{{ $item->id }}" data-inmueble="{{ $inmueble }}" style="padding-left: 2rem;">
                                        <div class="flex justify-between items-center">
                                            <span class="item-name">
                                                <i class="fas fa-door-closed mr-1" style="color: var(--text-muted); font-size: 0.75rem;"></i>
                                                {{ $item->valor }}
                                            </span>
                                            <div class="flex gap-2">
                                                <button onclick="editItem({{ $item->id }}, 'oficina_local')" class="text-blue-600 hover:text-blue-800" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button onclick="deleteItem({{ $item->id }}, 'oficina_local')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay oficinas/locales registrados
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Beneficiarios -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-users mr-2" style="color: var(--accent);"></i>
                        Beneficiarios
                    </h3>
                    <button onclick="addItem('beneficiario')" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>

                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="beneficiarios-list">
                        @forelse($beneficiarios as $item)
                            <div class="list-item" data-id="{{ $item->id }}" style="cursor: pointer;">
                                <div class="flex justify-between items-center">
                                    <span class="item-name" onclick="showBeneficiaryDetails({{ $item->id }})">
                                        {{ $item->valor }}
                                        @if($item->email || $item->telefono)
                                            <i class="fas fa-info-circle ml-2" style="color: var(--accent); font-size: 0.75rem;"></i>
                                        @endif
                                    </span>
                                    <div class="flex gap-2">
                                        <button onclick="showBeneficiaryDetails({{ $item->id }})" class="text-green-600 hover:text-green-800" title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="editBeneficiaryDetails({{ $item->id }})" class="text-blue-600 hover:text-blue-800" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteItem({{ $item->id }}, 'beneficiario')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay beneficiarios registrados
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Socios -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-handshake mr-2" style="color: var(--accent);"></i>
                        Socios
                    </h3>
                    <button onclick="addSocio()" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>

                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="socios-list">
                        @forelse($socios as $socio)
                            <div class="list-item" data-id="{{ $socio->id }}">
                                <div class="flex justify-between items-center">
                                    <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                        <span class="item-name">{{ $socio->nombre }}</span>
                                        <span style="color: var(--text-muted); font-size: 0.75rem;">
                                            <i class="fas fa-percentage mr-1"></i>
                                            {{ number_format($socio->porcentaje, 2) }}%
                                        </span>
                                    </div>
                                    <div class="flex gap-2">
                                        <button onclick="editSocio({{ $socio->id }})" class="text-blue-600 hover:text-blue-800" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteSocio({{ $socio->id }})" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay socios registrados
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Métodos de Pago -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-credit-card mr-2" style="color: var(--accent);"></i>
                        Métodos de Pago
                    </h3>
                    <button onclick="addItem('metodo_pago')" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>

                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="metodos-pago-list">
                        @forelse($metodosPago as $item)
                            <div class="list-item" data-id="{{ $item->id }}">
                                <div class="flex justify-between items-center">
                                    <span class="item-name">{{ $item->valor }}</span>
                                    <div class="flex gap-2">
                                        <button onclick="editItem({{ $item->id }}, 'metodo_pago')" class="text-blue-600 hover:text-blue-800" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteItem({{ $item->id }}, 'metodo_pago')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay métodos de pago registrados
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Tipos de Movimiento -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-exchange-alt mr-2" style="color: var(--accent);"></i>
                        Tipos de Movimiento
                    </h3>
                    <button onclick="addItem('tipo_movimiento')" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>

                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="tipos-movimiento-list">
                        @forelse($tiposMovimiento as $item)
                            <div class="list-item" data-id="{{ $item->id }}">
                                <div class="flex justify-between items-center">
                                    <span class="item-name">{{ $item->valor }}</span>
                                    <div class="flex gap-2">
                                        <button onclick="editItem({{ $item->id }}, 'tipo_movimiento')" class="text-blue-600 hover:text-blue-800" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteItem({{ $item->id }}, 'tipo_movimiento')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay tipos de movimiento registrados
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Referencias -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-hashtag mr-2" style="color: var(--accent);"></i>
                        No. de Referencia
                    </h3>
                    <button onclick="addItem('referencia')" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>

                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="referencias-list">
                        @forelse($referencias as $item)
                            <div class="list-item" data-id="{{ $item->id }}">
                                <div class="flex justify-between items-center">
                                    <span class="item-name">{{ $item->valor }}</span>
                                    <div class="flex gap-2">
                                        <button onclick="editItem({{ $item->id }}, 'referencia')" class="text-blue-600 hover:text-blue-800" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteItem({{ $item->id }}, 'referencia')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay referencias registradas
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Documentos por Tema -->
            <div class="gray-card">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                        <i class="fas fa-folder-open mr-2" style="color: var(--accent);"></i>
                        Documentos por Tema
                    </h3>
                    <button onclick="addDocumentoTema()" class="btn-gray" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                        <i class="fas fa-plus mr-1"></i>
                        Agregar
                    </button>
                </div>

                <div class="list-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="list-items" id="documentos-temas-list">
                        @forelse($documentosTemas as $tema => $documentos)
                            <div style="margin-bottom: 1rem;">
                                <div style="background: var(--bg-secondary); padding: 0.5rem; border-radius: 4px; margin-bottom: 0.5rem;">
                                    <strong style="color: var(--accent); font-size: 0.875rem;">
                                        <i class="fas fa-folder mr-1"></i>
                                        {{ $tema }}
                                    </strong>
                                </div>
                                @foreach($documentos as $item)
                                    <div class="list-item" data-id="{{ $item->id }}" data-tema="{{ $tema }}" style="padding-left: 2rem;">
                                        <div class="flex justify-between items-center">
                                            <span class="item-name">
                                                <i class="fas fa-file mr-1" style="color: var(--text-muted); font-size: 0.75rem;"></i>
                                                {{ $item->valor }}
                                            </span>
                                            <div class="flex gap-2">
                                                <button onclick="editItem({{ $item->id }}, 'documento_tema')" class="text-blue-600 hover:text-blue-800" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button onclick="deleteItem({{ $item->id }}, 'documento_tema')" class="text-red-600 hover:text-red-800" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                            <div class="text-center py-4" style="color: var(--text-muted);">
                                No hay documentos registrados
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="tab-content-bancos" class="tab-content" style="display: none;">
        <div style="background: var(--bg-primary); border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 1.5rem;">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                    <i class="fas fa-building mr-2" style="color: var(--accent);"></i>
                    Gestión de Bancos
                </h3>
                <a href="{{ url('/bancos-gray') }}" target="_blank" class="btn-gray" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                    <i class="fas fa-external-link-alt mr-2"></i>
                    Abrir en ventana completa
                </a>
            </div>
            <iframe src="{{ url('/bancos-gray') }}"
                    style="width: 100%; height: 600px; border: 1px solid var(--border-primary); border-radius: 8px; background: var(--bg-primary);">
            </iframe>
        </div>
    </div>

    <div id="tab-content-cuentas" class="tab-content" style="display: none;">
        <div style="background: var(--bg-primary); border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 1.5rem;">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                    <i class="fas fa-wallet mr-2" style="color: var(--accent);"></i>
                    Gestión de Cuentas Bancarias
                </h3>
                <a href="{{ url('/cuentas-gray') }}" target="_blank" class="btn-gray" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                    <i class="fas fa-external-link-alt mr-2"></i>
                    Abrir en ventana completa
                </a>
            </div>
            <iframe src="{{ url('/cuentas-gray') }}"
                    style="width: 100%; height: 600px; border: 1px solid var(--border-primary); border-radius: 8px; background: var(--bg-primary);">
            </iframe>
        </div>
    </div>

    <div id="tab-content-general" class="tab-content" style="display: none;">
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-cog mr-2" style="color: var(--accent);"></i>
                Configuración General
            </h3>
            <p style="color: var(--text-muted);">Próximamente...</p>
        </div>
    </div>

    <div id="tab-content-usuarios" class="tab-content" style="display: none;">
        <div class="gray-card">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">
                <i class="fas fa-users mr-2" style="color: var(--accent);"></i>
                Gestión de Usuarios
            </h3>
            <p style="color: var(--text-muted);">Próximamente...</p>
        </div>
    </div>

    <div id="tab-content-rentas" class="tab-content" style="display: none;">
        <div style="background: var(--bg-primary); border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 1.5rem;">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                    <i class="fas fa-home mr-2" style="color: var(--accent);"></i>
                    Configuración de Rentas
                </h3>
                <a href="{{ url('/rentas/configuracion') }}" target="_blank" class="btn-gray" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                    <i class="fas fa-external-link-alt mr-2"></i>
                    Abrir en ventana completa
                </a>
            </div>
            <iframe src="{{ url('/rentas/configuracion') }}"
                    style="width: 100%; height: 600px; border: 1px solid var(--border-primary); border-radius: 8px; background: var(--bg-primary);">
            </iframe>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .tab-button {
        transition: all 0.3s ease;
        position: relative;
    }
    
    .tab-button:hover {
        color: var(--text-primary);
        background: var(--bg-hover);
    }
    
    .tab-button.active {
        color: var(--accent);
        border-bottom-color: var(--accent);
        background: linear-gradient(180deg, rgba(255,255,255,0.05) 0%, var(--bg-tertiary) 100%);
        font-weight: 600;
        box-shadow: inset 0 -3px 0 var(--accent);
    }
    
    .tab-button.active::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--accent);
        border-radius: 3px 3px 0 0;
    }
    
    .tab-button.active i {
        color: var(--accent);
        transform: scale(1.1);
    }
    
    .list-item {
        padding: 0.75rem;
        border-bottom: 1px solid var(--border-primary);
        transition: background 0.2s ease;
    }
    
    .list-item:hover {
        background: var(--bg-hover);
    }
    
    .list-item .item-name {
        color: var(--text-primary);
        font-size: 0.875rem;
    }
    
    .list-container {
        border: 1px solid var(--border-primary);
        border-radius: 6px;
        background: var(--bg-secondary);
    }
</style>
@endpush

@push('scripts')
<script>
    const breadcrumbText = {
        'listas': 'Listas Desplegables',
        'bancos': 'Bancos',
        'cuentas': 'Cuentas Bancarias',
        'general': 'General',
        'usuarios': 'Usuarios',
        'rentas': 'Configuración de Rentas'
    };

    function showTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.style.display = 'none';
        });
        
        // Show selected tab
        document.getElementById('tab-content-' + tabName).style.display = 'block';
        
        // Update active button
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('active');
        });
        document.getElementById('tab-' + tabName).classList.add('active');
        
        // Update breadcrumb
        document.getElementById('breadcrumb-current').textContent = breadcrumbText[tabName];
    }
    
    function addItem(type) {
        const typeNames = {
            'clase': 'Clase',
            'categoria': 'Categoría',
            'inmueble': 'Inmueble',
            'cliente': 'Cliente',
            'beneficiario': 'Beneficiario',
            'metodo_pago': 'Método de Pago',
            'tipo_movimiento': 'Tipo de Movimiento',
            'referencia': 'No. de Referencia'
        };

        quickAdd({
            type: type,
            label: typeNames[type],
            onAdd: (nombre, force = false) => {
                return fetch('{{ route("configuracion.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        tipo: type,
                        valor: nombre.trim(),
                        force: force
                    })
                })
                .then(response => response.json());
            }
        });
    }

    function addDocumentoTema() {
        // Obtenertemas existentes
        const temasExistentes = @json($documentosTemas->keys());

        const modalHtml = `
            <div id="addDocModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
                    <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
                        Agregar Documento
                    </h3>
                    <label class="block mb-2" style="color: var(--text-secondary);">Tema/Categoría:</label>
                    <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                        <select id="tema-select" class="input-gray" style="flex: 1;">
                            <option value="">Seleccionar tema existente</option>
                            ${temasExistentes.map(t => `<option value="${t}">${t}</option>`).join('')}
                        </select>
                        <button onclick="document.getElementById('tema-select').value = ''; document.getElementById('tema-nuevo').focus();"
                                class="btn-gray-outline" style="padding: 0.5rem; white-space: nowrap;">
                            <i class="fas fa-plus mr-1"></i>Nuevo
                        </button>
                    </div>
                    <input type="text" id="tema-nuevo" class="input-gray w-full mb-4" placeholder="O escriba un nuevo tema">

                    <label class="block mb-2" style="color: var(--text-secondary);">Nombre del Documento:</label>
                    <input type="text" id="documento-nombre" class="input-gray w-full mb-4" placeholder="Ej: Factura, Contrato, Recibo">

                    <div class="flex justify-end gap-2">
                        <button onclick="closeAddDocModal()" class="btn-gray-outline">
                            Cancelar
                        </button>
                        <button onclick="saveDocumentoTema()" class="btn-gray">
                            Guardar
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }

    function closeAddDocModal() {
        document.getElementById('addDocModal').remove();
    }

    function saveDocumentoTema() {
        const temaSelect = document.getElementById('tema-select').value;
        const temaNuevo = document.getElementById('tema-nuevo').value;
        const tema = temaNuevo.trim() || temaSelect;
        const nombre = document.getElementById('documento-nombre').value;

        if (!tema) {
            alert('Debe seleccionar o ingresar un tema');
            return;
        }

        if (nombre && nombre.trim()) {
            closeAddDocModal();
            showLoading('Agregando documento...');

            const saveWithForce = (force = false) => {
                return fetch('{{ route("configuracion.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        tipo: 'documento_tema',
                        valor: nombre.trim(),
                        padre: tema,
                        force: force
                    })
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.requires_confirmation && data.similares) {
                        showSimilarityWarning(nombre, data.similares, 'Documento', () => {
                            showLoading('Agregando documento...');
                            saveWithForce(true).then(result => {
                                if (result.success) {
                                    showNotification('Documento agregado exitosamente', 'success');
                                    setTimeout(() => location.reload(), 1000);
                                } else {
                                    showNotification(result.message || 'Error al agregar', 'error');
                                }
                            });
                        });
                    } else if (data.success) {
                        showNotification('Documento agregado exitosamente', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showNotification(data.message || 'Error al agregar', 'error');
                    }
                });
            };

            saveWithForce();
        } else {
            alert('Debe ingresar el nombre del documento');
        }
    }
    
    function addOficinaLocal() {
        // Get list of inmuebles
        const inmuebles = @json($inmuebles->pluck('valor', 'valor'));
        
        let selectHtml = '<select id="inmueble-select" class="input-gray w-full mb-2">';
        for (const [key, value] of Object.entries(inmuebles)) {
            selectHtml += `<option value="${value}">${value}</option>`;
        }
        selectHtml += '</select>';
        
        const modalHtml = `
            <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
                    <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
                        Agregar Oficina/Local
                    </h3>
                    <label class="block mb-2" style="color: var(--text-secondary);">Inmueble:</label>
                    ${selectHtml}
                    <label class="block mb-2" style="color: var(--text-secondary);">Nombre:</label>
                    <input type="text" id="oficina-nombre" class="input-gray w-full mb-4" placeholder="Ej: LOCAL A, PISO 1">
                    <div class="flex justify-end gap-2">
                        <button onclick="closeAddModal()" class="btn-gray-outline">
                            Cancelar
                        </button>
                        <button onclick="saveOficinaLocal()" class="btn-gray">
                            Guardar
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }
    
    function closeAddModal() {
        document.getElementById('addModal').remove();
    }
    
    function saveOficinaLocal() {
        const inmueble = document.getElementById('inmueble-select').value;
        const nombre = document.getElementById('oficina-nombre').value;
        
        if (nombre && nombre.trim()) {
            fetch('{{ route("configuracion.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    tipo: 'oficina_local',
                    valor: nombre.trim(),
                    padre: inmueble
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    }
    
    function editItem(id, type) {
        const item = document.querySelector(`[data-id="${id}"] .item-name`).textContent.trim();
        const newName = prompt(`Editar ${type}:`, item);
        
        if (newName && newName.trim() && newName !== item) {
            fetch(`/configuracion/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    valor: newName.trim()
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    }
    
    function deleteItem(id, type) {
        const modalHtml = `
            <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
                    <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
                        <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                        Confirmar eliminación
                    </h3>
                    <p class="mb-4" style="color: var(--text-secondary);">
                        Para confirmar la eliminación, escribe <strong>BORRAR</strong> en el campo de abajo:
                    </p>
                    <input type="text" id="deleteConfirmation" class="input-gray w-full mb-4" placeholder="Escribe BORRAR para confirmar">
                    <div class="flex justify-end gap-2">
                        <button onclick="cancelDelete()" class="btn-gray-outline">
                            <i class="fas fa-times mr-2"></i>Cancelar
                        </button>
                        <button onclick="confirmDeleteItem(${id})" class="btn-gray bg-red-600 hover:bg-red-700">
                            <i class="fas fa-trash mr-2"></i>Eliminar
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }
    
    function cancelDelete() {
        document.getElementById('deleteModal').remove();
    }
    
    function confirmDeleteItem(id) {
        const confirmation = document.getElementById('deleteConfirmation').value;
        if (confirmation === 'BORRAR') {
            fetch(`/configuracion/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        } else {
            alert('Debes escribir BORRAR para confirmar la eliminación');
        }
    }
    
    function showBeneficiaryDetails(id) {
        fetch(`/configuracion/${id}`)
            .then(response => response.json())
            .then(data => {
                const content = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-xl font-semibold" style="color: var(--text-primary);">
                                    <i class="fas fa-user-circle mr-2" style="color: var(--accent);"></i>
                                    ${data.valor}
                                </h3>
                                <button onclick="closeDetailsModal()" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                ${data.website ? `
                                    <div class="detail-item">
                                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                                            <i class="fas fa-globe mr-1"></i>Website
                                        </label>
                                        <p style="color: var(--text-primary);">
                                            <a href="${data.website}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                                ${data.website}
                                            </a>
                                        </p>
                                    </div>
                                ` : ''}
                                
                                ${data.telefono ? `
                                    <div class="detail-item">
                                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                                            <i class="fas fa-phone mr-1"></i>Teléfono
                                        </label>
                                        <p style="color: var(--text-primary);">
                                            <a href="tel:${data.telefono}" class="text-blue-600 hover:text-blue-800">
                                                ${data.telefono}
                                            </a>
                                        </p>
                                    </div>
                                ` : ''}
                                
                                ${data.email ? `
                                    <div class="detail-item">
                                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                                            <i class="fas fa-envelope mr-1"></i>Email
                                        </label>
                                        <p style="color: var(--text-primary);">
                                            <a href="mailto:${data.email}" class="text-blue-600 hover:text-blue-800">
                                                ${data.email}
                                            </a>
                                        </p>
                                    </div>
                                ` : ''}
                                
                                ${data.atencion ? `
                                    <div class="detail-item">
                                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                                            <i class="fas fa-user-tie mr-1"></i>Atención
                                        </label>
                                        <p style="color: var(--text-primary);">${data.atencion}</p>
                                    </div>
                                ` : ''}
                                
                                ${data.rfc ? `
                                    <div class="detail-item">
                                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                                            <i class="fas fa-id-card mr-1"></i>RFC
                                        </label>
                                        <p style="color: var(--text-primary);">${data.rfc}</p>
                                    </div>
                                ` : ''}
                                
                                ${data.direccion ? `
                                    <div class="detail-item md:col-span-2">
                                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                                            <i class="fas fa-map-marker-alt mr-1"></i>Dirección
                                        </label>
                                        <p style="color: var(--text-primary);">${data.direccion}</p>
                                    </div>
                                ` : ''}
                                
                                ${data.notas ? `
                                    <div class="detail-item md:col-span-2">
                                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                                            <i class="fas fa-sticky-note mr-1"></i>Notas
                                        </label>
                                        <p style="color: var(--text-primary); white-space: pre-wrap;">${data.notas}</p>
                                    </div>
                                ` : ''}
                            </div>
                            
                            ${!data.website && !data.telefono && !data.email && !data.atencion && !data.rfc && !data.direccion && !data.notas ? `
                                <div class="text-center py-8">
                                    <i class="fas fa-info-circle" style="font-size: 3rem; color: var(--text-muted); opacity: 0.5;"></i>
                                    <p style="color: var(--text-muted); margin-top: 1rem;">No hay información adicional disponible</p>
                                    <button onclick="closeDetailsModal(); editBeneficiaryDetails(${id});" class="btn-gray mt-4">
                                        <i class="fas fa-plus mr-2"></i>Agregar información
                                    </button>
                                </div>
                            ` : ''}
                            
                            <div class="flex justify-end gap-2 mt-6">
                                <button onclick="closeDetailsModal()" class="btn-gray-outline">
                                    Cerrar
                                </button>
                                <button onclick="closeDetailsModal(); editBeneficiaryDetails(${id});" class="btn-gray">
                                    <i class="fas fa-edit mr-2"></i>Editar
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                document.body.insertAdjacentHTML('beforeend', modalHtml);
            });
    }
    
    function closeDetailsModal() {
        const modal = document.getElementById('detailsModal');
        if (modal) modal.remove();
    }
    
    function editBeneficiaryDetails(id) {
        fetch(`/configuracion/${id}`)
            .then(response => response.json())
            .then(data => {
                const modalHtml = `
                    <div id="editDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-2xl w-full mx-4" style="max-height: 90vh; overflow-y: auto;">
                            <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
                                <i class="fas fa-edit mr-2" style="color: var(--accent);"></i>
                                Editar información de ${data.valor}
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block mb-2" style="color: var(--text-secondary);">
                                        <i class="fas fa-user mr-1"></i>Nombre
                                    </label>
                                    <input type="text" id="edit-valor" value="${data.valor}" class="input-gray w-full">
                                </div>
                                
                                <div>
                                    <label class="block mb-2" style="color: var(--text-secondary);">
                                        <i class="fas fa-globe mr-1"></i>Website
                                    </label>
                                    <input type="text" id="edit-website" value="${data.website || ''}" class="input-gray w-full" placeholder="https://ejemplo.com">
                                </div>
                                
                                <div>
                                    <label class="block mb-2" style="color: var(--text-secondary);">
                                        <i class="fas fa-phone mr-1"></i>Teléfono
                                    </label>
                                    <input type="text" id="edit-telefono" value="${data.telefono || ''}" class="input-gray w-full" placeholder="555-123-4567">
                                </div>
                                
                                <div>
                                    <label class="block mb-2" style="color: var(--text-secondary);">
                                        <i class="fas fa-envelope mr-1"></i>Email
                                    </label>
                                    <input type="email" id="edit-email" value="${data.email || ''}" class="input-gray w-full" placeholder="contacto@ejemplo.com">
                                </div>
                                
                                <div>
                                    <label class="block mb-2" style="color: var(--text-secondary);">
                                        <i class="fas fa-user-tie mr-1"></i>Persona de Atención
                                    </label>
                                    <input type="text" id="edit-atencion" value="${data.atencion || ''}" class="input-gray w-full" placeholder="Nombre del contacto">
                                </div>
                                
                                <div>
                                    <label class="block mb-2" style="color: var(--text-secondary);">
                                        <i class="fas fa-id-card mr-1"></i>RFC
                                    </label>
                                    <input type="text" id="edit-rfc" value="${data.rfc || ''}" class="input-gray w-full" placeholder="ABC123456XYZ">
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label class="block mb-2" style="color: var(--text-secondary);">
                                        <i class="fas fa-map-marker-alt mr-1"></i>Dirección
                                    </label>
                                    <input type="text" id="edit-direccion" value="${data.direccion || ''}" class="input-gray w-full" placeholder="Calle, Número, Colonia, Ciudad">
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label class="block mb-2" style="color: var(--text-secondary);">
                                        <i class="fas fa-sticky-note mr-1"></i>Notas
                                    </label>
                                    <textarea id="edit-notas" rows="3" class="input-gray w-full" placeholder="Información adicional...">${data.notas || ''}</textarea>
                                </div>
                            </div>
                            
                            <div class="flex justify-end gap-2 mt-6">
                                <button onclick="closeEditDetailsModal()" class="btn-gray-outline">
                                    Cancelar
                                </button>
                                <button onclick="saveDetails(${id})" class="btn-gray">
                                    <i class="fas fa-save mr-2"></i>Guardar cambios
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                document.body.insertAdjacentHTML('beforeend', modalHtml);
            });
    }
    
    function closeEditDetailsModal() {
        const modal = document.getElementById('editDetailsModal');
        if (modal) modal.remove();
    }
    
    function saveDetails(id) {
        const data = {
            valor: document.getElementById('edit-valor').value,
            website: document.getElementById('edit-website').value,
            telefono: document.getElementById('edit-telefono').value,
            email: document.getElementById('edit-email').value,
            atencion: document.getElementById('edit-atencion').value,
            rfc: document.getElementById('edit-rfc').value,
            direccion: document.getElementById('edit-direccion').value,
            notas: document.getElementById('edit-notas').value
        };

        fetch(`/configuracion/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                location.reload();
            }
        });
    }

    // Socios Functions
    function addSocio() {
        const modalHtml = `
            <div id="socioModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
                    <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
                        <i class="fas fa-handshake mr-2" style="color: var(--accent);"></i>
                        Agregar Socio
                    </h3>
                    <div class="mb-4">
                        <label class="block mb-2" style="color: var(--text-secondary);">
                            <i class="fas fa-user mr-1"></i>Nombre:
                        </label>
                        <input type="text" id="socio-nombre" class="input-gray w-full" placeholder="Nombre del socio">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2" style="color: var(--text-secondary);">
                            <i class="fas fa-percentage mr-1"></i>Porcentaje:
                        </label>
                        <input type="number" id="socio-porcentaje" class="input-gray w-full" placeholder="0.00" step="0.01" min="0" max="100">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button onclick="closeSocioModal()" class="btn-gray-outline">
                            Cancelar
                        </button>
                        <button onclick="saveSocio()" class="btn-gray">
                            <i class="fas fa-save mr-2"></i>Guardar
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }

    function editSocio(id) {
        fetch(`/socios`)
            .then(response => response.json())
            .then(data => {
                const socio = data.socios.find(s => s.id === id);
                if (!socio) return;

                const modalHtml = `
                    <div id="socioModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
                            <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
                                <i class="fas fa-edit mr-2" style="color: var(--accent);"></i>
                                Editar Socio
                            </h3>
                            <div class="mb-4">
                                <label class="block mb-2" style="color: var(--text-secondary);">
                                    <i class="fas fa-user mr-1"></i>Nombre:
                                </label>
                                <input type="text" id="socio-nombre" class="input-gray w-full" value="${socio.nombre}">
                            </div>
                            <div class="mb-4">
                                <label class="block mb-2" style="color: var(--text-secondary);">
                                    <i class="fas fa-percentage mr-1"></i>Porcentaje:
                                </label>
                                <input type="number" id="socio-porcentaje" class="input-gray w-full" value="${socio.porcentaje}" step="0.01" min="0" max="100">
                            </div>
                            <div class="flex justify-end gap-2">
                                <button onclick="closeSocioModal()" class="btn-gray-outline">
                                    Cancelar
                                </button>
                                <button onclick="updateSocio(${id})" class="btn-gray">
                                    <i class="fas fa-save mr-2"></i>Actualizar
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                document.body.insertAdjacentHTML('beforeend', modalHtml);
            });
    }

    function closeSocioModal() {
        const modal = document.getElementById('socioModal');
        if (modal) modal.remove();
    }

    function saveSocio() {
        const nombre = document.getElementById('socio-nombre').value.trim();
        const porcentaje = parseFloat(document.getElementById('socio-porcentaje').value);

        if (!nombre) {
            alert('El nombre es requerido');
            return;
        }

        if (isNaN(porcentaje) || porcentaje < 0 || porcentaje > 100) {
            alert('El porcentaje debe estar entre 0 y 100');
            return;
        }

        fetch('/socios', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                nombre: nombre,
                porcentaje: porcentaje,
                activo: true
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeSocioModal();
                location.reload();
            } else {
                alert(data.message || 'Error al guardar el socio');
            }
        })
        .catch(error => {
            alert('Error al guardar el socio');
            console.error(error);
        });
    }

    function updateSocio(id) {
        const nombre = document.getElementById('socio-nombre').value.trim();
        const porcentaje = parseFloat(document.getElementById('socio-porcentaje').value);

        if (!nombre) {
            alert('El nombre es requerido');
            return;
        }

        if (isNaN(porcentaje) || porcentaje < 0 || porcentaje > 100) {
            alert('El porcentaje debe estar entre 0 y 100');
            return;
        }

        fetch(`/socios/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                nombre: nombre,
                porcentaje: porcentaje,
                activo: true
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeSocioModal();
                location.reload();
            } else {
                alert(data.message || 'Error al actualizar el socio');
            }
        })
        .catch(error => {
            alert('Error al actualizar el socio');
            console.error(error);
        });
    }

    function deleteSocio(id) {
        const modalHtml = `
            <div id="deleteSocioModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
                    <h3 class="text-xl font-semibold mb-4" style="color: var(--text-primary);">
                        <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                        Confirmar eliminación
                    </h3>
                    <p class="mb-4" style="color: var(--text-secondary);">
                        ¿Está seguro que desea eliminar este socio? Esta acción no se puede deshacer.
                    </p>
                    <p class="mb-4" style="color: var(--text-secondary);">
                        Para confirmar, escribe <strong>BORRAR</strong>:
                    </p>
                    <input type="text" id="deleteConfirmationSocio" class="input-gray w-full mb-4" placeholder="Escribe BORRAR">
                    <div class="flex justify-end gap-2">
                        <button onclick="cancelDeleteSocio()" class="btn-gray-outline">
                            <i class="fas fa-times mr-2"></i>Cancelar
                        </button>
                        <button onclick="confirmDeleteSocio(${id})" class="btn-gray bg-red-600 hover:bg-red-700">
                            <i class="fas fa-trash mr-2"></i>Eliminar
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }

    function cancelDeleteSocio() {
        const modal = document.getElementById('deleteSocioModal');
        if (modal) modal.remove();
    }

    function confirmDeleteSocio(id) {
        const confirmation = document.getElementById('deleteConfirmationSocio').value;

        if (confirmation !== 'BORRAR') {
            alert('Debes escribir BORRAR para confirmar la eliminación');
            return;
        }

        fetch(`/socios/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                cancelDeleteSocio();
                location.reload();
            } else {
                alert(data.message || 'Error al eliminar el socio');
            }
        })
        .catch(error => {
            alert('Error al eliminar el socio');
            console.error(error);
        });
    }
</script>
@endpush

@include('configuracion.modal-responsive')