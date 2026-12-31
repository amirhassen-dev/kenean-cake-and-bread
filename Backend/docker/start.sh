#!/bin/sh
set -e

PORT="${PORT:-10000}"
export PORT

cd /var/www/html

# Ensure writable Laravel storage & cache directories exist (important when mounting a persistent disk)
mkdir -p \
    storage/app/public/avatars \
    storage/app/public/products \
    storage/app/public/settings \
    storage/app/public/custom_cakes \
    storage/app/private/payment_screenshots \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache || true
chmod -R ug+rwX storage bootstrap/cache || true

# Render Nginx config for Render's assigned $PORT
envsubst '${PORT}' < /etc/nginx/http.d/default.conf.template > /etc/nginx/http.d/default.conf

# Link public storage symlink cleanly
if [ -L public/storage ] || [ ! -e public/storage ]; then
    rm -f public/storage
    php artisan storage:link --force || true
fi

# Refresh caches at runtime so Render environment variables take effect
php artisan config:clear || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Optional: run database migrations automatically when RUN_MIGRATIONS=true
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    echo "Running database migrations..."
    php artisan migrate --force || echo "WARNING: Migration step failed; continuing startup."
fi

# Start PHP-FPM in background and keep Nginx in foreground (PID 1)
php-fpm -D
exec nginx -g "daemon off;"
