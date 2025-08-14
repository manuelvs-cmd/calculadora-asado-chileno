#!/bin/bash
set -e

echo "🚀 Ejecutando build para Railway..."

# Instalar dependencias
composer install --no-dev --optimize-autoloader

# Generar clave de aplicación si no existe
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --show --no-ansi | head -1 | tr -d '\n' > .env.key
    export APP_KEY=$(cat .env.key)
fi

# Crear enlaces simbólicos de storage
php artisan storage:link

# Optimizar para producción
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Build completado"
