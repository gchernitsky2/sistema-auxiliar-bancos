# Guía de Implementación - Sistemas de Tablas y Menús

## 📦 Componentes Creados

Se han creado los siguientes componentes reutilizables:

### 1. Sistema de Resize de Columnas (`table-resize.js` + `table-resize.css`)
Permite redimensionar columnas arrastrando, ajuste automático y controles de texto.

### 2. Menú de Acciones para Reportes (`report-actions-menu.js` + `report-actions-menu.css`)
Menú flotante estilo iPhone con opciones para imprimir, exportar, enviar por email, etc.

### 3. Modal Flotante y Movible (`floating-modal.js` + `floating-modal.css`)
Sistema de modales arrastrables para formularios y contenido dinámico.

---

## 🚀 Implementación Rápida

### Paso 1: Incluir los archivos en tu vista Blade

Agrega estos tags en el `<head>` de tu vista o en el layout principal:

```html
<!-- CSS -->
<link rel="stylesheet" href="{{ asset('css/table-resize.css') }}">
<link rel="stylesheet" href="{{ asset('css/report-actions-menu.css') }}">
<link rel="stylesheet" href="{{ asset('css/floating-modal.css') }}">

<!-- JavaScript -->
<script src="{{ asset('js/table-resize.js') }}"></script>
<script src="{{ asset('js/report-actions-menu.js') }}"></script>
<script src="{{ asset('js/floating-modal.js') }}"></script>
```

---

## 📊 Aplicar Sistema de Resize a una Tabla

### Ejemplo: Tabla de Rentas Generadas

```html
<!-- 1. Agregar ID a tu tabla -->
<table id="miTabla" class="color-scheme-blue">
    <thead>
        <tr>
            <th class="columna-fecha">Fecha</th>
            <th class="columna-cliente">Cliente</th>
            <th class="columna-monto">Monto</th>
        </tr>
    </thead>
    <tbody>
        <!-- Tus filas aquí -->
    </tbody>
</table>

<!-- 2. Agregar controles ANTES de la tabla -->
<div id="controlesTabla"></div>

<script>
// 3. Inicializar el sistema al cargar la página
window.addEventListener('DOMContentLoaded', () => {
    // Crear controles
    const controlesHTML = crearControlesTabla({
        mostrarVisibilidad: true,
        mostrarAjuste: true,
        mostrarTexto: true,
        columnas: [
            { id: 'fecha', label: 'Fecha' },
            { id: 'cliente', label: 'Cliente' },
            { id: 'monto', label: 'Monto' }
        ]
    });

    // Insertar controles
    document.getElementById('controlesTabla').innerHTML = controlesHTML;

    // Inicializar sistema de resize
    window.tableResize = new TableResizeSystem('miTabla', {
        minWidth: 50,
        maxWidth: 600
    });

    // Opcional: Aplicar ajuste automático al inicio
    setTimeout(() => {
        window.tableResize.ajustarAutomaticamente();
    }, 500);
});
</script>
```

### Importante: Clases CSS para las Columnas

Para que funcione el mostrar/ocultar columnas, agrega clase `.columna-NOMBRE` a cada `<th>` y `<td>`:

```html
<th class="columna-cliente">Cliente</th>
<td class="columna-cliente">Juan Pérez</td>
```

---

## 🎨 Esquemas de Color para Tablas

Agrega una de estas clases a tu `<table>`:

- `color-scheme-blue` - Azul (recomendado para la mayoría)
- `color-scheme-green` - Verde
- `color-scheme-purple` - Púrpura
- `color-scheme-orange` - Naranja
- `color-scheme-gray` - Gris
- `color-scheme-pink` - Rosa

```html
<table id="miTabla" class="color-scheme-blue">
```

---

## 📱 Menú de Acciones para Reportes

### Implementación Básica

```html
<script>
// Inicializar al cargar la página
window.addEventListener('DOMContentLoaded', () => {
    // Crear menú de acciones
    window.reportMenu = initReportActionsMenu({
        position: 'top-right', // top-right, top-left, bottom-right, bottom-left
        includeExportOptions: true,
        includeShareOptions: true,
        customActions: [
            {
                icon: 'fas fa-file-excel',
                label: 'Exportar a Excel',
                onclick: 'exportarExcel()'
            },
            {
                icon: 'fas fa-sync',
                label: 'Actualizar Datos',
                onclick: 'actualizarDatos()'
            }
        ]
    });
});
</script>
```

### Funciones Incluidas en el Menú

El menú incluye estas acciones por defecto:

- **Imprimir** - `window.print()`
- **Descargar PDF** - Placeholder para implementar
- **Descargar Excel** - Placeholder para implementar
- **Enviar por Email** - Abre cliente de email
- **Enviar por AirDrop** - Usa `navigator.share()` (solo Safari/iOS)
- **Subir a la nube** - Modal con opciones: OneDrive, Google Drive, Dropbox, iCloud

---

## 💬 Modal Flotante para "Generar Rentas"

### Crear Botón Flotante en la Vista

```html
<!-- Botón flotante para abrir modal -->
<button class="floating-action-button"
        data-tooltip="Generar Rentas"
        onclick="abrirModalGenerarRentas()">
    <i class="fas fa-magic"></i>
</button>

<script>
function abrirModalGenerarRentas() {
    crearModalGenerarRentas();
}

// Función que se llama desde el modal
async function generarRentasDesdeModal(mes, anio) {
    // Tu lógica existente de generarRentas()
    try {
        const response = await fetch('/rentas/generar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ mes, anio })
        });

        const data = await response.json();

        if (data.success) {
            alert(`✅ ${data.message}`);
            // Recargar datos si es necesario
            location.reload();
        } else {
            alert(`❌ Error: ${data.message}`);
        }
    } catch (error) {
        alert('❌ Error al generar rentas: ' + error.message);
    }
}
</script>
```

### Crear Modal Personalizado

```javascript
const miModal = new FloatingModal({
    id: 'miModalCustom',
    title: 'Mi Formulario',
    content: `
        <div style="padding: 1.5rem;">
            <label>Campo 1:</label>
            <input type="text" id="campo1" style="width: 100%; padding: 0.5rem; margin-bottom: 1rem;">

            <label>Campo 2:</label>
            <select id="campo2" style="width: 100%; padding: 0.5rem;">
                <option value="1">Opción 1</option>
                <option value="2">Opción 2</option>
            </select>
        </div>
    `,
    width: '500px',
    startPosition: { x: 200, y: 100 },
    buttons: [
        {
            label: 'Cancelar',
            className: 'btn-secondary',
            onClick: function() {
                miModal.close();
            }
        },
        {
            label: 'Guardar',
            className: 'btn-primary',
            onClick: function() {
                const campo1 = document.getElementById('campo1').value;
                const campo2 = document.getElementById('campo2').value;

                // Tu lógica aquí
                console.log({ campo1, campo2 });

                miModal.close();
            }
        }
    ]
});
```

---

## 📋 Tablas que Necesitan Implementación

Aplica el sistema de resize y menú de acciones a estas vistas:

### Pestaña Rentas:
- [x] **Rentas Generadas** (`/resources/views/rentas/generadas.blade.php`)
- [ ] **Rentas Generadas del Año** (`/resources/views/rentas/generadas-vista.blade.php`)
- [ ] **Rentas Cobradas** (buscar archivo)
- [ ] **Estado de Cuenta** (`/resources/views/rentas/estado-cuenta.blade.php`)

### Pestaña Reportes:
- [ ] **Movimientos** (`/resources/views/reportes/index-gray.blade.php`)
- [ ] **Honorarios por Administración** (`/resources/views/reportes/honorarios-administracion.blade.php`)
- [ ] **Dashboard Reportes** (buscar archivo)
- [x] **Liquidaciones** (`/resources/views/reportes/liquidaciones.blade.php`) - YA TIENE EL SISTEMA
- [ ] **Préstamo Socios** (`/resources/views/reportes/prestamo-socios.blade.php`)

### Otras:
- [ ] **Movimientos Eliminados** (buscar archivo)
- [ ] **Rentas Pagadas** (buscar archivo)

---

## 🎯 Checklist de Implementación por Tabla

Para cada tabla, sigue estos pasos:

### ✅ Paso 1: Preparar la estructura HTML
- [ ] Agregar ID único a la tabla: `<table id="miTabla">`
- [ ] Agregar clases `.columna-NOMBRE` a todos los `<th>` y `<td>`
- [ ] Agregar esquema de color: `class="color-scheme-blue"`

### ✅ Paso 2: Incluir archivos CSS y JS
```html
<link rel="stylesheet" href="{{ asset('css/table-resize.css') }}">
<link rel="stylesheet" href="{{ asset('css/report-actions-menu.css') }}">
<script src="{{ asset('js/table-resize.js') }}"></script>
<script src="{{ asset('js/report-actions-menu.js') }}"></script>
```

### ✅ Paso 3: Agregar controles de tabla
```html
<div id="controlesTabla"></div>
```

### ✅ Paso 4: Inicializar JavaScript
```javascript
window.addEventListener('DOMContentLoaded', () => {
    // 1. Crear controles
    document.getElementById('controlesTabla').innerHTML = crearControlesTabla({
        columnas: [
            { id: 'col1', label: 'Columna 1' },
            { id: 'col2', label: 'Columna 2' }
        ]
    });

    // 2. Inicializar resize
    window.tableResize = new TableResizeSystem('miTabla');

    // 3. Inicializar menú de acciones
    window.reportMenu = initReportActionsMenu();
});
```

---

## 🎨 Personalización de Estilos

### Cambiar colores del menú de acciones
```css
.report-actions-button {
    background: linear-gradient(135deg, #10b981, #059669); /* Verde */
}
```

### Cambiar tamaño del modal
```javascript
const modal = new FloatingModal({
    width: '800px',
    height: '600px',
    maxHeight: '90vh'
});
```

---

## 🐛 Solución de Problemas Comunes

### La tabla no se redimensiona
- Verifica que la tabla tenga un ID único
- Asegúrate de que `table-resize.js` esté cargado
- Revisa la consola del navegador para errores

### Las columnas no se ocultan/muestran
- Verifica que todos los `<th>` y `<td>` tengan la clase `.columna-NOMBRE`
- El nombre debe coincidir exactamente con el `id` en el array de columnas

### El menú de acciones no aparece
- Verifica que `report-actions-menu.js` y su CSS estén cargados
- Asegúrate de llamar `initReportActionsMenu()` después de que el DOM esté listo

---

## 📞 Notas Finales

1. **Todos los archivos están en `/public/`:**
   - `/public/js/table-resize.js`
   - `/public/js/report-actions-menu.js`
   - `/public/js/floating-modal.js`
   - `/public/css/table-resize.css`
   - `/public/css/report-actions-menu.css`
   - `/public/css/floating-modal.css`

2. **Los componentes son independientes** - Puedes usar solo el que necesites

3. **Todos los estilos usan variables CSS** para facilitar la personalización

4. **Compatible con** todas las versiones modernas de navegadores (Chrome, Firefox, Safari, Edge)

---

## 🚀 Ejemplo Completo

Ver el archivo `/resources/views/reportes/liquidaciones.blade.php` para un ejemplo completo funcionando.

---

**Creado:** 2025
**Versión:** 1.0
**Autor:** Sistema Auxiliar Bancos
