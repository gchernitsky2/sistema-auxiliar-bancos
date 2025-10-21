/**
 * Sistema de Reordenamiento de Columnas con Drag & Drop
 * Permite arrastrar columnas para reordenarlas visualmente
 */

class TableColumnReorder {
    constructor(tableId, options = {}) {
        this.table = document.getElementById(tableId);
        if (!this.table) {
            console.error(`Tabla con ID "${tableId}" no encontrada`);
            return;
        }

        this.tableId = tableId;
        this.options = {
            enablePersistence: options.enablePersistence !== undefined ? options.enablePersistence : true,
            storageKey: options.storageKey || `table-order-${tableId}`,
            onReorder: options.onReorder || null,
            excludeColumns: options.excludeColumns || [], // Índices de columnas que no se pueden mover
            ...options
        };

        this.dragData = {
            isDragging: false,
            draggedColumnIndex: null,
            draggedElement: null,
            dropIndicator: null
        };

        this.originalColumnOrder = [];
        this.init();
    }

    init() {
        this.saveOriginalOrder();
        this.loadSavedOrder();
        this.setupDragAndDrop();
        this.createDropIndicator();
    }

    /**
     * Guardar el orden original de las columnas
     */
    saveOriginalOrder() {
        const headers = this.table.querySelectorAll('thead tr:first-child th');
        this.originalColumnOrder = Array.from(headers).map((th, index) => ({
            index: index,
            className: th.className,
            width: th.style.width || 'auto'
        }));
    }

    /**
     * Cargar orden guardado desde localStorage
     */
    loadSavedOrder() {
        if (!this.options.enablePersistence) return;

        const savedOrder = localStorage.getItem(this.options.storageKey);
        if (savedOrder) {
            try {
                const order = JSON.parse(savedOrder);
                this.applyColumnOrder(order);
            } catch (e) {
                console.error('Error al cargar orden de columnas:', e);
            }
        }
    }

    /**
     * Guardar orden actual en localStorage
     */
    saveCurrentOrder() {
        if (!this.options.enablePersistence) return;

        const currentOrder = this.getCurrentColumnOrder();
        localStorage.setItem(this.options.storageKey, JSON.stringify(currentOrder));
    }

    /**
     * Obtener orden actual de columnas
     */
    getCurrentColumnOrder() {
        const headers = this.table.querySelectorAll('thead tr:first-child th');
        return Array.from(headers).map((th, index) => index);
    }

    /**
     * Aplicar un orden específico a las columnas
     */
    applyColumnOrder(order) {
        const rows = this.table.querySelectorAll('tr');

        rows.forEach(row => {
            const cells = Array.from(row.children);
            const reorderedCells = order.map(i => cells[i]);

            // Limpiar y reordenar
            row.innerHTML = '';
            reorderedCells.forEach(cell => {
                if (cell) row.appendChild(cell);
            });
        });
    }

    /**
     * Configurar drag and drop en los headers
     */
    setupDragAndDrop() {
        const headers = this.table.querySelectorAll('thead tr:first-child th');

        headers.forEach((th, index) => {
            // No permitir drag en columnas excluidas
            if (this.options.excludeColumns.includes(index)) {
                return;
            }

            th.draggable = true;
            th.classList.add('draggable-column');

            // Agregar icono de drag
            if (!th.querySelector('.drag-handle')) {
                const dragHandle = document.createElement('span');
                dragHandle.className = 'drag-handle';
                dragHandle.innerHTML = '<i class="fas fa-grip-vertical"></i>';
                th.insertBefore(dragHandle, th.firstChild);
            }

            // Event listeners
            th.addEventListener('dragstart', (e) => this.handleDragStart(e, index));
            th.addEventListener('dragover', (e) => this.handleDragOver(e, index));
            th.addEventListener('drop', (e) => this.handleDrop(e, index));
            th.addEventListener('dragend', (e) => this.handleDragEnd(e));
            th.addEventListener('dragenter', (e) => this.handleDragEnter(e, index));
            th.addEventListener('dragleave', (e) => this.handleDragLeave(e));
        });
    }

    /**
     * Crear indicador visual de drop
     */
    createDropIndicator() {
        this.dragData.dropIndicator = document.createElement('div');
        this.dragData.dropIndicator.className = 'column-drop-indicator';
        this.dragData.dropIndicator.style.display = 'none';
        document.body.appendChild(this.dragData.dropIndicator);
    }

    /**
     * Manejar inicio de drag
     */
    handleDragStart(e, index) {
        this.dragData.isDragging = true;
        this.dragData.draggedColumnIndex = index;
        this.dragData.draggedElement = e.target;

        e.target.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/html', e.target.innerHTML);

        // Efecto visual
        setTimeout(() => {
            e.target.style.opacity = '0.4';
        }, 0);
    }

    /**
     * Manejar drag over
     */
    handleDragOver(e, index) {
        if (!this.dragData.isDragging) return;
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';

        // Mostrar indicador de drop
        const th = e.target.closest('th');
        if (th && index !== this.dragData.draggedColumnIndex) {
            const rect = th.getBoundingClientRect();
            const midpoint = rect.left + rect.width / 2;
            const insertBefore = e.clientX < midpoint;

            this.dragData.dropIndicator.style.display = 'block';
            this.dragData.dropIndicator.style.left = insertBefore ? `${rect.left}px` : `${rect.right}px`;
            this.dragData.dropIndicator.style.top = `${rect.top}px`;
            this.dragData.dropIndicator.style.height = `${rect.height}px`;
        }

        return false;
    }

    /**
     * Manejar drag enter
     */
    handleDragEnter(e, index) {
        if (!this.dragData.isDragging) return;

        const th = e.target.closest('th');
        if (th && index !== this.dragData.draggedColumnIndex) {
            th.classList.add('drag-over');
        }
    }

    /**
     * Manejar drag leave
     */
    handleDragLeave(e) {
        const th = e.target.closest('th');
        if (th) {
            th.classList.remove('drag-over');
        }
    }

    /**
     * Manejar drop
     */
    handleDrop(e, dropIndex) {
        if (!this.dragData.isDragging) return;
        e.stopPropagation();
        e.preventDefault();

        const dragIndex = this.dragData.draggedColumnIndex;

        if (dragIndex !== dropIndex) {
            this.moveColumn(dragIndex, dropIndex);
            this.saveCurrentOrder();

            // Callback personalizado
            if (this.options.onReorder) {
                this.options.onReorder(dragIndex, dropIndex);
            }
        }

        return false;
    }

    /**
     * Manejar fin de drag
     */
    handleDragEnd(e) {
        this.dragData.isDragging = false;
        this.dragData.draggedElement.style.opacity = '1';
        this.dragData.draggedElement.classList.remove('dragging');
        this.dragData.dropIndicator.style.display = 'none';

        // Remover clases de drag-over
        const headers = this.table.querySelectorAll('thead tr:first-child th');
        headers.forEach(th => th.classList.remove('drag-over'));

        this.dragData.draggedColumnIndex = null;
        this.dragData.draggedElement = null;
    }

    /**
     * Mover columna de una posición a otra
     */
    moveColumn(fromIndex, toIndex) {
        const rows = this.table.querySelectorAll('tr');

        rows.forEach(row => {
            const cells = Array.from(row.children);

            if (fromIndex < cells.length && toIndex < cells.length) {
                const movingCell = cells[fromIndex];
                const referenceCell = cells[toIndex];

                if (fromIndex < toIndex) {
                    // Mover hacia la derecha
                    referenceCell.parentNode.insertBefore(movingCell, referenceCell.nextSibling);
                } else {
                    // Mover hacia la izquierda
                    referenceCell.parentNode.insertBefore(movingCell, referenceCell);
                }
            }
        });

        // Reinicializar drag and drop después del reordenamiento
        this.removeDragListeners();
        setTimeout(() => this.setupDragAndDrop(), 100);
    }

    /**
     * Remover listeners de drag
     */
    removeDragListeners() {
        const headers = this.table.querySelectorAll('thead tr:first-child th');
        headers.forEach(th => {
            th.draggable = false;
            th.classList.remove('draggable-column', 'drag-over', 'dragging');
        });
    }

    /**
     * Resetear al orden original
     */
    resetColumnOrder() {
        const originalOrder = this.originalColumnOrder.map(col => col.index);
        this.applyColumnOrder(originalOrder);

        if (this.options.enablePersistence) {
            localStorage.removeItem(this.options.storageKey);
        }

        // Reinicializar drag and drop
        this.removeDragListeners();
        setTimeout(() => this.setupDragAndDrop(), 100);
    }

    /**
     * Destruir instancia y limpiar
     */
    destroy() {
        this.removeDragListeners();
        if (this.dragData.dropIndicator) {
            this.dragData.dropIndicator.remove();
        }
    }
}

/**
 * Agregar control de reordenamiento a los controles de tabla
 */
function agregarControlReordenamiento() {
    const controlesTabla = document.querySelector('.card-controles-tabla');
    if (!controlesTabla) return;

    // Buscar si ya existe la sección
    if (controlesTabla.querySelector('.reorder-section')) return;

    const reorderSection = document.createElement('div');
    reorderSection.className = 'reorder-section';
    reorderSection.innerHTML = `
        <h3 style="margin: 0 0 0.75rem 0; font-weight: 600; font-size: 0.875rem;">
            <i class="fas fa-arrows-alt"></i> Reordenar Columnas
        </h3>
        <div style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; align-items: center;">
            <button class="control-btn" onclick="window.columnReorder.resetColumnOrder()" title="Restaurar orden original">
                <i class="fas fa-undo"></i> Restaurar Orden
            </button>
            <span style="font-size: 0.75rem; color: #64748b; display: flex; align-items: center;">
                <i class="fas fa-info-circle" style="margin-right: 0.375rem;"></i>
                Arrastra las columnas <i class="fas fa-grip-vertical" style="margin: 0 0.25rem; font-size: 0.7rem;"></i> para reordenarlas
            </span>
        </div>
    `;

    controlesTabla.appendChild(reorderSection);
}

// Exportar para uso global
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { TableColumnReorder, agregarControlReordenamiento };
}
