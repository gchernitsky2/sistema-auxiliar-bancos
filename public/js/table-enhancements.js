/**
 * TABLE ENHANCEMENTS JS
 * Sistema global de mejoras para tablas
 */

// ============================================
// 1. SELECTOR DE GAMAS DE COLORES
// ============================================

class ColorSchemeManager {
    constructor() {
        this.currentScheme = this.loadScheme();
        this.init();
    }

    init() {
        // Aplicar esquema guardado
        this.applyScheme(this.currentScheme);

        // Escuchar cambios en cualquier selector de colores
        document.addEventListener('change', (e) => {
            if (e.target.classList.contains('color-scheme-select')) {
                this.changeScheme(e.target.value);
            }
        });
    }

    loadScheme() {
        return localStorage.getItem('table-color-scheme') || 'blue';
    }

    saveScheme(scheme) {
        localStorage.setItem('table-color-scheme', scheme);
        this.currentScheme = scheme;
    }

    applyScheme(scheme) {
        // Buscar todas las tablas y aplicar el esquema
        const tables = document.querySelectorAll('table');
        tables.forEach(table => {
            // Remover esquemas anteriores
            table.classList.remove(
                'color-scheme-blue',
                'color-scheme-green',
                'color-scheme-purple',
                'color-scheme-orange',
                'color-scheme-red',
                'color-scheme-gray'
            );

            // Aplicar nuevo esquema
            table.classList.add(`color-scheme-${scheme}`);
        });

        // Actualizar selectores
        const selectors = document.querySelectorAll('.color-scheme-select');
        selectors.forEach(select => {
            select.value = scheme;
        });

        this.currentScheme = scheme;
    }

    changeScheme(scheme) {
        this.applyScheme(scheme);
        this.saveScheme(scheme);
    }
}

// ============================================
// 2. FORMATO CONTABILIDAD
// ============================================

function formatoContable(numero) {
    const num = parseFloat(numero);
    if (isNaN(num)) return '$0.00';
    return '$' + num.toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// Aplicar formato contable a todos los elementos con clase 'monto-contable'
function aplicarFormatoContable() {
    const elementos = document.querySelectorAll('.monto-contable');
    elementos.forEach(elemento => {
        const valor = parseFloat(elemento.textContent.replace(/[^0-9.-]/g, ''));
        if (!isNaN(valor)) {
            elemento.textContent = formatoContable(valor);

            // Aplicar clase de color según el valor
            if (valor > 0) {
                elemento.classList.add('monto-positivo');
            } else if (valor < 0) {
                elemento.classList.add('monto-negativo');
            } else {
                elemento.classList.add('monto-neutro');
            }
        }
    });
}

// ============================================
// 3. SELECTOR DE MESES CON CHECKBOXES
// ============================================

class MonthSelector {
    constructor(containerId) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.selectedMonths = new Set();
        this.months = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];

        this.init();
    }

    init() {
        this.render();
        this.attachEvents();
    }

    render() {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'month-selector-button';
        button.innerHTML = `
            <span class="month-selector-text">Todos los meses</span>
            <i class="fas fa-chevron-down" style="font-size: 0.75rem;"></i>
        `;

        const dropdown = document.createElement('div');
        dropdown.className = 'month-selector-dropdown';

        // Opción "Seleccionar todos"
        const selectAllOption = document.createElement('div');
        selectAllOption.className = 'month-selector-option select-all';
        selectAllOption.innerHTML = `
            <input type="checkbox" id="month-select-all" checked>
            <label for="month-select-all" style="cursor: pointer; user-select: none;">Todos los meses</label>
        `;
        dropdown.appendChild(selectAllOption);

        // Opciones de meses
        this.months.forEach((month, index) => {
            const option = document.createElement('div');
            option.className = 'month-selector-option';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.id = `month-${index + 1}`;
            checkbox.value = index + 1;
            checkbox.checked = true;

            const label = document.createElement('label');
            label.htmlFor = `month-${index + 1}`;
            label.textContent = month;
            label.style.cursor = 'pointer';
            label.style.userSelect = 'none';
            label.style.flex = '1';

            option.appendChild(checkbox);
            option.appendChild(label);
            dropdown.appendChild(option);
        });

        this.container.innerHTML = '';
        this.container.appendChild(button);
        this.container.appendChild(dropdown);

        this.button = button;
        this.dropdown = dropdown;
    }

    attachEvents() {
        // Toggle dropdown
        this.button.addEventListener('click', (e) => {
            e.stopPropagation();
            this.dropdown.classList.toggle('active');
        });

        // Cerrar dropdown al hacer clic fuera
        document.addEventListener('click', () => {
            this.dropdown.classList.remove('active');
        });

        // Prevenir que el dropdown se cierre al hacer clic dentro
        this.dropdown.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        // Manejar selección de "Todos"
        const selectAllCheckbox = document.getElementById('month-select-all');
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', (e) => {
                const isChecked = e.target.checked;
                this.months.forEach((_, index) => {
                    const checkbox = document.getElementById(`month-${index + 1}`);
                    if (checkbox) {
                        checkbox.checked = isChecked;
                    }
                });
                this.updateSelectedMonths();
            });
        }

        // Manejar selección individual
        this.months.forEach((_, index) => {
            const checkbox = document.getElementById(`month-${index + 1}`);
            if (checkbox) {
                checkbox.addEventListener('change', () => {
                    this.updateSelectedMonths();

                    // Actualizar estado de "Todos"
                    const allChecked = this.months.every((_, i) => {
                        const cb = document.getElementById(`month-${i + 1}`);
                        return cb && cb.checked;
                    });
                    if (selectAllCheckbox) {
                        selectAllCheckbox.checked = allChecked;
                    }
                });
            }
        });
    }

    updateSelectedMonths() {
        this.selectedMonths.clear();
        this.months.forEach((_, index) => {
            const checkbox = document.getElementById(`month-${index + 1}`);
            if (checkbox && checkbox.checked) {
                this.selectedMonths.add(index + 1);
            }
        });

        // Actualizar texto del botón
        const text = this.button.querySelector('.month-selector-text');
        if (this.selectedMonths.size === 0) {
            text.textContent = 'Ningún mes';
        } else if (this.selectedMonths.size === 12) {
            text.textContent = 'Todos los meses';
        } else if (this.selectedMonths.size === 1) {
            const monthIndex = Array.from(this.selectedMonths)[0] - 1;
            text.textContent = this.months[monthIndex];
        } else {
            text.textContent = `${this.selectedMonths.size} meses seleccionados`;
        }

        // Disparar evento personalizado
        const event = new CustomEvent('monthsChanged', {
            detail: { selectedMonths: Array.from(this.selectedMonths) }
        });
        this.container.dispatchEvent(event);
    }

    getSelectedMonths() {
        return Array.from(this.selectedMonths);
    }
}

// ============================================
// 4. BORRAR DUPLICADOS
// ============================================

async function borrarDuplicados(datos, criterios, urlBase, csrfToken) {
    console.log('=== BUSCANDO DUPLICADOS ===');
    console.log('Total de registros:', datos.length);
    console.log('Criterios:', criterios);

    // Agrupar por criterios únicos
    const grupos = {};

    datos.forEach(registro => {
        // Crear clave única basada en los criterios
        const clave = criterios.map(criterio => {
            return String(registro[criterio] || '').toLowerCase();
        }).join('-');

        if (!grupos[clave]) {
            grupos[clave] = [];
        }
        grupos[clave].push(registro);
    });

    // Filtrar solo los grupos que tienen duplicados
    const duplicados = Object.values(grupos).filter(grupo => grupo.length > 1);

    console.log('Grupos duplicados encontrados:', duplicados.length);

    if (duplicados.length === 0) {
        alert('✅ No se encontraron registros duplicados.\n\nTodos los registros son únicos.');
        return { success: true, eliminados: 0 };
    }

    // Crear mensaje con la lista de duplicados
    let mensaje = `Se encontraron ${duplicados.length} grupos de registros duplicados:\n\n`;
    let totalDuplicados = 0;

    duplicados.forEach((grupo, i) => {
        const cantidad = grupo.length;
        totalDuplicados += cantidad - 1;

        const info = criterios.map(criterio => grupo[0][criterio]).join(' - ');
        mensaje += `${i + 1}. ${info} (${cantidad} copias)\n`;
    });

    mensaje += `\n⚠️ TOTAL: ${totalDuplicados} registros duplicados que se pueden eliminar.\n\n`;
    mensaje += `¿Deseas eliminar los duplicados?\n\n`;
    mensaje += `IMPORTANTE: Se mantendrá el registro MÁS RECIENTE de cada grupo y se eliminarán los demás.`;

    if (!confirm(mensaje)) {
        return { success: false, eliminados: 0 };
    }

    // Ejecutar el borrado
    let eliminados = 0;
    let errores = 0;

    for (const grupo of duplicados) {
        // Ordenar por ID descendente (más reciente primero)
        grupo.sort((a, b) => b.id - a.id);

        // Mantener el primero, eliminar el resto
        const aEliminar = grupo.slice(1);

        for (const registro of aEliminar) {
            try {
                const res = await fetch(`${urlBase}/${registro.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                });

                const json = await res.json();

                if (json.success) {
                    eliminados++;
                } else {
                    errores++;
                    console.error(`Error al eliminar registro ID ${registro.id}:`, json.message);
                }
            } catch (e) {
                errores++;
                console.error(`Error al eliminar registro ID ${registro.id}:`, e);
            }

            // Pequeña pausa entre cada eliminación
            await new Promise(resolve => setTimeout(resolve, 100));
        }
    }

    const resultado = `✅ Proceso completado\n\n` +
                     `Duplicados eliminados: ${eliminados}\n` +
                     `Errores: ${errores}`;

    alert(resultado);

    return { success: true, eliminados, errores };
}

// ============================================
// 5. PESTAÑAS STICKY
// ============================================

function initStickyTabs() {
    // Hacer sticky todos los thead de tablas
    const tables = document.querySelectorAll('table');
    tables.forEach(table => {
        const thead = table.querySelector('thead');
        if (thead) {
            thead.classList.add('sticky-header');
        }
    });

    // Agregar clase a contenedores de tablas
    const tableContainers = document.querySelectorAll('.card-modern, .table-container');
    tableContainers.forEach(container => {
        if (container.querySelector('table')) {
            container.style.position = 'relative';
            container.style.overflowX = 'auto';
        }
    });
}

// ============================================
// 6. RESIZE DE COLUMNAS
// ============================================

class ColumnResizer {
    constructor(tableId) {
        this.table = document.getElementById(tableId);
        if (!this.table) return;

        this.isResizing = false;
        this.currentTh = null;
        this.startX = 0;
        this.startWidth = 0;

        this.init();
    }

    init() {
        const ths = this.table.querySelectorAll('th');
        ths.forEach(th => {
            if (!th.querySelector('.resize-handle')) {
                const handle = document.createElement('div');
                handle.className = 'resize-handle';
                th.appendChild(handle);

                handle.addEventListener('mousedown', (e) => this.startResize(e, th));
            }
        });

        document.addEventListener('mousemove', (e) => this.resize(e));
        document.addEventListener('mouseup', () => this.stopResize());
    }

    startResize(e, th) {
        e.preventDefault();
        this.isResizing = true;
        this.currentTh = th;
        this.startX = e.pageX;
        this.startWidth = th.offsetWidth;
        th.classList.add('resizing');
        document.body.style.cursor = 'col-resize';
    }

    resize(e) {
        if (!this.isResizing) return;

        const diff = e.pageX - this.startX;
        const newWidth = this.startWidth + diff;

        if (newWidth > 50) {
            this.currentTh.style.width = newWidth + 'px';
            this.currentTh.style.minWidth = newWidth + 'px';
        }
    }

    stopResize() {
        if (this.isResizing) {
            this.isResizing = false;
            if (this.currentTh) {
                this.currentTh.classList.remove('resizing');
            }
            this.currentTh = null;
            document.body.style.cursor = '';
        }
    }
}

// ============================================
// 7. AJUSTE DE TEXTO
// ============================================

class TextModeManager {
    constructor(tableId) {
        this.table = document.getElementById(tableId);
        if (!this.table) return;

        this.currentMode = 'normal';
    }

    setMode(mode) {
        const cells = this.table.querySelectorAll('td');

        // Remover clases anteriores
        cells.forEach(cell => {
            cell.classList.remove('text-wrap', 'text-shrink', 'text-normal');
        });

        // Aplicar nueva clase
        if (mode !== 'normal') {
            cells.forEach(cell => {
                cell.classList.add(`text-${mode}`);
            });
        }

        this.currentMode = mode;
    }
}

// ============================================
// 8. INICIALIZACIÓN GLOBAL
// ============================================

class TableEnhancementsManager {
    constructor() {
        this.colorSchemeManager = null;
        this.resizers = [];
        this.textManagers = [];
        this.monthSelectors = [];
    }

    init() {
        // Esperar a que el DOM esté listo
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setup());
        } else {
            this.setup();
        }
    }

    setup() {
        // Inicializar gestor de esquemas de color
        this.colorSchemeManager = new ColorSchemeManager();

        // Aplicar formato contable
        aplicarFormatoContable();

        // Inicializar tabs sticky
        initStickyTabs();

        // Auto-detectar y mejorar tablas
        this.enhanceAllTables();

        console.log('✅ Table Enhancements inicializado correctamente');
    }

    enhanceAllTables() {
        const tables = document.querySelectorAll('table');
        tables.forEach((table, index) => {
            // Agregar clase de mejora
            if (!table.classList.contains('table-enhanced')) {
                table.classList.add('table-enhanced');
            }

            // Aplicar esquema de color actual
            const currentScheme = this.colorSchemeManager.currentScheme;
            table.classList.add(`color-scheme-${currentScheme}`);

            // Agregar ID si no tiene
            if (!table.id) {
                table.id = `enhanced-table-${index}`;
            }

            // Inicializar resizer
            const resizer = new ColumnResizer(table.id);
            this.resizers.push(resizer);

            // Inicializar text manager
            const textManager = new TextModeManager(table.id);
            this.textManagers.push(textManager);
        });
    }

    createColorSelector(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = `
            <div class="color-scheme-selector">
                <label>
                    <i class="fas fa-palette"></i> Colores:
                </label>
                <select class="color-scheme-select">
                    <option value="blue">Azul</option>
                    <option value="green">Verde</option>
                    <option value="purple">Púrpura</option>
                    <option value="orange">Naranja</option>
                    <option value="red">Rojo</option>
                    <option value="gray">Gris</option>
                </select>
            </div>
        `;

        // Establecer valor actual
        const select = container.querySelector('.color-scheme-select');
        if (select) {
            select.value = this.colorSchemeManager.currentScheme;
        }
    }
}

// ============================================
// 9. EXPORTAR FUNCIONES GLOBALES
// ============================================

// Instancia global
window.tableEnhancements = new TableEnhancementsManager();

// Funciones globales disponibles
window.formatoContable = formatoContable;
window.aplicarFormatoContable = aplicarFormatoContable;
window.borrarDuplicados = borrarDuplicados;
window.MonthSelector = MonthSelector;
window.ColumnResizer = ColumnResizer;
window.TextModeManager = TextModeManager;

// Auto-inicializar
window.tableEnhancements.init();

// Observar cambios en el DOM para mejorar tablas agregadas dinámicamente
const observer = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        if (mutation.addedNodes.length) {
            mutation.addedNodes.forEach((node) => {
                if (node.nodeType === 1) { // Element node
                    if (node.tagName === 'TABLE' || node.querySelector('table')) {
                        window.tableEnhancements.enhanceAllTables();
                    }
                }
            });
        }
    });
});

// Observar todo el body por cambios
if (document.body) {
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
}
