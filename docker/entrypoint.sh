#!/bin/sh
set -e
cd /var/www/html

[ -f .env ] || cp .env.example .env

composer install --no-interaction --prefer-dist
npm ci
npm run build

grep -q '^APP_KEY=base64' .env || php artisan key:generate --force
[ -e public/storage ] || php artisan storage:link || true

until php artisan migrate --force; do echo "En attente de MySQL..."; sleep 3; done

COUNT=$(php artisan tinker --execute='echo \App\Models\User::count();' | tail -n 1)
if [ "$COUNT" = "0" ]; then
  php artisan db:seed --force
fi

export PHP_CLI_SERVER_WORKERS=4
exec php -S 0.0.0.0:8000 -t public