# 🎯 DEPLOYMENT - ELIGE TU MÉTODO

## ⚡ MÉTODO 1: AUTOMÁTICO (Recomendado - 2 minutos)

### Ejecuta este comando EN UNA NUEVA TERMINAL:

```bash
cd /Users/gabrielchernitsky/App/sistema-auxiliar-bancos
railway login
```

Se abrirá tu navegador → Haz login con GitHub

### Luego ejecuta:

```bash
./deploy.sh
```

**¡LISTO!** El script hará TODO automáticamente y te dará la URL final.

---

## 🌐 MÉTODO 2: WEB (Sin comandos - 1 click)

### 1. Ve a: https://railway.app/new

### 2. Haz login con GitHub

### 3. Click en "Deploy from GitHub repo"

### 4. Si no ves el repo:
   - Ve a tu GitHub
   - Crea un nuevo repositorio llamado "sistema-auxiliar-bancos"
   - Ejecuta:
   ```bash
   git remote add origin https://github.com/TU-USUARIO/sistema-auxiliar-bancos.git
   git push -u origin master
   ```
   - Regresa a Railway y selecciónalo

### 5. Railway auto-detectará Laravel

### 6. Agrega MySQL:
   - Click en "+ New"
   - Selecciona "Database"
   - Click en "Add MySQL"

### 7. Variables de entorno:
Railway auto-configura todo, pero verifica que tenga:
- `APP_KEY` (se genera auto)
- `DATABASE_URL` (desde MySQL)

**¡LISTO!** En 2-3 minutos tu sitio estará online.

---

## 📊 ¿QUÉ INCLUYE?

✅ **16 Módulos Bancarios:**
- Dashboard con 4 temas
- Auxiliar Bancario
- Bancos y Cuentas
- Movimientos (individual/múltiple)
- Pagos por Realizar
- Reportes y Proyecciones
- Sistema Integrado Pro
- Y más...

✅ **Property Management:**
- Propiedades
- Inquilinos
- Tareas y Mantenimiento

✅ **Base de Datos:**
- 18 tablas MySQL
- Migraciones automáticas
- Seeders incluidos

---

## 🔥 RESUMEN ULTRA-RÁPIDO

### Opción A (Terminal):
```bash
railway login
./deploy.sh
```

### Opción B (Web):
1. https://railway.app/new
2. Deploy from GitHub
3. Add MySQL
4. ¡Listo!

---

**TIEMPO TOTAL**: 2-3 minutos ⏱️

**URL FINAL**: Te la dará Railway automáticamente
(ej: https://sistema-auxiliar-bancos-production.up.railway.app)

---

## ❓ AYUDA

Si algo falla:
1. Verifica `railway whoami`
2. Re-ejecuta `./deploy.sh`
3. Revisa logs: `railway logs`

---

**TODO ESTÁ LISTO PARA DEPLOYMENT** ✨
