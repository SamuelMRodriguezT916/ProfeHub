# ProfeHub

ProfeHub centraliza la consulta de profesores, materias y grupos académicos. El proyecto usa Laravel, Eloquent y SQLite para desarrollo local.

## Requisitos

- PHP 8.3 o superior con la extensión PDO SQLite
- Composer

## Configuración local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
```

La base de datos SQLite se crea en `database/database.sqlite`. El seeder crea la cuenta de desarrollo `admin@profehub.test` con contraseña `password`; no uses esas credenciales en producción.
