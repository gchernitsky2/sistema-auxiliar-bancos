/**
 * Sistema Avanzado de Tabla - Table Advanced
 * Funcionalidades: Ordenar, Filtrar, Ocultar Columnas, Exportar PDF, Imprimir, Enviar por Email
 */

class TableAdvanced {
    constructor(tableId, options = {}) {
        this.table = document.getElementById(tableId);
        if (!this.table) {
            console.error(`Tabla con ID "${tableId}" no encontrada`);
            return;
        }

        this.options = {
            title: options.title || 'Auxiliar Bancario',
            showFilters: options.showFilters !== false,
            showColumnToggle: options.showColumnToggle !== false,
            showExportButtons: options.showExportButtons !== false,
            ...options
        };

        this.hiddenColumns = new Set();
        this.sortOrder = {}; // { columnIndex: 'asc' | 'desc' }
        this.filters = {}; // { columnIndex: filterValue }

        this.init();
    }

    init() {
        this.createToolbar();
        if (this.options.showFilters) {
            this.createFilterRow();
        }
        this.addSortingToHeaders();
        this.initializeData();
    }

    initializeData() {
        // Guardar datos originales
        this.originalRows = Array.from(this.table.querySelectorAll('tbody tr')).map(row => {
            return Array.from(row.cells).map(cell => cell.textContent.trim());
        });
    }

    createToolbar() {
        const toolbar = document.createElement('div');
        toolbar.className = 'table-toolbar';
        toolbar.style.cssText = `
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: var(--bg-secondary);
            border-radius: 12px 12px 0 0;
            gap: 1rem;
            flex-wrap: wrap;
        `;

        // Lado izquierdo: Botón de columnas
        const leftSide = document.createElement('div');
        leftSide.style.cssText = 'display: flex; gap: 0.5rem;';

        if (this.options.showColumnToggle) {
            const columnToggleBtn = this.createButton(
                '<i class="fas fa-columns"></i> Columnas',
                () => this.showColumnToggleModal(),
                '#6366f1'
            );
            leftSide.appendChild(columnToggleBtn);
        }

        // Lado derecho: Botones de exportación
        const rightSide = document.createElement('div');
        rightSide.style.cssText = 'display: flex; gap: 0.5rem; flex-wrap: wrap;';

        if (this.options.showExportButtons) {
            const printBtn = this.createButton(
                '<i class="fas fa-print"></i> Imprimir',
                () => this.showPrintModal(),
                '#10b981'
            );
            const pdfBtn = this.createButton(
                '<i class="fas fa-file-pdf"></i> PDF',
                () => this.showPDFModal(),
                '#ef4444'
            );
            const emailBtn = this.createButton(
                '<i class="fas fa-envelope"></i> Email',
                () => this.showEmailModal(),
                '#3b82f6'
            );

            rightSide.appendChild(printBtn);
            rightSide.appendChild(pdfBtn);
            rightSide.appendChild(emailBtn);
        }

        toolbar.appendChild(leftSide);
        toolbar.appendChild(rightSide);

        // Insertar antes de la tabla
        this.table.parentNode.insertBefore(toolbar, this.table);
    }

    createButton(text, onClick, color) {
        const btn = document.createElement('button');
        btn.innerHTML = text;
        btn.style.cssText = `
            padding: 0.5rem 1rem;
            background: ${color};
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        `;
        btn.onmouseover = () => btn.style.opacity = '0.9';
        btn.onmouseout = () => btn.style.opacity = '1';
        btn.onclick = onClick;
        return btn;
    }

    createFilterRow() {
        const thead = this.table.querySelector('thead');
        const headerRow = thead.querySelector('tr');
        const filterRow = document.createElement('tr');
        filterRow.id = 'filter-row';

        Array.from(headerRow.cells).forEach((th, index) => {
            const filterCell = document.createElement('th');
            filterCell.style.cssText = 'padding: 0.25rem 0.5rem; background: var(--bg-tertiary);';

            // Crear select con multiselección
            const selectWrapper = document.createElement('div');
            selectWrapper.style.cssText = 'position: relative;';

            const selectButton = document.createElement('button');
            selectButton.type = 'button';
            selectButton.innerHTML = '<i class="fas fa-filter"></i> Seleccionar...';
            selectButton.style.cssText = `
                width: 100%;
                padding: 0.35rem 0.5rem;
                border: 1px solid var(--border-primary);
                border-radius: 4px;
                font-size: 0.7rem;
                background: var(--bg-primary);
                color: var(--text-primary);
                cursor: pointer;
                text-align: left;
                display: flex;
                align-items: center;
                gap: 0.25rem;
                transition: all 0.2s;
            `;
            selectButton.onmouseover = () => selectButton.style.background = 'var(--bg-secondary)';
            selectButton.onmouseout = () => selectButton.style.background = 'var(--bg-primary)';

            // Dropdown de opciones
            const dropdown = document.createElement('div');
            dropdown.className = 'filter-dropdown';
            dropdown.style.cssText = `
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                border: 1px solid var(--border-primary);
                border-radius: 4px;
                max-height: 300px;
                overflow-y: auto;
                z-index: 1000;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                margin-top: 2px;
            `;

            // Obtener valores únicos de la columna
            const uniqueValues = this.getUniqueColumnValues(index);

            // Opción "Seleccionar Todos"
            const selectAllOption = document.createElement('label');
            selectAllOption.style.cssText = `
                display: flex;
                align-items: center;
                padding: 0.5rem;
                cursor: pointer;
                border-bottom: 1px solid var(--border-primary);
                background: var(--bg-secondary);
                font-weight: 600;
            `;
            selectAllOption.innerHTML = `
                <input type="checkbox" class="select-all-filter" data-column="${index}" checked style="margin-right: 0.5rem;">
                <span style="font-size: 0.75rem;">Seleccionar Todos</span>
            `;
            dropdown.appendChild(selectAllOption);

            // Crear opciones para cada valor único
            uniqueValues.forEach(value => {
                const option = document.createElement('label');
                option.style.cssText = `
                    display: flex;
                    align-items: center;
                    padding: 0.4rem 0.5rem;
                    cursor: pointer;
                    transition: background 0.2s;
                `;
                option.onmouseover = () => option.style.background = 'var(--bg-secondary)';
                option.onmouseout = () => option.style.background = 'transparent';

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.className = 'filter-checkbox';
                checkbox.dataset.column = index;
                checkbox.dataset.value = value;
                checkbox.checked = true;
                checkbox.style.marginRight = '0.5rem';
                checkbox.onchange = () => this.applyMultiSelectFilter(index);

                const label = document.createElement('span');
                label.textContent = value || '(Vacío)';
                label.style.cssText = 'font-size: 0.75rem; color: var(--text-primary);';

                option.appendChild(checkbox);
                option.appendChild(label);
                dropdown.appendChild(option);
            });

            // Toggle dropdown
            selectButton.onclick = (e) => {
                e.stopPropagation();
                // Cerrar otros dropdowns
                document.querySelectorAll('.filter-dropdown').forEach(d => {
                    if (d !== dropdown) d.style.display = 'none';
                });
                dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
            };

            // Cerrar dropdown al hacer click fuera
            document.addEventListener('click', (e) => {
                if (!selectWrapper.contains(e.target)) {
                    dropdown.style.display = 'none';
                }
            });

            // Funcionalidad de "Seleccionar Todos"
            const selectAllCheckbox = selectAllOption.querySelector('input');
            selectAllCheckbox.onchange = (e) => {
                const checkboxes = dropdown.querySelectorAll('.filter-checkbox');
                checkboxes.forEach(cb => cb.checked = e.target.checked);
                this.applyMultiSelectFilter(index);
            };

            selectWrapper.appendChild(selectButton);
            selectWrapper.appendChild(dropdown);
            filterCell.appendChild(selectWrapper);
            filterRow.appendChild(filterCell);
        });

        headerRow.after(filterRow);
    }

    getUniqueColumnValues(columnIndex) {
        const values = new Set();
        const rows = this.table.querySelectorAll('tbody tr');

        rows.forEach(row => {
            const cell = row.cells[columnIndex];
            if (cell) {
                const value = cell.textContent.trim();
                values.add(value);
            }
        });

        return Array.from(values).sort((a, b) => {
            // Intentar ordenar como números si es posible
            const aNum = parseFloat(a.replace(/[^0-9.-]/g, ''));
            const bNum = parseFloat(b.replace(/[^0-9.-]/g, ''));

            if (!isNaN(aNum) && !isNaN(bNum)) {
                return aNum - bNum;
            }

            return a.localeCompare(b);
        });
    }

    applyMultiSelectFilter(columnIndex) {
        const checkboxes = document.querySelectorAll(`.filter-checkbox[data-column="${columnIndex}"]`);
        const selectedValues = new Set();

        checkboxes.forEach(cb => {
            if (cb.checked) {
                selectedValues.add(cb.dataset.value);
            }
        });

        // Actualizar el texto del botón
        const filterRow = this.table.querySelector('#filter-row');
        const button = filterRow.cells[columnIndex].querySelector('button');
        const selectedCount = selectedValues.size;
        const totalCount = checkboxes.length;

        if (selectedCount === totalCount) {
            button.innerHTML = '<i class="fas fa-filter"></i> Todos';
        } else if (selectedCount === 0) {
            button.innerHTML = '<i class="fas fa-filter"></i> Ninguno';
        } else {
            button.innerHTML = `<i class="fas fa-filter"></i> ${selectedCount} de ${totalCount}`;
        }

        // Guardar filtros activos
        this.multiSelectFilters = this.multiSelectFilters || {};
        this.multiSelectFilters[columnIndex] = selectedValues;

        // Aplicar filtros
        this.applyAllMultiSelectFilters();
    }

    applyAllMultiSelectFilters() {
        const rows = this.table.querySelectorAll('tbody tr');

        rows.forEach(row => {
            let shouldShow = true;

            // Verificar cada columna con filtro
            if (this.multiSelectFilters) {
                Object.entries(this.multiSelectFilters).forEach(([colIndex, selectedValues]) => {
                    if (selectedValues.size === 0) {
                        shouldShow = false;
                        return;
                    }

                    const cellText = row.cells[colIndex]?.textContent.trim() || '';
                    if (!selectedValues.has(cellText)) {
                        shouldShow = false;
                    }
                });
            }

            row.style.display = shouldShow ? '' : 'none';
        });
    }

    addSortingToHeaders() {
        const headers = this.table.querySelectorAll('thead tr:first-child th');
        headers.forEach((th, index) => {
            th.style.cursor = 'pointer';
            th.style.userSelect = 'none';
            th.style.position = 'relative';

            const sortIcon = document.createElement('i');
            sortIcon.className = 'fas fa-sort';
            sortIcon.style.cssText = 'margin-left: 0.25rem; opacity: 0.5; font-size: 0.7rem;';
            th.appendChild(sortIcon);

            th.onclick = () => this.sortColumn(index, th, sortIcon);
        });
    }

    sortColumn(columnIndex, th, sortIcon) {
        const tbody = this.table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr')).filter(row => !row.classList.contains('hidden'));

        // Determinar orden
        const currentOrder = this.sortOrder[columnIndex] || 'none';
        let newOrder = 'asc';
        if (currentOrder === 'asc') newOrder = 'desc';
        else if (currentOrder === 'desc') newOrder = 'none';

        // Resetear otros iconos
        this.table.querySelectorAll('thead tr:first-child th i').forEach(icon => {
            icon.className = 'fas fa-sort';
            icon.style.opacity = '0.5';
        });

        // Actualizar orden
        this.sortOrder = { [columnIndex]: newOrder };

        if (newOrder === 'none') {
            // Restaurar orden original
            this.applyAllMultiSelectFilters();
            return;
        }

        // Actualizar icono
        sortIcon.className = newOrder === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down';
        sortIcon.style.opacity = '1';

        // Ordenar filas
        rows.sort((a, b) => {
            const aVal = a.cells[columnIndex]?.textContent.trim() || '';
            const bVal = b.cells[columnIndex]?.textContent.trim() || '';

            // Intentar comparar como números
            const aNum = parseFloat(aVal.replace(/[^0-9.-]/g, ''));
            const bNum = parseFloat(bVal.replace(/[^0-9.-]/g, ''));

            if (!isNaN(aNum) && !isNaN(bNum)) {
                return newOrder === 'asc' ? aNum - bNum : bNum - aNum;
            }

            // Comparar como texto
            return newOrder === 'asc'
                ? aVal.localeCompare(bVal)
                : bVal.localeCompare(aVal);
        });

        // Aplicar orden
        rows.forEach(row => tbody.appendChild(row));
    }


    showColumnToggleModal() {
        const modal = this.createModal('Mostrar/Ocultar Columnas');
        const content = document.createElement('div');
        content.style.cssText = 'padding: 1rem;';

        const headers = this.table.querySelectorAll('thead tr:first-child th');
        headers.forEach((th, index) => {
            const label = document.createElement('label');
            label.style.cssText = 'display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; cursor: pointer;';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.checked = !this.hiddenColumns.has(index);
            checkbox.onchange = () => this.toggleColumn(index, checkbox.checked);

            const text = document.createElement('span');
            text.textContent = th.textContent.replace(/▲|▼|↕/g, '').trim();
            text.style.color = 'var(--text-primary)';

            label.appendChild(checkbox);
            label.appendChild(text);
            content.appendChild(label);
        });

        modal.querySelector('.modal-body').appendChild(content);
        document.body.appendChild(modal);
    }

    toggleColumn(columnIndex, show) {
        if (show) {
            this.hiddenColumns.delete(columnIndex);
        } else {
            this.hiddenColumns.add(columnIndex);
        }

        // Ocultar/mostrar columnas en header y body
        const allRows = this.table.querySelectorAll('tr');
        allRows.forEach(row => {
            if (row.cells[columnIndex]) {
                row.cells[columnIndex].style.display = show ? '' : 'none';
            }
        });
    }

    showPrintModal() {
        const modal = this.createModal('Configurar Impresión');
        const content = document.createElement('div');
        content.style.cssText = 'padding: 1rem;';

        content.innerHTML = `
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-primary); font-weight: 600;">
                    Orientación:
                </label>
                <select id="print-orientation" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-primary); border-radius: 6px; background: var(--bg-primary); color: var(--text-primary);">
                    <option value="portrait">Vertical (Portrait)</option>
                    <option value="landscape">Horizontal (Landscape)</option>
                </select>
            </div>
            <button onclick="window.tableAdvanced.executePrint()" style="width: 100%; padding: 0.75rem; background: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-print"></i> Imprimir Ahora
            </button>
        `;

        modal.querySelector('.modal-body').appendChild(content);
        document.body.appendChild(modal);
    }

    showPDFModal() {
        const modal = this.createModal('Exportar a PDF');
        const content = document.createElement('div');
        content.style.cssText = 'padding: 1rem;';

        content.innerHTML = `
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-primary); font-weight: 600;">
                    Orientación:
                </label>
                <select id="pdf-orientation" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-primary); border-radius: 6px; background: var(--bg-primary); color: var(--text-primary);">
                    <option value="portrait">Vertical (Portrait)</option>
                    <option value="landscape">Horizontal (Landscape)</option>
                </select>
            </div>
            <button onclick="window.tableAdvanced.executePDF()" style="width: 100%; padding: 0.75rem; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-file-pdf"></i> Generar PDF
            </button>
        `;

        modal.querySelector('.modal-body').appendChild(content);
        document.body.appendChild(modal);
    }

    showEmailModal() {
        const modal = this.createModal('Enviar por Email');
        const content = document.createElement('div');
        content.style.cssText = 'padding: 1rem;';

        content.innerHTML = `
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-primary); font-weight: 600;">
                    Email Destinatario:
                </label>
                <input type="email" id="email-recipient" placeholder="ejemplo@email.com" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-primary); border-radius: 6px; background: var(--bg-primary); color: var(--text-primary);">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-primary); font-weight: 600;">
                    Orientación:
                </label>
                <select id="email-orientation" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-primary); border-radius: 6px; background: var(--bg-primary); color: var(--text-primary);">
                    <option value="portrait">Vertical (Portrait)</option>
                    <option value="landscape">Horizontal (Landscape)</option>
                </select>
            </div>
            <button onclick="window.tableAdvanced.executeSendEmail()" style="width: 100%; padding: 0.75rem; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-envelope"></i> Enviar Email
            </button>
        `;

        modal.querySelector('.modal-body').appendChild(content);
        document.body.appendChild(modal);
    }

    createModal(title) {
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
        `;

        const modalContent = document.createElement('div');
        modalContent.style.cssText = `
            background: var(--bg-primary);
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow: auto;
        `;

        const modalHeader = document.createElement('div');
        modalHeader.style.cssText = `
            padding: 1rem;
            border-bottom: 1px solid var(--border-primary);
            display: flex;
            justify-content: space-between;
            align-items: center;
        `;

        const modalTitle = document.createElement('h3');
        modalTitle.textContent = title;
        modalTitle.style.cssText = 'margin: 0; color: var(--text-primary); font-size: 1.25rem;';

        const closeBtn = document.createElement('button');
        closeBtn.innerHTML = '<i class="fas fa-times"></i>';
        closeBtn.style.cssText = `
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-muted);
        `;
        closeBtn.onclick = () => modal.remove();

        modalHeader.appendChild(modalTitle);
        modalHeader.appendChild(closeBtn);

        const modalBody = document.createElement('div');
        modalBody.className = 'modal-body';

        modalContent.appendChild(modalHeader);
        modalContent.appendChild(modalBody);
        modal.appendChild(modalContent);

        modal.onclick = (e) => {
            if (e.target === modal) modal.remove();
        };

        return modal;
    }

    executePrint() {
        const orientation = document.getElementById('print-orientation')?.value || 'portrait';
        this.printTable(orientation);
        document.querySelector('.modal-body').closest('[style*="position: fixed"]').remove();
    }

    executePDF() {
        const orientation = document.getElementById('pdf-orientation')?.value || 'portrait';
        this.generatePDF(orientation);
        document.querySelector('.modal-body').closest('[style*="position: fixed"]').remove();
    }

    executeSendEmail() {
        const email = document.getElementById('email-recipient')?.value;
        const orientation = document.getElementById('email-orientation')?.value || 'portrait';

        if (!email) {
            alert('Por favor ingrese un email destinatario');
            return;
        }

        this.sendEmail(email, orientation);
        document.querySelector('.modal-body').closest('[style*="position: fixed"]').remove();
    }

    printTable(orientation) {
        const printWindow = window.open('', '', 'width=800,height=600');
        const now = new Date();
        const dateTime = now.toLocaleString('es-MX');

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>${this.options.title}</title>
                <style>
                    @page { size: ${orientation}; margin: 1cm; }
                    body { font-family: Arial, sans-serif; font-size: 10px; }
                    .header { text-align: center; margin-bottom: 20px; }
                    .header h1 { margin: 0; font-size: 18px; }
                    .header p { margin: 5px 0; color: #666; }
                    table { width: 100%; border-collapse: collapse; }
                    th, td { border: 1px solid #ddd; padding: 4px 6px; text-align: left; }
                    th { background: #f0f0f0; font-weight: bold; }
                    tr:nth-child(even) { background: #f9f9f9; }
                </style>
            </head>
            <body>
                <div class="header">
                    <h1>${this.options.title}</h1>
                    <p>Fecha y Hora de Impresión: ${dateTime}</p>
                </div>
                ${this.getTableHTML()}
                <script>
                    window.onload = function() {
                        window.print();
                        window.onafterprint = function() { window.close(); };
                    };
                </script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }

    generatePDF(orientation) {
        // Usando jsPDF (necesita incluirse en el HTML)
        if (typeof window.jspdf === 'undefined') {
            alert('Librería jsPDF no está cargada. Por favor incluya jsPDF en su página.');
            return;
        }

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({
            orientation: orientation === 'landscape' ? 'l' : 'p',
            unit: 'mm',
            format: 'a4'
        });

        const now = new Date();
        const dateTime = now.toLocaleString('es-MX');

        // Título
        doc.setFontSize(16);
        doc.text(this.options.title, 14, 15);

        // Fecha y hora
        doc.setFontSize(10);
        doc.text(`Fecha y Hora: ${dateTime}`, 14, 22);

        // Tabla
        if (typeof doc.autoTable !== 'undefined') {
            const headers = this.getVisibleHeaders();
            const rows = this.getVisibleRows();

            doc.autoTable({
                head: [headers],
                body: rows,
                startY: 28,
                styles: { fontSize: 8 },
                headStyles: { fillColor: [59, 130, 246] }
            });
        }

        doc.save(`${this.options.title}_${now.getTime()}.pdf`);
    }

    sendEmail(email, orientation) {
        const tableHTML = this.getTableHTML();
        const now = new Date();
        const dateTime = now.toLocaleString('es-MX');

        // Aquí deberías hacer una llamada AJAX a tu backend para enviar el email
        fetch('/enviar-auxiliar-email', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify({
                email: email,
                title: this.options.title,
                dateTime: dateTime,
                tableHTML: tableHTML,
                orientation: orientation
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Email enviado exitosamente');
            } else {
                alert('Error al enviar email: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error al enviar email: ' + error.message);
        });
    }

    getTableHTML() {
        const clone = this.table.cloneNode(true);

        // Remover filtros
        const filterRow = clone.querySelector('#filter-row');
        if (filterRow) filterRow.remove();

        // Remover columnas ocultas
        const allRows = clone.querySelectorAll('tr');
        allRows.forEach(row => {
            Array.from(row.cells).forEach((cell, index) => {
                if (this.hiddenColumns.has(index)) {
                    cell.remove();
                }
            });
        });

        // Remover filas ocultas
        const bodyRows = clone.querySelectorAll('tbody tr');
        bodyRows.forEach(row => {
            if (row.style.display === 'none') {
                row.remove();
            }
        });

        return clone.outerHTML;
    }

    getVisibleHeaders() {
        const headers = this.table.querySelectorAll('thead tr:first-child th');
        return Array.from(headers)
            .filter((_, index) => !this.hiddenColumns.has(index))
            .map(th => th.textContent.replace(/▲|▼|↕/g, '').trim());
    }

    getVisibleRows() {
        const rows = this.table.querySelectorAll('tbody tr');
        return Array.from(rows)
            .filter(row => row.style.display !== 'none')
            .map(row => {
                return Array.from(row.cells)
                    .filter((_, index) => !this.hiddenColumns.has(index))
                    .map(cell => cell.textContent.trim());
            });
    }
}

// Exponer globalmente
window.TableAdvanced = TableAdvanced;
