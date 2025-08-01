# Script completo de setup para la aplicación Nagios Laravel
$ErrorActionPreference = "Stop"

Write-Host "🚀 Configurando aplicación Laravel Nagios..." -ForegroundColor Green

# 1. Crear el proyecto Laravel con Sail
Write-Host "📦 Creando proyecto Laravel..." -ForegroundColor Yellow
Invoke-WebRequest -Uri "https://laravel.build/app-laravel-nagios?with=mysql,redis" -OutFile "build-laravel.sh"
bash build-laravel.sh

# 2. Cambiar al directorio del proyecto
Set-Location app-laravel-nagios

# 3. Iniciar los contenedores
Write-Host "🐳 Iniciando contenedores Docker..." -ForegroundColor Yellow
./vendor/bin/sail up -d

# 4. Esperar que los servicios estén listos
Write-Host "⏳ Esperando servicios..." -ForegroundColor Yellow
Start-Sleep -Seconds 30

# 5. Generar clave de aplicación
Write-Host "🔑 Generando clave de aplicación..." -ForegroundColor Yellow
./vendor/bin/sail artisan key:generate

# 6. Copiar el archivo CSV al directorio de seeders
Write-Host "📄 Copiando archivo CSV..." -ForegroundColor Yellow
# Asumiendo que el CSV está en el directorio padre
Copy-Item "../datos.csv" "database/seeders/datos.csv"

# 7. Ejecutar migraciones
Write-Host "📊 Ejecutando migraciones..." -ForegroundColor Yellow
./vendor/bin/sail artisan migrate

# 8. Ejecutar seeders para importar datos
Write-Host "🌱 Importando datos del CSV..." -ForegroundColor Yellow
./vendor/bin/sail artisan db:seed

# 9. Probar el comando Nagios
Write-Host "🔍 Probando comando Nagios..." -ForegroundColor Yellow
./vendor/bin/sail artisan nagios:check-sales

Write-Host "✅ Setup completado!" -ForegroundColor Green
Write-Host ""
Write-Host "📋 Comandos útiles:" -ForegroundColor White
Write-Host "   ./vendor/bin/sail artisan nagios:check-sales  # Ejecutar check de Nagios" -ForegroundColor Gray
Write-Host "   ./vendor/bin/sail artisan migrate:fresh --seed # Resetear datos" -ForegroundColor Gray
Write-Host "   ./vendor/bin/sail down                        # Detener contenedores" -ForegroundColor Gray