# ProfeHub

ProfeHub es una plataforma web universitaria para consultar profesores, materias y grupos académicos antes de la inscripción. Los estudiantes pueden navegar el directorio sin iniciar sesión; los administradores autenticados gestionan la información académica.

## Arquitectura y tecnologías

Aplicación monolítica construida con **Laravel MVC**: controladores y Form Requests para la lógica y validación de servidor, modelos Eloquent para persistencia, rutas web y vistas Blade. Usa **SQLite** para desarrollo local y **Tailwind CSS** compilado con Vite para la interfaz.

## Requisitos

- PHP 8.3 o superior, con las extensiones PDO SQLite y mbstring.
- Composer.
- Node.js 20.19 o superior y npm para compilar Tailwind CSS.

## Instalación local en Windows

1. Clona el repositorio y entra a su carpeta:

   ```powershell
   git clone --branch samuel https://github.com/SamuelMRodriguezT916/ProfeHub.git
   Set-Location ProfeHub
   ```

2. Instala las dependencias de PHP y crea la configuración local si aún no existe:

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Crea y carga la base SQLite con datos de prueba:

   ```powershell
   php artisan migrate --seed
   ```

   La configuración de `.env.example` guarda la base en `database/database.sqlite`.
   El catálogo de demostración incluye 20 profesores (18 activos), 13 materias y 26 grupos; puedes volver a ejecutar `php artisan db:seed` sin duplicar esos registros.

4. Instala y compila los recursos de interfaz. Para desarrollo, deja Vite ejecutándose:

   ```powershell
   npm install
   npm run dev
   ```

5. En otra terminal, inicia Laravel:

   ```powershell
   php artisan serve
   ```

   Abre `http://127.0.0.1:8000`.

## Acceso de administrador de prueba

- **Correo:** `admin@profehub.test`
- **Contraseña:** `password`

Son credenciales locales de desarrollo; cámbialas antes de cualquier despliegue.

## Historias de usuario del Sprint 1

- **PH-38:** protección de rutas administrativas basada en roles.
- **PH-41:** inicio y cierre de sesión de administrador con protección de sesión.
- **PH-32:** gestión CRUD de profesores.
- **PH-35:** validación de campos obligatorios y formatos.
- **PH-36:** prevención de correos y nombres completos duplicados.
- **PH-27:** navegación principal adaptable.
- **PH-10:** búsqueda pública de profesores.
- **PH-17:** presentación de resultados en tarjetas con grupos.
- **PH-20:** estado vacío para búsquedas sin coincidencias.
- **PH-11:** perfil público de profesor.
- **PH-12:** materias y grupos impartidos en el perfil.

## Verificación

```powershell
php artisan route:list
php artisan view:clear
php artisan test
```
