#!/bin/bash
set -e

echo "🔄 Ejecutando deployment de base de datos..."

# Ejecutar migraciones
echo "📊 Ejecutando migraciones..."
php artisan migrate --force

# Verificar si hay productos en la base de datos
echo "🌱 Verificando productos en base de datos..."
PRODUCT_COUNT=$(php artisan tinker --execute="echo \App\Models\Product::count();" 2>/dev/null | tail -1 || echo "0")

if [ "$PRODUCT_COUNT" -eq "0" ]; then
    echo "📦 Ejecutando seeders (primera vez)..."
    php artisan db:seed --class=ProductSeeder --force
else
    echo "✅ Productos ya existen, saltando seeders"
fi

echo "✅ Deployment de base de datos completado"
