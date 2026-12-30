# Publicar el portfolio

Guía para un hosting con Apache o LiteSpeed, PHP 8.2–8.4, SSH y Composer. Sustituye `tudominio.com` y las rutas por las tuyas.

## 1. En el hosting

- Elige PHP 8.2, 8.3 u 8.4, con las extensiones `pdo_sqlite`, `mbstring`, `openssl`, `dom` y `fileinfo`.
- Activa HTTPS para el dominio.
- Haz que el dominio apunte a la carpeta `public` del proyecto, nunca a la raíz: en la raíz están el `.env` y la base de datos.

## 2. Descargar el proyecto (por SSH)

```bash
git clone https://github.com/sandraCalahorra/SandraCalahorra.git portfolio
cd portfolio
composer install --no-dev --optimize-autoloader
cp .env.example .env
touch database/database.sqlite
pwd
```

`pwd` muestra la ruta del proyecto; hace falta en el paso 4. Si el repositorio es privado, GitHub pedirá un token o una clave SSH.

## 3. Subir los estilos y el JavaScript

La carpeta `public/build` no está en GitHub. En tu ordenador:

```powershell
npm run build
```

Sube la carpeta `public/build` completa a `portfolio/public/build` con FTP o el administrador de archivos. No subas `public/hot`: haría que la web buscara los estilos en tu ordenador.

## 4. Rellenar el `.env` del hosting

Cambia estas líneas y deja el resto como está:

```dotenv
APP_NAME=Portfolio
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com
APP_LOCALE=es
LOG_LEVEL=error

DB_CONNECTION=sqlite
DB_DATABASE=/ruta/que/muestra/pwd/database/database.sqlite

SESSION_DRIVER=file
CACHE_STORE=file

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

## 5. Ponerlo en marcha

```bash
php artisan key:generate --force
php artisan migrate --seed --force
php artisan optimize
```

Si cambias el `.env` más adelante, repite `php artisan optimize`.

Para entrar en el panel (`/admin`), crea tu acceso. Pide la contraseña por pantalla:

```bash
php artisan admin:user tu-correo@ejemplo.com
```

## 6. Comprobar

- La portada carga con estilos y con los tres proyectos.
- Un proyecto se abre y sigue funcionando al recargar la página.
- «Descargar CV» baja el PDF.
- Un mensaje del formulario llega al correo.
- `https://tudominio.com/.env` da error 404.

## Actualizar la web

Haz una copia de la base de datos y de `public/uploads`: guardan los proyectos, los textos, los mensajes y los archivos subidos desde el panel. Después:

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

Si has cambiado algo del diseño, ejecuta también `npm run build` en tu ordenador y vuelve a subir `public/build`.

## Si algo falla

- **La portada va, pero los proyectos dan 404:** falta `public/.htaccess` (es un archivo oculto) o el hosting no lo aplica.
- **Error 500:** revisa `storage/logs/laravel.log` y que se pueda escribir en `storage`, `bootstrap/cache` y `database`.
- **La página sale sin estilos o en blanco:** falta `public/build` o se ha subido `public/hot`.
- **No llegan los correos:** los mensajes siguen guardados en la base de datos. Mira el log y pregunta al hosting si permite conectar con `smtp.gmail.com` por el puerto 465.
