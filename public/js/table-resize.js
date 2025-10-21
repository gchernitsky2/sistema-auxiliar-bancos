/**
 * Sistema de Resize de Columnas para Tablas
 * Permite redimensionar columnas arrastrando, ajuste automático y controles de texto
 */

class TableResizeSystem {
    constructor(tableId, options = {}) {
        this.table = document.getElementById(tableId);
        if (!this.table) {
            console.error(`Tabla con ID "${tableId}" no encontrada`);
            return;
        }

        this.options = {
            minWidth: 50,
            maxWidth: 800,
            enableContextMenu: options.enableContextMenu !== undefined ? options.enableContextMenu : false,
            ...options
        };

        this.resizeData = {
            isResizing: false,
            currentTh: null,
            startX: 0,
            startWidth: 0
        };

        this.currentTextMode = 'normal';
        this.init();
    }

    init() {
        this.initColumnResize();
        this.setupEventListeners();
    }

    /**
     * Inicializar resize handles en cada columna
     */
    initColumnResize() {
        const ths = this.table.querySelectorAll('th');
        ths.forEach(th => {
            if (!th.querySelector('.resize-handle')) {
                const resizeHandle = document.createElement('div');
                resizeHandle.className = 'resize-handle';
                th.appendChild(resizeHandle);

                resizeHandle.addEventListener('mousedown', (e) => this.startResize(e, th));
            }
        });
    }

    /**
     * Iniciar redimensionamiento
     */
    startResize(e, th) {
        e.preventDefault();
        this.resizeData.isResizing = true;
        this.resizeData.currentTh = th;
        this.resizeData.startX = e.pageX;
        this.resizeData.startWidth = th.offsetWidth;
        th.classList.add('resizing');
        document.body.style.cursor = 'col-resize';
    }

    /**
     * Configurar event listeners globales
     */
    setupEventListeners() {
        document.addEventListener('mousemove', (e) => {
            if (!this.resizeData.isResizing) return;

            const diff = e.pageX - this.resizeData.startX;
            const newWidth = this.resizeData.startWidth + diff;

            if (newWidth >= this.options.minWidth && newWidth <= this.options.maxWidth) {
                this.resizeData.currentTh.style.width = newWidth + 'px';
                this.resizeData.currentTh.style.minWidth = newWidth + 'px';
            }
        });

        document.addEventListener('mouseup', () => {
            if (this.resizeData.isResizing) {
                this.resizeData.isResizing = false;
                if (this.resizeData.currentTh) {
                    this.resizeData.currentTh.classList.remove('resizing');
                }
                this.resizeData.currentTh = null;
                document.body.style.cursor = '';
            }
        });
    }

    /**
     * Ajustar columnas automáticamente al contenido
     */
    ajustarAutomaticamente() {
        const ths = this.table.querySelectorAll('th');
        const tds = this.table.querySelectorAll('td');

        [...ths, ...tds].forEach(cell => {
            cell.style.width = 'auto';
            cell.style.minWidth = 'auto';
        });

        ths.forEach((th, index) => {
            let maxWidth = 0;

            // Ancho del header
            const headerWidth = th.scrollWidth;
            maxWidth = Math.max(maxWidth, headerWidth);

            // Ancho del contenido de las celdas
            const rows = this.table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const cell = row.cells[index];
                if (cell) {
                    const cellWidth = cell.scrollWidth;
                    maxWidth = Math.max(maxWidth, cellWidth);
                }
            });

            // Aplicar ancho con padding adicional
            const finalWidth = Math.min(maxWidth + 20, this.options.maxWidth);
            th.style.width = finalWidth + 'px';
            th.style.minWidth = finalWidth + 'px';
        });
    }

    /**
     * Restaurar anchos predeterminados
     */
    resetearAnchos() {
        const ths = this.table.querySelectorAll('th');
        const tds = this.table.querySelectorAll('td');

        [...ths, ...tds].forEach(cell => {
            cell.style.width = '';
            cell.style.minWidth = '';
        });
    }

    /**
     * Cambiar modo de texto
     * @param {string} mode - 'normal', 'wrap', o 'shrink'
     */
    setTextMode(mode) {
        const cells = this.table.querySelectorAll('td');

        // Remover clases anteriores
        cells.forEach(cell => {
            cell.classList.remove('text-wrap', 'text-shrink');
        });

        // Aplicar nueva clase según el modo
        if (mode === 'wrap') {
            cells.forEach(cell => cell.classList.add('text-wrap'));
        } else if (mode === 'shrink') {
            cells.forEach(cell => cell.classList.add('text-shrink'));
        }

        this.currentTextMode = mode;
    }

    /**
     * Mostrar/Ocultar columna
     * @param {string} columnClass - Clase de la columna
     * @param {boolean} visible - true para mostrar, false para ocultar
     */
    toggleColumn(columnClass, visible) {
        const columns = this.table.querySelectorAll(`.columna-${columnClass}`);
        columns.forEach(col => {
            col.style.display = visible ? '' : 'none';
        });
    }
}

/**
 * Crear controles de tabla HTML
 * @param {Object} options - Opciones de configuración
 * @returns {string} HTML de los controles
 */
function crearControlesTabla(options = {}) {
    const {
        mostrarVisibilidad = true,
        mostrarAjuste = true,
        mostrarTexto = true,
        columnas = []
    } = options;

    let html = '<div class="card-modern card-controles-tabla" style="padding: 1rem; margin-bottom: 1.5rem;">';

    // Controles de visibilidad
    if (mostrarVisibilidad && columnas.length > 0) {
        html += `
            <h3 style="margin: 0 0 0.75rem 0; font-weight: 600; font-size: 0.875rem;">
                <i class="fas fa-eye"></i> Mostrar/Ocultar Columnas
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 0.5rem; margin-bottom: 1.5rem;">
        `;

        columnas.forEach(col => {
            html += `
                <label style="display: flex; align-items: center; cursor: pointer; padding: 0.375rem 0.5rem; border-radius: 4px; background: rgba(59, 130, 246, 0.05); font-size: 0.813rem;">
                    <input type="checkbox" id="toggle_${col.id}" checked style="margin-right: 0.5rem; width: 14px; height: 14px;" onchange="window.tableResize.toggleColumn('${col.id}', this.checked)">
                    <span>${col.label}</span>
                </label>
            `;
        });

        html += '</div>';
    }

    // Controles de ajuste
    if (mostrarAjuste) {
        html += `
            <h3 style="margin: 0 0 0.75rem 0; font-weight: 600; font-size: 0.875rem;">
                <i class="fas fa-arrows-alt-h"></i> Ajuste de Ancho de Columnas
            </h3>
            <div style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
                <button class="control-btn" onclick="window.tableResize.ajustarAutomaticamente()" title="Ajustar automáticamente al contenido">
                    <i class="fas fa-compress-alt"></i> Ajuste Automático
                </button>
                <button class="control-btn" onclick="window.tableResize.resetearAnchos()" title="Restaurar anchos predeterminados">
                    <i class="fas fa-undo"></i> Restaurar Anchos
                </button>
                <span style="font-size: 0.75rem; color: #64748b; display: flex; align-items: center;">
                    <i class="fas fa-info-circle" style="margin-right: 0.375rem;"></i>
                    Arrastra el borde derecho de las columnas para ajustar manualmente
                </span>
            </div>
        `;
    }

    // Controles de texto
    if (mostrarTexto) {
        html += `
            <h3 style="margin: 0 0 0.75rem 0; font-weight: 600; font-size: 0.875rem;">
                <i class="fas fa-text-width"></i> Ajuste de Texto
            </h3>
            <div style="display: flex; gap: 0.5rem;">
                <button class="control-btn active" id="btnTextNormal" onclick="setTextModeGlobal('normal')">
                    <i class="fas fa-font"></i> Normal
                </button>
                <button class="control-btn" id="btnTextWrap" onclick="setTextModeGlobal('wrap')">
                    <i class="fas fa-align-left"></i> Múltiples Líneas
                </button>
                <button class="control-btn" id="btnTextShrink" onclick="setTextModeGlobal('shrink')">
                    <i class="fas fa-compress"></i> Encoger Texto
                </button>
            </div>
        `;
    }

    html += '</div>';
    return html;
}

/**
 * Función global para cambiar modo de texto
 */
function setTextModeGlobal(mode) {
    if (window.tableResize) {
        window.tableResize.setTextMode(mode);

        // Actualizar botones activos
        document.querySelectorAll('.control-btn').forEach(btn => {
            if (btn.id && btn.id.startsWith('btnText')) {
                btn.classList.remove('active');
            }
        });

        const activeBtn = document.getElementById(`btnText${mode.charAt(0).toUpperCase() + mode.slice(1)}`);
        if (activeBtn) {
            activeBtn.classList.add('active');
        }
    }
}

// Exportar para uso global
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { TableResizeSystem, crearControlesTabla };
}
