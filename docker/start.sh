#!/bin/sh
set -e

export PORT="${PORT:-10000}"
echo "Listen ${PORT}" > /etc/apache2/ports.conf

if [ -z "$APP_SECRET" ]; then
    echo "APP_SECRET is not set" >&2
    exit 1
fi

# Laravel needs a 32-byte key; derive it from the secret the host generated
export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_SECRET"), true));')"
export APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost:${PORT}}}"

mkdir -p storage/app/private storage/app/public storage/logs \
    storage/framework/cache/data storage/framework/sessions storage/framework/views
touch database/database.sqlite

php artisan migrate --force
php artisan db:seed --force
php artisan storage:link --force
php artisan config:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
