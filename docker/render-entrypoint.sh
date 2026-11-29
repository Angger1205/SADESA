#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

PORT="${PORT:-10000}"
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
elif [ -z "${APP_URL:-}" ] && [ -n "${RAILWAY_PUBLIC_DOMAIN:-}" ]; then
    export APP_URL="https://${RAILWAY_PUBLIC_DOMAIN}"
fi

APP_KEY="$(php -r '
    $k = getenv("APP_KEY") ?: "";
    if ($k === "") {
        echo "base64:" . base64_encode(random_bytes(32));
    } elseif (str_starts_with($k, "base64:") || strlen($k) === 32) {
        echo $k;
    } else {
        echo "base64:" . base64_encode(hash("sha256", $k, true));
    }
')"
export APP_KEY

mkdir -p \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    bootstrap/cache \
    public/uploads \
    database

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "${DB_PATH}")"
    if [ ! -f "${DB_PATH}" ]; then
        touch "${DB_PATH}"
    fi
    chown www-data:www-data "${DB_PATH}"
fi

php artisan storage:link --force || true
php artisan migrate --force

USER_COUNT="$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    echo App\Models\User::count();
')"

if [ "${USER_COUNT}" = "0" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache \
    /var/www/html/database \
    /var/www/html/public/uploads

exec apache2-foreground
