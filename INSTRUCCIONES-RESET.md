# INSTRUCCIONES PARA RESETEAR LA BASE DE DATOS

## Problema
Si la página no carga, es porque faltan las tablas en la base de datos.

## Solución

### Opción 1: Si usas Laravel Sail (Docker)
```bash
.\vendor\bin\sail artisan migrate:fresh --seed
```

### Opción 2: Si tienes PHP instalado localmente
```bash
php artisan migrate:fresh --seed
```

### Opción 3: Si usas XAMPP/WAMP
1. Abre la terminal en la carpeta del proyecto
2. Ejecuta:
```bash
php artisan migrate:fresh --seed
```

## ¿Qué hace este comando?
- `migrate:fresh` - Borra todas las tablas y las recrea desde cero
- `--seed` - Ejecuta los seeders para crear datos de prueba

## Usuario de prueba creado
- **Email:** admin@test.com
- **Password:** password
- **Username:** admin

## Después de ejecutar
La aplicación debería funcionar correctamente con:
- 10 usuarios de prueba
- Artículos distribuidos entre los usuarios
- Base de datos limpia y lista

