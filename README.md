# Laravel Nagios Sales Monitoring

Sistema de monitoreo de ventas por regiones para Nagios desarrollado en Laravel con Sail.

## 📋 Descripción

Esta aplicación compara las ventas por hora de diferentes regiones con las ventas de Península y Baleares, generando alertas para Nagios cuando las ventas de una región superan el 50% del valor de referencia.

## 🚀 Características

- **Comparación hora por hora**: Cada región se compara con la misma hora de Península y Baleares
- **Soporte para app/no-app**: Distingue entre ventas de aplicación móvil y otras fuentes
- **Códigos de estado Nagios**: Retorna códigos estándar (OK/WARNING/UNKNOWN)
- **Dockerizado**: Utiliza Laravel Sail para desarrollo local
- **Importación CSV**: Carga datos desde archivos CSV automáticamente

## 🛠️ Instalación

### Prerrequisitos
- Docker Desktop
- Git

### Pasos de instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/smak0806/app-laravel-nagios.git
   cd app-laravel-nagios
   ```

2. **Iniciar con Docker Sail**
   ```bash
   # Copiar archivo de configuración
   cp .env.example .env
   
   # Iniciar contenedores
   ./vendor/bin/sail up -d
   
   # Generar clave de aplicación
   ./vendor/bin/sail artisan key:generate
   
   # Ejecutar migraciones
   ./vendor/bin/sail artisan migrate
   
   # Importar datos de ejemplo
   ./vendor/bin/sail artisan db:seed
   ```

3. **Configurar alias (opcional)**
   ```bash
   # Linux/macOS
   echo "alias sail='./vendor/bin/sail'" >> ~/.bashrc && source ~/.bashrc
   
   # Windows PowerShell
   Set-Alias -Name sail -Value "./vendor/bin/sail"
   ```

## 📊 Uso

### Comando principal de Nagios
```bash
./vendor/bin/sail artisan nagios:check-sales
```

### Códigos de respuesta
- **0 (OK)**: No hay incidencias
- **1 (WARNING)**: Se encontraron ventas que superan el threshold
- **3 (UNKNOWN)**: Error en el proceso

### Ejemplo de salida
```
WARNING - Incidencia ventas horas | store pt, app=0, hora = 0, valor = 1879.00 | store fr, app=1, hora = 12, valor = 850.00
```

## 🔄 Configuración del Cron

Para automatizar las verificaciones, agregar a crontab:

```bash
# Ejecutar cada 5 minutos
*/5 * * * * cd /path/to/app && ./vendor/bin/sail artisan nagios:check-sales
```

O usar el scheduler de Laravel:
```bash
# Ejecutar el scheduler cada minuto
* * * * * cd /path/to/app && ./vendor/bin/sail artisan schedule:run >> /dev/null 2>&1
```

## 📁 Estructura del proyecto

```
app-laravel-nagios/
├── app/
│   ├── Console/Commands/
│   │   └── NagiosCheckSales.php    # Comando principal de verificación
│   └── Models/
│       ├── SalesData.php           # Modelo de datos de ventas
│       └── StoreWebsite.php        # Modelo de tiendas
├── database/
│   ├── migrations/                 # Migraciones de BD
│   └── seeders/
│       ├── SalesDataSeeder.php     # Importador de CSV
│       └── datos.csv               # Archivo de datos
└── README.md
```

## 🗃️ Base de datos

### Tabla `sales_data`
- `hora`: Hora del día (0-23)
- `pedidos_minimos`: Número de pedidos mínimos
- `store_id`: ID de la tienda
- `app`: Indica si es desde app móvil (0/1)

### Tabla `store_website`
- `website_id`: ID único de la tienda
- `code`: Código de la región (pt, fr, it, ea, ic)
- `name`: Nombre descriptivo de la región

## 🧮 Lógica de comparación

Para cada registro de venta:
1. Se obtiene el valor de referencia de Península y Baleares (store_id = 1) para la misma hora y tipo de app
2. Se calcula el threshold: `referencia / 2`
3. Si `valor_region >= threshold`, se incluye en la alerta

## 🛠️ Comandos útiles

```bash
# Ver logs en tiempo real
./vendor/bin/sail artisan schedule:work

# Reimportar datos
./vendor/bin/sail artisan migrate:fresh --seed

# Acceder a la base de datos
./vendor/bin/sail mysql

# Ver contenedores activos
./vendor/bin/sail ps

# Detener aplicación
./vendor/bin/sail down
```

Para añadir el cronjob en produccion se puede modificar el crontab:

0 0 * * * = Minuto Hora Día Mes DíaSemana
│ │ │ │ │
│ │ │ │ └── Día de la semana (0-7, donde 0 y 7 = domingo)
│ │ │ └──── Mes (1-12)
│ │ └────── Día del mes (1-31)
│ └──────── Hora (0-23)
└────────── Minuto (0-59)

# Ejecutar todos los días a medianoche
0 0 * * * cd /path/to/app && ./vendor/bin/sail artisan nagios:check-sales




## 🤝 Contribución

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/nueva-funcionalidad`)
3. Commit tus cambios (`git commit -m 'Agregar nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 👤 Autor

**smak0806**
- GitHub: [@smak0806](https://github.com/smak0806)

---

*Desarrollado para monitoreo de ventas en tiempo real con integración Nagios*