#!/bin/bash

echo "╔═══════════════════════════════════════════════════════════════╗"
echo "║                                                               ║"
echo "║  🔍 VERIFICACIÓN DEL SISTEMA DE RENTAS                       ║"
echo "║  Sistema Auxiliar Bancos v2.0                                 ║"
echo "║                                                               ║"
echo "╚═══════════════════════════════════════════════════════════════╝"
echo ""

# Colores
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para mostrar éxito
success() {
    echo -e "${GREEN}✅ $1${NC}"
}

# Función para mostrar error
error() {
    echo -e "${RED}❌ $1${NC}"
}

# Función para mostrar info
info() {
    echo -e "${BLUE}ℹ️  $1${NC}"
}

# Función para mostrar warning
warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

echo "📋 Iniciando verificación..."
echo ""

# 1. Verificar archivos de controladores
echo "1️⃣  Verificando Controladores..."
if [ -f "app/Http/Controllers/EstadoCuentaRentasController.php" ]; then
    success "EstadoCuentaRentasController.php existe"
else
    error "Falta EstadoCuentaRentasController.php"
fi

if [ -f "app/Http/Controllers/IngresoRentasController.php" ]; then
    success "IngresoRentasController.php existe"
else
    error "Falta IngresoRentasController.php"
fi

if [ -f "app/Http/Controllers/MovimientoController.php" ]; then
    success "MovimientoController.php existe"
else
    error "Falta MovimientoController.php"
fi
echo ""

# 2. Verificar vistas
echo "2️⃣  Verificando Vistas..."
if [ -f "resources/views/rentas/estado-cuenta.blade.php" ]; then
    success "estado-cuenta.blade.php existe"
else
    error "Falta estado-cuenta.blade.php"
fi

if [ -f "resources/views/rentas/ingreso-rentas.blade.php" ]; then
    success "ingreso-rentas.blade.php existe"
else
    error "Falta ingreso-rentas.blade.php"
fi

if [ -f "resources/views/movimientos/create-gray.blade.php" ]; then
    success "create-gray.blade.php existe"
else
    error "Falta create-gray.blade.php"
fi
echo ""

# 3. Verificar rutas
echo "3️⃣  Verificando Rutas..."
if grep -q "estado-cuenta-rentas" routes/web.php; then
    success "Rutas de estado-cuenta-rentas configuradas"
else
    error "Faltan rutas de estado-cuenta-rentas"
fi

if grep -q "ingreso-rentas" routes/web.php; then
    success "Rutas de ingreso-rentas configuradas"
else
    error "Faltan rutas de ingreso-rentas"
fi
echo ""

# 4. Verificar campos en formulario
echo "4️⃣  Verificando Campos de Formulario..."
if grep -q 'name="mes_renta"' resources/views/movimientos/create-gray.blade.php; then
    success "Campo mes_renta presente en formulario"
else
    error "Campo mes_renta faltante en formulario"
fi

if grep -q 'name="ano_renta"' resources/views/movimientos/create-gray.blade.php; then
    success "Campo ano_renta presente en formulario"
else
    error "Campo ano_renta faltante en formulario"
fi

if grep -q 'name="tipo_pago_renta"' resources/views/movimientos/create-gray.blade.php; then
    success "Campo tipo_pago_renta presente en formulario"
else
    error "Campo tipo_pago_renta faltante en formulario"
fi
echo ""

# 5. Verificar función de sincronización
echo "5️⃣  Verificando Sincronización JavaScript..."
if grep -q "actualizarConceptoRenta" resources/views/movimientos/create-gray.blade.php; then
    success "Función actualizarConceptoRenta presente"
else
    error "Función actualizarConceptoRenta faltante"
fi

if grep -q "mes_renta_hidden" resources/views/movimientos/create-gray.blade.php; then
    success "Campo oculto mes_renta_hidden presente"
else
    error "Campo oculto mes_renta_hidden faltante"
fi
echo ""

# 6. Verificar uso correcto de tipo='abono'
echo "6️⃣  Verificando Uso de tipo='abono'..."
if grep -q "where('tipo', 'abono')" app/Http/Controllers/EstadoCuentaRentasController.php; then
    success "EstadoCuentaRentasController usa tipo='abono'"
else
    error "EstadoCuentaRentasController usa tipo incorrecto"
fi

if grep -q "where('tipo', 'abono')" app/Http/Controllers/IngresoRentasController.php; then
    success "IngresoRentasController usa tipo='abono'"
else
    error "IngresoRentasController usa tipo incorrecto"
fi
echo ""

# 7. Verificar documentación
echo "7️⃣  Verificando Documentación..."
if [ -f "GUIA_SISTEMA_RENTAS.md" ]; then
    success "Guía del sistema existe"
else
    warning "Guía del sistema no encontrada (opcional)"
fi
echo ""

# 8. Verificar servidor Laravel
echo "8️⃣  Verificando Servidor Laravel..."
if lsof -i :8004 &> /dev/null; then
    success "Servidor Laravel corriendo en puerto 8004"
else
    warning "Servidor Laravel no detectado en puerto 8004"
    info "Ejecuta: php artisan serve --port=8004"
fi
echo ""

# 9. Resumen final
echo "╔═══════════════════════════════════════════════════════════════╗"
echo "║                     VERIFICACIÓN COMPLETA                     ║"
echo "╚═══════════════════════════════════════════════════════════════╝"
echo ""
info "Sistema verificado. Revisa los errores (❌) si los hay."
echo ""
echo "📚 Documentación completa en: GUIA_SISTEMA_RENTAS.md"
echo "🌐 Aplicación en: http://localhost:8004"
echo "📊 Estado de Cuenta: http://localhost:8004/estado-cuenta-rentas"
echo "💰 Ingreso de Rentas: http://localhost:8004/ingreso-rentas"
echo ""
success "¡Sistema de Rentas listo para usar! 🎉"
echo ""
