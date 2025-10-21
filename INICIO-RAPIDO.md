# ⚡ INICIO RÁPIDO - Desplegar en cherco.com.mx

## 🎯 Objetivo
Hostear el Sistema Auxiliar Bancos en **https://cherco.com.mx**

---

## 📝 Resumen Ejecutivo

**Plataforma**: Railway (hosting gratis con MySQL incluido)
**Repositorio**: ✅ Ya está en GitHub
**Código**: ✅ Ya está preparado
**Configuración**: ✅ Ya está lista

**Lo único que falta**: Ejecutar el despliegue

---

## 🚀 2 Opciones para Desplegar

### Opción 1: Via Terminal (Más Rápido) ⚡

```bash
# 1. Ir al directorio
cd ~/App/sistema-auxiliar-bancos

# 2. Login en Railway (se abre el navegador)
railway login

# 3. Ejecutar script automático
./deploy-railway.sh
```

**Tiempo estimado**: 10 minutos

**Lee**: `INSTRUCCIONES-DEPLOY-CHERCO.md` para detalles completos.

---

### Opción 2: Via Web (Más Visual) 🌐

1. Ve a https://railway.app
2. Regístrate/Login con GitHub
3. Nuevo Proyecto → "Deploy from GitHub repo"
4. Selecciona: **gchernitsky2/sistema-auxiliar-bancos**
5. Agrega MySQL
6. Configura variables de entorno
7. Agrega dominio cherco.com.mx

**Tiempo estimado**: 15 minutos

**Lee**: `DEPLOY-WEB-RAILWAY.md` para guía paso a paso con capturas.

---

## 📚 Documentación Disponible

| Archivo | Descripción |
|---------|-------------|
| **INSTRUCCIONES-DEPLOY-CHERCO.md** | Guía completa vía terminal |
| **DEPLOY-WEB-RAILWAY.md** | Guía completa vía web |
| **deploy-railway.sh** | Script automatizado |
| **INICIO-RAPIDO.md** | Este archivo (resumen) |

---

## ✅ Checklist de 5 Pasos

```
[ ] 1. Login en Railway
[ ] 2. Crear proyecto y desplegar desde GitHub
[ ] 3. Agregar MySQL
[ ] 4. Configurar variables de entorno
[ ] 5. Conectar dominio cherco.com.mx
```

**¡Eso es todo!** En 30-60 minutos tu sistema estará en vivo.

---

## 🔗 Enlaces Importantes

- **Railway**: https://railway.app
- **GitHub Repo**: https://github.com/gchernitsky2/sistema-auxiliar-bancos
- **Docs Railway**: https://docs.railway.app

---

## 💡 Consejos

1. **Usa la Opción 1 (Terminal)** si te sientes cómodo con comandos
2. **Usa la Opción 2 (Web)** si prefieres interfaz visual
3. **El script automatizado** hace el 80% del trabajo por ti
4. **Railway es GRATIS** para empezar ($5 de crédito al mes)
5. **La propagación de DNS** puede tardar 30 min - 48 hrs

---

## 🆘 Si tienes problemas

1. Lee los logs: `railway logs`
2. Verifica variables de entorno en Railway dashboard
3. Revisa que MySQL esté agregado
4. Ejecuta: `railway run php artisan migrate --force`

---

## 🎉 Resultado Final

Una vez completado, tu sistema estará en:

**https://cherco.com.mx**

Con:
- ✅ HTTPS (SSL gratis)
- ✅ Base de datos MySQL
- ✅ Backups automáticos
- ✅ Escalabilidad
- ✅ 99.9% uptime

---

## ⏱️ Tiempo Total Estimado

- **Setup inicial**: 10-15 min
- **Despliegue**: 3-5 min
- **Configuración DNS**: 30 min - 48 hrs (propagación)

---

**¿Listo? Elige tu opción y comienza:**

- 💻 Terminal: `./deploy-railway.sh`
- 🌐 Web: https://railway.app

---

**Creado por Claude Code** 🤖
