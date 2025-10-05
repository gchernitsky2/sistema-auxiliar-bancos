#!/bin/bash

clear
echo "╔════════════════════════════════════════════════════╗"
echo "║   🚀 SISTEMA AUXILIAR BANCOS - DEPLOY AUTOMÁTICO  ║"
echo "╚════════════════════════════════════════════════════╝"
echo ""
echo "Este script va a:"
echo "  1️⃣  Abrirte Railway para login (si no estás logueado)"
echo "  2️⃣  Deployar TODO automáticamente"
echo "  3️⃣  Darte la URL final funcionando"
echo ""
read -p "Presiona ENTER para comenzar..."

echo ""
echo "📋 Verificando Railway CLI..."
if ! command -v railway &> /dev/null; then
    echo "❌ Railway CLI no está instalado"
    echo "Instalando Railway CLI..."
    brew install railway
fi

echo ""
echo "🔐 Verificando sesión..."
if ! railway whoami > /dev/null 2>&1; then
    echo "⚠️  No estás logueado. Abriendo navegador para login..."
    echo ""
    echo "👉 Sigue estos pasos:"
    echo "   1. Se abrirá tu navegador"
    echo "   2. Haz login con GitHub o Email"
    echo "   3. Vuelve aquí cuando termine"
    echo ""
    read -p "Presiona ENTER cuando estés listo..."

    # Abrir Railway login
    open "https://railway.app/login"

    echo ""
    echo "Ejecuta este comando en otra terminal para completar login:"
    echo "   railway login"
    echo ""
    read -p "Presiona ENTER cuando hayas hecho login..."

    # Verificar login
    if ! railway whoami > /dev/null 2>&1; then
        echo "❌ Login no completado. Por favor ejecuta 'railway login' primero"
        exit 1
    fi
fi

echo "✅ Sesión activa: $(railway whoami)"
echo ""

# Ejecutar deploy automático
echo "🚀 Iniciando deployment automático..."
./deploy.sh

echo ""
echo "╔════════════════════════════════════════════════════╗"
echo "║              ✨ ¡DEPLOYMENT COMPLETADO! ✨        ║"
echo "╚════════════════════════════════════════════════════╝"
