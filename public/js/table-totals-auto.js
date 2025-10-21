/**
 * SISTEMA UNIVERSAL DE TOTALES AUTOMÁTICOS PARA TABLAS
 *
 * Detecta automáticamente todas las tablas y agrega:
 * - Fila de totales debajo del header
 * - Fila de totales en el footer
 * - Actualización automática de totales
 *
 * Uso: Incluir este script en cualquier vista con tablas
 */

class TableTotalsSystem {
    constructor(options = {}) {
        this.options = {
            tableSelector: options.tableSelector || 'table.table-rentas, table.table-enhanced',
            numericColumnClass: options.numericColumnClass || 'monto-contable',
            currencySymbol: options.currencySymbol || '$',
            locale: options.locale || 'es-MX',
            autoDetectNumeric: options.autoDetectNumeric !== false, // true por defecto
            ...options
        };

        this.tables = [];
        this.init();
    }

    init() {
        // Esperar a que el DOM esté completamente cargado
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.detectAndEnhanceTables());
        } else {
            this.detectAndEnhanceTables();
        }

        // Observer para detectar nuevas tablas agregadas dinámicamente
        this.setupMutationObserver();
    }

    detectAndEnhanceTables() {
        const tables = document.querySelectorAll(this.options.tableSelector);

        tables.forEach(table => {
            if (!table.dataset.totalsEnhanced) {
                this.enhanceTable(table);
                table.dataset.totalsEnhanced = 'true';
            }
        });
    }

    enhanceTable(table) {
        console.log('Enhancing table with totals:', table.id || 'unnamed');

        const thead = table.querySelector('thead');
        const tbody = table.querySelector('tbody');
        let tfoot = table.querySelector('tfoot');

        if (!thead || !tbody) {
            console.warn('Table missing thead or tbody, skipping:', table);
            return;
        }

        // Detectar columnas numéricas
        const numericColumns = this.detectNumericColumns(table);

        if (numericColumns.length === 0) {
            console.log('No numeric columns detected, skipping totals for table:', table.id);
            return;
        }

        // Crear tfoot si no existe
        if (!tfoot) {
            tfoot = document.createElement('tfoot');
            table.appendChild(tfoot);
        }

        // Agregar fila de totales al header
        this.addTotalsRowToHeader(thead, numericColumns, table);

        // Agregar fila de totales al footer
        this.addTotalsRowToFooter(tfoot, numericColumns, table);

        // Calcular totales iniciales
        this.calculateTotals(table, numericColumns);

        // Registrar tabla para actualizaciones
        this.tables.push({
            table: table,
            numericColumns: numericColumns
        });

        // Observer para detectar cambios en tbody
        this.observeTableChanges(table, numericColumns);
    }

    detectNumericColumns(table) {
        const numericColumns = [];
        const headerRow = table.querySelector('thead tr:first-child');

        if (!headerRow) return numericColumns;

        const headers = headerRow.querySelectorAll('th');

        headers.forEach((th, index) => {
            // Detectar si la columna es numérica por:
            // 1. Clase específica
            if (th.classList.contains(this.options.numericColumnClass)) {
                numericColumns.push({
                    index: index,
                    header: th,
                    label: th.textContent.trim()
                });
                return;
            }

            // 2. Auto-detección: buscar en el tbody si tiene valores numéricos o monetarios
            if (this.options.autoDetectNumeric) {
                const tbody = table.querySelector('tbody');
                const firstRow = tbody?.querySelector('tr:not(.fila-totales-header):not(.fila-totales-footer)');

                if (firstRow) {
                    const cells = firstRow.querySelectorAll('td');
                    const cell = cells[index];

                    if (cell && this.isNumericCell(cell)) {
                        numericColumns.push({
                            index: index,
                            header: th,
                            label: th.textContent.trim()
                        });
                    }
                }
            }
        });

        return numericColumns;
    }

    isNumericCell(cell) {
        const text = cell.textContent.trim();

        // Verificar si contiene símbolo de moneda
        if (text.includes(this.options.currencySymbol)) return true;

        // Verificar si es un número (con o sin formato)
        const numberPattern = /^-?[\d,]+\.?\d*$/;
        const cleanText = text.replace(/[^\d.,-]/g, '');

        return numberPattern.test(cleanText) && !isNaN(parseFloat(cleanText.replace(/,/g, '')));
    }

    addTotalsRowToHeader(thead, numericColumns, table) {
        // Verificar si ya existe
        const existingRow = thead.querySelector('tr.fila-totales-header');
        if (existingRow) {
            existingRow.remove();
        }

        const headerRow = thead.querySelector('tr:first-child');
        const columnCount = headerRow.querySelectorAll('th').length;

        const totalsRow = document.createElement('tr');
        totalsRow.className = 'fila-totales-header';
        totalsRow.style.cssText = 'background: #f0f9ff; border-top: 2px solid #3b82f6; border-bottom: 2px solid #3b82f6;';

        for (let i = 0; i < columnCount; i++) {
            const th = document.createElement('th');
            th.style.cssText = 'padding: 0.5rem 0.5rem; font-weight: 700; font-size: 0.85rem;';

            // Si es la tercera columna (generalmente nombre/descripción), mostrar "TOTALES:"
            if (i === 2) {
                th.textContent = 'TOTALES:';
                th.style.color = '#1e40af';
            }

            // Si es una columna numérica, agregar ID para actualizar el total
            const numericCol = numericColumns.find(col => col.index === i);
            if (numericCol) {
                th.id = `total-header-${table.id || 'table'}-col-${i}`;
                th.textContent = '$0.00';
                th.style.textAlign = 'right';
                th.style.color = '#059669';
            }

            totalsRow.appendChild(th);
        }

        thead.appendChild(totalsRow);
    }

    addTotalsRowToFooter(tfoot, numericColumns, table) {
        // Limpiar tfoot
        tfoot.innerHTML = '';

        const headerRow = table.querySelector('thead tr:first-child');
        const columnCount = headerRow.querySelectorAll('th').length;

        const totalsRow = document.createElement('tr');
        totalsRow.className = 'fila-totales-footer';
        totalsRow.style.cssText = 'background: #f0f9ff; border-top: 3px solid #3b82f6; border-bottom: 2px solid #3b82f6;';

        for (let i = 0; i < columnCount; i++) {
            const td = document.createElement('td');
            td.style.cssText = 'padding: 0.75rem 0.5rem; font-weight: 700; font-size: 0.9rem;';

            // Si es la tercera columna, mostrar "TOTALES:"
            if (i === 2) {
                td.textContent = 'TOTALES:';
                td.style.color = '#1e40af';
            }

            // Si es una columna numérica, agregar ID para actualizar el total
            const numericCol = numericColumns.find(col => col.index === i);
            if (numericCol) {
                td.id = `total-footer-${table.id || 'table'}-col-${i}`;
                td.textContent = '$0.00';
                td.style.textAlign = 'right';
                td.style.color = '#059669';
            }

            totalsRow.appendChild(td);
        }

        tfoot.appendChild(totalsRow);
    }

    calculateTotals(table, numericColumns) {
        const tbody = table.querySelector('tbody');
        const rows = tbody.querySelectorAll('tr:not(.fila-totales-header):not(.fila-totales-footer)');

        // Inicializar totales
        const totals = {};
        numericColumns.forEach(col => {
            totals[col.index] = 0;
        });

        // Calcular totales
        rows.forEach(row => {
            numericColumns.forEach(col => {
                const cell = row.querySelectorAll('td')[col.index];
                if (cell) {
                    const value = this.extractNumericValue(cell.textContent);
                    totals[col.index] += value;
                }
            });
        });

        // Actualizar elementos de totales
        numericColumns.forEach(col => {
            const formatted = this.formatCurrency(totals[col.index]);

            // Actualizar header
            const headerEl = document.getElementById(`total-header-${table.id || 'table'}-col-${col.index}`);
            if (headerEl) {
                headerEl.textContent = formatted;
            }

            // Actualizar footer
            const footerEl = document.getElementById(`total-footer-${table.id || 'table'}-col-${col.index}`);
            if (footerEl) {
                footerEl.textContent = formatted;
            }
        });
    }

    extractNumericValue(text) {
        if (!text) return 0;

        // Remover símbolo de moneda y espacios
        const cleaned = text.replace(/[^\d.,-]/g, '').replace(/,/g, '');
        const value = parseFloat(cleaned) || 0;

        return value;
    }

    formatCurrency(value) {
        return this.options.currencySymbol + value.toLocaleString(this.options.locale, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    observeTableChanges(table, numericColumns) {
        const tbody = table.querySelector('tbody');

        if (!tbody) return;

        const observer = new MutationObserver(() => {
            this.calculateTotals(table, numericColumns);
        });

        observer.observe(tbody, {
            childList: true,
            subtree: true,
            characterData: true
        });
    }

    setupMutationObserver() {
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.addedNodes.length) {
                    this.detectAndEnhanceTables();
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    // Método público para recalcular totales de una tabla específica
    recalculateTotals(tableId) {
        const tableData = this.tables.find(t => t.table.id === tableId);
        if (tableData) {
            this.calculateTotals(tableData.table, tableData.numericColumns);
        }
    }

    // Método público para recalcular todos los totales
    recalculateAll() {
        this.tables.forEach(tableData => {
            this.calculateTotals(tableData.table, tableData.numericColumns);
        });
    }
}

// Inicializar sistema automáticamente
window.addEventListener('DOMContentLoaded', () => {
    window.tableTotalsSystem = new TableTotalsSystem();
});

// Exportar para uso manual si es necesario
if (typeof module !== 'undefined' && module.exports) {
    module.exports = TableTotalsSystem;
}
