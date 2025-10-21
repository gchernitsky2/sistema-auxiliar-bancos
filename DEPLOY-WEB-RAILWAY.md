# 🌐 Despliegue via Web (Sin Terminal)

Si prefieres usar la interfaz web de Railway en lugar de la terminal, sigue estos pasos:

---

## Paso 1: Crear Cuenta en Railway

1. Ve a https://railway.app
2. Haz clic en **"Start a New Project"** o **"Login"**
3. Regístrate con GitHub (recomendado) o con email

---

## Paso 2: Crear Nuevo Proyecto desde GitHub

1. Una vez dentro del dashboard, haz clic en **"+ New Project"**
2. Selecciona **"Deploy from GitHub repo"**
3. Autoriza a Railway para acceder a tus repositorios de GitHub
4. Busca y selecciona: **gchernitsky2/sistema-auxiliar-bancos**
5. Haz clic en **"Deploy Now"**

Railway automáticamente:
- Detectará que es un proyecto Laravel
- Instalará dependencias (composer install)
- Compilará assets (npm run build)
- Iniciará el servidor

---

## Paso 3: Agregar Base de Datos MySQL

1. En tu proyecto, haz clic en el botón **"+ New"**
2. Selecciona **"Database"**
3. Selecciona **"Add MySQL"**
4. Railway creará automáticamente:
   - Una base de datos MySQL
   - Las variables de entorno necesarias (DB_HOST, DB_PORT, etc.)
   - La conexión entre tu app y la base de datos

---

## Paso 4: Configurar Variables de Entorno

1. En tu proyecto, haz clic en tu servicio (el que tiene el ícono de Laravel)
2. Ve a la pestaña **"Variables"**
3. Haz clic en **"+ New Variable"**

Agrega estas variables UNA POR UNA:

```
APP_NAME=Sistema Auxiliar Bancos
APP_ENV=production
APP_DEBUG=false
APP_URL=https://cherco.com.mx
APP_KEY=base64:5L2jQpknzBELl0gkiVD9rYH9Bfj68t+Mr9PBhUNFxh8=
JWT_SECRET=XwiwwHQfUUGTsiZ7iqR4SWcsHlHQjkazVQv2EdvpRTLPWEVt3kb8rT4I9unJ7gYj
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
LOG_CHANNEL=stack
LOG_LEVEL=error
```

4. Haz clic en **"Save"**

Railway automáticamente reiniciará tu aplicación con las nuevas variables.

---

## Paso 5: Verificar el Despliegue

1. Ve a la pestaña **"Deployments"**
2. Espera a que el estado cambie a **"Success"** (3-5 minutos)
3. En la pestaña **"Settings"**, encontrarás tu **"Public URL"**
4. Haz clic en la URL para abrir tu aplicación

Deberías ver algo como:
```
https://sistema-auxiliar-bancos-production.up.railway.app
```

---

## Paso 6: Ejecutar Migraciones (Opcional)

Si las migraciones no se ejecutaron automáticamente:

1. Ve a la pestaña **"Settings"**
2. Busca la sección **"Deploy"**
3. Encuentra el campo **"Start Command"**
4. Verifica que contenga:
   ```
   php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan serve --host=0.0.0.0 --port=$PORT
   ```

Esto asegura que las migraciones se ejecuten en cada despliegue.

Si necesitas ejecutar migraciones manualmente:
1. Ve a la pestaña **"Settings"**
2. En la sección **"Deploy"**, encontrarás un botón de **"Redeploy"**
3. Haz clic para redesplegar

---

## Paso 7: Conectar tu Dominio cherco.com.mx

### En Railway:

1. Ve a la pestaña **"Settings"** de tu servicio
2. Busca la sección **"Domains"**
3. Haz clic en **"+ Add Domain"**
4. Selecciona **"Custom Domain"**
5. Ingresa: **cherco.com.mx** o **www.cherco.com.mx**
6. Haz clic en **"Add Domain"**

Railway te mostrará algo como:

```
Add a CNAME record pointing to:
your-app.up.railway.app
```

**¡IMPORTANTE! Copia este valor, lo necesitarás en el siguiente paso.**

---

### En tu Proveedor de Dominio (GoDaddy, Namecheap, etc.):

#### Para GoDaddy:

1. Ve a https://godaddy.com y haz login
2. Ve a **"Mi Cuenta"** → **"Mis Productos"**
3. Encuentra **cherco.com.mx** y haz clic en **"DNS"**
4. Haz clic en **"Administrar DNS"**
5. En la sección de registros, haz clic en **"Agregar"**
6. Configura el registro:
   - **Tipo**: CNAME
   - **Nombre**: www (o @ para dominio raíz)
   - **Valor**: [el valor que Railway te dio, ej: your-app.up.railway.app]
   - **TTL**: 1 hora (o el mínimo disponible)
7. Haz clic en **"Guardar"**

#### Para Namecheap:

1. Ve a https://namecheap.com y haz login
2. Ve a **"Domain List"**
3. Encuentra **cherco.com.mx** y haz clic en **"Manage"**
4. Ve a la pestaña **"Advanced DNS"**
5. En **"Host Records"**, haz clic en **"Add New Record"**
6. Configura el registro:
   - **Type**: CNAME Record
   - **Host**: www (o @ para dominio raíz)
   - **Value**: [el valor que Railway te dio]
   - **TTL**: Automatic
7. Haz clic en el icono de ✓ (check) para guardar

#### Para otros proveedores:

El proceso es similar. Busca:
- **DNS Management** o **DNS Settings**
- Agrega un **CNAME record**
- Apunta a la URL que Railway te proporcionó

---

## Paso 8: Esperar Propagación de DNS

Los cambios de DNS pueden tardar de **5 minutos a 48 horas** en propagarse (normalmente toma **30 minutos**).

### Para verificar si ya está propagado:

1. Ve a https://www.whatsmydns.net
2. Ingresa **cherco.com.mx**
3. Selecciona tipo de registro **CNAME**
4. Haz clic en **"Search"**

Deberías ver que apunta a tu URL de Railway.

---

## Paso 9: Verificar SSL/HTTPS

Una vez que el DNS se propague:

1. Regresa a Railway
2. Ve a **Settings** → **Domains**
3. Railway automáticamente generará un certificado SSL gratuito
4. Verás un ícono de candado verde 🔒 cuando esté listo

Tu sitio estará disponible en:
**https://cherco.com.mx** 🎉

---

## 📊 Monitoreo y Logs

### Ver Logs en Tiempo Real:
1. Ve a la pestaña **"Deployments"**
2. Haz clic en el despliegue activo
3. Verás los logs en tiempo real

### Ver Métricas:
1. Ve a la pestaña **"Metrics"**
2. Verás:
   - Uso de CPU
   - Uso de RAM
   - Tráfico de red
   - Requests por segundo

### Ver Variables de Entorno:
1. Ve a la pestaña **"Variables"**
2. Ahí puedes agregar, editar o eliminar variables

---

## 🔧 Solución de Problemas

### Si ves error 500:
1. Ve a **Deployments** → logs
2. Busca el mensaje de error
3. Normalmente es porque falta una variable de entorno o las migraciones no se ejecutaron

### Para ejecutar comandos manualmente:

Railway no tiene una terminal web integrada, pero puedes:

1. Agregar un **Start Command** temporal en **Settings** → **Deploy**:
   ```
   php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT
   ```

2. Hacer clic en **"Redeploy"**

### Si necesitas limpiar caché:

Agrega al **Start Command**:
```
php artisan config:clear && php artisan cache:clear && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT
```

---

## 💰 Costos

Railway ofrece:

### Plan Hobby (GRATIS):
- $5 de crédito gratis al mes
- 500 horas de ejecución
- 8GB RAM
- 100GB transferencia

Este plan es **MÁS QUE SUFICIENTE** para tu aplicación.

### Si necesitas más:
- Plan Pro: $20/mes (incluye $20 de crédito)

---

## ✅ Checklist Final

- [ ] Crear cuenta en Railway
- [ ] Desplegar desde GitHub
- [ ] Agregar MySQL
- [ ] Configurar variables de entorno
- [ ] Verificar que el despliegue fue exitoso
- [ ] Agregar dominio cherco.com.mx en Railway
- [ ] Configurar CNAME en tu proveedor de DNS
- [ ] Esperar propagación de DNS (30 min - 48 hrs)
- [ ] Verificar SSL (candado verde)
- [ ] Abrir https://cherco.com.mx y ¡celebrar! 🎉

---

## 📱 App Móvil de Railway

Railway también tiene una app móvil para iOS y Android donde puedes:
- Ver logs
- Monitorear métricas
- Ver despliegues
- Recibir notificaciones

---

## 🆘 Soporte

Si tienes problemas:

1. **Documentación de Railway**: https://docs.railway.app
2. **Discord de Railway**: https://discord.gg/railway
3. **Status Page**: https://railway.statuspage.io

---

## 🎉 ¡Éxito!

Una vez completados todos los pasos, tu Sistema Auxiliar Bancos estará disponible en:

**https://cherco.com.mx**

Con:
- ✅ HTTPS automático
- ✅ Base de datos MySQL
- ✅ Backups automáticos
- ✅ Escalabilidad automática
- ✅ Monitoreo incluido
- ✅ 99.9% uptime

---

**Creado por Claude Code** 🤖
Fecha: 2025-10-20
