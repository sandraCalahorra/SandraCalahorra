# Sandra Calahorra · Portfolio

Portfolio desarrollado con Laravel 12, Vue 3, Vue Router y Vite.

## Desarrollo local

Usa PHP 8.2–8.4 con PDO SQLite y Node.js 20.19+ o 22.12+. En una instalación nueva, ejecuta desde la raíz:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File database/database.sqlite
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Abre http://127.0.0.1:8000. Para recarga en desarrollo, ejecuta `npm run dev` en otra terminal.

Si ya tienes una base de datos configurada en `.env`, ejecuta `php artisan migrate --seed` para añadir las tablas y cargar los tres casos iniciales.

## Contenido y rutas

- `resources/js/rutas.js` define la portada y las páginas de caso de estudio.
- `GET /api/projects` devuelve el listado ordenado de proyectos.
- `GET /api/projects/{slug}` devuelve el caso y el siguiente proyecto.
- `POST /api/contact` valida y guarda los mensajes en la tabla privada `contact_messages`.

Los datos iniciales están en `database/seeders/PortfolioSeeder.php`. Para publicar un cambio en los textos, edita ese archivo y ejecuta `php artisan migrate --seed`: el seeder crea los proyectos que falten, actualiza los existentes y borra los que ya no estén en el archivo. El formulario guarda los mensajes en la base de datos y no envía correo.
