# 📝 Sistema Global de Edición Inline

## 🎯 Descripción

Sistema universal de edición inline que permite editar cualquier dato en cualquier parte del sistema con un simple click, mostrar iconos de edición al hacer hover, y agregar rápidamente categorías, clases, clientes, etc.

## ✨ Características Principales

### 1. **Edición Inline Universal**
- Click en cualquier campo para editarlo directamente
- Icono de editar (✎) aparece al pasar el cursor
- Soporta múltiples tipos de datos:
  - Texto simple
  - Textarea (múltiples líneas)
  - Números
  - Fechas
  - Selectores (dropdowns)

### 2. **Quick Add (Agregar Rápido)**
- Botón **+** junto a selectores y campos
- Modal elegante para agregar nuevos items
- Recarga automática después de agregar

### 3. **Borrado con Confirmación**
- Modal de confirmación de seguridad
- Requiere escribir "BORRAR" para confirmar
- Funciona para borrado simple y masivo

### 4. **Vista Previa**
- Modal con todos los detalles del registro
- Formateado elegante y fácil de leer

## 🚀 Cómo Usar

### Hacer un Campo Editable

#### Opción 1: Clase CSS (Recomendada)
```html
<td class="editable-field"
    data-field="beneficiario"
    data-type="text"
    data-callback="saveMovimientoField">
    {{ $movimiento->beneficiario }}
</td>
```

#### Opción 2: Con onclick
```html
<td class="editable-cell"
    data-field="monto"
    data-type="number"
    onclick="makeEditable(this, saveMovimientoField)">
    ${{ number_format($monto, 2) }}
</td>
```

### Tipos de Datos Soportados

| Tipo | data-type | Descripción |
|------|-----------|-------------|
| Texto | `text` | Campo de texto simple |
| Textarea | `textarea` | Texto multilínea |
| Número | `number` | Números con decimales |
| Fecha | `date` | Selector de fecha |
| Select | `select` | Dropdown con opciones |

### Ejemplo con Select

```html
<td class="editable-field"
    data-field="categoria"
    data-type="select"
    data-options='[
        {"value": "administrativo", "label": "Administrativo"},
        {"value": "operativo", "label": "Operativo"},
        {"value": "financiero", "label": "Financiero"}
    ]'
    data-callback="saveField">
    {{ $registro->categoria }}
</td>
```

### Crear Función de Guardar (Callback)

```javascript
function saveMovimientoField(id, field, value) {
    return fetch(`/movimientos/${id}/update-field`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ field, value })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            return { success: true, display_value: data.display_value || value };
        } else {
            throw new Error(data.message || 'Error al guardar');
        }
    });
}
```

## 🎨 Quick Add (Agregar Rápido)

### Agregar Botón + a un Select

```javascript
// En el script de tu página
document.addEventListener('DOMContentLoaded', function() {
    addQuickAddButton('categoria-select', {
        type: 'categoria',
        label: 'Categoría',
        onAdd: (nombre) => {
            return fetch('/api/categorias', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ nombre })
            }).then(response => response.json());
        }
    });
});
```

### Quick Add Manual

```javascript
// Llamar el modal manualmente
quickAdd({
    type: 'cliente',
    label: 'Cliente',
    onAdd: (nombre) => {
        return fetch('/api/clientes', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ nombre })
        }).then(response => response.json());
    }
});
```

## 🗑️ Borrado con Confirmación

```javascript
confirmDelete({
    id: 123,
    type: 'movimiento',
    name: 'Pago de renta - Enero 2025',
    onConfirm: () => {
        return fetch(`/movimientos/123`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(response => response.json());
    }
});
```

### Borrado Masivo

```javascript
confirmDelete({
    id: [123, 456, 789],  // Array de IDs
    type: 'movimiento',
    name: 'movimientos',
    onConfirm: () => {
        const deletePromises = ids.map(id =>
            fetch(`/movimientos/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).then(response => response.json())
        );
        return Promise.all(deletePromises);
    }
});
```

## 👁️ Vista Previa

```javascript
showPreview({
    'Fecha': '15/01/2025',
    'Cuenta': 'BBVA - 0123456789',
    'Beneficiario': 'Juan Pérez',
    'Concepto': 'Pago de renta',
    'Monto': '$15,000.00',
    'Tipo': 'Egreso'
}, 'Detalle del Movimiento');
```

## 🎯 Funciones Utilitarias

### Notificaciones

```javascript
showNotification('Guardado exitosamente', 'success');
showNotification('Error al guardar', 'error');
showNotification('Advertencia: Revisa los datos', 'warning');
showNotification('Información importante', 'info');
```

### Loading

```javascript
showLoading('Guardando cambios...');
// ... tu operación async
hideLoading();
```

## 📋 Ejemplo Completo: Tabla Editable

```blade.php
<table class="modern-table">
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Beneficiario</th>
            <th>Concepto</th>
            <th>Monto</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($movimientos as $movimiento)
            <tr data-id="{{ $movimiento->id }}">
                <td class="editable-field"
                    data-field="fecha_movimiento"
                    data-type="date"
                    data-callback="saveMovimientoField">
                    {{ $movimiento->fecha_movimiento->format('d/m/Y') }}
                </td>

                <td class="editable-field"
                    data-field="beneficiario"
                    data-type="text"
                    data-callback="saveMovimientoField">
                    {{ $movimiento->beneficiario }}
                </td>

                <td class="editable-field"
                    data-field="concepto"
                    data-type="textarea"
                    data-callback="saveMovimientoField">
                    {{ $movimiento->concepto }}
                </td>

                <td class="editable-field"
                    data-field="monto"
                    data-type="number"
                    data-callback="saveMovimientoField">
                    ${{ number_format($movimiento->monto, 2) }}
                </td>

                <td>
                    <button onclick='showPreview(@json($movimiento), "Detalle")'>
                        <i class="fas fa-eye"></i>
                    </button>
                    <button onclick="confirmDelete({id: {{ $movimiento->id }}, type: 'movimiento', name: '{{ $movimiento->concepto }}', onConfirm: deleteMovimiento})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@push('scripts')
<script>
    function saveMovimientoField(id, field, value) {
        return fetch(`/movimientos/${id}/update-field`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ field, value })
        }).then(response => response.json());
    }

    function deleteMovimiento(id) {
        return fetch(`/movimientos/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(response => response.json());
    }
</script>
@endpush
```

## 🎨 Clases CSS Disponibles

| Clase | Propósito |
|-------|-----------|
| `.editable-field` | Campo editable con icono automático |
| `.editable-cell` | Celda de tabla editable |
| `.quick-add-wrapper` | Contenedor para input + botón |
| `.quick-add-btn` | Botón de agregar rápido |
| `.editable-indicator` | Indicador visual de edición |

## 🔧 Configuración del Backend

### Ruta para Update Field

```php
Route::post('/movimientos/{id}/update-field', [MovimientoController::class, 'updateField']);
```

### Controller Method

```php
public function updateField(Request $request, $id)
{
    $request->validate([
        'field' => 'required|string',
        'value' => 'nullable'
    ]);

    $movimiento = Movimiento::findOrFail($id);
    $field = $request->field;
    $value = $request->value;

    // Validar campo permitido
    if (!in_array($field, ['beneficiario', 'concepto', 'monto', /* ... */])) {
        return response()->json([
            'success' => false,
            'message' => 'Campo no permitido'
        ], 403);
    }

    $movimiento->$field = $value;
    $movimiento->save();

    return response()->json([
        'success' => true,
        'message' => 'Campo actualizado',
        'display_value' => $value
    ]);
}
```

## 📦 Archivos del Sistema

- `/public/js/table-actions.js` - Librería principal
- `/resources/views/layouts/app-gray.blade.php` - Estilos globales (CSS)
- Este documento - Documentación de uso

## 💡 Tips y Mejores Prácticas

1. **Siempre** proporciona un `data-callback` válido
2. **Valida** en el backend todos los campos editables
3. **Usa** tipos de datos apropiados (`text`, `number`, `date`, etc.)
4. **Incluye** un mensaje de éxito/error en las respuestas del servidor
5. **Protege** con CSRF token todas las peticiones
6. **Limita** los campos editables solo a los necesarios

## 🚨 Seguridad

- ✅ Siempre valida en el servidor
- ✅ Usa CSRF protection
- ✅ Limita campos editables con whitelist
- ✅ Sanitiza inputs antes de guardar
- ✅ Verifica permisos del usuario

## 📞 Soporte

Para más información sobre cómo implementar este sistema en nuevos módulos, consulta los ejemplos en:
- `/resources/views/auxiliar/index-gray.blade.php`
- `/resources/views/movimientos/create-gray.blade.php`

---

**Sistema desarrollado para facilitar la edición en cualquier parte del sistema** ✨
