# 🚀 GUÍA COMPLETA: RAILWAY + GODADDY

## ═══════════════════════════════════════════════════════════
## PARTE 1: DEPLOYMENT EN RAILWAY (AHORA - 3 MINUTOS)
## ═══════════════════════════════════════════════════════════

### PASO 1.1: Abrir Railway
Ya abrí Railway en tu navegador → https://railway.app/new

### PASO 1.2: Login
- Click en "Login with GitHub"
- Autoriza Railway

### PASO 1.3: Deploy desde GitHub
1. Click en "Deploy from GitHub repo"
2. Busca: **sistema-auxiliar-bancos**
3. Click en el repositorio
4. Railway comenzará a detectar Laravel automáticamente

### PASO 1.4: Agregar Base de Datos
1. Mientras se despliega, click en **"+ New"** (arriba a la derecha)
2. Selecciona **"Database"**
3. Click en **"Add MySQL"**
4. Railway conectará automáticamente MySQL a tu app

### PASO 1.5: Esperar Deployment
- Verás logs de construcción
- Espera 2-3 minutos
- Cuando veas "Success" o un checkmark verde ✅, está listo

### PASO 1.6: Obtener la URL temporal
1. Click en tu servicio (aparece como "sistema-auxiliar-bancos")
2. Ve a la pestaña **"Settings"**
3. Sección **"Networking"** o **"Domains"**
4. Railway generó una URL tipo:
   `https://sistema-auxiliar-bancos-production.up.railway.app`

### ✅ PRUEBA QUE FUNCIONE:
Abre esa URL en tu navegador → Deberías ver tu sistema

---

## ═══════════════════════════════════════════════════════════
## PARTE 2: CONECTAR TU DOMINIO GODADDY (DESPUÉS - 2 MINUTOS)
## ═══════════════════════════════════════════════════════════

### PASO 2.1: Agregar Dominio en Railway

**En Railway:**
1. Ve a tu proyecto (sistema-auxiliar-bancos)
2. Click en "Settings"
3. Sección "Domains" o "Custom Domain"
4. Click **"+ Custom Domain"**
5. Escribe: **banco.cherco.com.mx**
6. Click "Add"

Railway te mostrará algo como:
```
CNAME: your-app.up.railway.app
```
**¡COPIA ESE CNAME!** Lo necesitarás en el siguiente paso.

---

### PASO 2.2: Configurar DNS en GoDaddy

**Ve a GoDaddy:**
1. Abre: https://dcc.godaddy.com/manage/cherco.com.mx/dns
2. Login si es necesario
3. Busca la sección **"Records"** o **"DNS Records"**

**Agregar el registro CNAME:**
4. Click en **"Add"** o **"Add Record"**
5. Selecciona tipo: **CNAME**
6. Llena los campos:

```
Type:     CNAME
Name:     banco
Points to: [EL CNAME QUE COPIASTE DE RAILWAY]
TTL:      600 (o Default)
```

Ejemplo de cómo se ve:
```
Type    Name    Value                                      TTL
CNAME   banco   sistema-auxiliar-bancos.up.railway.app    600
```

7. Click **"Save"**

---

### PASO 2.3: Verificar en Railway

**Regresa a Railway:**
1. Ve a "Domains" en tu proyecto
2. Debería aparecer **banco.cherco.com.mx**
3. Estado: "Pending" → esperando DNS
4. Después de 5-30 min: "Active" ✅

---

### PASO 2.4: Esperar Propagación DNS

**Tiempo de espera:** 10-30 minutos (a veces hasta 2 horas)

**Para verificar:**
```bash
nslookup banco.cherco.com.mx
```

Debería apuntar al servidor de Railway.

---

## ═══════════════════════════════════════════════════════════
## PASO 3: CONFIGURAR SSL/HTTPS (AUTOMÁTICO)
## ═══════════════════════════════════════════════════════════

Railway genera certificado SSL automáticamente cuando:
- Tu dominio esté configurado correctamente
- El DNS haya propagado

**Resultado:** https://banco.cherco.com.mx 🔒 (candado verde)

---

## ═══════════════════════════════════════════════════════════
## RESULTADO FINAL
## ═══════════════════════════════════════════════════════════

✅ **URL:** https://banco.cherco.com.mx

✅ **Sistema:**
- 16 Módulos Bancarios
- 3 Módulos Property Management
- Dashboard con 4 temas
- Base de datos MySQL

✅ **Accesible:** Desde cualquier parte del mundo

✅ **Costo:** $0 (plan gratis de Railway)

---

## ═══════════════════════════════════════════════════════════
## TROUBLESHOOTING
## ═══════════════════════════════════════════════════════════

### ❓ "El deployment falló en Railway"
- Revisa los logs en Railway
- Verifica que MySQL esté conectado
- Ejecuta: `railway logs` en terminal

### ❓ "El dominio no funciona después de 1 hora"
- Verifica el CNAME en GoDaddy:
  ```bash
  nslookup banco.cherco.com.mx
  ```
- Asegúrate que el Name sea "banco" (sin www)
- Prueba con: `dig banco.cherco.com.mx`

### ❓ "Error 404 en Railway"
- Verifica que APP_URL esté correcta en Railway
- Ve a Settings → Variables
- Agrega: `APP_URL=https://banco.cherco.com.mx`

### ❓ "No puedo agregar MySQL"
- Railway tiene límite de proyectos gratuitos
- Verifica tu cuenta
- Intenta con Render.com como alternativa

---

## ═══════════════════════════════════════════════════════════
## COMANDOS ÚTILES
## ═══════════════════════════════════════════════════════════

Ver logs de Railway:
```bash
railway logs
```

Verificar DNS:
```bash
nslookup banco.cherco.com.mx
dig banco.cherco.com.mx
```

Ver variables de entorno:
```bash
railway variables
```

---

## 📞 AYUDA

Si algo falla, revisa:
1. Los logs en Railway dashboard
2. La configuración DNS en GoDaddy
3. El archivo LEER-PRIMERO.md

---

**¡TODO LISTO! EMPIEZA CON LA PARTE 1** 🚀
