# Instalador para Windows (PowerShell). Uso:  .\setup.ps1 dental-citas
# Requisitos: PHP 8.2+, Composer, Node 20+ y MySQL 8 (Laragon los incluye).
$ErrorActionPreference = 'Stop'
$Src = $PSScriptRoot
$App = if ($args.Count -gt 0) { $args[0] } else { 'dental-citas' }

foreach ($cmd in 'php', 'composer', 'node', 'npm') {
    if (-not (Get-Command $cmd -ErrorAction SilentlyContinue)) {
        throw "Falta '$cmd'. Instala Laragon (https://laragon.org) o agrega $cmd al PATH."
    }
}

composer create-project laravel/laravel $App
Set-Location $App

composer config --no-plugins allow-plugins.pestphp/pest-plugin true
composer require livewire/livewire
composer require pestphp/pest pestphp/pest-plugin-laravel --dev --with-all-dependencies --no-interaction
php artisan pest:install --no-interaction

Remove-Item tests/Feature/ExampleTest.php, tests/Unit/ExampleTest.php -ErrorAction SilentlyContinue

# Copia el código del proyecto encima del proyecto Laravel
Get-ChildItem -Path $Src -Force |
    Where-Object { $_.Name -notin @('setup.sh', 'setup.ps1', 'LEEME.md') } |
    ForEach-Object { Copy-Item $_.FullName -Destination . -Recurse -Force }

# Configuración local para MySQL
$envFile = Get-Content .env
$envFile = $envFile `
    -replace '^DB_CONNECTION=.*', 'DB_CONNECTION=mysql' `
    -replace '^#\s*DB_HOST=.*', 'DB_HOST=127.0.0.1' `
    -replace '^#\s*DB_PORT=.*', 'DB_PORT=3306' `
    -replace '^#?\s*DB_DATABASE=.*', 'DB_DATABASE=dental_citas' `
    -replace '^#\s*DB_USERNAME=.*', 'DB_USERNAME=root' `
    -replace '^#\s*DB_PASSWORD=.*', 'DB_PASSWORD='
Set-Content .env $envFile

# Playwright
npm install
npm install -D @playwright/test
npx playwright install chromium
npm pkg set "scripts.e2e=php artisan migrate:fresh --seed --force && playwright test"

Write-Host ""
Write-Host "Listo. Siguientes pasos:"
Write-Host "  1) Crea la base:  mysql -u root -e `"CREATE DATABASE dental_citas CHARACTER SET utf8mb4`""
Write-Host "  2) cd $App ; php artisan migrate --seed ; php artisan serve"
Write-Host "  3) Pruebas:       vendor/bin/pest --coverage   |   npm run e2e"
