# 🚀 DEPLOY AUTOMÁTICO - SISTEMA AUXILIAR BANCOS

## ⚡ PASO 1: Login a Railway (SOLO UNA VEZ)

Abre tu terminal en esta carpeta y ejecuta:

```bash
railway login
```

Esto abrirá tu navegador. **Haz login con GitHub o Email**.

---

## 🎯 PASO 2: Deploy Automático

Una vez logueado, ejecuta:

```bash
./deploy.sh
```

**¡Y LISTO!** El script hará TODO automáticamente:

✅ Crea el proyecto en Railway
✅ Agrega base de datos MySQL
✅ Configura variables de entorno
✅ Despliega la aplicación
✅ Ejecuta migraciones
✅ Te da la URL final

---

## 📋 RESUMEN DE COMANDOS

```bash
# 1. Login (solo primera vez)
railway login

# 2. Deploy automático
./deploy.sh
```

---

## 🌐 URL FINAL

Al terminar verás algo como:

```
🌍 Tu sitio está disponible en:
https://sistema-auxiliar-bancos-production.up.railway.app
```

---

## 🔧 COMANDOS ÚTILES

Ver logs en tiempo real:
```bash
railway logs
```

Abrir dashboard de Railway:
```bash
railway open
```

Ver variables de entorno:
```bash
railway variables
```

---

## ❓ SI ALGO FALLA

1. Verifica que estés logueado: `railway whoami`
2. Vuelve a ejecutar: `./deploy.sh`
3. Si hay error de MySQL, espera 1 minuto y reintenta

---

**NOTA**: El deploy puede tardar 2-3 minutos. ¡Ten paciencia! 🕐
