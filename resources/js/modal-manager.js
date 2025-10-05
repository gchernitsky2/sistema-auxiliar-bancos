/**
 * Modal Manager - Responsive modal system
 */
class ModalManager {
    constructor() {
        this.activeModals = [];
        this.init();
    }

    init() {
        // Close modal on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.activeModals.length > 0) {
                this.closeLast();
            }
        });

        // Prevent body scroll when modal is open
        this.originalBodyOverflow = document.body.style.overflow;
    }

    create(options = {}) {
        const defaults = {
            title: '',
            content: '',
            size: 'md', // sm, md, lg, xl
            showClose: true,
            closeOnOverlay: true,
            footer: '',
            onClose: null,
            class: ''
        };

        const settings = { ...defaults, ...options };
        const modalId = 'modal-' + Date.now();

        // Create modal HTML
        const modalHtml = `
            <div id="${modalId}" class="modal-overlay modal-${settings.size} ${settings.class}" data-modal-id="${modalId}">
                <div class="modal-content">
                    ${settings.title ? `
                        <div class="modal-header">
                            <h3 class="text-xl font-semibold" style="color: var(--text-primary);">
                                ${settings.title}
                            </h3>
                            ${settings.showClose ? `
                                <button onclick="modalManager.close('${modalId}')" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            ` : ''}
                        </div>
                    ` : ''}
                    
                    <div class="modal-body">
                        ${settings.content}
                    </div>
                    
                    ${settings.footer ? `
                        <div class="modal-footer">
                            ${settings.footer}
                        </div>
                    ` : ''}
                </div>
            </div>
        `;

        // Add to DOM
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        
        // Add to active modals
        this.activeModals.push({
            id: modalId,
            element: document.getElementById(modalId),
            onClose: settings.onClose
        });

        // Prevent body scroll
        document.body.style.overflow = 'hidden';

        // Close on overlay click if enabled
        if (settings.closeOnOverlay) {
            document.getElementById(modalId).addEventListener('click', (e) => {
                if (e.target.classList.contains('modal-overlay')) {
                    this.close(modalId);
                }
            });
        }

        // Adjust modal position for mobile
        this.adjustModalPosition(modalId);

        return modalId;
    }

    close(modalId) {
        const modalIndex = this.activeModals.findIndex(m => m.id === modalId);
        
        if (modalIndex !== -1) {
            const modal = this.activeModals[modalIndex];
            
            // Call onClose callback if exists
            if (modal.onClose) {
                modal.onClose();
            }

            // Remove from DOM
            modal.element.remove();
            
            // Remove from active modals
            this.activeModals.splice(modalIndex, 1);

            // Restore body scroll if no more modals
            if (this.activeModals.length === 0) {
                document.body.style.overflow = this.originalBodyOverflow;
            }
        }
    }

    closeLast() {
        if (this.activeModals.length > 0) {
            const lastModal = this.activeModals[this.activeModals.length - 1];
            this.close(lastModal.id);
        }
    }

    closeAll() {
        while (this.activeModals.length > 0) {
            this.closeLast();
        }
    }

    adjustModalPosition(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        const content = modal.querySelector('.modal-content');
        if (!content) return;

        // Get viewport dimensions
        const viewportHeight = window.innerHeight;
        const viewportWidth = window.innerWidth;

        // Adjust for mobile
        if (viewportWidth <= 768) {
            content.style.width = '100%';
            content.style.height = '100vh';
            content.style.maxHeight = '100vh';
            content.style.borderRadius = '0';
        } else {
            // Calculate optimal dimensions
            const maxWidth = Math.min(viewportWidth * 0.9, parseInt(getComputedStyle(content).maxWidth));
            const maxHeight = viewportHeight * 0.9;

            content.style.maxWidth = maxWidth + 'px';
            content.style.maxHeight = maxHeight + 'px';
        }
    }

    // Helper method to create confirmation modal
    confirm(message, onConfirm, onCancel = null) {
        const modalId = this.create({
            title: '<i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>Confirmación',
            content: `<p style="color: var(--text-primary);">${message}</p>`,
            size: 'sm',
            footer: `
                <button onclick="modalManager.close('${Date.now()}'); ${onCancel ? onCancel() : ''}" class="btn-gray-outline">
                    Cancelar
                </button>
                <button onclick="modalManager.close('${Date.now()}'); ${onConfirm()}" class="btn-gray">
                    Confirmar
                </button>
            `
        });
        return modalId;
    }

    // Helper method to create delete confirmation with BORRAR
    confirmDelete(onConfirm, onCancel = null) {
        const modalId = Date.now();
        const content = `
            <div class="text-center">
                <i class="fas fa-trash-alt text-red-500 text-4xl mb-4"></i>
                <h4 class="text-lg font-semibold mb-2" style="color: var(--text-primary);">
                    ¿Está seguro de eliminar este elemento?
                </h4>
                <p class="mb-4" style="color: var(--text-secondary);">
                    Para confirmar la eliminación, escribe <strong>BORRAR</strong> en el campo de abajo:
                </p>
                <input type="text" id="delete-confirmation-${modalId}" class="input-gray w-full mb-4" 
                       placeholder="Escribe BORRAR para confirmar">
            </div>
        `;

        const footerContent = `
            <button onclick="modalManager.close('modal-${modalId}')" class="btn-gray-outline">
                <i class="fas fa-times mr-2"></i>Cancelar
            </button>
            <button onclick="
                const input = document.getElementById('delete-confirmation-${modalId}');
                if (input.value === 'BORRAR') {
                    modalManager.close('modal-${modalId}');
                    (${onConfirm})();
                } else {
                    alert('Debes escribir BORRAR para confirmar la eliminación');
                }
            " class="btn-gray bg-red-600 hover:bg-red-700">
                <i class="fas fa-trash mr-2"></i>Eliminar
            </button>
        `;

        return this.create({
            title: 'Confirmar eliminación',
            content: content,
            size: 'sm',
            footer: footerContent,
            closeOnOverlay: false
        });
    }
}

// Initialize global modal manager
window.modalManager = new ModalManager();

// Listen for window resize to adjust modals
window.addEventListener('resize', () => {
    if (window.modalManager && window.modalManager.activeModals.length > 0) {
        window.modalManager.activeModals.forEach(modal => {
            window.modalManager.adjustModalPosition(modal.id);
        });
    }
});