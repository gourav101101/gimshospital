# GIMS Hospital Website

GIMS Hospital is a Laravel 13 application with MySQL-ready migrations, an
administration area, appointment and contact workflows, doctors, departments,
patient feedback, blogs, testimonials, brochures, and a gallery.

## Requirements

- PHP 8.3 or newer
- Composer 2
- MySQL/MariaDB with `pdo_mysql`
- Node.js only when rebuilding frontend assets

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Configure the database and application URL in `.env` before running migrations.

## Webuzo deployment

Docker is not required. Follow [WEBUZO_DEPLOYMENT.md](WEBUZO_DEPLOYMENT.md) for
the Webuzo document root, MySQL, permissions, production configuration, and
deployment commands.

The complete optional MySQL import is available at
`database/gims_mysql_schema.sql`.
