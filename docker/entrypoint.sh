#!/bin/sh
set -eu

cd /var/www/html

if [ "${WAIT_FOR_APP:-false}" = "true" ]; then
    echo "Aguardando a aplicacao ficar pronta..."
    until [ -f storage/framework/.docker-ready ]; do
        sleep 2
    done
    exec "$@"
fi

if [ ! -f .env ]; then
    cp .env.example .env
    echo "Arquivo .env criado a partir de .env.example"
fi

mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

touch storage/logs/laravel.log
chown -R www-data:www-data storage bootstrap/cache || true
chmod -R ug+rwx storage bootstrap/cache || true

if [ ! -f vendor/autoload.php ]; then
    echo "Instalando dependencias PHP..."
    find vendor -mindepth 1 -delete 2>/dev/null || true
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if ! grep -Eq '^APP_KEY=base64:.+' .env; then
    php artisan key:generate --force --ansi
fi

if [ ! -x node_modules/.bin/vite ]; then
    echo "Instalando dependencias Node..."
    if [ -f package-lock.json ]; then
        npm ci
    else
        npm install
    fi
fi

if [ ! -f public/build/manifest.json ]; then
    echo "Compilando assets..."
    npm run build
fi

if [ ! -e public/storage ]; then
    php artisan storage:link --ansi
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    echo "Aguardando MySQL em ${DB_HOST:-mysql}:${DB_PORT:-3306}..."
    until php -r '
        try {
            new PDO(
                "mysql:host=" . getenv("DB_HOST") . ";port=" . getenv("DB_PORT") . ";dbname=" . getenv("DB_DATABASE"),
                getenv("DB_USERNAME"),
                getenv("DB_PASSWORD")
            );
            exit(0);
        } catch (Throwable $e) {
            exit(1);
        }
    '; do
        sleep 2
    done

    php artisan migrate --force --ansi

    if [ "${SEED_DATABASE:-false}" = "true" ]; then
        USER_COUNT="$(php -r '
            require "vendor/autoload.php";
            $app = require "bootstrap/app.php";
            $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
            echo (int) Illuminate\Support\Facades\DB::table("users")->count();
        ')"
        if [ "$USER_COUNT" = "0" ]; then
            echo "Populando banco inicial..."
            php artisan db:seed --force --ansi
        fi
    fi
fi

touch storage/framework/.docker-ready
chown www-data:www-data storage/framework/.docker-ready || true

exec "$@"
