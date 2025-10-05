// CRUD Manager for Banking System
class CrudManager {
    constructor() {
        this.currentEntity = null;
        this.currentId = null;
        this.init();
    }

    init() {
        // Initialize modal container
        this.createModalContainer();
        
        // Bind click events for row clicks
        this.bindRowClicks();
        
        // Bind delete buttons
        this.bindDeleteButtons();
        
        // Setup CSRF token for AJAX
        this.setupAjax();
    }

    setupAjax() {
        const token = document.querySelector('meta[name="csrf-token"]');
        if (token) {
            window.axios = {
                defaults: {
                    headers: {
                        'X-CSRF-TOKEN': token.content,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            };
        }
    }

    createModalContainer() {
        if (!document.getElementById('modal-container')) {
            const modalHtml = `
                <div id="modal-container" class="modal-overlay" style="display: none;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 id="modal-title">Detalles</h2>
                            <button class="modal-close" onclick="crudManager.closeModal()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="modal-body" id="modal-body">
                            <!-- Content will be loaded here -->
                        </div>
                        <div class="modal-footer" id="modal-footer">
                            <button class="btn-gray-outline" onclick="crudManager.closeModal()">
                                <i class="fas fa-times mr-2"></i>
                                Cerrar
                            </button>
                            <button class="btn-gray" id="edit-btn" onclick="crudManager.enableEdit()">
                                <i class="fas fa-edit mr-2"></i>
                                Editar
                            </button>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Add styles
            const styles = `
                <style>
                    .modal-overlay {
                        position: fixed;
                        top: 0;
                        left: 0;
                        right: 0;
                        bottom: 0;
                        background: rgba(0, 0, 0, 0.5);
                        z-index: 10000;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        animation: fadeIn 0.3s ease;
                    }
                    
                    .modal-content {
                        background: var(--bg-card);
                        border-radius: 12px;
                        max-width: 600px;
                        width: 90%;
                        max-height: 80vh;
                        overflow: hidden;
                        box-shadow: var(--shadow-xl);
                        animation: slideUp 0.3s ease;
                    }
                    
                    .modal-header {
                        padding: 1.5rem;
                        border-bottom: 1px solid var(--border-primary);
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        background: var(--bg-secondary);
                    }
                    
                    .modal-header h2 {
                        margin: 0;
                        color: var(--text-primary);
                        font-size: 1rem;
                    }
                    
                    .modal-close {
                        background: transparent;
                        border: none;
                        color: var(--text-muted);
                        font-size: 1.5rem;
                        cursor: pointer;
                        padding: 0;
                        width: 30px;
                        height: 30px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border-radius: 6px;
                        transition: all 0.3s ease;
                    }
                    
                    .modal-close:hover {
                        background: var(--bg-hover);
                        color: var(--text-primary);
                    }
                    
                    .modal-body {
                        padding: 1.5rem;
                        overflow-y: auto;
                        max-height: calc(80vh - 140px);
                    }
                    
                    .modal-footer {
                        padding: 1rem 1.5rem;
                        border-top: 1px solid var(--border-primary);
                        display: flex;
                        justify-content: flex-end;
                        gap: 0.5rem;
                        background: var(--bg-secondary);
                    }
                    
                    .detail-row {
                        display: grid;
                        grid-template-columns: 150px 1fr;
                        padding: 0.75rem 0;
                        border-bottom: 1px solid var(--border-primary);
                    }
                    
                    .detail-label {
                        font-weight: 600;
                        color: var(--text-secondary);
                        font-size: 0.875rem;
                    }
                    
                    .detail-value {
                        color: var(--text-primary);
                        font-size: 0.875rem;
                    }
                    
                    .detail-value input,
                    .detail-value select,
                    .detail-value textarea {
                        width: 100%;
                        padding: 0.375rem 0.5rem;
                        border: 1px solid var(--border-primary);
                        border-radius: 6px;
                        background: var(--bg-card);
                        color: var(--text-primary);
                        font-size: 0.875rem;
                    }
                    
                    .detail-value input:disabled,
                    .detail-value select:disabled,
                    .detail-value textarea:disabled {
                        background: var(--bg-tertiary);
                        cursor: not-allowed;
                    }
                    
                    .clickable-row {
                        cursor: pointer;
                        transition: background 0.2s ease;
                    }
                    
                    .clickable-row:hover {
                        background: var(--bg-hover) !important;
                    }
                    
                    @keyframes fadeIn {
                        from { opacity: 0; }
                        to { opacity: 1; }
                    }
                    
                    @keyframes slideUp {
                        from { transform: translateY(20px); opacity: 0; }
                        to { transform: translateY(0); opacity: 1; }
                    }
                    
                    .delete-confirm {
                        padding: 1rem;
                        background: #fee2e2;
                        border: 1px solid #fecaca;
                        border-radius: 6px;
                        margin-bottom: 1rem;
                    }
                    
                    .delete-confirm p {
                        color: #991b1b;
                        margin: 0;
                    }
                </style>
            `;
            document.head.insertAdjacentHTML('beforeend', styles);
        }
    }

    bindRowClicks() {
        // Make table rows clickable
        document.querySelectorAll('table.gray-table tbody tr').forEach(row => {
            row.classList.add('clickable-row');
            row.style.cursor = 'pointer';
            
            row.addEventListener('click', (e) => {
                // Don't open modal if clicking on action buttons
                if (e.target.closest('.actions') || e.target.closest('button') || e.target.closest('a')) {
                    return;
                }
                
                const entityType = this.detectEntityType();
                const entityId = row.querySelector('td').textContent;
                this.showDetails(entityType, entityId);
            });
        });
    }

    bindDeleteButtons() {
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                const entityType = this.detectEntityType();
                const entityId = btn.dataset.id;
                this.confirmDelete(entityType, entityId);
            });
        });
    }

    detectEntityType() {
        const path = window.location.pathname;
        if (path.includes('cuentas')) return 'cuenta';
        if (path.includes('movimientos')) return 'movimiento';
        if (path.includes('bancos')) return 'banco';
        if (path.includes('tipos-movimiento')) return 'tipo-movimiento';
        if (path.includes('conciliaciones')) return 'conciliacion';
        return null;
    }

    showDetails(entityType, entityId) {
        this.currentEntity = entityType;
        this.currentId = entityId;
        
        const modal = document.getElementById('modal-container');
        const modalTitle = document.getElementById('modal-title');
        const modalBody = document.getElementById('modal-body');
        
        // Set title based on entity type
        const titles = {
            'cuenta': 'Detalles de Cuenta',
            'movimiento': 'Detalles de Movimiento',
            'banco': 'Detalles de Banco',
            'tipo-movimiento': 'Detalles de Tipo de Movimiento',
            'conciliacion': 'Detalles de Conciliación'
        };
        
        modalTitle.textContent = titles[entityType] || 'Detalles';
        
        // Get the clicked row
        let clickedRow = null;
        document.querySelectorAll('table.gray-table tbody tr').forEach(row => {
            const firstCell = row.querySelector('td');
            if (firstCell && firstCell.textContent.trim() === entityId.toString()) {
                clickedRow = row;
            }
        });
        
        // Load data
        modalBody.innerHTML = this.getDetailsHtml(entityType, entityId, clickedRow);
        
        // Show modal
        modal.style.display = 'flex';
    }

    getDetailsHtml(entityType, entityId, row = null) {
        // This is a template - in real implementation, data would come from server
        const templates = {
            'cuenta': `
                <div class="detail-row">
                    <div class="detail-label">ID:</div>
                    <div class="detail-value"><input type="text" value="${entityId}" disabled></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Nombre:</div>
                    <div class="detail-value"><input type="text" id="nombre" value="Cuenta Principal" disabled></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Banco:</div>
                    <div class="detail-value">
                        <select id="banco" disabled>
                            <option>Banco Nacional</option>
                            <option>Banco Internacional</option>
                        </select>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Número de Cuenta:</div>
                    <div class="detail-value"><input type="text" id="numero" value="1234-5678-9012" disabled></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tipo:</div>
                    <div class="detail-value">
                        <select id="tipo" disabled>
                            <option>Ahorro</option>
                            <option>Corriente</option>
                            <option>Inversión</option>
                        </select>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Saldo Inicial:</div>
                    <div class="detail-value"><input type="number" id="saldo" value="10000.00" disabled></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Estado:</div>
                    <div class="detail-value">
                        <select id="estado" disabled>
                            <option>Activo</option>
                            <option>Inactivo</option>
                        </select>
                    </div>
                </div>
            `,
            'movimiento': `
                <div class="detail-row">
                    <div class="detail-label">ID:</div>
                    <div class="detail-value"><input type="text" value="${entityId}" disabled></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Fecha:</div>
                    <div class="detail-value"><input type="date" id="fecha" value="2025-01-29" disabled></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Cuenta:</div>
                    <div class="detail-value">
                        <select id="cuenta" disabled>
                            <option>Cuenta Principal</option>
                            <option>Cuenta Secundaria</option>
                        </select>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tipo:</div>
                    <div class="detail-value">
                        <select id="tipo" disabled>
                            <option>Depósito</option>
                            <option>Retiro</option>
                            <option>Transferencia</option>
                        </select>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Descripción:</div>
                    <div class="detail-value"><textarea id="descripcion" rows="3" disabled>Pago de servicios</textarea></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Monto:</div>
                    <div class="detail-value"><input type="number" id="monto" value="500.00" disabled></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Referencia:</div>
                    <div class="detail-value"><input type="text" id="referencia" value="REF-001" disabled></div>
                </div>
            `,
            'banco': row ? this.getBancoDetailsFromRow(row, entityId) : this.getBancoDetailsDefault(entityId)
        };
        
        // Special handling for movimiento
        if (entityType === 'movimiento' && row) {
            return this.getMovimientoDetailsFromRow(row, entityId);
        }
        
        return templates[entityType] || '<p>Cargando detalles...</p>';
    }
    
    getBancoDetailsFromRow(row, entityId) {
        const cells = row.querySelectorAll('td');
        const nombre = cells[2]?.textContent?.trim() || 'Sin nombre';
        const codigo = cells[3]?.querySelector('code')?.textContent?.trim() || cells[3]?.textContent?.trim() || 'N/A';
        const telefono = cells[4]?.textContent?.trim() || '-';
        const email = cells[5]?.textContent?.trim() || '-';
        const estado = cells[7]?.textContent?.includes('Activo') ? 'Activo' : 'Inactivo';
        
        return `
            <div class="detail-row">
                <div class="detail-label">ID:</div>
                <div class="detail-value"><input type="text" value="${entityId}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Nombre:</div>
                <div class="detail-value"><input type="text" id="nombre" value="${nombre}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Código:</div>
                <div class="detail-value"><input type="text" id="codigo" value="${codigo}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Teléfono:</div>
                <div class="detail-value"><input type="text" id="telefono" value="${telefono}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Email:</div>
                <div class="detail-value"><input type="email" id="email" value="${email}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Dirección:</div>
                <div class="detail-value"><textarea id="direccion" rows="2" disabled>Sin dirección registrada</textarea></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Estado:</div>
                <div class="detail-value">
                    <select id="estado" disabled>
                        <option ${estado === 'Activo' ? 'selected' : ''}>Activo</option>
                        <option ${estado === 'Inactivo' ? 'selected' : ''}>Inactivo</option>
                    </select>
                </div>
            </div>
        `;
    }
    
    getBancoDetailsDefault(entityId) {
        return `
            <div class="detail-row">
                <div class="detail-label">ID:</div>
                <div class="detail-value"><input type="text" value="${entityId}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Nombre:</div>
                <div class="detail-value"><input type="text" id="nombre" value="Banco Nacional" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Código:</div>
                <div class="detail-value"><input type="text" id="codigo" value="BN001" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Teléfono:</div>
                <div class="detail-value"><input type="text" id="telefono" value="555-0100" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Email:</div>
                <div class="detail-value"><input type="email" id="email" value="contacto@banco.com" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Dirección:</div>
                <div class="detail-value"><textarea id="direccion" rows="2" disabled>Av. Principal 123</textarea></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Estado:</div>
                <div class="detail-value">
                    <select id="estado" disabled>
                        <option>Activo</option>
                        <option>Inactivo</option>
                    </select>
                </div>
            </div>
        `;
    }
    
    getMovimientoDetailsFromRow(row, entityId) {
        const cells = row.querySelectorAll('td');
        const fecha = cells[1]?.textContent?.trim() || '';
        const cuenta = cells[2]?.querySelector('.badge-gray')?.textContent?.trim() || cells[2]?.textContent?.trim() || 'Sin cuenta';
        const clase = cells[3]?.textContent?.trim() || '-';
        const categoria = cells[4]?.textContent?.trim() || '-';
        const tipo = cells[5]?.textContent?.trim() || '';
        const descripcion = cells[6]?.textContent?.trim() || 'Sin descripción';
        const cliente = cells[7]?.textContent?.trim() || '-';
        const inmueble = cells[8]?.textContent?.trim() || '-';
        const referencia = cells[9]?.textContent?.trim() || '-';
        const monto = cells[10]?.textContent?.trim() || '$0.00';
        const saldo = cells[14]?.textContent?.trim() || cells[11]?.textContent?.trim() || '$0.00';
        
        return `
            <div class="detail-row">
                <div class="detail-label">ID:</div>
                <div class="detail-value"><input type="text" value="${entityId}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Fecha:</div>
                <div class="detail-value"><input type="text" id="fecha" value="${fecha}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Cuenta:</div>
                <div class="detail-value"><input type="text" id="cuenta" value="${cuenta}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Clase:</div>
                <div class="detail-value"><input type="text" id="clase" value="${clase}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Categoría:</div>
                <div class="detail-value"><input type="text" id="categoria" value="${categoria}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Tipo:</div>
                <div class="detail-value"><input type="text" id="tipo" value="${tipo}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Descripción:</div>
                <div class="detail-value"><textarea id="descripcion" rows="2" disabled>${descripcion}</textarea></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Cliente:</div>
                <div class="detail-value"><input type="text" id="cliente" value="${cliente}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Inmueble:</div>
                <div class="detail-value"><input type="text" id="inmueble" value="${inmueble}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Referencia:</div>
                <div class="detail-value"><input type="text" id="referencia" value="${referencia}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Monto:</div>
                <div class="detail-value"><input type="text" id="monto" value="${monto}" disabled></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Saldo:</div>
                <div class="detail-value"><input type="text" id="saldo" value="${saldo}" disabled></div>
            </div>
        `;
    }

    enableEdit() {
        const modalBody = document.getElementById('modal-body');
        const editBtn = document.getElementById('edit-btn');
        const modalFooter = document.getElementById('modal-footer');
        
        // Enable all inputs
        modalBody.querySelectorAll('input, select, textarea').forEach(input => {
            if (input.id !== 'id' && !input.value.includes('ID')) {
                input.disabled = false;
            }
        });
        
        // Change button to save
        modalFooter.innerHTML = `
            <button class="btn-gray-outline" onclick="crudManager.cancelEdit()">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </button>
            <button class="btn-gray" onclick="crudManager.saveChanges()">
                <i class="fas fa-save mr-2"></i>
                Guardar Cambios
            </button>
        `;
    }

    cancelEdit() {
        this.closeModal();
        this.showDetails(this.currentEntity, this.currentId);
    }

    saveChanges() {
        // Collect form data
        const formData = {};
        document.querySelectorAll('#modal-body input, #modal-body select, #modal-body textarea').forEach(input => {
            formData[input.id] = input.value;
        });
        
        // Show success message
        this.showNotification('Cambios guardados exitosamente', 'success');
        
        // Close modal
        this.closeModal();
        
        // In real implementation, this would make an AJAX call to save data
        console.log('Saving:', formData);
        
        // Reload page to show updated data
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }

    confirmDelete(entityType, entityId) {
        const modal = document.getElementById('modal-container');
        const modalTitle = document.getElementById('modal-title');
        const modalBody = document.getElementById('modal-body');
        const modalFooter = document.getElementById('modal-footer');
        
        modalTitle.textContent = 'Confirmar Eliminación';
        
        const entityNames = {
            'cuenta': 'esta cuenta bancaria',
            'movimiento': 'este movimiento',
            'banco': 'este banco',
            'tipo-movimiento': 'este tipo de movimiento',
            'conciliacion': 'esta conciliación',
            'adeudo': 'este adeudo'
        };
        
        modalBody.innerHTML = `
            <div class="delete-confirm" style="text-align: center;">
                <div style="background: rgba(239, 68, 68, 0.1); padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #ef4444; margin-bottom: 1rem; display: block;"></i>
                    <p style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem;">
                        ¿Está seguro que desea eliminar ${entityNames[entityType]}?
                    </p>
                    <p style="color: var(--text-secondary);">Esta acción no se puede deshacer. ID: ${entityId}</p>
                </div>
                
                <div style="background: var(--bg-tertiary); padding: 1rem; border-radius: 8px; border: 2px solid #ef4444;">
                    <p style="font-weight: 600; color: var(--text-primary); margin-bottom: 1rem;">
                        Para confirmar, escriba la palabra <span style="color: #ef4444;">BORRAR</span>:
                    </p>
                    <input type="text" 
                           id="delete-confirmation-input" 
                           style="width: 100%; padding: 0.75rem; background: var(--bg-primary); border: 1px solid var(--border-primary); border-radius: 6px; color: var(--text-primary); font-size: 1.125rem; text-align: center; font-weight: 600;"
                           placeholder="Escriba BORRAR para confirmar"
                           oninput="crudManager.validateDeleteInput(this)">
                </div>
            </div>
        `;
        
        modalFooter.innerHTML = `
            <button class="btn-gray-outline" onclick="crudManager.closeModal()">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </button>
            <button class="btn-gray" 
                    id="delete-confirm-btn"
                    style="background: #6b7280; border-color: #6b7280; cursor: not-allowed;" 
                    onclick="crudManager.executeDelete('${entityType}', '${entityId}')"
                    disabled>
                <i class="fas fa-trash mr-2"></i>
                Eliminar
            </button>
        `;
        
        modal.style.display = 'flex';
        
        // Focus on input
        setTimeout(() => {
            document.getElementById('delete-confirmation-input').focus();
        }, 100);
    }
    
    validateDeleteInput(input) {
        const deleteBtn = document.getElementById('delete-confirm-btn');
        if (input.value.toUpperCase() === 'BORRAR') {
            deleteBtn.disabled = false;
            deleteBtn.style.background = '#ef4444';
            deleteBtn.style.borderColor = '#ef4444';
            deleteBtn.style.cursor = 'pointer';
        } else {
            deleteBtn.disabled = true;
            deleteBtn.style.background = '#6b7280';
            deleteBtn.style.borderColor = '#6b7280';
            deleteBtn.style.cursor = 'not-allowed';
        }
    }

    executeDelete(entityType, entityId) {
        // Verify confirmation text
        const confirmInput = document.getElementById('delete-confirmation-input');
        if (confirmInput && confirmInput.value.toUpperCase() !== 'BORRAR') {
            this.showNotification('Debe escribir BORRAR para confirmar la eliminación', 'error');
            return;
        }
        
        // In real implementation, this would make an AJAX call
        console.log('Deleting:', entityType, entityId);
        
        this.showNotification('Registro eliminado exitosamente', 'success');
        this.closeModal();
        
        // Remove row from table
        const rows = document.querySelectorAll('table.gray-table tbody tr');
        rows.forEach(row => {
            if (row.querySelector('td').textContent == entityId) {
                row.style.transition = 'opacity 0.3s ease';
                row.style.opacity = '0';
                setTimeout(() => row.remove(), 300);
            }
        });
    }

    closeModal() {
        const modal = document.getElementById('modal-container');
        modal.style.display = 'none';
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = 'notification ' + type;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} mr-2"></i>
            ${message}
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            background: ${type === 'success' ? '#22c55e' : '#3b82f6'};
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 10001;
            animation: slideInRight 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
}

// Add animations
const animationStyles = `
    <style>
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    </style>
`;
document.head.insertAdjacentHTML('beforeend', animationStyles);

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.crudManager = new CrudManager();
    });
} else {
    window.crudManager = new CrudManager();
}

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CrudManager;
}