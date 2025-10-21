/**
 * Sistema de Modal Flotante y Movible
 * Permite crear modales arrastrables con contenido personalizado
 */

class FloatingModal {
    constructor(options = {}) {
        this.options = {
            id: options.id || 'floatingModal_' + Date.now(),
            title: options.title || 'Modal',
            content: options.content || '',
            width: options.width || '500px',
            height: options.height || 'auto',
            maxHeight: options.maxHeight || '80vh',
            startPosition: options.startPosition || { x: 100, y: 100 },
            onClose: options.onClose || null,
            buttons: options.buttons || [],
            draggable: options.draggable !== undefined ? options.draggable : true,
            closeOnEscape: options.closeOnEscape !== undefined ? options.closeOnEscape : true,
            closeOnClickOutside: options.closeOnClickOutside !== undefined ? options.closeOnClickOutside : false,
            ...options
        };

        this.isDragging = false;
        this.currentX = 0;
        this.currentY = 0;
        this.initialX = 0;
        this.initialY = 0;
        this.xOffset = this.options.startPosition.x;
        this.yOffset = this.options.startPosition.y;

        this.modal = null;
        this.modalContent = null;

        this.create();
    }

    create() {
        // Remover modal existente con el mismo ID
        const existing = document.getElementById(this.options.id);
        if (existing) {
            existing.remove();
        }

        // Crear overlay
        const overlay = document.createElement('div');
        overlay.className = 'floating-modal-overlay';
        overlay.id = this.options.id + '_overlay';
        if (this.options.closeOnClickOutside) {
            overlay.addEventListener('click', () => this.close());
        }

        // Crear modal
        this.modal = document.createElement('div');
        this.modal.className = 'floating-modal';
        this.modal.id = this.options.id;
        this.modal.style.width = this.options.width;
        this.modal.style.height = this.options.height;
        this.modal.style.maxHeight = this.options.maxHeight;
        this.modal.style.transform = `translate(${this.xOffset}px, ${this.yOffset}px)`;

        // Header
        const header = document.createElement('div');
        header.className = 'floating-modal-header';
        if (this.options.draggable) {
            header.style.cursor = 'move';
        }

        const title = document.createElement('h3');
        title.textContent = this.options.title;
        title.style.margin = '0';
        title.style.fontSize = '1.125rem';
        title.style.fontWeight = '600';

        const closeBtn = document.createElement('button');
        closeBtn.className = 'floating-modal-close';
        closeBtn.innerHTML = '<i class="fas fa-times"></i>';
        closeBtn.onclick = () => this.close();

        header.appendChild(title);
        header.appendChild(closeBtn);

        // Content
        this.modalContent = document.createElement('div');
        this.modalContent.className = 'floating-modal-content';
        if (typeof this.options.content === 'string') {
            this.modalContent.innerHTML = this.options.content;
        } else if (this.options.content instanceof HTMLElement) {
            this.modalContent.appendChild(this.options.content);
        }

        // Footer (buttons)
        const footer = document.createElement('div');
        footer.className = 'floating-modal-footer';

        this.options.buttons.forEach(btn => {
            const button = document.createElement('button');
            button.className = 'floating-modal-btn ' + (btn.className || '');
            button.textContent = btn.label;
            button.onclick = btn.onClick;
            footer.appendChild(button);
        });

        // Ensamblar modal
        this.modal.appendChild(header);
        this.modal.appendChild(this.modalContent);
        if (this.options.buttons.length > 0) {
            this.modal.appendChild(footer);
        }

        // Agregar al DOM
        document.body.appendChild(overlay);
        document.body.appendChild(this.modal);

        // Configurar dragging
        if (this.options.draggable) {
            this.setupDragging(header);
        }

        // Configurar cierre con ESC
        if (this.options.closeOnEscape) {
            this.escapeHandler = (e) => {
                if (e.key === 'Escape') {
                    this.close();
                }
            };
            document.addEventListener('keydown', this.escapeHandler);
        }

        // Animación de entrada
        requestAnimationFrame(() => {
            overlay.style.opacity = '1';
            this.modal.classList.add('show');
        });
    }

    setupDragging(header) {
        header.addEventListener('mousedown', (e) => this.dragStart(e));
        document.addEventListener('mousemove', (e) => this.drag(e));
        document.addEventListener('mouseup', (e) => this.dragEnd(e));

        // Touch events for mobile
        header.addEventListener('touchstart', (e) => this.dragStart(e));
        document.addEventListener('touchmove', (e) => this.drag(e));
        document.addEventListener('touchend', (e) => this.dragEnd(e));
    }

    dragStart(e) {
        if (e.type === 'touchstart') {
            this.initialX = e.touches[0].clientX - this.xOffset;
            this.initialY = e.touches[0].clientY - this.yOffset;
        } else {
            this.initialX = e.clientX - this.xOffset;
            this.initialY = e.clientY - this.yOffset;
        }

        if (e.target.closest('.floating-modal-header')) {
            this.isDragging = true;
            this.modal.style.transition = 'none';
        }
    }

    drag(e) {
        if (this.isDragging) {
            e.preventDefault();

            if (e.type === 'touchmove') {
                this.currentX = e.touches[0].clientX - this.initialX;
                this.currentY = e.touches[0].clientY - this.initialY;
            } else {
                this.currentX = e.clientX - this.initialX;
                this.currentY = e.clientY - this.initialY;
            }

            this.xOffset = this.currentX;
            this.yOffset = this.currentY;

            this.modal.style.transform = `translate(${this.currentX}px, ${this.currentY}px)`;
        }
    }

    dragEnd(e) {
        this.initialX = this.currentX;
        this.initialY = this.currentY;
        this.isDragging = false;
        this.modal.style.transition = '';
    }

    updateContent(content) {
        if (typeof content === 'string') {
            this.modalContent.innerHTML = content;
        } else if (content instanceof HTMLElement) {
            this.modalContent.innerHTML = '';
            this.modalContent.appendChild(content);
        }
    }

    close() {
        const overlay = document.getElementById(this.options.id + '_overlay');

        // Animación de salida
        if (overlay) {
            overlay.style.opacity = '0';
        }
        this.modal.classList.remove('show');

        setTimeout(() => {
            if (overlay) {
                overlay.remove();
            }
            this.modal.remove();

            // Limpiar event listeners
            if (this.escapeHandler) {
                document.removeEventListener('keydown', this.escapeHandler);
            }

            // Callback
            if (this.options.onClose) {
                this.options.onClose();
            }
        }, 300);
    }

    show() {
        const overlay = document.getElementById(this.options.id + '_overlay');
        if (overlay) {
            overlay.style.display = 'block';
            overlay.style.opacity = '1';
        }
        this.modal.style.display = 'flex';
        this.modal.classList.add('show');
    }

    hide() {
        const overlay = document.getElementById(this.options.id + '_overlay');
        if (overlay) {
            overlay.style.opacity = '0';
            setTimeout(() => {
                overlay.style.display = 'none';
            }, 300);
        }
        this.modal.classList.remove('show');
        setTimeout(() => {
            this.modal.style.display = 'none';
        }, 300);
    }
}

/**
 * Crear modal de Generar Rentas
 */
function crearModalGenerarRentas() {
    const content = `
        <div style="padding: 1rem;">
            <!-- Selector de Periodo -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">
                    <i class="fas fa-calendar-alt"></i> Periodo para Generar
                </label>
                <div style="display: flex; gap: 0.75rem;">
                    <select id="mesGenerarModal" style="flex: 1; padding: 0.625rem; border: 2px solid #3b82f6; border-radius: 6px; font-weight: 600; font-size: 0.95rem;">
                        <option value="1">Enero</option>
                        <option value="2">Febrero</option>
                        <option value="3">Marzo</option>
                        <option value="4">Abril</option>
                        <option value="5">Mayo</option>
                        <option value="6">Junio</option>
                        <option value="7">Julio</option>
                        <option value="8">Agosto</option>
                        <option value="9">Septiembre</option>
                        <option value="10">Octubre</option>
                        <option value="11">Noviembre</option>
                        <option value="12">Diciembre</option>
                    </select>
                    <input type="number" id="anioGenerarModal" placeholder="2025"
                           style="width: 120px; padding: 0.625rem; border: 2px solid #3b82f6; border-radius: 6px; font-weight: 600; font-size: 0.95rem;">
                </div>
            </div>

            <!-- Información -->
            <div style="background: #eff6ff; border: 2px solid #3b82f6; border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
                <p style="margin: 0; font-size: 0.875rem; color: #1e40af;">
                    <i class="fas fa-info-circle"></i> <strong>¿Qué hace esta función?</strong>
                </p>
                <ul style="margin: 0.5rem 0 0 1.5rem; font-size: 0.813rem; color: #1e40af;">
                    <li>Crea registros en Historial de Rentas</li>
                    <li>Genera Relación de Pago de Rentas (estado: pendiente)</li>
                    <li>Los honorarios se generan automáticamente cuando se marcan como PAGADAS</li>
                </ul>
            </div>
        </div>
    `;

    const modal = new FloatingModal({
        id: 'modalGenerarRentas',
        title: 'Generar Rentas Automáticamente',
        content: content,
        width: '550px',
        startPosition: { x: window.innerWidth / 2 - 275, y: 100 },
        buttons: [
            {
                label: 'Cancelar',
                className: 'btn-secondary',
                onClick: function() {
                    modal.close();
                }
            },
            {
                label: 'Generar Rentas',
                className: 'btn-primary',
                onClick: async function() {
                    const mes = document.getElementById('mesGenerarModal').value;
                    const anio = document.getElementById('anioGenerarModal').value;

                    if (!mes || !anio) {
                        alert('❌ Por favor selecciona un mes y año válidos');
                        return;
                    }

                    // Llamar a la función generarRentas si existe en el contexto
                    if (typeof generarRentasDesdeModal !== 'undefined') {
                        await generarRentasDesdeModal(mes, anio);
                        modal.close();
                    } else {
                        alert('⚠️ Función generarRentas no disponible');
                    }
                }
            }
        ]
    });

    // Inicializar valores con el mes actual + 1
    const hoy = new Date();
    let mes = hoy.getMonth() + 2; // Siguiente mes
    let anio = hoy.getFullYear();

    if (mes > 12) {
        mes = 1;
        anio++;
    }

    setTimeout(() => {
        const mesSelect = document.getElementById('mesGenerarModal');
        const anioInput = document.getElementById('anioGenerarModal');
        if (mesSelect) mesSelect.value = mes;
        if (anioInput) anioInput.value = anio;
    }, 100);

    return modal;
}

// Exportar para uso global
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { FloatingModal, crearModalGenerarRentas };
}
