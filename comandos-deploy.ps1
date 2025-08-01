# Script simple para iniciar app-laravel-nagios con Laravel Sail
# Ejecutar desde PowerShell

$ErrorActionPreference = "Stop"

# Crear el proyecto Laravel con Sail
Invoke-WebRequest -Uri "https://laravel.build/app-laravel-nagios?with=mysql,redis" -UseBasicParsing | Select-Object -ExpandProperty Content | bash

# Cambiar al directorio del proyecto
Set-Location app-laravel-nagios

# Iniciar los contenedores
./vendor/bin/sail up -d

# Generar la clave de la aplicación
./vendor/bin/sail artisan key:generate

# Ejecutar las migraciones
./vendor/bin/sail artisan migrate

Write-Host "✅ Aplicación iniciada en http://localhost" -ForegroundColor Green

# Configurar alias temporal
Set-Alias -Name sail -Value "./vendor/bin/sail"

# Para hacer el alias permanente
Add-Content $PROFILE 'Set-Alias -Name sail -Value "./vendor/bin/sail"'