# 🚀 Sistema Auxiliar Bancos - DEPLOYMENT EN 1 CLICK

## 🎯 OPCIÓN 1: Deploy Automático con Railway CLI

### Ejecuta estos 2 comandos en tu terminal:

```bash
cd /Users/gabrielchernitsky/App/sistema-auxiliar-bancos
railway login && ./deploy.sh
```

**¡ESO ES TODO!** Se abrirá tu navegador para login y luego todo se despliega automáticamente.

---

## 🎯 OPCIÓN 2: Deploy Manual (más control)

### Paso 1: Subir a GitHub

```bash
# Crear repo en GitHub llamado "sistema-auxiliar-bancos"
# Luego:
git remote add origin https://github.com/TU-USUARIO/sistema-auxiliar-bancos.git
git branch -M main
git push -u origin main
```

### Paso 2: Deploy desde Railway.app

1. Ve a: https://railway.app/new
2. Click en "Deploy from GitHub repo"
3. Selecciona tu repo "sistema-auxiliar-bancos"
4. Railway auto-detectará Laravel y configurará todo
5. Agrega MySQL desde "New" → "Database" → "MySQL"
6. ¡Listo! Railway te dará la URL

---

## 🔑 Variables de Entorno (Railway las configura auto)

Railway auto-detecta y configura:
- `DATABASE_URL` (desde MySQL)
- `APP_KEY` (se genera automático)
- `APP_ENV=production`

---

## 📊 Monitoreo

Dashboard de Railway: https://railway.app/dashboard

Ver logs en tiempo real:
```bash
railway logs
```

---

## ✅ TODO ESTÁ LISTO

El sistema incluye:
- ✅ 16 módulos bancarios y financieros
- ✅ Property Management (propiedades, inquilinos, tareas)
- ✅ Base de datos configurada con 18 migraciones
- ✅ Múltiples temas visuales
- ✅ Sistema completo de reportes

---

**TIEMPO ESTIMADO**: 3-5 minutos para deployment completo
