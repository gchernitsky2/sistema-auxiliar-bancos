#!/bin/bash

echo "🚀 DEPLOYMENT AUTOMÁTICO A RAILWAY"
echo "===================================="
echo ""

# Verificar si está logueado
echo "📋 Verificando sesión de Railway..."
if ! railway whoami > /dev/null 2>&1; then
    echo "❌ No estás logueado en Railway"
    echo "Por favor ejecuta: railway login"
    echo "Luego vuelve a ejecutar este script"
    exit 1
fi

echo "✅ Sesión activa en Railway"
echo ""

# Inicializar proyecto
echo "📦 Creando proyecto en Railway..."
railway init --name "sistema-auxiliar-bancos" || {
    echo "⚠️  El proyecto ya existe o hubo un error. Continuando..."
}

echo ""
echo "🗄️  Agregando base de datos MySQL..."
railway add --database mysql || {
    echo "⚠️  La base de datos ya existe. Continuando..."
}

echo ""
echo "⏳ Esperando que MySQL se inicialice (30 segundos)..."
sleep 30

echo ""
echo "🔑 Generando APP_KEY..."
APP_KEY=$(php artisan key:generate --show)
echo "APP_KEY generado: $APP_KEY"

echo ""
echo "⚙️  Configurando variables de entorno..."
railway variables set APP_NAME="Sistema Auxiliar Bancos"
railway variables set APP_ENV=production
railway variables set APP_KEY="$APP_KEY"
railway variables set APP_DEBUG=false
railway variables set LOG_CHANNEL=stack

echo ""
echo "📤 Desplegando aplicación a Railway..."
railway up --detach

echo ""
echo "⏳ Esperando deployment (60 segundos)..."
sleep 60

echo ""
echo "🗄️  Ejecutando migraciones..."
railway run php artisan migrate --force

echo ""
echo "✨ Optimizando aplicación..."
railway run php artisan config:cache
railway run php artisan route:cache

echo ""
echo "🌐 Obteniendo URL del sitio..."
DOMAIN=$(railway domain 2>&1)
echo "$DOMAIN"

echo ""
echo "=================================="
echo "✅ ¡DEPLOYMENT COMPLETADO!"
echo "=================================="
echo ""
echo "🌍 Tu sitio está disponible en:"
echo "$DOMAIN"
echo ""
echo "📊 Para ver logs: railway logs"
echo "🔧 Para abrir dashboard: railway open"
echo ""
