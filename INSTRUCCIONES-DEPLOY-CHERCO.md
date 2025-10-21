# 🚀 Instrucciones para Desplegar en cherco.com.mx

## ✅ Lo que ya está hecho:

1. ✅ Código subido a GitHub: https://github.com/gchernitsky2/sistema-auxiliar-bancos
2. ✅ Configuración de Railway lista (railway.json)
3. ✅ Todas las migraciones creadas
4. ✅ Sistema completo funcionando

---

## 📋 Pasos para Completar el Despliegue

### Paso 1: Login en Railway

Abre tu terminal y ejecuta:

```bash
cd ~/App/sistema-auxiliar-bancos
railway login
```

Esto abrirá tu navegador. Inicia sesión con tu cuenta de Railway (o créala si no tienes una - es GRATIS).

---

### Paso 2: Crear Nuevo Proyecto en Railway

Una vez logueado, ejecuta:

```bash
railway init
```

Te preguntará el nombre del proyecto. Sugerencia: **"sistema-auxiliar-bancos"**

---

### Paso 3: Agregar Base de Datos MySQL

```bash
railway add
```

Selecciona **MySQL** de las opciones.

Railway automáticamente creará una base de datos MySQL y configurará las variables de entorno.

---

### Paso 4: Configurar Variables de Entorno

Ejecuta estos comandos UNO POR UNO:

```bash
# Configuración de Laravel
railway variables set APP_NAME="Sistema Auxiliar Bancos"
railway variables set APP_ENV=production
railway variables set APP_DEBUG=false
railway variables set APP_URL=https://cherco.com.mx

# La APP_KEY ya la tienes, pero por seguridad genera una nueva para producción:
railway variables set APP_KEY=base64:5L2jQpknzBELl0gkiVD9rYH9Bfj68t+Mr9PBhUNFxh8=

# JWT Secret (ya lo tienes en .env)
railway variables set JWT_SECRET=XwiwwHQfUUGTsiZ7iqR4SWcsHlHQjkazVQv2EdvpRTLPWEVt3kb8rT4I9unJ7gYj

# Session y Cache
railway variables set SESSION_DRIVER=database
railway variables set CACHE_STORE=database
railway variables set QUEUE_CONNECTION=database

# Logging
railway variables set LOG_CHANNEL=stack
railway variables set LOG_LEVEL=error
```

**IMPORTANTE**: Railway configurará automáticamente las variables de base de datos (DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD) cuando agregues MySQL.

---

### Paso 5: Desplegar el Proyecto

```bash
railway up
```

Este comando:
1. Subirá tu código a Railway
2. Instalará las dependencias (composer install)
3. Compilará los assets (npm run build)
4. Ejecutará las migraciones automáticamente
5. Iniciará el servidor

**Espera unos 3-5 minutos** mientras Railway despliega todo.

---

### Paso 6: Verificar el Despliegue

```bash
railway status
```

Deberías ver algo como:
```
✓ Deployment successful
URL: https://sistema-auxiliar-bancos-production.up.railway.app
```

Copia esa URL y ábrela en tu navegador para verificar que funciona.

---

### Paso 7: Conectar tu Dominio cherco.com.mx

#### Opción A: Desde la Terminal

```bash
railway domain
```

Te dará instrucciones para agregar un registro CNAME en tu proveedor de dominio.

#### Opción B: Desde el Dashboard Web

1. Ve a https://railway.app/dashboard
2. Selecciona tu proyecto "sistema-auxiliar-bancos"
3. Ve a la pestaña **"Settings"**
4. En la sección **"Domains"**, haz clic en **"+ Add Domain"**
5. Ingresa: **cherco.com.mx** o **www.cherco.com.mx**

Railway te dirá que agregues estos registros DNS en tu proveedor de dominio (GoDaddy, Namecheap, etc.):

```
Tipo: CNAME
Nombre: www (o @ para dominio raíz)
Valor: [el valor que Railway te proporcione]
```

---

### Paso 8: Configurar DNS en tu Proveedor

Ve al panel de control de donde compraste **cherco.com.mx** (probablemente GoDaddy, Namecheap, etc.) y agrega el registro CNAME que Railway te proporcionó.

**Ejemplo para GoDaddy:**
1. Entra a tu cuenta de GoDaddy
2. Ve a "Mis Productos" → "Dominios"
3. Haz clic en cherco.com.mx
4. Ve a "DNS" → "Administrar DNS"
5. Agrega un nuevo registro:
   - Tipo: **CNAME**
   - Nombre: **www** (o **@** si quieres sin www)
   - Valor: **[lo que Railway te dio]**
   - TTL: 1 hora

Guarda los cambios.

**NOTA**: Los cambios de DNS pueden tardar de 5 minutos a 48 horas en propagarse (normalmente toma 30 minutos).

---

### Paso 9: Verificar SSL/HTTPS

Railway automáticamente configura un certificado SSL gratuito para tu dominio. Una vez que el DNS se propague, tu sitio estará disponible en:

**https://cherco.com.mx** 🎉

---

## 🔧 Comandos Útiles

### Ver logs en tiempo real:
```bash
railway logs
```

### Ejecutar comandos en producción:
```bash
railway run php artisan migrate
railway run php artisan db:seed
railway run php artisan cache:clear
railway run php artisan config:clear
```

### Abrir el proyecto en el navegador:
```bash
railway open
```

### Ver variables de entorno:
```bash
railway variables
```

---

## 📊 Monitoreo

Una vez desplegado, puedes monitorear tu aplicación desde:
- Dashboard de Railway: https://railway.app/dashboard
- Ver métricas de uso, logs, y más

---

## 🆘 Solución de Problemas

### Si las migraciones no se ejecutan:
```bash
railway run php artisan migrate --force
```

### Si necesitas limpiar caché:
```bash
railway run php artisan config:clear
railway run php artisan cache:clear
railway run php artisan route:clear
railway run php artisan view:clear
```

### Si el sitio muestra error 500:
```bash
railway logs
```
Esto te mostrará el error exacto.

---

## 💰 Costos

Railway tiene un plan GRATIS que incluye:
- 500 horas de ejecución al mes (suficiente para tu proyecto)
- 1GB RAM
- 1GB disco
- MySQL gratis

Si necesitas más, los planes pagos empiezan en $5/mes.

---

## ✅ Checklist Final

- [ ] Login en Railway (`railway login`)
- [ ] Crear proyecto (`railway init`)
- [ ] Agregar MySQL (`railway add`)
- [ ] Configurar variables de entorno
- [ ] Desplegar (`railway up`)
- [ ] Verificar que funciona (abrir URL de Railway)
- [ ] Agregar dominio cherco.com.mx en Railway
- [ ] Configurar DNS (CNAME) en tu proveedor
- [ ] Esperar propagación de DNS (30 min - 48 hrs)
- [ ] Verificar que https://cherco.com.mx funciona

---

## 🎉 ¡Listo!

Una vez completados todos los pasos, tu sistema estará en vivo en **https://cherco.com.mx**

Si tienes algún problema, los logs te dirán exactamente qué está pasando:
```bash
railway logs
```

---

**Creado por Claude Code** 🤖
Fecha: 2025-10-20
