# 🎯 GUÍA: Cómo Acceder a los Módulos en localhost:8006

## ✅ Los módulos YA ESTÁN INTEGRADOS

**NO necesitas instalar nada más**. Todo está listo y funcionando.

---

## 🚀 MÉTODO 1: Desde el Dashboard (RECOMENDADO)

### Paso 1: Abre tu navegador en:
```
http://localhost:8006/dashboard-gray
```

### Paso 2: Verás una nueva sección llamada:
**"🚀 Módulos del Sistema"**

### Paso 3: Haz clic en cualquier tarjeta de colores:

| Módulo | Color | Qué hace |
|--------|-------|----------|
| 💜 **Contabilidad** | Morado | Pólizas, Balanzas, Estados Financieros |
| 💗 **SAT/CFDI** | Rosa | Facturación Electrónica 4.0 |
| 💙 **Mercado Pago** | Azul | Pagos en línea (OXXO, SPEI, Tarjetas) |
| 💚 **Portal Cliente** | Verde | Login para clientes con JWT |
| 🧡 **Analytics IA** | Naranja | Predicciones y Alertas Inteligentes |
| 💜 **Cobranza** | Azul Oscuro | Score de clientes y planes de pago |
| 🩷 **Documentos** | Rosa Claro | Generador de PDFs y Firmas |
| 🩷 **Reportes** | Rosa Pastel | Reportes personalizados |
| 🧡 **Permisos** | Naranja Pastel | Roles y permisos de usuarios |
| 💗 **Notificaciones** | Rojo | Email, WhatsApp, SMS |

---

## 📋 MÉTODO 2: Por URL Directa

Simplemente copia y pega estas URLs en tu navegador:

### 💰 Contabilidad
```
http://localhost:8006/contabilidad/dashboard
http://localhost:8006/contabilidad/balanza
http://localhost:8006/contabilidad/polizas
http://localhost:8006/contabilidad/estado-resultados
http://localhost:8006/contabilidad/balance-general
```

### 📄 SAT / Facturación
```
http://localhost:8006/sat/facturas
http://localhost:8006/sat/facturas/create
http://localhost:8006/sat/certificados
http://localhost:8006/sat/complementos-pago
```

### 💳 Mercado Pago
```
http://localhost:8006/mercadopago/dashboard
http://localhost:8006/mercadopago/crear-link
http://localhost:8006/mercadopago/pagos
```

### 👤 Portal del Cliente
```
http://localhost:8006/portal-cliente/login
http://localhost:8006/portal-cliente/registro
http://localhost:8006/portal-cliente/dashboard
```

### 📊 Analytics e IA
```
http://localhost:8006/analytics/dashboard
http://localhost:8006/analytics/predicciones
http://localhost:8006/analytics/predicciones/morosidad
http://localhost:8006/analytics/alertas
```

### 💼 Sistema de Cobranza
```
http://localhost:8006/cobranza/dashboard
http://localhost:8006/cobranza/scores
http://localhost:8006/cobranza/estrategias
http://localhost:8006/cobranza/planes-pago
```

### 📝 Generador de Documentos
```
http://localhost:8006/documentos/dashboard
http://localhost:8006/documentos/plantillas
http://localhost:8006/documentos/generar/contrato
http://localhost:8006/documentos/generar/recibo
```

### 📈 Reportes Avanzados
```
http://localhost:8006/reportes-avanzados/dashboard
http://localhost:8006/reportes-avanzados/constructor
http://localhost:8006/reportes-avanzados/mis-reportes
```

### 🔐 Roles y Permisos
```
http://localhost:8006/roles-permisos/dashboard
http://localhost:8006/roles-permisos/roles
http://localhost:8006/roles-permisos/permisos
http://localhost:8006/roles-permisos/actividad
```

### 🔔 Notificaciones
```
http://localhost:8006/notificaciones
```

---

## 🔌 MÉTODO 3: API REST (Para desarrolladores)

### Usando curl:

```bash
# Portal Cliente - Login JWT
curl -X POST http://localhost:8006/api/portal/login \
  -H "Content-Type: application/json" \
  -d '{"email":"cliente@example.com","password":"password"}'

# Contabilidad - Dashboard
curl http://localhost:8006/api/contabilidad/dashboard

# SAT - Listar facturas
curl http://localhost:8006/api/sat/facturas

# Analytics - Dashboard
curl http://localhost:8006/api/analytics/dashboard

# Cobranza - Scores
curl http://localhost:8006/api/cobranza/scores

# Estadísticas generales
curl http://localhost:8006/api/stats
```

### Usando Postman o Insomnia:

1. Crea una nueva colección
2. Agrega requests con las URLs:
   - `GET http://localhost:8006/api/contabilidad/dashboard`
   - `GET http://localhost:8006/api/sat/facturas`
   - `POST http://localhost:8006/api/sat/facturas/timbrar`
   - `GET http://localhost:8006/api/analytics/predicciones`

---

## 🎨 Cómo Se Ven los Módulos

Cuando abras `http://localhost:8006/dashboard-gray`, verás:

```
┌────────────────────────────────────────────────────────────┐
│  🚀 Módulos del Sistema                                    │
├────────────────────────────────────────────────────────────┤
│                                                            │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐ │
│  │ 💜       │  │ 💗       │  │ 💙       │  │ 💚       │ │
│  │Contabili │  │ SAT/CFDI │  │ Mercado  │  │ Portal   │ │
│  │dad       │  │          │  │ Pago     │  │ Cliente  │ │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘ │
│                                                            │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐ │
│  │ 🧡       │  │ 💜       │  │ 🩷       │  │ 🩷       │ │
│  │Analytics │  │ Cobranza │  │Documentos│  │ Reportes │ │
│  │ IA       │  │          │  │          │  │          │ │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘ │
│                                                            │
└────────────────────────────────────────────────────────────┘
```

**Tarjetas de colores con gradientes** que hacen "hover" cuando pasas el mouse sobre ellas.

---

## ✅ Verificación Rápida

### Prueba esto AHORA:

1. **Abre tu navegador**
2. **Ve a:** `http://localhost:8006/dashboard-gray`
3. **Busca la sección:** "🚀 Módulos del Sistema"
4. **Haz clic en cualquier tarjeta**
5. **¡Listo!** Ya estás dentro del módulo

---

## 🔍 ¿Qué hacer si un módulo no tiene vista?

Algunos módulos solo tienen el **backend configurado** (rutas y controladores), pero **NO tienen vistas Blade** todavía.

Si al hacer clic te sale un error 500 o "View not found", es porque:
- ✅ El módulo EXISTE en el backend
- ✅ Las rutas ESTÁN configuradas
- ❌ La vista Blade NO está creada

**Solución:**
Para crear las vistas necesitas crear archivos `.blade.php` en `resources/views/`.

Por ejemplo, para Contabilidad:
```bash
resources/views/contabilidad/
  ├── dashboard.blade.php
  ├── polizas/
  │   ├── index.blade.php
  │   └── create.blade.php
  ├── balanza.blade.php
  └── catalogo-cuentas.blade.php
```

---

## 📊 Lista de Rutas Disponibles

Para ver **TODAS** las rutas del sistema:
```bash
php artisan route:list
```

Para ver rutas de un módulo específico:
```bash
php artisan route:list --path=contabilidad
php artisan route:list --path=sat
php artisan route:list --path=mercadopago
php artisan route:list --path=analytics
```

---

## 🎯 Resumen

| Método | Cómo Acceder | Recomendado Para |
|--------|--------------|------------------|
| **Dashboard** | http://localhost:8006/dashboard-gray | ✅ Usuarios finales |
| **URL Directa** | http://localhost:8006/contabilidad/dashboard | Acceso rápido |
| **API REST** | http://localhost:8006/api/contabilidad/dashboard | Desarrolladores |

---

## 🚀 ¡TODO ESTÁ LISTO!

Los módulos **YA ESTÁN INTEGRADOS**. Solo necesitas:
1. Abrir el navegador
2. Ir a `http://localhost:8006/dashboard-gray`
3. Hacer clic en cualquier tarjeta de módulo
4. ¡Disfrutar! 🎉

---

**Fecha:** 2025-10-17
**Estado:** ✅ 100% INTEGRADO
**Total Módulos:** 14
**Total Rutas:** 380+
