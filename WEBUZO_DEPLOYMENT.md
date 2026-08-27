# Deploy GIMS Hospital on Webuzo

This application is Laravel 13 and requires PHP 8.3 or newer with Composer and
the MySQL PDO extension. Docker is not required.

## 1. Configure PHP

In Webuzo, open **Apps > MultiPHP Manager**, select the website domain, and set
PHP 8.3 or newer. Enable the common Laravel extensions, including `ctype`,
`curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pdo`,
`pdo_mysql`, `session`, `tokenizer`, and `xml`.

## 2. Upload the application

Upload the project to a directory outside the public web root, for example:

```text
/home/USERNAME/gims
```

Do not expose the entire Laravel project as the domain root. In Webuzo, open
**Domains > Manage Domains > Edit** and set the domain path/document root to:

```text
/home/USERNAME/gims/public
```

Replace `USERNAME` with the Webuzo account username. If Webuzo does not allow
changing the primary domain path, ask the server administrator to point its
document root to this `public` directory. Do not move `.env`, `vendor`,
`storage`, or application source files into a publicly accessible directory.

## 3. Create the MySQL database

In **Database > Add Database**:

1. Create a database.
2. Create a database user with a strong password.
3. Add that user to the database and grant all required privileges.

Either run Laravel migrations from the terminal or import
`database/gims_mysql_schema.sql` through phpMyAdmin. Do not do both on a new
database; the provided SQL file already records the migrations it creates.

## 4. Configure `.env`

Copy `.env.example` to `.env`, then set the real values:

```dotenv
APP_NAME="GIMS Hospital"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://example.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=webuzo_database_name
DB_USERNAME=webuzo_database_user
DB_PASSWORD=strong_database_password

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
SESSION_SECURE_COOKIE=true
```

Never upload a local `.env` containing SQLite settings or commit the production
`.env` to source control.

## 5. Install and initialize

From Webuzo Terminal or SSH, run:

```bash
cd /home/USERNAME/gims
composer install --no-dev --prefer-dist --optimize-autoloader
php artisan key:generate --force
php artisan migrate --force
php artisan storage:link
chmod -R 775 storage bootstrap/cache public/uploads
php artisan optimize
```

If `database/gims_mysql_schema.sql` was imported instead of using migrations,
omit `php artisan migrate --force` during the initial setup. A later migration
run is safe because the SQL file includes the existing migration records.

The compiled Vite assets are stored in `public/build`. If they are not present,
build them before uploading:

```bash
npm ci
npm run build
```

Node.js is not required on the live server when the compiled `public/build`
directory is uploaded with the application.

## 6. Verify the deployment

```bash
php artisan about
php artisan migrate:status
php artisan route:list
```

Confirm that the homepage, `/admin/login`, appointment form, contact form, and
uploaded images work over HTTPS. Keep `APP_DEBUG=false` in production.

If the site returns HTTP 500, inspect `storage/logs/laravel.log` and the Webuzo
domain error log. Typical causes are an incorrect document root, unsupported PHP
version, missing `pdo_mysql`/`mbstring`, invalid `.env` database credentials, or
unwritable `storage` and `bootstrap/cache` directories.
