#!/bin/sh
set -e

cd /var/www/html

# Ensure .env exists inside the container
if [ ! -f /var/www/html/.env ] && [ -f /var/www/html/.env.example ]; then
    cp /var/www/html/.env.example /var/www/html/.env
fi

# Generate APP_KEY if empty
if [ -z "${APP_KEY:-}" ] && ! grep -q '^APP_KEY=base64:' /var/www/html/.env 2>/dev/null; then
    php artisan key:generate --force --no-interaction
fi

# Ensure required storage subdirectories exist (especially when volume is mounted)
mkdir -p /var/www/html/storage/app/public/products \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

# Set proper ownership and permissions for Apache (www-data)
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Ensure public/storage symlink is active
if [ -L /var/www/html/public/storage ] || [ -e /var/www/html/public/storage ]; then
    rm -rf /var/www/html/public/storage
fi
php artisan storage:link --no-interaction

# Run database migrations
php artisan migrate --force --no-interaction

exec apache2-foreground
