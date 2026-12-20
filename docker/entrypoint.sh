#!/bin/sh
set -e
cd /var/www/html

[ -f .env ] || cp .env.example .env

composer install --no-interaction --prefer-dist
[ -d node_modules/.bin ] || npm install
[ -f public/build/manifest.json ] || npm run build

grep -q '^APP_KEY=base64' .env || php artisan key:generate --force
[ -e public/storage ] || php artisan storage:link || true

php artisan migrate --force

COUNT=$(php artisan tinker --execute='echo \App\Models\User::count();' | tail -n 1)
if [ "$COUNT" = "0" ]; then
  php artisan db:seed --force
fi

export PHP_CLI_SERVER_WORKERS=4
exec php -S 0.0.0.0:8000 -t public