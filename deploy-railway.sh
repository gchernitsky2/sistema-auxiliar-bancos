#!/bin/bash

# 🚀 Script de Despliegue Automatizado para Railway
# Sistema Auxiliar Bancos → cherco.com.mx

set -e  # Detener si hay error

echo "======================================"
echo "🚀 Despliegue a Railway - cherco.com.mx"
echo "======================================"
echo ""

# Colores para output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Verificar que estamos en el directorio correcto
if [ ! -f "composer.json" ]; then
    echo -e "${RED}❌ Error: No estás en el directorio del proyecto${NC}"
    echo "Ejecuta: cd ~/App/sistema-auxiliar-bancos"
    exit 1
fi

echo -e "${BLUE}📋 Paso 1: Verificando autenticación en Railway...${NC}"
if ! railway whoami > /dev/null 2>&1; then
    echo -e "${YELLOW}⚠️  No estás logueado en Railway${NC}"
    echo "Por favor ejecuta: railway login"
    echo "Luego vuelve a ejecutar este script"
    exit 1
fi

echo -e "${GREEN}✓ Autenticado en Railway${NC}"
echo ""

echo -e "${BLUE}📋 Paso 2: Verificando proyecto Railway...${NC}"
if ! railway status > /dev/null 2>&1; then
    echo -e "${YELLOW}⚠️  No hay proyecto Railway inicializado${NC}"
    echo "Inicializando proyecto..."
    railway init
fi

echo -e "${GREEN}✓ Proyecto Railway listo${NC}"
echo ""

echo -e "${BLUE}📋 Paso 3: Configurando variables de entorno...${NC}"

# Configurar variables de entorno
echo "Configurando APP_NAME..."
railway variables set APP_NAME="Sistema Auxiliar Bancos" || true

echo "Configurando APP_ENV..."
railway variables set APP_ENV=production || true

echo "Configurando APP_DEBUG..."
railway variables set APP_DEBUG=false || true

echo "Configurando APP_URL..."
railway variables set APP_URL=https://cherco.com.mx || true

echo "Configurando APP_KEY..."
railway variables set APP_KEY=base64:5L2jQpknzBELl0gkiVD9rYH9Bfj68t+Mr9PBhUNFxh8= || true

echo "Configurando JWT_SECRET..."
railway variables set JWT_SECRET=XwiwwHQfUUGTsiZ7iqR4SWcsHlHQjkazVQv2EdvpRTLPWEVt3kb8rT4I9unJ7gYj || true

echo "Configurando SESSION_DRIVER..."
railway variables set SESSION_DRIVER=database || true

echo "Configurando CACHE_STORE..."
railway variables set CACHE_STORE=database || true

echo "Configurando QUEUE_CONNECTION..."
railway variables set QUEUE_CONNECTION=database || true

echo "Configurando LOG_CHANNEL..."
railway variables set LOG_CHANNEL=stack || true

echo "Configurando LOG_LEVEL..."
railway variables set LOG_LEVEL=error || true

echo -e "${GREEN}✓ Variables de entorno configuradas${NC}"
echo ""

echo -e "${BLUE}📋 Paso 4: Verificando base de datos MySQL...${NC}"
echo -e "${YELLOW}NOTA: Si no has agregado MySQL, ejecuta: railway add${NC}"
echo -e "${YELLOW}      y selecciona MySQL de la lista${NC}"
echo ""
read -p "¿Ya agregaste MySQL a tu proyecto? (s/n) " -n 1 -r
echo
if [[ ! $REPLY =~ ^[Ss]$ ]]; then
    echo -e "${RED}Por favor ejecuta: railway add${NC}"
    echo -e "${RED}Selecciona MySQL y luego vuelve a ejecutar este script${NC}"
    exit 1
fi

echo -e "${GREEN}✓ Base de datos MySQL confirmada${NC}"
echo ""

echo -e "${BLUE}📋 Paso 5: Desplegando a Railway...${NC}"
echo "Esto puede tardar 3-5 minutos..."
echo ""

railway up

echo ""
echo -e "${GREEN}✓ Despliegue completado!${NC}"
echo ""

echo -e "${BLUE}📋 Paso 6: Ejecutando migraciones...${NC}"
railway run php artisan migrate --force

echo ""
echo -e "${GREEN}✓ Migraciones ejecutadas${NC}"
echo ""

echo "======================================"
echo -e "${GREEN}🎉 ¡DESPLIEGUE COMPLETADO!${NC}"
echo "======================================"
echo ""

# Obtener la URL del proyecto
echo -e "${BLUE}📍 Tu aplicación está disponible en:${NC}"
railway status | grep -i "url" || echo "Ejecuta 'railway status' para ver la URL"
echo ""

echo -e "${YELLOW}📋 SIGUIENTE PASO: Conectar tu dominio${NC}"
echo ""
echo "1. Ejecuta: railway domain"
echo "2. Sigue las instrucciones para agregar el registro CNAME"
echo "3. Ve a tu proveedor de DNS (GoDaddy, etc.)"
echo "4. Agrega el registro CNAME que Railway te proporcione"
echo "5. Espera 30 min - 48 hrs para propagación de DNS"
echo ""

echo -e "${BLUE}🔧 Comandos útiles:${NC}"
echo "  railway logs          - Ver logs en tiempo real"
echo "  railway status        - Ver estado del proyecto"
echo "  railway open          - Abrir en navegador"
echo "  railway domain        - Configurar dominio"
echo ""

echo -e "${GREEN}✅ Todo listo! Lee INSTRUCCIONES-DEPLOY-CHERCO.md para más detalles${NC}"
echo ""
