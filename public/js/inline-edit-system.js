/**
 * SISTEMA UNIVERSAL DE EDICIÓN INLINE
 *
 * Permite editar cualquier celda de tabla con:
 * - 1 click = mostrar panel de detalle
 * - doble click = habilitar modo de edición
 * - Auto-save al presionar Enter o perder foco
 * - Cancelar con Escape
 *
 * Uso: Se activa automáticamente en todas las tablas con clase .table-enhanced
 */

class InlineEditSystem {
    constructor(options = {}) {
        this.options = {
            tableSelector: options.tableSelector || 'table.table-enhanced, table.table-rentas',
            editableClass: options.editableClass || 'editable-cell',
            detailPanelPosition: options.detailPanelPosition || 'right', // 'right', 'bottom', 'modal'
            saveEndpoint: options.saveEndpoint || '/api/update-field',
            onSave: options.onSave || null,
            onError: options.onError || null,
            excludeColumns: options.excludeColumns || ['#', 'Acciones', 'Estado'], // Columnas que no se pueden editar
            ...options
        };

        this.currentDetailPanel = null;
        this.currentEditCell = null;
        this.originalValue = null;

        this.init();
    }

    init() {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.enhanceTables());
        } else {
            this.enhanceTables();
        }

        this.setupGlobalStyles();
        this.setupDetailPanel();

        // Observer para detectar nuevas tablas
        this.setupMutationObserver();
    }

    setupGlobalStyles() {
        if (document.getElementById('inline-edit-styles')) return;

        const styles = document.createElement('style');
        styles.id = 'inline-edit-styles';
        styles.textContent = `
            /* Celdas editables */
            td.editable-cell {
                cursor: pointer;
                position: relative;
                transition: background-color 0.2s;
            }

            td.editable-cell:hover {
                background-color: #f0f9ff !important;
                outline: 1px solid #3b82f6;
            }

            td.editable-cell.editing {
                background-color: #fef3c7 !important;
                outline: 2px solid #f59e0b;
            }

            /* Input de edición */
            td.editable-cell input,
            td.editable-cell textarea,
            td.editable-cell select {
                width: 100%;
                border: none;
                background: transparent;
                font-family: inherit;
                font-size: inherit;
                padding: 0;
                outline: none;
            }

            /* Panel de detalle */
            .detail-panel {
                position: fixed;
                right: 0;
                top: 0;
                bottom: 0;
                width: 400px;
                background: white;
                box-shadow: -4px 0 20px rgba(0, 0, 0, 0.2);
                transform: translateX(100%);
                transition: transform 0.3s ease;
                z-index: 1000;
                overflow-y: auto;
                display: flex;
                flex-direction: column;
            }

            .detail-panel.active {
                transform: translateX(0);
            }

            .detail-panel-header {
                padding: 1.5rem;
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                color: white;
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-shrink: 0;
            }

            .detail-panel-header h3 {
                margin: 0;
                font-size: 1.25rem;
                font-weight: 700;
            }

            .detail-panel-close {
                background: rgba(255, 255, 255, 0.2);
                border: none;
                color: white;
                width: 32px;
                height: 32px;
                border-radius: 6px;
                cursor: pointer;
                font-size: 1.25rem;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background 0.2s;
            }

            .detail-panel-close:hover {
                background: rgba(255, 255, 255, 0.3);
            }

            .detail-panel-content {
                flex: 1;
                padding: 1.5rem;
                overflow-y: auto;
            }

            .detail-field {
                margin-bottom: 1.5rem;
                padding-bottom: 1rem;
                border-bottom: 1px solid #e5e7eb;
            }

            .detail-field:last-child {
                border-bottom: none;
            }

            .detail-field-label {
                font-weight: 600;
                color: #6b7280;
                font-size: 0.875rem;
                margin-bottom: 0.5rem;
                text-transform: uppercase;
                letter-spacing: 0.025em;
            }

            .detail-field-value {
                color: #111827;
                font-size: 1rem;
                word-break: break-word;
            }

            .detail-field-value.currency {
                font-size: 1.25rem;
                font-weight: 700;
                color: #059669;
            }

            .detail-panel-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                opacity: 0;
                transition: opacity 0.3s;
                pointer-events: none;
                z-index: 999;
            }

            .detail-panel-overlay.active {
                opacity: 1;
                pointer-events: all;
            }

            /* Indicador de edición */
            .edit-indicator {
                position: absolute;
                top: 2px;
                right: 2px;
                width: 8px;
                height: 8px;
                background: #3b82f6;
                border-radius: 50%;
                opacity: 0;
                transition: opacity 0.2s;
            }

            td.editable-cell:hover .edit-indicator {
                opacity: 1;
            }

            /* Animación de guardado */
            @keyframes saved-flash {
                0%, 100% { background-color: transparent; }
                50% { background-color: #d1fae5; }
            }

            td.saved-flash {
                animation: saved-flash 0.6s ease;
            }
        `;

        document.head.appendChild(styles);
    }

    setupDetailPanel() {
        // Crear overlay
        const overlay = document.createElement('div');
        overlay.className = 'detail-panel-overlay';
        overlay.addEventListener('click', () => this.closeDetailPanel());

        // Crear panel
        const panel = document.createElement('div');
        panel.className = 'detail-panel';
        panel.innerHTML = `
            <div class="detail-panel-header">
                <h3>Detalle de Registro</h3>
                <button class="detail-panel-close" onclick="window.inlineEditSystem.closeDetailPanel()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="detail-panel-content" id="detail-panel-content">
                <!-- Contenido dinámico -->
            </div>
        `;

        document.body.appendChild(overlay);
        document.body.appendChild(panel);

        this.detailPanelOverlay = overlay;
        this.detailPanel = panel;
    }

    enhanceTables() {
        const tables = document.querySelectorAll(this.options.tableSelector);

        tables.forEach(table => {
            if (!table.dataset.inlineEditEnhanced) {
                this.enhanceTable(table);
                table.dataset.inlineEditEnhanced = 'true';
            }
        });
    }

    enhanceTable(table) {
        console.log('Enhancing table with inline edit:', table.id || 'unnamed');

        const tbody = table.querySelector('tbody');
        if (!tbody) return;

        // Obtener headers para saber qué columnas son editables
        const headers = table.querySelectorAll('thead tr:first-child th');
        const editableColumns = [];

        headers.forEach((th, index) => {
            const headerText = th.textContent.trim();
            const isExcluded = this.options.excludeColumns.some(excluded =>
                headerText.toLowerCase().includes(excluded.toLowerCase())
            );

            if (!isExcluded) {
                editableColumns.push(index);
            }
        });

        // Agregar event listeners a las celdas
        this.attachEventListeners(tbody, editableColumns, headers);
    }

    attachEventListeners(tbody, editableColumns, headers) {
        // Delegación de eventos para mejor performance
        tbody.addEventListener('click', (e) => {
            const cell = e.target.closest('td');
            if (!cell) return;

            const row = cell.closest('tr');
            const cellIndex = Array.from(row.children).indexOf(cell);

            if (editableColumns.includes(cellIndex)) {
                // Agregar clase si no la tiene
                if (!cell.classList.contains('editable-cell')) {
                    cell.classList.add('editable-cell');
                    // Agregar indicador de edición
                    const indicator = document.createElement('span');
                    indicator.className = 'edit-indicator';
                    cell.appendChild(indicator);
                }

                // 1 click = mostrar detalle
                this.showDetailPanel(row, headers);
            }
        });

        tbody.addEventListener('dblclick', (e) => {
            const cell = e.target.closest('td');
            if (!cell) return;

            const cellIndex = Array.from(cell.closest('tr').children).indexOf(cell);

            if (editableColumns.includes(cellIndex)) {
                // Doble click = modo de edición
                e.preventDefault();
                this.enterEditMode(cell, cell.closest('tr'), cellIndex, headers);
            }
        });
    }

    showDetailPanel(row, headers) {
        const cells = row.querySelectorAll('td');
        const content = document.getElementById('detail-panel-content');

        let html = '';

        cells.forEach((cell, index) => {
            const header = headers[index];
            if (!header) return;

            const label = header.textContent.trim();
            const value = cell.textContent.trim();

            // Detectar si es moneda
            const isCurrency = value.includes('$');
            const valueClass = isCurrency ? 'currency' : '';

            html += `
                <div class="detail-field">
                    <div class="detail-field-label">${label}</div>
                    <div class="detail-field-value ${valueClass}">${value}</div>
                </div>
            `;
        });

        content.innerHTML = html;

        // Mostrar panel
        this.detailPanel.classList.add('active');
        this.detailPanelOverlay.classList.add('active');
    }

    closeDetailPanel() {
        this.detailPanel.classList.remove('active');
        this.detailPanelOverlay.classList.remove('active');
    }

    enterEditMode(cell, row, cellIndex, headers) {
        // Cerrar panel de detalle si está abierto
        this.closeDetailPanel();

        // Si ya hay una celda en edición, salir
        if (this.currentEditCell) {
            this.exitEditMode(false);
        }

        this.currentEditCell = cell;
        this.originalValue = cell.textContent.trim();

        cell.classList.add('editing');

        // Crear input apropiado según el tipo de dato
        const input = this.createInputElement(cell);

        cell.innerHTML = '';
        cell.appendChild(input);
        input.focus();
        input.select();

        // Event listeners para el input
        input.addEventListener('blur', () => {
            this.exitEditMode(true);
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.exitEditMode(true);
            } else if (e.key === 'Escape') {
                e.preventDefault();
                this.exitEditMode(false);
            }
        });
    }

    createInputElement(cell) {
        const value = cell.textContent.trim();

        // Detectar tipo de input
        if (value.includes('$')) {
            // Input numérico para moneda
            const input = document.createElement('input');
            input.type = 'text';
            input.value = value.replace(/[$,]/g, '');
            input.style.textAlign = 'right';
            return input;
        } else if (value.length > 50) {
            // Textarea para textos largos
            const textarea = document.createElement('textarea');
            textarea.value = value;
            textarea.rows = 3;
            return textarea;
        } else {
            // Input text normal
            const input = document.createElement('input');
            input.type = 'text';
            input.value = value;
            return input;
        }
    }

    async exitEditMode(save) {
        if (!this.currentEditCell) return;

        const cell = this.currentEditCell;
        const input = cell.querySelector('input, textarea, select');
        let newValue = input ? input.value : this.originalValue;

        if (save && newValue !== this.originalValue) {
            // Guardar cambio
            const success = await this.saveChange(cell, newValue);

            if (success) {
                // Formatear el valor si es moneda
                if (this.originalValue.includes('$')) {
                    const number = parseFloat(newValue.replace(/[^\d.-]/g, ''));
                    newValue = '$' + number.toLocaleString('es-MX', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }

                cell.textContent = newValue;
                cell.classList.add('saved-flash');
                setTimeout(() => cell.classList.remove('saved-flash'), 600);

                // Recalcular totales si existe el sistema
                if (window.tableTotalsSystem) {
                    const table = cell.closest('table');
                    if (table && table.id) {
                        window.tableTotalsSystem.recalculateTotals(table.id);
                    }
                }
            } else {
                cell.textContent = this.originalValue;
            }
        } else {
            // Restaurar valor original
            cell.textContent = this.originalValue;
        }

        cell.classList.remove('editing');

        // Re-agregar indicador de edición
        if (!cell.querySelector('.edit-indicator')) {
            const indicator = document.createElement('span');
            indicator.className = 'edit-indicator';
            cell.appendChild(indicator);
        }

        this.currentEditCell = null;
        this.originalValue = null;
    }

    async saveChange(cell, newValue) {
        try {
            const row = cell.closest('tr');
            const table = cell.closest('table');
            const cellIndex = Array.from(row.children).indexOf(cell);
            const headers = table.querySelectorAll('thead tr:first-child th');
            const fieldName = headers[cellIndex]?.textContent.trim().toLowerCase().replace(/\s+/g, '_');

            // Obtener ID del registro (generalmente está en un data attribute o en la primera celda)
            const recordId = row.dataset.id || row.querySelector('td:first-child')?.textContent.trim();

            if (this.options.onSave) {
                // Callback personalizado
                return await this.options.onSave(recordId, fieldName, newValue, row, cell);
            } else {
                // Endpoint por defecto
                const response = await fetch(this.options.saveEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        id: recordId,
                        field: fieldName,
                        value: newValue
                    })
                });

                if (!response.ok) throw new Error('Error al guardar');

                return true;
            }
        } catch (error) {
            console.error('Error saving change:', error);

            if (this.options.onError) {
                this.options.onError(error);
            } else {
                alert('Error al guardar el cambio. Por favor, intenta nuevamente.');
            }

            return false;
        }
    }

    setupMutationObserver() {
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.addedNodes.length) {
                    this.enhanceTables();
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
}

// Inicializar sistema automáticamente
window.addEventListener('DOMContentLoaded', () => {
    window.inlineEditSystem = new InlineEditSystem({
        // Configuración personalizada si es necesario
        onSave: async (id, field, value, row, cell) => {
            // Por ahora, solo simular guardado
            console.log('Guardando cambio:', { id, field, value });
            // Aquí puedes integrar con tu backend
            await new Promise(resolve => setTimeout(resolve, 500)); // Simular latencia
            return true;
        }
    });
});

// Exportar para uso manual
if (typeof module !== 'undefined' && module.exports) {
    module.exports = InlineEditSystem;
}
