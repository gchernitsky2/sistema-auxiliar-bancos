# 🏠 Funcionalidad: Cobro de Renta Automático

## 📋 Descripción

Se ha implementado un sistema automático que **marca como pagados los adeudos de renta** cuando se registra un cobro de renta en el auxiliar bancario.

---

## ✨ Cómo Funciona

### Flujo Automático

1. **Usuario registra un movimiento en el auxiliar** con las siguientes características:
   - Tipo de operación: **Ingreso** (abono)
   - Campo `es_renta`: **Marcado como true** ✓

2. **El sistema automáticamente**:
   - Busca el adeudo de renta correspondiente
   - Marca el adeudo como **"pagado"**
   - Registra la fecha de pago
   - Agrega nota con referencia al movimiento
   - Aparece en el reporte de adeudos como **PAGADO** ✅

---

## 🔍 Criterios de Búsqueda del Adeudo

El sistema utiliza **3 estrategias** para encontrar el adeudo correcto (en orden de prioridad):

### Estrategia 1: Por Propiedad/Inquilino + Mes/Año
Si el movimiento tiene información de:
- `inmueble` o `cliente`
- `mes_renta` y `ano_renta`

Busca:
- Adeudo de tipo "renta"
- Que pertenezca a la propiedad o inquilino especificado
- Del mes y año indicados
- Con estado: pendiente, vencido o parcial

### Estrategia 2: Por Mes/Año + Monto
Si no se especificó inmueble o no se encontró en la estrategia 1:

Busca:
- Adeudo de tipo "renta"
- Del mes y año especificados (o mes actual si no se especificó)
- Cuyo monto esté dentro del ±5% del monto del movimiento
- Con estado: pendiente, vencido o parcial

### Estrategia 3: Por Monto (Adeudo más antiguo)
Si no se encontró con las estrategias anteriores:

Busca:
- Adeudo de tipo "renta" más antiguo
- Cuyo monto esté dentro del ±5% del monto del movimiento
- Con estado: pendiente, vencido o parcial
- Ordenado por fecha de vencimiento (el más antiguo primero)

---

## 📝 Ejemplo de Uso

### Caso 1: Cobro con todos los datos
```
Movimiento Registrado:
- Tipo: Ingreso
- Monto: $10,000.00
- es_renta: ✓ (true)
- inmueble: "Casa Insurgentes"
- mes_renta: 10 (Octubre)
- ano_renta: 2025

Resultado:
✅ Busca adeudo de renta de "Casa Insurgentes" de Octubre 2025
✅ Lo marca como pagado con fecha del movimiento
✅ Aparece en reporte de adeudos como PAGADO
```

### Caso 2: Cobro sin especificar mes/año
```
Movimiento Registrado:
- Tipo: Ingreso
- Monto: $8,500.00
- es_renta: ✓ (true)
- inmueble: "Depto 301"

Resultado:
✅ Usa mes y año actual automáticamente
✅ Busca adeudo del mes actual
✅ Lo marca como pagado
```

### Caso 3: Cobro solo con monto
```
Movimiento Registrado:
- Tipo: Ingreso
- Monto: $12,000.00
- es_renta: ✓ (true)

Resultado:
✅ Busca adeudo del mes actual con monto cercano a $12,000
✅ Tolerancia del 5% ($11,400 - $12,600)
✅ Si hay varios, toma el más antiguo
✅ Lo marca como pagado
```

---

## 🎯 Campos del Movimiento Utilizados

### Campos Requeridos
- `es_renta`: **true** (obligatorio para activar el proceso)
- `tipo_operacion`: **"ingreso"** (obligatorio)
- `monto`: Monto del cobro

### Campos Opcionales (mejoran precisión)
- `mes_renta`: Mes de la renta (1-12)
- `ano_renta`: Año de la renta (2025)
- `inmueble`: Nombre de la propiedad
- `cliente`: Nombre del inquilino (alternativa a inmueble)

---

## 📊 Actualización del Adeudo

Cuando se encuentra y procesa un adeudo, se actualiza:

### Campos Actualizados
```php
$adeudo->estado = 'pagado';  // Marca como pagado
$adeudo->fecha_pago = [fecha del movimiento];  // Registra cuándo se pagó
$adeudo->notas = "Pagado automáticamente desde movimiento #123 el 20/10/2025 19:30";
```

### Resultado en Reportes
El adeudo aparecerá:
- ✅ Estado: **PAGADO** (verde)
- ✅ Fecha de pago registrada
- ✅ Nota con referencia al movimiento
- ✅ Visible en historial de pagos

---

## 🔔 Logs y Seguimiento

### Registro Exitoso
```
LOG INFO: "Adeudo de renta marcado como pagado automáticamente"
Datos:
- adeudo_id: 45
- movimiento_id: 789
- monto: $10,000.00
- mes: 10
- ano: 2025
```

### No se Encuentra Adeudo
```
LOG WARNING: "No se encontró adeudo de renta para marcar como pagado"
Datos:
- movimiento_id: 789
- monto: $10,000.00
- mes: 10
- ano: 2025
- inmueble: "Casa Insurgentes"
```

### Error en el Proceso
```
LOG ERROR: "Error al procesar cobro de renta automático"
Detalles del error y stack trace
```

---

## ⚙️ Configuración

### No Requiere Configuración Manual
La funcionalidad se activa **automáticamente** cuando:
1. Se crea un movimiento nuevo
2. El campo `es_renta` está marcado como `true`
3. El tipo de operación es `ingreso`

### Tolerancia de Monto
- **Rango**: ±5% del monto del movimiento
- **Ejemplo**: Movimiento de $10,000
  - Busca adeudos entre $9,500 y $10,500

---

## 🛠️ Código Implementado

### Ubicación
`app/Http/Controllers/MovimientoController.php`

### Método Principal
```php
private function procesarCobroRenta($movimiento, $validated)
```

### Invocación
Se llama automáticamente en el método `store()` después de crear el movimiento:
```php
if ($validated['es_renta'] && $tipoOperacion === 'ingreso') {
    $this->procesarCobroRenta($movimiento, $validated);
}
```

---

## ✅ Ventajas del Sistema

1. **Automatización Total**
   - No requiere marcar manualmente los adeudos
   - Se procesa en tiempo real

2. **Inteligente**
   - Múltiples estrategias de búsqueda
   - Tolerancia en montos
   - Prioriza información más específica

3. **Auditable**
   - Registra fecha exacta de pago
   - Agrega notas con referencia
   - Logs completos de cada operación

4. **Seguro**
   - Solo marca como pagado si encuentra coincidencia
   - No modifica adeudos ya pagados
   - Maneja errores sin afectar el registro del movimiento

5. **Flexible**
   - Funciona con datos completos o parciales
   - Adaptable a diferentes casos de uso
   - No requiere formato estricto

---

## 📱 Interfaz de Usuario

### Registro de Movimiento
Al registrar un cobro de renta en `/movimientos/create`:

1. Marcar checkbox **"Es Renta"** ✓
2. Seleccionar tipo: **Ingreso**
3. Ingresar monto
4. (Opcional) Especificar mes, año, inmueble
5. **Guardar**

### Resultado Inmediato
- ✅ Movimiento guardado en auxiliar
- ✅ Adeudo marcado como pagado (si se encontró)
- ✅ Visible en reporte de adeudos

---

## 🔄 Integración con Otros Módulos

### Con Módulo de Adeudos
- ✅ Actualiza estado automáticamente
- ✅ Registra fecha de pago
- ✅ Mantiene historial

### Con Reportes
- ✅ El adeudo aparece como PAGADO
- ✅ Se incluye en estadísticas de cobros
- ✅ Mejora métricas de morosidad

### Con Sistema de Rentas
- ✅ Compatible con configuración de rentas
- ✅ Respeta relaciones con propiedades
- ✅ Integra con inquilinos

---

## 🎓 Casos de Uso Reales

### Caso A: Pago Mensual Regular
```
Movimiento: Ingreso de $15,000 - Casa Principal - Octubre 2025
→ Marca adeudo de renta de Octubre 2025 como PAGADO
```

### Caso B: Pago Atrasado
```
Movimiento: Ingreso de $15,000 - Casa Principal - Agosto 2025
→ Marca adeudo VENCIDO de Agosto 2025 como PAGADO
→ Actualiza fecha de pago real
```

### Caso C: Varios Adeudos Pendientes
```
Adeudos pendientes: Julio, Agosto, Septiembre
Movimiento: Ingreso de $15,000 sin especificar mes
→ Marca el MÁS ANTIGUO (Julio) como PAGADO
```

---

## 📈 Beneficios

### Para Contabilidad
- ✅ Automatiza conciliación de cobros
- ✅ Reduce trabajo manual
- ✅ Elimina errores de captura

### Para Reportes
- ✅ Datos siempre actualizados
- ✅ Métricas precisas
- ✅ Historial completo

### Para Administración
- ✅ Visibilidad inmediata de pagos
- ✅ Mejor control de cobranza
- ✅ Auditoría automática

---

**Implementado**: 20 de Octubre, 2025
**Versión**: 1.0
**Estado**: ✅ Activo y Funcionando
