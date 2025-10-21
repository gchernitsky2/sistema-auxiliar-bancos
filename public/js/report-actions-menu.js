/**
 * Menú de Acciones para Reportes - Estilo iPhone
 * Permite imprimir, exportar, enviar y compartir reportes
 */

class ReportActionsMenu {
    constructor(options = {}) {
        this.options = {
            position: options.position || 'top-right', // top-right, top-left, bottom-right, bottom-left
            includeExportOptions: options.includeExportOptions !== undefined ? options.includeExportOptions : true,
            includeShareOptions: options.includeShareOptions !== undefined ? options.includeShareOptions : true,
            customActions: options.customActions || [],
            ...options
        };

        this.cloudServices = [
            { id: 'onedrive', name: 'OneDrive', icon: 'fab fa-microsoft' },
            { id: 'googledrive', name: 'Google Drive', icon: 'fab fa-google-drive' },
            { id: 'dropbox', name: 'Dropbox', icon: 'fab fa-dropbox' },
            { id: 'box', name: 'Box', icon: 'fas fa-box' },
            { id: 'icloud', name: 'iCloud', icon: 'fab fa-apple' }
        ];

        this.init();
    }

    init() {
        this.createMenu();
        this.setupEventListeners();
    }

    createMenu() {
        // Crear contenedor del menú
        const menuHTML = `
            <div id="reportActionsMenu" class="report-actions-menu ${this.options.position}">
                <button id="reportActionsButton" class="report-actions-button" title="Menú de acciones">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="5" r="1.5"></circle>
                        <circle cx="12" cy="12" r="1.5"></circle>
                        <circle cx="12" cy="19" r="1.5"></circle>
                    </svg>
                </button>

                <div id="reportActionsDropdown" class="report-actions-dropdown" style="display: none;">
                    <div class="report-actions-header">
                        <h4><i class="fas fa-file-alt"></i> Acciones del Reporte</h4>
                    </div>

                    <div class="report-actions-content">
                        ${this.createExportSection()}
                        ${this.createShareSection()}
                        ${this.createCustomActionsSection()}
                    </div>
                </div>
            </div>
        `;

        // Agregar al body
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = menuHTML;
        document.body.appendChild(tempDiv.firstElementChild);
    }

    createExportSection() {
        if (!this.options.includeExportOptions) return '';

        return `
            <div class="report-actions-section">
                <div class="report-actions-section-title">
                    <i class="fas fa-download"></i> Exportar
                </div>
                <button class="report-action-item" onclick="window.reportMenu.imprimir()">
                    <i class="fas fa-print"></i>
                    <span>Imprimir</span>
                </button>
                <button class="report-action-item" onclick="window.reportMenu.exportarPDF()">
                    <i class="fas fa-file-pdf"></i>
                    <span>Descargar como PDF</span>
                </button>
                <button class="report-action-item" onclick="window.reportMenu.exportarExcel()">
                    <i class="fas fa-file-excel"></i>
                    <span>Descargar como Excel</span>
                </button>
            </div>
        `;
    }

    createShareSection() {
        if (!this.options.includeShareOptions) return '';

        return `
            <div class="report-actions-section">
                <div class="report-actions-section-title">
                    <i class="fas fa-share-alt"></i> Compartir
                </div>
                <button class="report-action-item" onclick="window.reportMenu.enviarEmail()">
                    <i class="fas fa-envelope"></i>
                    <span>Enviar por Email</span>
                </button>
                <button class="report-action-item" onclick="window.reportMenu.enviarTelegram()">
                    <i class="fab fa-telegram"></i>
                    <span>Enviar por Telegram</span>
                </button>
                <button class="report-action-item" onclick="window.reportMenu.enviarSMS()">
                    <i class="fas fa-sms"></i>
                    <span>Enviar por SMS</span>
                </button>
                <button class="report-action-item" onclick="window.reportMenu.enviarAirDrop()">
                    <i class="fab fa-apple"></i>
                    <span>Enviar por AirDrop</span>
                </button>
                <button class="report-action-item" onclick="window.reportMenu.mostrarCloudOptions()">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Subir a la nube</span>
                </button>
            </div>
        `;
    }

    createCustomActionsSection() {
        // Siempre mostrar la sección de Más Acciones con Configuración
        let html = `
            <div class="report-actions-section">
                <div class="report-actions-section-title">
                    <i class="fas fa-ellipsis-h"></i> Más Acciones
                </div>
        `;

        // Agregar acciones personalizadas si existen
        if (this.options.customActions && this.options.customActions.length > 0) {
            this.options.customActions.forEach(action => {
                html += `
                    <button class="report-action-item" onclick="${action.onclick}">
                        <i class="${action.icon}"></i>
                        <span>${action.label}</span>
                    </button>
                `;
            });
        }

        // Siempre agregar Configuración
        html += `
            <button class="report-action-item" onclick="window.reportMenu.abrirConfiguracion()">
                <i class="fas fa-cog"></i>
                <span>Configuración</span>
            </button>
        `;

        html += '</div>';
        return html;
    }

    setupEventListeners() {
        const button = document.getElementById('reportActionsButton');
        const dropdown = document.getElementById('reportActionsDropdown');

        if (!button || !dropdown) return;

        // Toggle dropdown
        button.addEventListener('click', (e) => {
            e.stopPropagation();
            const isVisible = dropdown.style.display === 'block';
            dropdown.style.display = isVisible ? 'none' : 'block';
        });

        // Cerrar al hacer clic fuera
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#reportActionsMenu')) {
                dropdown.style.display = 'none';
            }
        });

        // Cerrar con ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                dropdown.style.display = 'none';
            }
        });
    }

    /**
     * Imprimir el reporte con opciones
     */
    imprimir() {
        const dropdown = document.getElementById('reportActionsDropdown');

        // Preguntar si desea remover backgrounds
        const removerBackgrounds = confirm(
            '🖨️ OPCIONES DE IMPRESIÓN\n\n' +
            '¿Deseas imprimir SIN fondos de colores?\n\n' +
            'Haz clic en "Aceptar" para imprimir sin fondos (más limpio)\n' +
            'Haz clic en "Cancelar" para imprimir con colores'
        );

        if (removerBackgrounds) {
            // Agregar clase para remover backgrounds
            document.body.classList.add('print-no-bg');
        }

        // Cerrar el dropdown
        if (dropdown) dropdown.style.display = 'none';

        // Imprimir
        setTimeout(() => {
            window.print();

            // Remover la clase después de imprimir
            setTimeout(() => {
                document.body.classList.remove('print-no-bg');
            }, 1000);
        }, 100);
    }

    /**
     * Exportar a PDF
     */
    exportarPDF() {
        alert('📄 Generando PDF...\n\nEsta función está en desarrollo.\nPróximamente podrás descargar el reporte en PDF.');

        // TODO: Implementar generación de PDF con jsPDF o similar
        // const element = document.querySelector('.table-container');
        // const opt = {
        //     margin: 1,
        //     filename: `reporte-${new Date().toISOString()}.pdf`,
        //     image: { type: 'jpeg', quality: 0.98 },
        //     html2canvas: { scale: 2 },
        //     jsPDF: { unit: 'in', format: 'letter', orientation: 'landscape' }
        // };
        // html2pdf().set(opt).from(element).save();
    }

    /**
     * Exportar a Excel
     */
    exportarExcel() {
        alert('📊 Generando Excel...\n\nEsta función está en desarrollo.\nPróximamente podrás descargar el reporte en Excel.');

        // TODO: Implementar exportación con XLSX.js
    }

    /**
     * Enviar por Email
     */
    enviarEmail() {
        const subject = encodeURIComponent('Reporte del Sistema');
        const body = encodeURIComponent('Adjunto el reporte generado del sistema.');
        window.location.href = `mailto:?subject=${subject}&body=${body}`;
    }

    /**
     * Enviar por AirDrop (solo funciona en dispositivos Apple)
     */
    enviarAirDrop() {
        if (navigator.share) {
            navigator.share({
                title: 'Reporte',
                text: 'Compartir reporte',
                url: window.location.href
            }).catch((error) => {
                console.log('Error compartiendo:', error);
                alert('⚠️ No se pudo compartir por AirDrop.\n\nAsegúrate de estar usando un dispositivo Apple con AirDrop habilitado.');
            });
        } else {
            alert('⚠️ AirDrop no está disponible en este navegador.\n\nEsta función solo funciona en dispositivos Apple con Safari.');
        }
    }

    /**
     * Mostrar opciones de servicios en la nube
     */
    mostrarCloudOptions() {
        const dropdown = document.getElementById('reportActionsDropdown');
        const existingModal = document.getElementById('cloudOptionsModal');

        if (existingModal) {
            existingModal.remove();
        }

        const modalHTML = `
            <div id="cloudOptionsModal" class="cloud-options-modal">
                <div class="cloud-options-content">
                    <div class="cloud-options-header">
                        <h4><i class="fas fa-cloud-upload-alt"></i> Selecciona un servicio</h4>
                        <button class="cloud-close-btn" onclick="document.getElementById('cloudOptionsModal').remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="cloud-options-grid">
                        ${this.cloudServices.map(service => `
                            <button class="cloud-service-btn" onclick="window.reportMenu.subirANube('${service.id}')">
                                <i class="${service.icon}"></i>
                                <span>${service.name}</span>
                            </button>
                        `).join('')}
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);

        // Cerrar modal al hacer clic fuera
        document.getElementById('cloudOptionsModal').addEventListener('click', (e) => {
            if (e.target.id === 'cloudOptionsModal') {
                e.target.remove();
            }
        });

        dropdown.style.display = 'none';
    }

    /**
     * Subir a servicio en la nube
     */
    subirANube(serviceId) {
        const service = this.cloudServices.find(s => s.id === serviceId);
        const modal = document.getElementById('cloudOptionsModal');
        if (modal) modal.remove();

        alert(`☁️ Subiendo a ${service.name}...\n\nEsta función está en desarrollo.\nPróximamente podrás subir reportes directamente a ${service.name}.`);

        // TODO: Implementar integración con APIs de servicios en la nube
        // Ejemplos:
        // - OneDrive: https://docs.microsoft.com/en-us/onedrive/developer/
        // - Google Drive: https://developers.google.com/drive
        // - Dropbox: https://www.dropbox.com/developers
        // - Box: https://developer.box.com/
    }

    /**
     * Enviar por Telegram
     */
    enviarTelegram() {
        const mensaje = encodeURIComponent('Reporte generado del sistema');
        const url = encodeURIComponent(window.location.href);

        // Intentar abrir Telegram con el mensaje
        window.open(`https://t.me/share/url?url=${url}&text=${mensaje}`, '_blank');

        // Alternativamente, si tienes un bot de Telegram configurado:
        // alert('📱 Enviando por Telegram...\n\nEsta función está en desarrollo.\nPróximamente podrás enviar reportes directamente por Telegram.');
    }

    /**
     * Enviar por SMS
     */
    enviarSMS() {
        const mensaje = encodeURIComponent('Reporte del Sistema - ' + window.location.href);

        // Intentar abrir la app de SMS
        if (navigator.userAgent.match(/iPhone|iPad|iPod/i)) {
            // iOS
            window.location.href = `sms:&body=${mensaje}`;
        } else if (navigator.userAgent.match(/Android/i)) {
            // Android
            window.location.href = `sms:?body=${mensaje}`;
        } else {
            // Desktop o no soportado
            alert('📱 Función de SMS\n\nEsta función está optimizada para dispositivos móviles.\n\nEn desktop, puedes usar las opciones de Email o Telegram para compartir el reporte.');
        }
    }

    /**
     * Abrir Configuración
     */
    abrirConfiguracion() {
        const dropdown = document.getElementById('reportActionsDropdown');
        if (dropdown) dropdown.style.display = 'none';

        // Redirigir a la página de configuración
        window.location.href = '/configuracion';
    }

    /**
     * Destruir el menú
     */
    destroy() {
        const menu = document.getElementById('reportActionsMenu');
        if (menu) {
            menu.remove();
        }

        const modal = document.getElementById('cloudOptionsModal');
        if (modal) {
            modal.remove();
        }
    }
}

/**
 * Inicializar menú de acciones globalmente
 * @param {Object} options - Opciones de configuración
 */
function initReportActionsMenu(options = {}) {
    // Remover menú existente si hay
    if (window.reportMenu) {
        window.reportMenu.destroy();
    }

    // Crear nuevo menú
    window.reportMenu = new ReportActionsMenu(options);
    return window.reportMenu;
}

// Exportar para uso global
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { ReportActionsMenu, initReportActionsMenu };
}
