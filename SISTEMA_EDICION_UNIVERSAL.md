# 📋 SISTEMA DE EDICIÓN UNIVERSAL CON AUDITORÍA

Sistema completo de edición inline para cualquier tabla del sistema con auditoría de cambios, historial de 30 días y capacidad de reversión.

---

## 🎯 CARACTERÍSTICAS PRINCIPALES

### 1. **Edición Inline**
- Click en cualquier celda marcada como editable
- Input con validación automática (texto o número)
- Botones de guardar, cancelar y ver historial
- Confirmación antes de guardar
- Feedback visual (amarillo al editar, verde al guardar)

### 2. **Auditoría Completa**
- Registro de todos los cambios en tabla `auditoria_cambios`
- Almacena valor anterior y nuevo
- Registra usuario, IP y timestamp
- Retención de 30 días automática

### 3. **Historial de Cambios**
- Ver todos los cambios de los últimos 30 días
- Información detallada de cada modificación
- Capacidad de revertir cualquier cambio

### 4. **Modal de Detalles Completos**
- Vista completa de todos los campos del registro
- Edición inline de cada campo desde el modal
- Historial reciente (7 días) integrado
- Funcionalidad de impresión/preview

### 5. **Autocompletado de Clientes**
- Selección automática de inmueble, interior y montos
- Búsqueda en rentas predeterminadas y registros recientes
- Notificación visual de datos autocompletados

---

## 🔧 COMPONENTES DEL SISTEMA

### **1. Base de Datos**

#### Tabla: `auditoria_cambios`
```sql
id                  - ID único del cambio
modelo              - Nombre del modelo (RentaMes, Movimiento, etc.)
modelo_id           - ID del registro modificado
campo               - Nombre del campo modificado
valor_anterior      - Valor antes del cambio
valor_nuevo         - Valor después del cambio
user_id             - ID del usuario que hizo el cambio
ip_address          - IP del usuario
accion              - Tipo de acción (create, update, delete, revert)
descripcion         - Descripción del cambio
created_at          - Fecha y hora del cambio
updated_at          - Última actualización
```

**Índices:**
- `(modelo, modelo_id)` - Para búsquedas rápidas por registro
- `created_at` - Para limpieza automática de registros antiguos

---

### **2. Backend (Laravel)**

#### **EdicionUniversalController.php**
Ubicación: `app/Http/Controllers/EdicionUniversalController.php`

**Endpoints Disponibles:**

```php
POST   /api/editar-campo              // Editar cualquier campo
GET    /api/historial                 // Obtener historial de cambios
POST   /api/revertir-cambio/{id}      // Revertir un cambio específico
GET    /api/detalles                  // Obtener detalles completos
GET    /api/autocompletar-cliente     // Autocompletar datos de cliente
```

#### **AuditoriaCambio.php**
Ubicación: `app/Models/AuditoriaCambio.php`

**Métodos Estáticos:**
```php
AuditoriaCambio::historial($modelo, $id, $dias)  // Obtener historial
AuditoriaCambio::limpiarAntiguos()               // Limpieza automática
```

---

### **3. Frontend (JavaScript)**

#### **edicion-universal.js**
Ubicación: `public/js/edicion-universal.js`

**Funciones Principales:**

##### **Edición Inline**
```javascript
EdicionUniversal.hacerEditable(celda, modelo, id, campo)
// Convierte una celda en editable con input inline
```

##### **Modal de Detalles**
```javascript
EdicionUniversal.mostrarDetalles(modelo, id)
// Muestra modal con todos los campos del registro
```

##### **Historial**
```javascript
EdicionUniversal.mostrarHistorial(modelo, id)
// Muestra historial de cambios de 30 días
```

##### **Autocompletado**
```javascript
EdicionUniversal.autocompletarCliente(clienteNombre, formulario)
// Autocompleta campos relacionados al cliente
```

##### **Impresión**
```javascript
EdicionUniversal.imprimirDetalles(modelo, id)
// Abre ventana de impresión con detalles del registro
```

---

## 🚀 CÓMO USAR EL SISTEMA

### **1. Hacer una Celda Editable**

En tu vista Blade, marca las celdas con la clase `celda-editable` y los atributos necesarios:

```html
<td class="celda-editable monto-contable"
    data-modelo="RentaMes"
    data-id="{{ $renta->id }}"
    data-campo="renta_total">
    ${{ number_format($renta->renta_total, 2) }}
</td>
```

**Atributos requeridos:**
- `celda-editable` - Clase para activar edición
- `data-modelo` - Nombre del modelo (sin namespace)
- `data-id` - ID del registro
- `data-campo` - Nombre del campo en la base de datos

**Clases opcionales:**
- `monto-contable` - Para valores monetarios (formato $X.XX)
- `numero` - Para valores numéricos

---

### **2. Incluir el Script**

En tu vista Blade, incluye el script de edición universal:

```html
<script src="{{ asset('js/edicion-universal.js') }}"></script>
```

---

### **3. Mostrar Detalles Completos**

Para mostrar el modal con detalles completos de un registro:

```javascript
function verDetalles(id) {
    EdicionUniversal.mostrarDetalles('RentaMes', id);
}
```

```html
<button onclick="verDetalles({{ $renta->id }})">
    Ver Detalles
</button>
```

---

### **4. Autocompletar Cliente**

Para implementar autocompletado al seleccionar un cliente:

```html
<form id="formNuevaRenta">
    <input type="text" id="inputCliente" name="cliente">
    <input type="text" id="inputInmueble" name="inmueble_nombre">
    <input type="text" id="inputInterior" name="interior">
    <input type="number" id="inputRentaNeto" name="renta_neto">
    <input type="number" id="inputRentaTotal" name="renta_total">
</form>

<script>
document.getElementById('inputCliente').addEventListener('change', function() {
    const formulario = document.getElementById('formNuevaRenta');
    EdicionUniversal.autocompletarCliente(this.value, formulario);
});
</script>
```

---

## 📊 EJEMPLO COMPLETO

### **Vista de Tabla con Edición**

```html
<!DOCTYPE html>
<html>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>Cliente</th>
            <th>Inmueble</th>
            <th>Renta Total</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rentas as $renta)
        <tr>
            <td class="celda-editable"
                data-modelo="RentaMes"
                data-id="{{ $renta->id }}"
                data-campo="cliente">
                {{ $renta->cliente }}
            </td>

            <td class="celda-editable"
                data-modelo="RentaMes"
                data-id="{{ $renta->id }}"
                data-campo="inmueble_nombre">
                {{ $renta->inmueble_nombre }}
            </td>

            <td class="celda-editable monto-contable"
                data-modelo="RentaMes"
                data-id="{{ $renta->id }}"
                data-campo="renta_total">
                ${{ number_format($renta->renta_total, 2) }}
            </td>

            <td class="celda-editable"
                data-modelo="RentaMes"
                data-id="{{ $renta->id }}"
                data-campo="estado">
                {{ $renta->estado }}
            </td>

            <td>
                <button onclick="EdicionUniversal.mostrarDetalles('RentaMes', {{ $renta->id }})">
                    <i class="fas fa-eye"></i> Detalles
                </button>
                <button onclick="EdicionUniversal.mostrarHistorial('RentaMes', {{ $renta->id }})">
                    <i class="fas fa-history"></i> Historial
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<script src="{{ asset('js/edicion-universal.js') }}"></script>

</body>
</html>
```

---

## 🔐 SEGURIDAD

### **1. CSRF Protection**
Todos los endpoints POST requieren token CSRF:
```javascript
headers: {
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
}
```

### **2. Validación en Backend**
```php
$validated = $request->validate([
    'modelo' => 'required|string',
    'id' => 'required|integer',
    'campo' => 'required|string',
    'valor' => 'nullable'
]);
```

### **3. Límite de Reversión**
- Solo se pueden revertir cambios de menos de 30 días
- Verificación automática en el backend

---

## 🎨 PERSONALIZACIÓN

### **Estilos de Celdas Editables**

Las celdas editables tienen hover automático:
```css
.celda-editable:hover {
    background-color: #fef3c7 !important;
    cursor: pointer;
}
```

### **Estados Visuales**

- **Editando:** Fondo amarillo (#fef3c7)
- **Guardado:** Fondo verde (#d1fae5) por 2 segundos
- **Error:** Notificación roja

---

## 🧪 TESTING

### **Probar Edición Inline**

1. Acceder a `http://localhost:8006/gestion-rentas`
2. Click en cualquier celda editable
3. Modificar el valor
4. Click en "Guardar" o presionar Enter
5. Confirmar el cambio
6. Verificar feedback visual verde

### **Probar Historial**

1. Click en botón "Historial" o icono de reloj
2. Verificar que se muestren los cambios
3. Click en "Revertir" en un cambio
4. Confirmar la reversión
5. Verificar que el valor se restauró

### **Probar Detalles Completos**

1. Click en botón "Ver Detalles"
2. Verificar que se muestren todos los campos
3. Click en icono de editar junto a un campo
4. Modificar y guardar
5. Verificar que el modal se actualice

### **Probar Impresión**

1. Click en "Ver Detalles"
2. Click en botón "Imprimir"
3. Verificar que se abra ventana con vista previa
4. Click en "Imprimir" para imprimir o guardar PDF

---

## 🐛 TROUBLESHOOTING

### **Las celdas no se vuelven editables**

✅ **Verificar:**
- Que el script `edicion-universal.js` esté incluido
- Que las celdas tengan la clase `celda-editable`
- Que los atributos `data-modelo`, `data-id` y `data-campo` estén presentes
- Que exista el meta tag CSRF en el head

### **Los cambios no se guardan**

✅ **Verificar:**
- Que el endpoint `/api/editar-campo` esté definido en `routes/web.php`
- Que el modelo especificado exista en `app/Models/`
- Que el campo existe en la tabla de la base de datos
- Logs de Laravel: `storage/logs/laravel.log`

### **El historial no se muestra**

✅ **Verificar:**
- Que la tabla `auditoria_cambios` exista (ejecutar migración)
- Que haya cambios registrados en los últimos 30 días
- Consola del navegador para errores JavaScript

---

## 📈 MANTENIMIENTO

### **Limpieza Automática de Auditoría**

Para configurar limpieza automática de registros antiguos, crear un comando Artisan:

```php
// app/Console/Commands/LimpiarAuditoriaAntigua.php
namespace App\Console\Commands;

use App\Models\AuditoriaCambio;
use Illuminate\Console\Command;

class LimpiarAuditoriaAntigua extends Command
{
    protected $signature = 'auditoria:limpiar';
    protected $description = 'Elimina registros de auditoría mayores a 30 días';

    public function handle()
    {
        $eliminados = AuditoriaCambio::limpiarAntiguos();
        $this->info("Se eliminaron {$eliminados} registros antiguos.");
    }
}
```

Programar en `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('auditoria:limpiar')->daily();
}
```

---

## 🔄 EXTENSIÓN A OTROS MODELOS

Para usar el sistema con cualquier otro modelo:

1. **Asegúrate que el modelo exista en `app/Models/`**
2. **Marca las celdas como editables:**
   ```html
   <td class="celda-editable"
       data-modelo="NombreModelo"
       data-id="{{ $registro->id }}"
       data-campo="nombre_campo">
       {{ $registro->nombre_campo }}
   </td>
   ```
3. **Incluye el script:**
   ```html
   <script src="{{ asset('js/edicion-universal.js') }}"></script>
   ```

¡Listo! El sistema es 100% universal y funciona con cualquier modelo.

---

## 📞 SOPORTE

Para reportar bugs o solicitar mejoras, revisar:
- Logs: `storage/logs/laravel.log`
- Consola del navegador (F12)
- Network tab para ver requests AJAX

---

## ✅ CHECKLIST DE IMPLEMENTACIÓN

- [x] Migración `auditoria_cambios` ejecutada
- [x] Modelo `AuditoriaCambio` creado
- [x] Controller `EdicionUniversalController` creado
- [x] Rutas en `web.php` agregadas
- [x] JavaScript `edicion-universal.js` creado
- [x] Script incluido en vista principal
- [x] Celdas marcadas como editables
- [x] CSRF token en meta tag
- [x] Servidor de desarrollo corriendo

---

## 🎉 RESULTADO FINAL

Sistema completo de edición universal que permite:

✅ Editar cualquier dato con un click
✅ Historial completo de cambios (30 días)
✅ Reversión de cambios con un click
✅ Autocompletado inteligente de clientes
✅ Vista detallada con impresión
✅ Auditoría completa de todas las modificaciones
✅ Funciona con CUALQUIER modelo del sistema
✅ Interfaz intuitiva y feedback visual
✅ 100% responsive y accesible

---

**Versión:** 1.0.0
**Fecha:** 2025-10-17
**Autor:** Sistema Auxiliar Bancos
