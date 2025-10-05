#!/bin/bash

# Colores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

clear
echo -e "${GREEN}╔══════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║  🚀 DEPLOYMENT AUTOMÁTICO - SISTEMA AUXILIAR BANCOS  ║${NC}"
echo -e "${GREEN}╚══════════════════════════════════════════════════════╝${NC}"
echo ""

# Abrir Railway login
echo -e "${BLUE}🌐 Abriendo Railway para login...${NC}"
open "https://railway.app/login" 2>/dev/null || xdg-open "https://railway.app/login" 2>/dev/null

echo ""
echo -e "${YELLOW}Por favor completa el login en el navegador que se acaba de abrir${NC}"
echo ""

# Esperar login
echo -e "${BLUE}⏳ Esperando que completes el login...${NC}"
COUNTER=0
while ! railway whoami > /dev/null 2>&1; do
    if [ $COUNTER -eq 0 ]; then
        echo ""
        echo -e "${YELLOW}👉 Ejecuta este comando en otra terminal:${NC}"
        echo -e "${GREEN}   railway login${NC}"
        echo ""
    fi

    printf "."
    sleep 2
    COUNTER=$((COUNTER + 1))

    if [ $COUNTER -gt 60 ]; then
        echo ""
        echo -e "${RED}❌ Timeout. Por favor ejecuta manualmente:${NC}"
        echo -e "${GREEN}   1. railway login${NC}"
        echo -e "${GREEN}   2. ./deploy.sh${NC}"
        exit 1
    fi
done

echo ""
echo -e "${GREEN}✅ Login exitoso!${NC}"
echo ""

# Ejecutar deployment
echo -e "${BLUE}🚀 Iniciando deployment automático...${NC}"
./deploy.sh

echo ""
echo -e "${GREEN}╔══════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║            ✨ ¡TODO COMPLETADO! ✨                   ║${NC}"
echo -e "${GREEN}╚══════════════════════════════════════════════════════╝${NC}"
