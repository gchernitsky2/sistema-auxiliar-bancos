#!/bin/bash

echo "🚀 Iniciando Sistema Auxiliar Bancos..."
echo "========================================"

# Detener cualquier servidor en el puerto 8006
echo "📍 Liberando puerto 8006..."
lsof -ti:8006 | xargs kill -9 2>/dev/null

# Limpiar caché
echo "🧹 Limpiando caché..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Iniciar servidor
echo "✅ Iniciando servidor Laravel en puerto 8006..."
php artisan serve --port=8006 &

# Esperar a que el servidor inicie
sleep 3

echo ""
echo "✅ ¡Sistema iniciado exitosamente!"
echo ""
echo "📱 Accede al sistema en:"
echo "   👉 http://localhost:8006"
echo ""
echo "📊 Módulos disponibles:"
echo "   • Dashboard: http://localhost:8006/dashboard-gray"
echo "   • Contabilidad: http://localhost:8006/contabilidad/dashboard"
echo "   • SAT/Facturas: http://localhost:8006/sat/facturas"
echo "   • Mercado Pago: http://localhost:8006/mercadopago/dashboard"
echo "   • Portal Cliente: http://localhost:8006/portal-cliente/login"
echo "   • Analytics IA: http://localhost:8006/analytics/dashboard"
echo "   • Cobranza: http://localhost:8006/cobranza/dashboard"
echo "   • Reportes: http://localhost:8006/reportes-avanzados/dashboard"
echo ""
echo "🔌 API REST disponible en:"
echo "   • http://localhost:8006/api/"
echo ""
echo "Para detener el servidor: ./STOP-SERVER.sh"
