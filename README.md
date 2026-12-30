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
- `POST /api/contact` valida los mensajes, los guarda en la tabla privada `contact_messages` y envía un aviso por correo.

Los datos iniciales están en `database/seeders/PortfolioSeeder.php`. El seeder solo los carga si no hay ningún proyecto; después se gestionan desde el panel.

## Panel de administración

En `/admin` se crean, editan, ordenan, ocultan y borran proyectos, se cambian los textos de la portada y el CV, y se leen los mensajes del formulario. No está enlazado desde la web. Para crear el acceso o cambiar la contraseña:

```powershell
php artisan admin:user tu-correo@ejemplo.com
```

Los textos originales de la portada están en `resources/content/home.json`; lo que se guarda desde el panel tiene prioridad.

Las capturas y el CV subidos se guardan en `public/uploads`, que no está en Git. Los cambios del panel solo afectan a la base de datos donde se hacen: lo que edites en local no aparece en la web publicada.

## Avisos del formulario

El formulario guarda cada mensaje en la base de datos y avisa por correo a `CONTACT_EMAIL`. Con `MAIL_MAILER=log` el correo solo se escribe en `storage/logs/laravel.log`. Para enviarlo con Gmail, crea una contraseña de aplicación en la cuenta de Google y rellena en `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=tu-cuenta@gmail.com
MAIL_PASSWORD="contraseña de aplicación"
MAIL_FROM_ADDRESS=tu-cuenta@gmail.com
MAIL_FROM_NAME="Portfolio"
CONTACT_EMAIL=tu-cuenta@gmail.com
```

Si el envío falla, el mensaje sigue guardado y el error queda en el log.

## Publicación

Los pasos para subir la web a un hosting están en [DESPLIEGUE.md](DESPLIEGUE.md).
