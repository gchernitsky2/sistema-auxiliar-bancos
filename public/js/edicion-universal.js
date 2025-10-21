/**
 * SISTEMA UNIVERSAL DE EDICIÓN INLINE CON AUDITORÍA
 * Permite editar cualquier campo en cualquier tabla del sistema
 */

// ============================================
// CONFIGURACIÓN
// ============================================
const EdicionUniversal = {
    csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || '',

    /**
     * Hacer una celda editable
     */
    hacerEditable(celda, modelo, registroId, campo) {
        // Evitar doble edición
        if (celda.classList.contains('editando')) return;

        const valorOriginal = celda.textContent.trim();
        const valorNumerico = celda.classList.contains('monto-contable') ||
                             celda.classList.contains('numero');

        celda.classList.add('editando');
        celda.style.background = '#fef3c7';

        // Crear input
        const input = document.createElement('input');
        input.type = valorNumerico ? 'number' : 'text';
        input.value = valorOriginal.replace(/[$,]/g, '');
        input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid #f59e0b; border-radius: 4px; font-size: inherit;';
        input.setAttribute('data-original', valorOriginal);

        celda.textContent = '';
        celda.appendChild(input);
        input.focus();
        input.select();

        // Botones de acción
        const acciones = document.createElement('div');
        acciones.style.cssText = 'display: flex; gap: 0.5rem; margin-top: 0.5rem;';
        acciones.innerHTML = `
            <button class="btn-guardar-inline" title="Guardar (Enter)">
                <i class="fas fa-check"></i>
            </button>
            <button class="btn-cancelar-inline" title="Cancelar (Esc)">
                <i class="fas fa-times"></i>
            </button>
            <button class="btn-historial-inline" title="Ver historial">
                <i class="fas fa-history"></i>
            </button>
        `;
        celda.appendChild(acciones);

        // Event listeners
        const guardar = () => {
            const nuevoValor = input.value;
            if (nuevoValor !== valorOriginal.replace(/[$,]/g, '')) {
                this.confirmarYGuardar(celda, modelo, registroId, campo, nuevoValor, valorOriginal);
            } else {
                this.cancelarEdicion(celda, valorOriginal);
            }
        };

        const cancelar = () => this.cancelarEdicion(celda, valorOriginal);

        acciones.querySelector('.btn-guardar-inline').addEventListener('click', guardar);
        acciones.querySelector('.btn-cancelar-inline').addEventListener('click', cancelar);
        acciones.querySelector('.btn-historial-inline').addEventListener('click', () => {
            this.mostrarHistorial(modelo, registroId);
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') guardar();
            if (e.key === 'Escape') cancelar();
        });
    },

    /**
     * Confirmar y guardar cambio
     */
    async confirmarYGuardar(celda, modelo, registroId, campo, nuevoValor, valorOriginal) {
        // Modal de confirmación simple
        const confirmar = confirm(
            `¿Confirmas el cambio?\n\n` +
            `Campo: ${campo}\n` +
            `Valor actual: ${valorOriginal}\n` +
            `Nuevo valor: ${nuevoValor}\n\n` +
            `✓ Podrás revertir este cambio durante 30 días`
        );

        if (!confirmar) {
            this.cancelarEdicion(celda, valorOriginal);
            return;
        }

        try {
            const res = await fetch('/api/editar-campo', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken
                },
                body: JSON.stringify({
                    modelo,
                    id: registroId,
                    campo,
                    valor: nuevoValor
                })
            });

            const json = await res.json();

            if (json.success) {
                // Actualizar celda
                celda.classList.remove('editando');
                celda.style.background = '#d1fae5';
                celda.textContent = this.formatearValor(nuevoValor, celda);

                // Efecto visual
                setTimeout(() => {
                    celda.style.background = '';
                }, 2000);

                // Notificación
                this.mostrarNotificacion('✓ Cambio guardado. Puedes revertirlo desde el historial.', 'success');
            } else {
                this.mostrarNotificacion('❌ Error: ' + json.message, 'error');
                this.cancelarEdicion(celda, valorOriginal);
            }
        } catch (e) {
            this.mostrarNotificacion('❌ Error de conexión', 'error');
            this.cancelarEdicion(celda, valorOriginal);
        }
    },

    /**
     * Cancelar edición
     */
    cancelarEdicion(celda, valorOriginal) {
        celda.classList.remove('editando');
        celda.style.background = '';
        celda.textContent = valorOriginal;
    },

    /**
     * Formatear valor para mostrar
     */
    formatearValor(valor, celda) {
        if (celda.classList.contains('monto-contable')) {
            return '$' + parseFloat(valor).toFixed(2);
        }
        return valor;
    },

    /**
     * Mostrar historial de cambios
     */
    async mostrarHistorial(modelo, registroId) {
        try {
            const res = await fetch(`/api/historial?modelo=${modelo}&id=${registroId}`);
            const json = await res.json();

            if (json.success) {
                this.mostrarModalHistorial(json.historial, modelo, registroId);
            } else {
                alert('Error al cargar historial: ' + json.message);
            }
        } catch (e) {
            alert('Error de conexión');
        }
    },

    /**
     * Mostrar modal de historial
     */
    mostrarModalHistorial(historial, modelo, registroId) {
        const modal = document.getElementById('modalHistorialUniversal');
        if (!modal) {
            this.crearModalHistorial();
            return this.mostrarModalHistorial(historial, modelo, registroId);
        }

        const contenido = modal.querySelector('.modal-body');

        if (historial.length === 0) {
            contenido.innerHTML = '<p style="text-align: center; color: #9ca3af; padding: 2rem;">No hay cambios registrados en los últimos 30 días</p>';
        } else {
            contenido.innerHTML = `
                <div style="background: #dbeafe; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <strong>📋 HISTORIAL DE CAMBIOS (30 DÍAS)</strong>
                    <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">Total de cambios: ${historial.length}</p>
                </div>
                ${historial.map(cambio => `
                    <div style="background: white; border: 1px solid #e5e7eb; padding: 1rem; margin-bottom: 0.75rem; border-radius: 8px;">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <strong style="color: #111827;">Campo: ${cambio.campo}</strong>
                                <div style="margin-top: 0.5rem; font-size: 0.9rem;">
                                    <span style="color: #dc2626;">❌ Antes: ${cambio.valor_anterior || '(vacío)'}</span>
                                    <br>
                                    <span style="color: #059669;">✓ Después: ${cambio.valor_nuevo || '(vacío)'}</span>
                                </div>
                                <div style="margin-top: 0.5rem; font-size: 0.8rem; color: #6b7280;">
                                    ${cambio.fecha} (${cambio.hace})
                                </div>
                            </div>
                            <button onclick="EdicionUniversal.revertirCambio(${cambio.id}, '${modelo}', ${registroId})"
                                    class="btn-revertir-inline" title="Revertir este cambio">
                                <i class="fas fa-undo"></i> Revertir
                            </button>
                        </div>
                    </div>
                `).join('')}
            `;
        }

        modal.style.display = 'flex';
    },

    /**
     * Revertir un cambio
     */
    async revertirCambio(auditoriaId, modelo, registroId) {
        if (!confirm('¿Revertir este cambio? Se volverá al valor anterior.')) return;

        try {
            const res = await fetch(`/api/revertir-cambio/${auditoriaId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken
                }
            });

            const json = await res.json();

            if (json.success) {
                this.mostrarNotificacion('✓ Cambio revertido exitosamente', 'success');
                document.getElementById('modalHistorialUniversal').style.display = 'none';
                location.reload(); // Recargar para mostrar el valor revertido
            } else {
                alert('Error: ' + json.message);
            }
        } catch (e) {
            alert('Error de conexión');
        }
    },

    /**
     * Mostrar detalles completos y prevista
     */
    async mostrarDetalles(modelo, registroId) {
        try {
            const res = await fetch(`/api/detalles?modelo=${modelo}&id=${registroId}`);
            const json = await res.json();

            if (json.success) {
                this.mostrarModalDetalles(json.datos, json.campos_editables, json.historial_reciente, modelo);
            } else {
                alert('Error al cargar detalles: ' + json.message);
            }
        } catch (e) {
            alert('Error de conexión');
        }
    },

    /**
     * Mostrar modal con detalles completos del registro
     */
    mostrarModalDetalles(datos, camposEditables, historialReciente, modelo) {
        const modal = document.getElementById('modalDetallesUniversal');
        if (!modal) {
            this.crearModalDetalles();
            return this.mostrarModalDetalles(datos, camposEditables, historialReciente, modelo);
        }

        const contenido = modal.querySelector('.modal-body');
        const registroId = datos.id;

        // Formatear campos para mostrar
        const camposHTML = camposEditables.map(campo => {
            const valor = datos[campo] !== null && datos[campo] !== undefined ? datos[campo] : '(vacío)';
            const esNumerico = typeof datos[campo] === 'number' || campo.includes('monto') || campo.includes('renta') || campo.includes('iva');
            const valorFormateado = esNumerico && datos[campo] ? `$${parseFloat(datos[campo]).toFixed(2)}` : valor;

            return `
                <div class="campo-detalle" style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; border-bottom: 1px solid #e5e7eb;">
                    <div style="flex: 1;">
                        <strong style="color: #6b7280; font-size: 0.85rem; text-transform: uppercase;">${campo.replace(/_/g, ' ')}</strong>
                        <div class="valor-campo" style="margin-top: 0.25rem; font-size: 1rem; color: #111827;">
                            ${valorFormateado}
                        </div>
                    </div>
                    <button onclick="EdicionUniversal.editarCampoModal('${modelo}', ${registroId}, '${campo}', this)"
                            class="btn-editar-campo" title="Editar este campo">
                        <i class="fas fa-edit"></i>
                    </button>
                </div>
            `;
        }).join('');

        // Formatear historial reciente
        const historialHTML = historialReciente && historialReciente.length > 0 ? `
            <div style="background: #f9fafb; padding: 1rem; margin-top: 1rem; border-radius: 8px;">
                <strong style="color: #374151;"><i class="fas fa-history"></i> CAMBIOS RECIENTES (7 DÍAS)</strong>
                <div style="margin-top: 0.75rem;">
                    ${historialReciente.map(cambio => `
                        <div style="font-size: 0.85rem; padding: 0.5rem 0; border-bottom: 1px solid #e5e7eb;">
                            <strong>${cambio.campo}</strong>:
                            <span style="color: #dc2626;">${cambio.valor_anterior || '(vacío)'}</span> →
                            <span style="color: #059669;">${cambio.valor_nuevo || '(vacío)'}</span>
                            <br>
                            <span style="color: #9ca3af; font-size: 0.8rem;">${cambio.fecha || cambio.created_at}</span>
                        </div>
                    `).join('')}
                </div>
                <button onclick="EdicionUniversal.mostrarHistorial('${modelo}', ${registroId})"
                        style="margin-top: 0.75rem; padding: 0.5rem 1rem; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">
                    <i class="fas fa-history"></i> Ver historial completo (30 días)
                </button>
            </div>
        ` : '<p style="text-align: center; color: #9ca3af; padding: 1rem; margin-top: 1rem;">No hay cambios recientes</p>';

        contenido.innerHTML = `
            <div style="background: #dbeafe; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <strong style="font-size: 1.1rem;">📋 DETALLES COMPLETOS - ${modelo}</strong>
                <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem; color: #1e40af;">ID: ${registroId}</p>
            </div>

            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
                ${camposHTML}
            </div>

            ${historialHTML}

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; justify-content: flex-end;">
                <button onclick="EdicionUniversal.imprimirDetalles('${modelo}', ${registroId})"
                        class="btn-accion-modal" style="background: #10b981;">
                    <i class="fas fa-print"></i> Imprimir
                </button>
                <button onclick="EdicionUniversal.mostrarHistorial('${modelo}', ${registroId})"
                        class="btn-accion-modal" style="background: #3b82f6;">
                    <i class="fas fa-history"></i> Historial
                </button>
                <button onclick="document.getElementById('modalDetallesUniversal').style.display='none'"
                        class="btn-accion-modal" style="background: #6b7280;">
                    <i class="fas fa-times"></i> Cerrar
                </button>
            </div>
        `;

        modal.style.display = 'flex';
    },

    /**
     * Editar campo desde el modal de detalles
     */
    editarCampoModal(modelo, registroId, campo, botonElement) {
        const campoDiv = botonElement.closest('.campo-detalle');
        const valorDiv = campoDiv.querySelector('.valor-campo');
        const valorOriginal = valorDiv.textContent.trim();

        // Crear input de edición
        const input = document.createElement('input');
        input.type = 'text';
        input.value = valorOriginal.replace(/[$,]/g, '');
        input.style.cssText = 'width: 100%; padding: 0.5rem; border: 2px solid #f59e0b; border-radius: 4px; font-size: 1rem;';

        valorDiv.innerHTML = '';
        valorDiv.appendChild(input);
        input.focus();
        input.select();

        // Botones de acción
        const acciones = document.createElement('div');
        acciones.style.cssText = 'display: flex; gap: 0.5rem; margin-top: 0.5rem;';
        acciones.innerHTML = `
            <button class="btn-guardar-inline" title="Guardar">
                <i class="fas fa-check"></i> Guardar
            </button>
            <button class="btn-cancelar-inline" title="Cancelar">
                <i class="fas fa-times"></i> Cancelar
            </button>
        `;
        valorDiv.appendChild(acciones);

        const guardar = async () => {
            const nuevoValor = input.value;
            if (nuevoValor !== valorOriginal.replace(/[$,]/g, '')) {
                try {
                    const res = await fetch('/api/editar-campo', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        },
                        body: JSON.stringify({
                            modelo,
                            id: registroId,
                            campo,
                            valor: nuevoValor
                        })
                    });

                    const json = await res.json();

                    if (json.success) {
                        valorDiv.textContent = nuevoValor;
                        this.mostrarNotificacion('✓ Cambio guardado exitosamente', 'success');
                        // Recargar detalles para mostrar el historial actualizado
                        setTimeout(() => {
                            this.mostrarDetalles(modelo, registroId);
                        }, 1000);
                    } else {
                        this.mostrarNotificacion('❌ Error: ' + json.message, 'error');
                        valorDiv.textContent = valorOriginal;
                    }
                } catch (e) {
                    this.mostrarNotificacion('❌ Error de conexión', 'error');
                    valorDiv.textContent = valorOriginal;
                }
            } else {
                valorDiv.textContent = valorOriginal;
            }
        };

        const cancelar = () => {
            valorDiv.textContent = valorOriginal;
        };

        acciones.querySelector('.btn-guardar-inline').addEventListener('click', guardar);
        acciones.querySelector('.btn-cancelar-inline').addEventListener('click', cancelar);

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') guardar();
            if (e.key === 'Escape') cancelar();
        });
    },

    /**
     * Imprimir detalles del registro
     */
    async imprimirDetalles(modelo, registroId) {
        try {
            const res = await fetch(`/api/detalles?modelo=${modelo}&id=${registroId}`);
            const json = await res.json();

            if (!json.success) {
                alert('Error al cargar datos para imprimir');
                return;
            }

            const datos = json.datos;
            const camposEditables = json.campos_editables;

            // Crear ventana de impresión
            const ventanaImpresion = window.open('', '_blank', 'width=800,height=600');
            ventanaImpresion.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Detalle ${modelo} - ID ${registroId}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 2rem; }
                        h1 { color: #1e40af; border-bottom: 3px solid #dbeafe; padding-bottom: 0.5rem; }
                        .campo { display: flex; padding: 0.75rem; border-bottom: 1px solid #e5e7eb; }
                        .campo-nombre { font-weight: bold; color: #6b7280; min-width: 200px; text-transform: uppercase; }
                        .campo-valor { color: #111827; }
                        .footer { margin-top: 2rem; padding-top: 1rem; border-top: 2px solid #e5e7eb; font-size: 0.9rem; color: #6b7280; }
                        @media print {
                            body { padding: 0; }
                            button { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <h1>📋 ${modelo} - ID ${registroId}</h1>
                    <div class="datos">
                        ${camposEditables.map(campo => {
                            const valor = datos[campo] !== null && datos[campo] !== undefined ? datos[campo] : '(vacío)';
                            const esNumerico = typeof datos[campo] === 'number' || campo.includes('monto') || campo.includes('renta');
                            const valorFormateado = esNumerico && datos[campo] ? `$${parseFloat(datos[campo]).toFixed(2)}` : valor;
                            return `
                                <div class="campo">
                                    <div class="campo-nombre">${campo.replace(/_/g, ' ')}</div>
                                    <div class="campo-valor">${valorFormateado}</div>
                                </div>
                            `;
                        }).join('')}
                    </div>
                    <div class="footer">
                        Generado el ${new Date().toLocaleString('es-MX')} | Sistema Auxiliar Bancos
                    </div>
                    <button onclick="window.print()" style="margin-top: 1rem; padding: 0.75rem 1.5rem; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem;">
                        🖨️ Imprimir
                    </button>
                </body>
                </html>
            `);
            ventanaImpresion.document.close();
        } catch (e) {
            alert('Error al generar vista previa: ' + e.message);
        }
    },

    /**
     * Autocompletar datos de cliente
     */
    async autocompletarCliente(clienteNombre, formulario) {
        try {
            const res = await fetch(`/api/autocompletar-cliente?cliente=${encodeURIComponent(clienteNombre)}`);
            const json = await res.json();

            if (json.success && json.encontrado) {
                // Autocompletar campos del formulario
                const datos = json.datos;

                if (formulario.querySelector('#inputInmueble'))
                    formulario.querySelector('#inputInmueble').value = datos.inmueble_nombre || '';
                if (formulario.querySelector('#inputInterior'))
                    formulario.querySelector('#inputInterior').value = datos.interior || '';
                if (formulario.querySelector('#inputRentaNeto'))
                    formulario.querySelector('#inputRentaNeto').value = datos.renta_neto || '';
                if (formulario.querySelector('#inputRentaTotal'))
                    formulario.querySelector('#inputRentaTotal').value = datos.renta_total || '';

                this.mostrarNotificacion('✓ Datos autocompletados', 'success');
            }
        } catch (e) {
            console.error('Error autocompletando:', e);
        }
    },

    /**
     * Crear modal de historial
     */
    crearModalHistorial() {
        const modal = document.createElement('div');
        modal.id = 'modalHistorialUniversal';
        modal.className = 'modal-overlay';
        modal.style.display = 'none';
        modal.innerHTML = `
            <div class="modal-content" style="max-width: 700px;">
                <div class="modal-header">
                    <h3><i class="fas fa-history"></i> HISTORIAL DE CAMBIOS</h3>
                    <button onclick="document.getElementById('modalHistorialUniversal').style.display='none'" class="btn-close">&times;</button>
                </div>
                <div class="modal-body"></div>
            </div>
        `;
        document.body.appendChild(modal);
    },

    /**
     * Crear modal de detalles completos
     */
    crearModalDetalles() {
        const modal = document.createElement('div');
        modal.id = 'modalDetallesUniversal';
        modal.className = 'modal-overlay';
        modal.style.display = 'none';
        modal.innerHTML = `
            <div class="modal-content" style="max-width: 900px; max-height: 90vh; overflow-y: auto;">
                <div class="modal-header">
                    <h3><i class="fas fa-info-circle"></i> DETALLES COMPLETOS</h3>
                    <button onclick="document.getElementById('modalDetallesUniversal').style.display='none'" class="btn-close">&times;</button>
                </div>
                <div class="modal-body"></div>
            </div>
        `;
        document.body.appendChild(modal);
    },

    /**
     * Mostrar notificación
     */
    mostrarNotificacion(mensaje, tipo = 'info') {
        const notif = document.createElement('div');
        notif.style.cssText = `
            position: fixed; top: 20px; right: 20px; z-index: 10000;
            padding: 1rem 1.5rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            color: white; font-weight: 600; animation: slideIn 0.3s;
        `;
        notif.style.background = tipo === 'success' ? '#10b981' : tipo === 'error' ? '#ef4444' : '#3b82f6';
        notif.textContent = mensaje;
        document.body.appendChild(notif);

        setTimeout(() => {
            notif.style.animation = 'slideOut 0.3s';
            setTimeout(() => notif.remove(), 300);
        }, 3000);
    }
};

// ============================================
// INICIALIZACIÓN
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Hacer editables todas las celdas con clase 'editable'
    document.querySelectorAll('.celda-editable').forEach(celda => {
        const modelo = celda.getAttribute('data-modelo');
        const id = celda.getAttribute('data-id');
        const campo = celda.getAttribute('data-campo');

        celda.style.cursor = 'pointer';
        celda.title = 'Click para editar';

        celda.addEventListener('click', function() {
            if (!this.classList.contains('editando')) {
                EdicionUniversal.hacerEditable(this, modelo, id, campo);
            }
        });
    });
});

// Estilos inline
const styles = document.createElement('style');
styles.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    .btn-guardar-inline, .btn-cancelar-inline, .btn-historial-inline, .btn-revertir-inline {
        padding: 0.4rem 0.8rem;
        border: none;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-guardar-inline {
        background: #10b981;
        color: white;
    }
    .btn-cancelar-inline {
        background: #ef4444;
        color: white;
    }
    .btn-historial-inline {
        background: #3b82f6;
        color: white;
    }
    .btn-revertir-inline {
        background: #f59e0b;
        color: white;
    }
    .btn-guardar-inline:hover, .btn-cancelar-inline:hover,
    .btn-historial-inline:hover, .btn-revertir-inline:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .btn-editar-campo {
        padding: 0.5rem 0.75rem;
        background: #f59e0b;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-editar-campo:hover {
        background: #d97706;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .btn-accion-modal {
        padding: 0.6rem 1.2rem;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-accion-modal:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    }
    .celda-editable:hover {
        background-color: #fef3c7 !important;
        cursor: pointer;
    }
`;
document.head.appendChild(styles);
