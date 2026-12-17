# ProfeHub

ProfeHub centraliza la consulta de profesores, materias y grupos académicos. El proyecto usa Laravel, Eloquent y SQLite para desarrollo local.

## Requisitos

- PHP 8.3 o superior con la extensión PDO SQLite
- Composer
- Node.js y npm para compilar Tailwind CSS

## Configuración local

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run build
php artisan test
```

Durante el desarrollo, usa `npm run dev` en lugar de `npm run build` para mantener Vite activo.

La base de datos SQLite se crea en `database/database.sqlite`. El seeder crea la cuenta de desarrollo `admin@profehub.test` con contraseña `password`; no uses esas credenciales en producción.
