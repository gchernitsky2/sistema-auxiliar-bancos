@push('scripts')
<script>
// Override modal functions with responsive versions
function showBeneficiaryDetails(id) {
    fetch(`/configuracion/${id}`)
        .then(response => response.json())
        .then(data => {
            let detailsHtml = '';
            
            if (data.website) {
                detailsHtml += `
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
                `;
            }
            
            if (data.telefono) {
                detailsHtml += `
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
                `;
            }
            
            if (data.email) {
                detailsHtml += `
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
                `;
            }
            
            if (data.atencion) {
                detailsHtml += `
                    <div class="detail-item">
                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                            <i class="fas fa-user-tie mr-1"></i>Atención
                        </label>
                        <p style="color: var(--text-primary);">${data.atencion}</p>
                    </div>
                `;
            }
            
            if (data.rfc) {
                detailsHtml += `
                    <div class="detail-item">
                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                            <i class="fas fa-id-card mr-1"></i>RFC
                        </label>
                        <p style="color: var(--text-primary);">${data.rfc}</p>
                    </div>
                `;
            }
            
            if (data.direccion) {
                detailsHtml += `
                    <div class="detail-item md:col-span-2">
                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                            <i class="fas fa-map-marker-alt mr-1"></i>Dirección
                        </label>
                        <p style="color: var(--text-primary);">${data.direccion}</p>
                    </div>
                `;
            }
            
            if (data.notas) {
                detailsHtml += `
                    <div class="detail-item md:col-span-2">
                        <label style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                            <i class="fas fa-sticky-note mr-1"></i>Notas
                        </label>
                        <p style="color: var(--text-primary); white-space: pre-wrap;">${data.notas}</p>
                    </div>
                `;
            }
            
            const content = detailsHtml ? 
                `<div class="grid grid-cols-1 md:grid-cols-2 gap-4">${detailsHtml}</div>` :
                `<div class="text-center py-8">
                    <i class="fas fa-info-circle" style="font-size: 3rem; color: var(--text-muted); opacity: 0.5;"></i>
                    <p style="color: var(--text-muted); margin-top: 1rem;">No hay información adicional disponible</p>
                </div>`;
            
            const footer = `
                <button onclick="modalManager.closeLast()" class="btn-gray-outline">
                    Cerrar
                </button>
                <button onclick="modalManager.closeLast(); editBeneficiaryDetails(${id});" class="btn-gray">
                    <i class="fas fa-edit mr-2"></i>Editar
                </button>
            `;
            
            if (window.modalManager) {
                modalManager.create({
                    title: `<i class="fas fa-user-circle mr-2" style="color: var(--accent);"></i>${data.valor}`,
                    content: content,
                    footer: footer,
                    size: 'lg'
                });
            } else {
                // Fallback to old modal system if modalManager not loaded
                const modalHtml = `
                    <div id="detailsModal" class="modal-overlay">
                        <div class="modal-content modal-lg" style="max-width: 900px;">
                            <div class="modal-header">
                                <h3 class="text-xl font-semibold" style="color: var(--text-primary);">
                                    <i class="fas fa-user-circle mr-2" style="color: var(--accent);"></i>
                                    ${data.valor}
                                </h3>
                                <button onclick="document.getElementById('detailsModal').remove()" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="modal-body">
                                ${content}
                            </div>
                            <div class="modal-footer">
                                ${footer}
                            </div>
                        </div>
                    </div>
                `;
                document.body.insertAdjacentHTML('beforeend', modalHtml);
            }
        });
}

function editBeneficiaryDetails(id) {
    fetch(`/configuracion/${id}`)
        .then(response => response.json())
        .then(data => {
            const content = `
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
            `;
            
            const footer = `
                <button onclick="modalManager.closeLast()" class="btn-gray-outline">
                    Cancelar
                </button>
                <button onclick="saveDetails(${id})" class="btn-gray">
                    <i class="fas fa-save mr-2"></i>Guardar cambios
                </button>
            `;
            
            if (window.modalManager) {
                modalManager.create({
                    title: `<i class="fas fa-edit mr-2" style="color: var(--accent);"></i>Editar información de ${data.valor}`,
                    content: content,
                    footer: footer,
                    size: 'lg'
                });
            } else {
                // Fallback
                const modalHtml = `
                    <div id="editDetailsModal" class="modal-overlay">
                        <div class="modal-content modal-lg" style="max-width: 900px;">
                            <div class="modal-header">
                                <h3 class="text-xl font-semibold" style="color: var(--text-primary);">
                                    <i class="fas fa-edit mr-2" style="color: var(--accent);"></i>
                                    Editar información de ${data.valor}
                                </h3>
                                <button onclick="document.getElementById('editDetailsModal').remove()" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="modal-body">
                                ${content}
                            </div>
                            <div class="modal-footer">
                                ${footer}
                            </div>
                        </div>
                    </div>
                `;
                document.body.insertAdjacentHTML('beforeend', modalHtml);
            }
        });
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

// Update delete confirmation to use new modal system
function deleteItem(id, type) {
    if (window.modalManager) {
        modalManager.confirmDelete(
            function() {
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
            }
        );
    } else {
        // Fallback to old system
        const modalHtml = `
            <div id="deleteModal" class="modal-overlay">
                <div class="modal-content modal-sm" style="max-width: 400px;">
                    <div class="modal-header">
                        <h3 class="text-xl font-semibold" style="color: var(--text-primary);">
                            <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                            Confirmar eliminación
                        </h3>
                    </div>
                    <div class="modal-body">
                        <p class="mb-4" style="color: var(--text-secondary);">
                            Para confirmar la eliminación, escribe <strong>BORRAR</strong> en el campo de abajo:
                        </p>
                        <input type="text" id="deleteConfirmation" class="input-gray w-full" placeholder="Escribe BORRAR para confirmar">
                    </div>
                    <div class="modal-footer">
                        <button onclick="document.getElementById('deleteModal').remove()" class="btn-gray-outline">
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
}
</script>
@endpush