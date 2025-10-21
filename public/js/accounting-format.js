/**
 * SISTEMA GLOBAL DE FORMATO CONTABLE
 *
 * Este archivo proporciona funciones globales para formatear números
 * con el formato contable (negativos entre paréntesis en lugar de signo menos)
 *
 * Uso:
 * - formatearNumeroContable(numero) - Convierte número a formato contable
 * - limpiarFormatoContable(valor) - Convierte formato contable de vuelta a número
 * - aplicarFormatoContableInputs() - Aplica formato a todos los inputs con clase .accounting-format
 */

(function() {
    'use strict';

    /**
     * Formatea un número al formato contable (negativos entre paréntesis)
     *
     * @param {number|string} numero - El número a formatear
     * @param {number} decimales - Cantidad de decimales (por defecto 2)
     * @returns {string} - Número formateado
     *
     * Ejemplos:
     *   formatearNumeroContable(1234.56)    => "1,234.56"
     *   formatearNumeroContable(-1234.56)   => "(1,234.56)"
     *   formatearNumeroContable(0)          => "0.00"
     */
    window.formatearNumeroContable = function(numero, decimales = 2) {
        // Manejar valores vacíos o inválidos
        if (numero === null || numero === undefined || numero === '') {
            return '';
        }

        const num = parseFloat(numero);

        if (isNaN(num)) {
            return '';
        }

        // Obtener valor absoluto
        const absValue = Math.abs(num);

        // Formatear con separadores de miles y decimales
        const formatted = absValue.toLocaleString('en-US', {
            minimumFractionDigits: decimales,
            maximumFractionDigits: decimales
        });

        // Si es negativo, envolver en paréntesis
        return num < 0 ? `(${formatted})` : formatted;
    };

    /**
     * Convierte un valor en formato contable de vuelta a número
     *
     * @param {string} valor - El valor en formato contable
     * @returns {number} - Número limpio
     *
     * Ejemplos:
     *   limpiarFormatoContable("1,234.56")    => 1234.56
     *   limpiarFormatoContable("(1,234.56)")  => -1234.56
     *   limpiarFormatoContable("$1,234.56")   => 1234.56
     *   limpiarFormatoContable("$(1,234.56)") => -1234.56
     */
    window.limpiarFormatoContable = function(valor) {
        if (valor === null || valor === undefined || valor === '') {
            return 0;
        }

        let valorStr = String(valor).trim();

        // Detectar si es negativo (empieza con ( y termina con ))
        const esNegativo = valorStr.startsWith('(') && valorStr.endsWith(')');

        // Limpiar todos los caracteres especiales: $, comas, paréntesis
        valorStr = valorStr.replace(/[\$,()]/g, '').trim();

        // Convertir a número
        const numero = parseFloat(valorStr) || 0;

        // Aplicar signo negativo si corresponde
        return esNegativo ? -numero : numero;
    };

    /**
     * Aplica formato contable automáticamente a inputs con clase .accounting-format
     *
     * Uso en HTML:
     * <input type="text" class="accounting-format" data-decimals="2">
     */
    window.aplicarFormatoContableInputs = function() {
        const inputs = document.querySelectorAll('.accounting-format');

        inputs.forEach(input => {
            // Obtener decimales del atributo data o usar 2 por defecto
            const decimales = parseInt(input.dataset.decimals) || 2;

            // Formatear valor inicial si existe
            if (input.value) {
                const valorInicial = limpiarFormatoContable(input.value);
                input.value = formatearNumeroContable(valorInicial, decimales);
            }

            // Al enfocar: limpiar formato para editar
            input.addEventListener('focus', function() {
                const valorLimpio = limpiarFormatoContable(this.value);
                if (valorLimpio !== 0) {
                    this.value = valorLimpio;
                } else {
                    this.value = '';
                }
            });

            // Al perder foco: aplicar formato
            input.addEventListener('blur', function() {
                const valorLimpio = limpiarFormatoContable(this.value);
                this.value = formatearNumeroContable(valorLimpio, decimales);

                // Disparar evento de cambio para cualquier listener
                this.dispatchEvent(new Event('change', { bubbles: true }));
            });

            // Validar solo números, punto decimal, paréntesis y signo menos
            input.addEventListener('keypress', function(e) {
                const char = e.key;
                const currentValue = this.value;

                // Permitir: backspace, delete, tab, escape, enter
                if ([8, 9, 27, 13, 46].includes(e.keyCode) ||
                    // Permitir: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
                    (e.keyCode === 65 && e.ctrlKey === true) ||
                    (e.keyCode === 67 && e.ctrlKey === true) ||
                    (e.keyCode === 86 && e.ctrlKey === true) ||
                    (e.keyCode === 88 && e.ctrlKey === true)) {
                    return;
                }

                // Permitir solo números, punto decimal, paréntesis y signo menos
                if (!/[\d\.\-\(\)]/.test(char)) {
                    e.preventDefault();
                }

                // Solo un punto decimal permitido
                if (char === '.' && currentValue.includes('.')) {
                    e.preventDefault();
                }
            });
        });
    };

    /**
     * Formatea una celda de tabla con formato contable
     *
     * @param {HTMLElement} celda - La celda a formatear
     * @param {number} decimales - Cantidad de decimales
     */
    window.formatearCeldaContable = function(celda, decimales = 2) {
        const valor = limpiarFormatoContable(celda.textContent);
        celda.textContent = formatearNumeroContable(valor, decimales);

        // Agregar clase para styling si es negativo
        if (valor < 0) {
            celda.classList.add('valor-negativo');
        } else {
            celda.classList.remove('valor-negativo');
        }
    };

    /**
     * Formatea todas las celdas con clase .accounting-cell
     */
    window.formatearCeldasContables = function() {
        const celdas = document.querySelectorAll('.accounting-cell');

        celdas.forEach(celda => {
            const decimales = parseInt(celda.dataset.decimals) || 2;
            formatearCeldaContable(celda, decimales);
        });
    };

    /**
     * Helper para formatear con signo de dólar
     *
     * @param {number} numero - El número a formatear
     * @param {number} decimales - Cantidad de decimales
     * @returns {string} - Número formateado con $
     */
    window.formatearDineroContable = function(numero, decimales = 2) {
        const formatted = formatearNumeroContable(numero, decimales);

        if (formatted.startsWith('(')) {
            // Si es negativo: $(1,234.56)
            return '$' + formatted;
        } else {
            // Si es positivo: $1,234.56
            return '$' + formatted;
        }
    };

    /**
     * Inicialización automática al cargar el DOM
     */
    document.addEventListener('DOMContentLoaded', function() {
        // Aplicar formato a todos los inputs con clase .accounting-format
        aplicarFormatoContableInputs();

        // Aplicar formato a todas las celdas con clase .accounting-cell
        formatearCeldasContables();

        console.log('✅ Sistema global de formato contable inicializado');
    });

    /**
     * También inicializar cuando se agreguen elementos dinámicamente
     * (útil para contenido cargado con AJAX)
     */
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes.length > 0) {
                // Re-aplicar formato a nuevos inputs
                aplicarFormatoContableInputs();
                formatearCeldasContables();
            }
        });
    });

    // Observar cambios en el body
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

    console.log('📊 accounting-format.js cargado - Funciones globales disponibles');
})();
