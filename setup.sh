#!/usr/bin/env bash
# Crea el proyecto Laravel y copia encima todo este código.
# Requisitos: PHP 8.2+, Composer, Node 20+, MySQL 8.
set -euo pipefail

SRC="$(cd "$(dirname "$0")" && pwd)"
APP="${1:-dental-citas}"

composer create-project laravel/laravel "$APP"
cd "$APP"

composer config --no-plugins allow-plugins.pestphp/pest-plugin true
composer require livewire/livewire
composer require pestphp/pest pestphp/pest-plugin-laravel --dev --with-all-dependencies --no-interaction
php artisan pest:install --no-interaction

rm -f tests/Feature/ExampleTest.php tests/Unit/ExampleTest.php

# Copia el código del proyecto (sobrescribe routes, tests/Pest.php, etc.)
(cd "$SRC" && tar cf - --exclude=setup.sh --exclude=LEEME.md .) | tar xf -

# Configuración local para MySQL
sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=mysql/' .env
sed -i 's/^# *DB_HOST=.*/DB_HOST=127.0.0.1/; s/^# *DB_PORT=.*/DB_PORT=3306/' .env
sed -i 's/^# *DB_DATABASE=.*/DB_DATABASE=dental_citas/; s/^DB_DATABASE=.*/DB_DATABASE=dental_citas/' .env
sed -i 's/^# *DB_USERNAME=.*/DB_USERNAME=root/; s/^# *DB_PASSWORD=.*/DB_PASSWORD=/' .env

# Playwright
npm install
npm install -D @playwright/test
npx playwright install chromium
npm pkg set scripts.e2e="php artisan migrate:fresh --seed --force && playwright test"

echo
echo "Listo. Siguientes pasos:"
echo "  1) Crea la base:  mysql -u root -e 'CREATE DATABASE dental_citas CHARACTER SET utf8mb4'"
echo "  2) cd $APP && php artisan migrate --seed && php artisan serve"
echo "  3) Pruebas:       vendor/bin/pest --coverage   |   npm run e2e"
