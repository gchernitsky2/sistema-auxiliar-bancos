# Sistema de Honorarios por Administración
## Documentación Completa

---

## 📋 Índice

1. [Descripción General](#descripción-general)
2. [Características Principales](#características-principales)
3. [Arquitectura del Sistema](#arquitectura-del-sistema)
4. [Instalación y Configuración](#instalación-y-configuración)
5. [Guía de Uso](#guía-de-uso)
6. [API y Endpoints](#api-y-endpoints)
7. [Base de Datos](#base-de-datos)
8. [Flujos de Trabajo](#flujos-de-trabajo)
9. [Exportación y Reportes](#exportación-y-reportes)
10. [Mantenimiento y Solución de Problemas](#mantenimiento-y-solución-de-problemas)

---

## 📖 Descripción General

El **Sistema de Honorarios por Administración** es un módulo integral diseñado para automatizar y gestionar el cálculo, tracking y cobro de honorarios por administración de propiedades en renta.

### Objetivo

Simplificar la gestión de comisiones generadas por la administración de inmuebles, proporcionando:
- Cálculo automático de honorarios
- Seguimiento detallado de pagos
- Reportes y análisis
- Exportación de datos

---

## ✨ Características Principales

### 1. **Generación Automática**
- ✅ Honorarios se generan automáticamente al registrar una renta
- ✅ Porcentaje configurable globalmente (por defecto 10%)
- ✅ Porcentaje personalizable por cliente
- ✅ Registro en tabla de tracking (`honorarios_pagos`)

### 2. **Gestión de Pagos**
- ✅ Registro de pagos parciales y completos
- ✅ Historial completo de pagos
- ✅ Cálculo automático de saldos pendientes
- ✅ Estados: Pendiente, Pago Parcial, Pagado Completo

### 3. **Reportes y Análisis**
- ✅ Dashboard interactivo con gráficas
- ✅ Reporte detallado de honorarios
- ✅ Estadísticas por cliente, mes y año
- ✅ Tendencias y comparativas

### 4. **Exportación**
- ✅ PDF con formato profesional
- ✅ Excel con fórmulas y formato
- ✅ Filtros aplicables a exportaciones

### 5. **IVA Configurable**
- ✅ Marcar rentas con/sin IVA desglosado
- ✅ Cálculo automático del 16%
- ✅ Persistencia en base de datos

---

## 🏗️ Arquitectura del Sistema

### Componentes Principales

```
┌─────────────────────────────────────────┐
│         FRONTEND (Blade Views)          │
├─────────────────────────────────────────┤
│ - dashboard-honorarios.blade.php        │
│ - gestion-pagos-honorarios.blade.php    │
│ - honorarios-administracion.blade.php   │
│ - honorarios-pdf.blade.php              │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│          CONTROLLERS                    │
├─────────────────────────────────────────┤
│ - DashboardHonorariosController         │
│ - HonorarioAdministracionController     │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│          MODELS & OBSERVERS             │
├─────────────────────────────────────────┤
│ - HonorarioPago (Modelo principal)      │
│ - HonorarioPagoDetalle (Pagos)          │
│ - MovimientoObserver (Auto-generación)  │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│          DATABASE (SQLite)              │
├─────────────────────────────────────────┤
│ - honorarios_pagos                      │
│ - honorarios_pagos_detalle              │
│ - movimientos (rentas)                  │
│ - configuracion_listas (clientes)       │
└─────────────────────────────────────────┘
```

---

## ⚙️ Instalación y Configuración

### Requisitos Previos
- PHP 8.2+
- Laravel 11+
- Composer
- SQLite o MySQL

### Paso 1: Dependencias

```bash
composer require barryvdh/laravel-dompdf
composer require maatwebsite/excel
```

### Paso 2: Migraciones

```bash
php artisan migrate
```

**Migraciones incluidas:**
- `create_honorarios_pagos_table` - Tabla principal
- `add_porcentaje_honorario_to_configuracion_listas` - Porcentaje por cliente
- `fix_rentas_datos_faltantes` - Normalización de datos

### Paso 3: Observer

El `MovimientoObserver` está registrado en `AppServiceProvider`:

```php
Movimiento::observe(MovimientoObserver::class);
```

### Paso 4: Configuración Inicial

**Porcentaje por defecto:** 10%

**Personalizar por cliente:**
1. Ir a Configuración → Beneficiarios
2. Editar cliente
3. Establecer `porcentaje_honorario`

---

## 📘 Guía de Uso

### Dashboard de Honorarios

**URL:** `/dashboard-honorarios`

**Visualizaciones:**
- Estadísticas generales (Total, Cobrado, Pendiente, Tasa de Cobro)
- Gráfica de tendencia (últimos 6 meses)
- Distribución por estado (Pie chart)
- Top 10 clientes
- Honorarios vencidos
- Estadísticas del mes actual

### Gestión de Pagos

**URL:** `/gestion-pagos-honorarios`

**Funcionalidades:**
1. **Filtrar honorarios** por estado, cliente, mes, año
2. **Registrar pagos:**
   - Fecha de pago
   - Monto (validado contra saldo pendiente)
   - Método de pago
   - Referencia/No. Cheque
   - Notas
3. **Ver historial** de pagos por honorario
4. **Estados automáticos:**
   - Pendiente → Pago Parcial → Pagado Completo

### Reporte de Honorarios

**URL:** `/reportes/honorarios-administracion`

**Características:**
- Tabla detallada de rentas cobradas
- Filtros por cliente, mes, año
- Cálculo dinámico de honorarios (% configurable)
- Checkbox de IVA desglosado (con persistencia)
- Totales: NETO, IVA, TOTAL
- Cálculo de honorarios y saldo por pagar
- Botones de exportación (PDF/Excel)

---

## 🔌 API y Endpoints

### Dashboard

```http
GET /dashboard-honorarios/estadisticas
```
Respuesta:
```json
{
  "success": true,
  "estadisticas": {
    "general": {
      "total_honorarios": 67150.00,
      "total_pagado": 0.00,
      "total_pendiente": 67150.00,
      "honorarios_pendientes": 8,
      "honorarios_pagados": 0,
      "honorarios_parciales": 0,
      "tasa_cobro": 0.00
    },
    "mes_actual": {...},
    "por_cliente": [...],
    "tendencia": [...],
    "vencimientos": [...]
  }
}
```

### Honorarios con Tracking

```http
GET /honorarios-administracion/obtener-tracking?estado=pendiente&cliente=NATURISMO
```

### Registrar Pago

```http
POST /honorarios-administracion/{id}/registrar-pago
Content-Type: application/json

{
  "fecha_pago": "2025-10-16",
  "monto": 7550.00,
  "metodo_pago": "Transferencia",
  "referencia": "TRF-123456",
  "notas": "Pago completo"
}
```

### Actualizar IVA

```http
POST /honorarios-administracion/{id}/actualizar-iva
Content-Type: application/json

{
  "tiene_iva": true
}
```

### Exportar PDF

```http
GET /honorarios-administracion/exportar-pdf?cliente=NATURISMO&mes=10&anio=2025&porcentaje=10
```

### Exportar Excel

```http
GET /honorarios-administracion/exportar-excel?mes=10&anio=2025&porcentaje=10
```

---

## 💾 Base de Datos

### Tabla: `honorarios_pagos`

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | BIGINT | ID único |
| movimiento_renta_id | BIGINT | FK a movimientos |
| cliente | VARCHAR | Nombre del cliente |
| inmueble | VARCHAR | Nombre del inmueble |
| mes | INT | Mes (1-12) |
| anio | INT | Año |
| monto_renta_base | DECIMAL(10,2) | Monto base para cálculo |
| porcentaje_honorario | DECIMAL(5,2) | % aplicado |
| monto_honorario | DECIMAL(10,2) | Monto calculado |
| monto_pagado | DECIMAL(10,2) | Total pagado |
| saldo_pendiente | DECIMAL(10,2) | Saldo restante |
| estado | VARCHAR | pendiente/pagado_parcial/pagado_completo |
| fecha_generacion | TIMESTAMP | Fecha de creación |
| fecha_ultimo_pago | TIMESTAMP | Último pago |
| created_at | TIMESTAMP | - |
| updated_at | TIMESTAMP | - |

### Tabla: `honorarios_pagos_detalle`

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | BIGINT | ID único |
| honorario_pago_id | BIGINT | FK a honorarios_pagos |
| movimiento_pago_id | BIGINT | FK a movimientos (opcional) |
| fecha_pago | DATE | Fecha del pago |
| monto | DECIMAL(10,2) | Monto del pago |
| metodo_pago | VARCHAR | Método usado |
| referencia | VARCHAR | Referencia/No. Cheque |
| notas | TEXT | Observaciones |
| created_at | TIMESTAMP | - |
| updated_at | TIMESTAMP | - |

---

## 🔄 Flujos de Trabajo

### Flujo 1: Generación Automática de Honorarios

```
1. Usuario registra renta (Movimiento con es_renta=true)
   ↓
2. MovimientoObserver.created() se dispara
   ↓
3. Buscar porcentaje personalizado para el cliente
   ├─ Si existe: usar porcentaje personalizado
   └─ Si no: usar 10% por defecto
   ↓
4. Crear registro en honorarios_pagos
   - Estado: pendiente
   - Saldo_pendiente = monto_honorario
   - Monto_pagado = 0
   ↓
5. Log de confirmación
```

### Flujo 2: Registro de Pago

```
1. Usuario abre modal "Registrar Pago"
   ↓
2. Sistema muestra:
   - Total honorario
   - Monto ya pagado
   - Saldo pendiente
   ↓
3. Usuario ingresa datos del pago
   ↓
4. Validación: monto <= saldo_pendiente
   ↓
5. Crear registro en honorarios_pagos_detalle
   ↓
6. Boot method actualiza automáticamente:
   - monto_pagado (suma de detalles)
   - saldo_pendiente (honorario - pagado)
   - estado (pendiente/parcial/completo)
   - fecha_ultimo_pago
   ↓
7. Confirmación al usuario
```

### Flujo 3: Exportación a PDF

```
1. Usuario aplica filtros (opcional)
   ↓
2. Click en "Exportar PDF"
   ↓
3. Controller obtiene rentas filtradas
   ↓
4. Calcula totales y honorarios
   ↓
5. Genera PDF con vista honorarios-pdf.blade.php
   ↓
6. Descarga archivo: honorarios-administracion-YYYY-MM-DD.pdf
```

---

## 📊 Exportación y Reportes

### PDF

**Características:**
- Formato landscape (horizontal)
- Tabla completa con totales
- Incluye filtros aplicados
- Cálculo de honorarios
- Footer con fecha de generación

**Personalización:**
Editar: `resources/views/reportes/honorarios-pdf.blade.php`

### Excel

**Características:**
- Columnas: Fecha, Periodo, Cliente, Inmueble, NETA, IVA, TOTAL, Honorario
- Encabezados en negrita
- Cálculo automático de honorarios por fila
- Nombre de hoja: "Honorarios Administración"

**Formato del archivo:**
- Extension: .xlsx
- Nombre: honorarios-administracion-YYYY-MM-DD.xlsx

---

## 🔧 Mantenimiento y Solución de Problemas

### Problemas Comunes

#### 1. Honorarios no se generan automáticamente

**Solución:**
```bash
# Verificar que el Observer esté registrado
php artisan tinker
>>> App\Providers\AppServiceProvider::class
```

#### 2. Saldos no se actualizan al pagar

**Solución:**
- Verificar que `HonorarioPagoDetalle` tenga el método `boot()`
- Verificar relaciones en modelos

#### 3. Exportación PDF falla

**Solución:**
```bash
# Verificar instalación de dompdf
composer show barryvdh/laravel-dompdf

# Limpiar cache
php artisan config:clear
php artisan view:clear
```

### Comandos Útiles

```bash
# Ver honorarios pendientes
php artisan tinker
>>> HonorarioPago::where('estado', 'pendiente')->count()

# Generar honorarios para rentas existentes
php artisan tinker
>>> (código en REPORTE-COMPLETO.md)

# Recalcular saldos
php artisan tinker
>>> HonorarioPago::all()->each->actualizarSaldo()
```

### Logs

Los logs se encuentran en:
```
storage/logs/laravel.log
```

Buscar:
```
"Honorario generado automáticamente"
"Usando porcentaje personalizado"
```

---

## 📞 Soporte

Para reportar issues o sugerencias:
1. Revisar esta documentación
2. Verificar logs
3. Consultar código fuente
4. Contactar al equipo de desarrollo

---

## 📝 Changelog

### v1.0.0 (2025-10-16)
- ✅ Sistema completo de honorarios
- ✅ Generación automática
- ✅ Dashboard con gráficas
- ✅ Gestión de pagos
- ✅ Exportación PDF/Excel
- ✅ IVA configurable
- ✅ Porcentaje por cliente

---

**Documentación generada el:** 2025-10-16
**Versión del Sistema:** 1.0.0
**Laravel:** 11.x
**PHP:** 8.2+

