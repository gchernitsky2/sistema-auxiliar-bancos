#!/bin/bash

echo "🛑 Deteniendo Sistema Auxiliar Bancos..."
lsof -ti:8006 | xargs kill -9 2>/dev/null
echo "✅ Servidor detenido correctamente"
