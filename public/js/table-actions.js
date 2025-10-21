/**
 * Sistema Global de Acciones para Tablas
 * Incluye: Edición Inline, Borrado con Confirmación, Previsualización
 */

// ==================== EDICIÓN INLINE ====================

/**
 * Hacer una celda editable
 * @param {HTMLElement} cell - La celda a editar
 * @param {Function} saveCallback - Función a llamar al guardar (recibe: id, field, value)
 */
function makeEditable(cell, saveCallback) {
    const originalValue = cell.textContent.trim();
    const dataType = cell.dataset.type || 'text';
    const field = cell.dataset.field;
    const recordId = cell.closest('tr').dataset.id;

    // Si ya está en modo edición, salir
    if (cell.querySelector('input, select, textarea')) return;

    let input;

    switch (dataType) {
        case 'textarea':
            input = document.createElement('textarea');
            input.value = originalValue;
            input.rows = 3;
            input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid var(--accent); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary); font-family: inherit; resize: vertical;';
            break;

        case 'date':
            input = document.createElement('input');
            input.type = 'date';
            // Convertir dd/mm/yyyy a yyyy-mm-dd
            const parts = originalValue.split('/');
            if (parts.length === 3) {
                input.value = `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
            }
            input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid var(--accent); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary);';
            break;

        case 'number':
            input = document.createElement('input');
            input.type = 'number';
            input.value = originalValue.replace(/[^0-9.-]/g, '');
            input.step = 'any';
            input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid var(--accent); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary);';
            break;

        case 'select':
            input = document.createElement('select');
            const options = cell.dataset.options ? JSON.parse(cell.dataset.options) : [];
            options.forEach(opt => {
                const option = document.createElement('option');
                option.value = opt.value;
                option.textContent = opt.label;
                if (opt.value == originalValue || opt.label == originalValue) {
                    option.selected = true;
                }
                input.appendChild(option);
            });
            input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid var(--accent); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary);';
            break;

        default:
            input = document.createElement('input');
            input.type = 'text';
            input.value = originalValue;
            input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid var(--accent); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary);';
    }

    // Guardar al presionar Enter (excepto textarea)
    if (dataType !== 'textarea') {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                saveEdit();
            } else if (e.key === 'Escape') {
                cancelEdit();
            }
        });
    }

    // Guardar al perder el foco
    input.addEventListener('blur', function() {
        setTimeout(saveEdit, 200);
    });

    function saveEdit() {
        const newValue = input.value;
        if (newValue !== originalValue) {
            // Mostrar loading
            cell.innerHTML = '<i class="fas fa-spinner fa-spin" style="color: var(--accent);"></i>';

            saveCallback(recordId, field, newValue)
                .then(response => {
                    if (response.success) {
                        cell.textContent = response.display_value || newValue;
                        showNotification('Guardado exitosamente', 'success');
                    } else {
                        cell.textContent = originalValue;
                        showNotification(response.message || 'Error al guardar', 'error');
                    }
                })
                .catch(error => {
                    cell.textContent = originalValue;
                    showNotification('Error al guardar', 'error');
                    console.error(error);
                });
        } else {
            cell.textContent = originalValue;
        }
    }

    function cancelEdit() {
        cell.textContent = originalValue;
    }

    cell.innerHTML = '';
    cell.appendChild(input);
    input.focus();
    if (input.select) input.select();
}

// ==================== BORRADO CON CONFIRMACIÓN ====================

/**
 * Mostrar modal de confirmación con texto "BORRAR"
 * @param {Object} options - Opciones del borrado
 * @param {number|array} options.id - ID o array de IDs a borrar
 * @param {string} options.type - Tipo de registro (movimiento, banco, cuenta, etc)
 * @param {string} options.name - Nombre del registro para mostrar
 * @param {Function} options.onConfirm - Función a ejecutar al confirmar
 */
function confirmDelete(options) {
    const { id, type, name, onConfirm } = options;
    const isMultiple = Array.isArray(id);
    const count = isMultiple ? id.length : 1;
    const itemName = name || type;

    const modal = document.createElement('div');
    modal.id = 'global-delete-modal';
    modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.75); display: flex; align-items: center; justify-content: center; z-index: 99999; animation: fadeIn 0.2s;';

    modal.innerHTML = `
        <style>
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            @keyframes slideUp {
                from { transform: translateY(20px); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
        </style>
        <div style="background: var(--bg-primary); border-radius: 16px; padding: 2rem; max-width: 550px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.4); animation: slideUp 0.3s;">
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <div style="width: 80px; height: 80px; background: rgba(239, 68, 68, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 2.5rem; color: #ef4444;"></i>
                </div>
                <h3 style="font-size: 1.75rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.5rem 0;">
                    ⚠️ Confirmar Eliminación
                </h3>
                <p style="color: var(--text-muted); margin: 0; font-size: 1rem;">
                    ${count > 1
                        ? `Vas a eliminar <strong style="color: #ef4444;">${count}</strong> ${itemName}${count > 1 ? 's' : ''}`
                        : `Vas a eliminar: <strong style="color: #ef4444;">${itemName}</strong>`
                    }
                </p>
            </div>

            <div style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.05)); border: 2px solid rgba(239, 68, 68, 0.3); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: start; gap: 1rem; margin-bottom: 1rem;">
                    <i class="fas fa-shield-alt" style="color: #ef4444; font-size: 1.5rem; margin-top: 0.25rem;"></i>
                    <div>
                        <p style="color: var(--text-primary); margin: 0 0 0.5rem 0; font-weight: 600; font-size: 0.95rem;">
                            Verificación de Seguridad
                        </p>
                        <p style="color: var(--text-muted); margin: 0; font-size: 0.875rem;">
                            Para confirmar esta acción, escribe exactamente la palabra <code style="background: rgba(239, 68, 68, 0.2); padding: 0.25rem 0.5rem; border-radius: 4px; color: #ef4444; font-weight: 700;">BORRAR</code>
                        </p>
                    </div>
                </div>
                <input type="text" id="delete-confirm-input" placeholder="Escribe: BORRAR" autocomplete="off"
                       style="width: 100%; padding: 0.875rem 1rem; border: 2px solid var(--border-primary); border-radius: 8px; background: var(--bg-primary); color: var(--text-primary); font-size: 1.125rem; text-align: center; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; transition: all 0.2s;"
                       onkeyup="if(event.key === 'Enter' && this.value.toUpperCase() === 'BORRAR') document.getElementById('global-confirm-btn').click();">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <button onclick="document.getElementById('global-delete-modal').remove()"
                        style="padding: 0.875rem 1.5rem; background: var(--bg-secondary); color: var(--text-primary); border: 2px solid var(--border-primary); border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-size: 1rem;"
                        onmouseover="this.style.background='var(--bg-tertiary)'; this.style.transform='translateY(-2px)';"
                        onmouseout="this.style.background='var(--bg-secondary)'; this.style.transform='translateY(0)';">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </button>
                <button id="global-confirm-btn" onclick="executeDelete()" disabled
                        style="padding: 0.875rem 1.5rem; background: #ef4444; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: not-allowed; opacity: 0.5; transition: all 0.2s; font-size: 1rem;"
                        onmouseover="if(!this.disabled) { this.style.background='#dc2626'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(239, 68, 68, 0.4)'; }"
                        onmouseout="if(!this.disabled) { this.style.background='#ef4444'; this.style.transform='translateY(0)'; this.style.boxShadow='none'; }">
                    <i class="fas fa-trash mr-2"></i>
                    Eliminar
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    const input = document.getElementById('delete-confirm-input');
    const btn = document.getElementById('global-confirm-btn');

    input.focus();

    input.addEventListener('input', function() {
        if (this.value.toUpperCase() === 'BORRAR') {
            btn.disabled = false;
            btn.style.cursor = 'pointer';
            btn.style.opacity = '1';
        } else {
            btn.disabled = true;
            btn.style.cursor = 'not-allowed';
            btn.style.opacity = '0.5';
        }
    });

    window.executeDelete = function() {
        modal.remove();
        showLoading('Eliminando...');
        onConfirm()
            .then(result => {
                hideLoading();
                if (result.success) {
                    showNotification(result.message || 'Eliminado exitosamente', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showNotification(result.message || 'Error al eliminar', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showNotification('Error al eliminar', 'error');
                console.error(error);
            });
    };
}

// ==================== PREVISUALIZACIÓN ====================

/**
 * Mostrar modal de previsualización de registro
 * @param {Object} data - Datos del registro a mostrar
 * @param {string} title - Título del modal
 */
function showPreview(data, title = 'Vista Previa') {
    const modal = document.createElement('div');
    modal.id = 'preview-modal';
    modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.75); display: flex; align-items: center; justify-content: center; z-index: 99999; animation: fadeIn 0.2s; overflow-y: auto; padding: 2rem;';

    let fields = '';
    Object.keys(data).forEach(key => {
        if (key === 'id' || key === 'created_at' || key === 'updated_at' || key === 'deleted_at') return;

        const label = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        const value = data[key] !== null && data[key] !== undefined ? data[key] : '-';

        fields += `
            <div style="padding: 1rem; border-bottom: 1px solid var(--border-light);">
                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 0.25rem; font-weight: 600;">
                    ${label}
                </div>
                <div style="color: var(--text-primary); font-size: 1rem; font-weight: 500;">
                    ${value}
                </div>
            </div>
        `;
    });

    modal.innerHTML = `
        <div style="background: var(--bg-primary); border-radius: 16px; max-width: 700px; width: 100%; box-shadow: 0 20px 60px rgba(0,0,0,0.4); max-height: 90vh; display: flex; flex-direction: column;">
            <div style="padding: 1.5rem 2rem; border-bottom: 2px solid var(--border-primary); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin: 0; display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-eye" style="color: var(--accent);"></i>
                    ${title}
                </h3>
                <button onclick="document.getElementById('preview-modal').remove()"
                        style="width: 36px; height: 36px; border-radius: 50%; background: var(--bg-secondary); border: none; color: var(--text-primary); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--bg-tertiary)'; this.style.transform='rotate(90deg)';"
                        onmouseout="this.style.background='var(--bg-secondary)'; this.style.transform='rotate(0)';">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div style="overflow-y: auto; flex: 1;">
                ${fields}
            </div>
            <div style="padding: 1.5rem 2rem; border-top: 2px solid var(--border-primary); display: flex; justify-content: flex-end;">
                <button onclick="document.getElementById('preview-modal').remove()"
                        style="padding: 0.75rem 1.5rem; background: var(--accent); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--primary)'; this.style.transform='translateY(-2px)';"
                        onmouseout="this.style.background='var(--accent)'; this.style.transform='translateY(0)';">
                    <i class="fas fa-check mr-2"></i>
                    Cerrar
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    // Cerrar al hacer clic fuera
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.remove();
        }
    });
}

// ==================== UTILIDADES ====================

function showLoading(message = 'Cargando...') {
    const existing = document.getElementById('global-loading');
    if (existing) existing.remove();

    const loading = document.createElement('div');
    loading.id = 'global-loading';
    loading.style.cssText = 'position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: var(--bg-primary); padding: 2rem 3rem; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); z-index: 100000; text-align: center;';
    loading.innerHTML = `
        <i class="fas fa-spinner fa-spin" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 1rem;"></i>
        <p style="color: var(--text-primary); margin: 0; font-weight: 600; font-size: 1.125rem;">${message}</p>
    `;
    document.body.appendChild(loading);
}

function hideLoading() {
    const loading = document.getElementById('global-loading');
    if (loading) loading.remove();
}

function showNotification(message, type = 'info') {
    const colors = {
        success: { bg: '#dcfce7', border: '#22c55e', text: '#166534', icon: 'check-circle' },
        error: { bg: '#fee2e2', border: '#ef4444', text: '#991b1b', icon: 'exclamation-circle' },
        warning: { bg: '#fef3c7', border: '#f59e0b', text: '#92400e', icon: 'exclamation-triangle' },
        info: { bg: '#dbeafe', border: '#3b82f6', text: '#1e40af', icon: 'info-circle' }
    };

    const color = colors[type] || colors.info;

    const notification = document.createElement('div');
    notification.style.cssText = `position: fixed; top: 2rem; right: 2rem; background: ${color.bg}; color: ${color.text}; padding: 1rem 1.5rem; border-left: 4px solid ${color.border}; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 100001; animation: slideInRight 0.3s; max-width: 400px;`;
    notification.innerHTML = `
        <style>
            @keyframes slideInRight {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        </style>
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <i class="fas fa-${color.icon}" style="font-size: 1.25rem;"></i>
            <span style="font-weight: 600;">${message}</span>
        </div>
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideInRight 0.3s reverse';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ==================== SISTEMA DE EDICIÓN UNIVERSAL ====================

/**
 * Hacer cualquier elemento editable automáticamente
 * Se aplica a elementos con clase .editable-field
 */
function initializeEditableFields() {
    document.querySelectorAll('.editable-field').forEach(field => {
        if (field.dataset.initialized) return;

        field.dataset.initialized = 'true';
        field.style.position = 'relative';
        field.style.cursor = 'pointer';

        // Crear icono de edición
        const editIcon = document.createElement('i');
        editIcon.className = 'fas fa-edit edit-icon-hover';
        editIcon.style.cssText = `
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: opacity 0.2s;
            font-size: 0.75rem;
            color: var(--accent);
            pointer-events: none;
        `;

        field.appendChild(editIcon);

        // Mostrar/ocultar icono al hacer hover
        field.addEventListener('mouseenter', () => {
            if (!field.querySelector('input, select, textarea')) {
                editIcon.style.opacity = '1';
            }
        });

        field.addEventListener('mouseleave', () => {
            editIcon.style.opacity = '0';
        });

        // Click para editar
        field.addEventListener('click', function() {
            if (field.querySelector('input, select, textarea')) return;

            const saveCallback = window[field.dataset.callback];
            if (typeof saveCallback === 'function') {
                makeEditable(field, saveCallback);
            }
        });
    });
}

/**
 * Quick Add - Agregar rápidamente categorías, clases, items
 * @param {Object} options - Opciones
 * @param {string} options.type - Tipo de item (categoria, clase, cliente, etc)
 * @param {string} options.label - Label para mostrar
 * @param {Function} options.onAdd - Callback al agregar
 */
function quickAdd(options) {
    const { type, label, onAdd } = options;

    const modal = document.createElement('div');
    modal.id = 'quick-add-modal';
    modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.75); display: flex; align-items: center; justify-content: center; z-index: 99999; animation: fadeIn 0.2s;';

    modal.innerHTML = `
        <div style="background: var(--bg-primary); border-radius: 16px; padding: 2rem; max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.4); animation: slideUp 0.3s;">
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <div style="width: 60px; height: 60px; background: rgba(139, 92, 246, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class="fas fa-plus-circle" style="font-size: 2rem; color: #8b5cf6;"></i>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.5rem 0;">
                    Agregar ${label}
                </h3>
                <p style="color: var(--text-muted); margin: 0; font-size: 0.875rem;">
                    Ingresa el nombre del nuevo ${label.toLowerCase()}
                </p>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem;">
                    Nombre
                </label>
                <input type="text" id="quick-add-input" placeholder="Ej: Nueva categoría"
                       style="width: 100%; padding: 0.875rem 1rem; border: 2px solid var(--border-primary); border-radius: 8px; background: var(--bg-secondary); color: var(--text-primary); font-size: 1rem;"
                       onkeyup="if(event.key === 'Enter' && this.value.trim()) document.getElementById('quick-add-btn').click();">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <button onclick="document.getElementById('quick-add-modal').remove()"
                        style="padding: 0.75rem 1.5rem; background: var(--bg-secondary); color: var(--text-primary); border: 2px solid var(--border-primary); border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--bg-tertiary)';"
                        onmouseout="this.style.background='var(--bg-secondary)';">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </button>
                <button id="quick-add-btn" onclick="executeQuickAdd()"
                        style="padding: 0.75rem 1.5rem; background: #8b5cf6; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='#7c3aed'; this.style.transform='translateY(-2px)';"
                        onmouseout="this.style.background='#8b5cf6'; this.style.transform='translateY(0)';">
                    <i class="fas fa-plus mr-2"></i>
                    Agregar
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);
    document.getElementById('quick-add-input').focus();

    window.executeQuickAdd = function(force = false) {
        const value = document.getElementById('quick-add-input').value.trim();
        if (!value) {
            showNotification('Por favor ingresa un nombre', 'warning');
            return;
        }

        modal.remove();
        showLoading(`Agregando ${label.toLowerCase()}...`);

        // Llamar onAdd con force parameter si aplica
        const addPromise = force
            ? onAdd(value, force)
            : onAdd(value);

        addPromise
            .then(result => {
                hideLoading();

                // Validación de similitud
                if (result.requires_confirmation && result.similares) {
                    showSimilarityWarning(value, result.similares, label, () => {
                        // Usuario confirmó agregar a pesar de similitudes
                        showLoading(`Agregando ${label.toLowerCase()}...`);
                        onAdd(value, true) // force = true
                            .then(result2 => {
                                hideLoading();
                                if (result2.success) {
                                    showNotification(`${label} agregado exitosamente`, 'success');
                                    setTimeout(() => location.reload(), 1000);
                                } else {
                                    showNotification(result2.message || 'Error al agregar', 'error');
                                }
                            })
                            .catch(error => {
                                hideLoading();
                                showNotification('Error al agregar', 'error');
                                console.error(error);
                            });
                    });
                } else if (result.success) {
                    showNotification(`${label} agregado exitosamente`, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showNotification(result.message || 'Error al agregar', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showNotification('Error al agregar', 'error');
                console.error(error);
            });
    };
}

/**
 * Mostrar advertencia de nombres similares con modal de confirmación
 */
function showSimilarityWarning(nuevoNombre, similares, label, onConfirm) {
    const modal = document.createElement('div');
    modal.id = 'similarity-warning-modal';
    modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); display: flex; align-items: center; justify-content: center; z-index: 99999; animation: fadeIn 0.2s;';

    const similaresHTML = similares.map(item => `
        <div style="padding: 0.75rem; background: var(--bg-tertiary); border-radius: 8px; border-left: 3px solid #f59e0b; margin-bottom: 0.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong style="color: var(--text-primary); font-size: 0.95rem;">${item.valor}</strong>
                    <p style="margin: 0.25rem 0 0 0; color: var(--text-muted); font-size: 0.75rem;">
                        <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
                        ${item.razon}
                    </p>
                </div>
                <span style="background: #f59e0b; color: white; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                    ${item.similitud}% similar
                </span>
            </div>
        </div>
    `).join('');

    modal.innerHTML = `
        <div style="background: var(--bg-primary); border-radius: 16px; padding: 2rem; max-width: 600px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.5); animation: slideUp 0.3s; max-height: 80vh; overflow-y: auto;">
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <div style="width: 60px; height: 60px; background: rgba(245, 158, 11, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 2rem; color: #f59e0b;"></i>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.5rem 0;">
                    ⚠️ Nombres Similares Encontrados
                </h3>
                <p style="color: var(--text-muted); margin: 0; font-size: 0.875rem;">
                    Se encontraron ${similares.length} nombre(s) similar(es) a "<strong style="color: var(--accent);">${nuevoNombre}</strong>"
                </p>
            </div>

            <div style="margin-bottom: 1.5rem; max-height: 300px; overflow-y: auto;">
                ${similaresHTML}
            </div>

            <div style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
                <p style="margin: 0; color: var(--text-primary); font-size: 0.875rem;">
                    <i class="fas fa-info-circle" style="color: #f59e0b;"></i>
                    ¿Estás seguro de que quieres agregar "<strong>${nuevoNombre}</strong>" de todos modos?
                </p>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <button onclick="document.getElementById('similarity-warning-modal').remove()"
                        style="padding: 0.75rem 1.5rem; background: var(--bg-secondary); color: var(--text-primary); border: 2px solid var(--border-primary); border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--bg-tertiary)';"
                        onmouseout="this.style.background='var(--bg-secondary)';">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </button>
                <button onclick="confirmarAgregarSimilar()"
                        style="padding: 0.75rem 1.5rem; background: #f59e0b; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='#d97706'; this.style.transform='translateY(-2px)';"
                        onmouseout="this.style.background='#f59e0b'; this.style.transform='translateY(0)';">
                    <i class="fas fa-check mr-2"></i>
                    Sí, agregar de todos modos
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    window.confirmarAgregarSimilar = function() {
        modal.remove();
        onConfirm();
    };
}

/**
 * Agregar botón de "+" al lado de un select para quick add
 * @param {string} selectId - ID del select
 * @param {Object} options - Opciones para quick add
 */
/**
 * Agregar botón Quick Add DENTRO del dropdown como última opción
 * @param {string} selectId - ID del elemento select
 * @param {object} options - Opciones de configuración (type, label, onAdd)
 */
function addQuickAddButton(selectId, options) {
    const select = document.getElementById(selectId);
    if (!select) return;

    // Verificar si ya tiene la opción de agregar
    const existingOption = select.querySelector('option[value="__nuevo__"]');
    if (existingOption) return;

    // Crear opción especial para agregar nuevo item
    const newOption = document.createElement('option');
    newOption.value = '__nuevo__';
    newOption.textContent = `+ Agregar ${options.label}`;
    newOption.style.cssText = `
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        font-weight: 600;
        padding: 0.5rem;
        font-size: 0.875rem;
    `;
    newOption.setAttribute('data-is-add-option', 'true');

    // Agregar al final del select
    select.appendChild(newOption);

    // Escuchar cambios en el select
    select.addEventListener('change', function(e) {
        if (this.value === '__nuevo__') {
            // Guardar valor anterior
            const previousValue = this.dataset.previousValue || '';

            // Llamar a quickAdd
            quickAdd({
                type: options.type,
                label: options.label,
                onAdd: (nombre) => {
                    return options.onAdd(nombre)
                        .then(response => {
                            if (response.success) {
                                // Agregar nueva opción al select
                                const newOpt = document.createElement('option');
                                newOpt.value = response.id || nombre;
                                newOpt.textContent = nombre;
                                newOpt.selected = true;

                                // Insertar antes de la opción "Agregar"
                                select.insertBefore(newOpt, newOption);

                                // Actualizar valor anterior
                                this.dataset.previousValue = newOpt.value;

                                return response;
                            } else {
                                // Volver al valor anterior
                                this.value = previousValue;
                                throw new Error(response.message || 'Error al agregar');
                            }
                        })
                        .catch(error => {
                            // Volver al valor anterior en caso de error
                            this.value = previousValue;
                            throw error;
                        });
                }
            });

            // Reset inmediato a valor anterior para evitar que se quede seleccionado
            setTimeout(() => {
                this.value = previousValue;
            }, 100);
        } else {
            // Guardar valor seleccionado como anterior
            this.dataset.previousValue = this.value;
        }
    });

    // Guardar valor inicial
    select.dataset.previousValue = select.value;
}

// Auto-inicializar al cargar la página
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeEditableFields);
} else {
    initializeEditableFields();
}

// Re-inicializar cuando se agrega contenido dinámico
const observer = new MutationObserver(() => {
    initializeEditableFields();
});

observer.observe(document.body, {
    childList: true,
    subtree: true
});
