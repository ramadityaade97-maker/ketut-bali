# Ketut Bali

Laravel landing page and booking system for Ketut Bali private guide and driver services.

## Features

- Public destination details and booking request form
- Public review submission with admin moderation
- Admin booking status management
- Admin review visibility and deletion controls
- Session-based admin area protected by `ADMIN_PASSWORD`
- Vite frontend build with responsive CSS and vanilla JavaScript

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- SQLite for local development, or a managed database for production

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

The default local application URL is `http://localhost:8000`.

## Environment

Keep these values in `.env` locally and in the deployment secret manager in production:

```dotenv
APP_TIMEZONE=Asia/Makassar
ADMIN_PASSWORD=use-a-long-random-password

BUSINESS_WHATSAPP=628174745592
BUSINESS_WHATSAPP_DISPLAY="+62 817 474 5592"
BUSINESS_EMAIL=tutawan81@gmail.com
BUSINESS_INSTAGRAM=letmedriveyou_balitourguide
BUSINESS_ADDRESS="Jl. Kresek No.9, Sesetan, Denpasar Selatan, Bali 80223"
```

Business contact values are read from `config/business.php`. Update the environment values if the public contact details change.

## Reviews

New reviews are stored with `is_visible=false`. A public submission is not shown on the homepage until an administrator enables it from `/admin/reviews`.

## Tests

```bash
composer test
```

PHP syntax can also be checked without booting the application:

```bash
php artisan test
npm run build
```

## Frontend development

```bash
npm run dev
```

Create a production bundle with:

```bash
npm run build
```

## Admin

Admin routes are protected by the `admin.auth` middleware. The admin session is intentionally cleared when the browser leaves the admin area.

## Production notes

- Do not deploy the local `database/database.sqlite` file as production storage.
- Use a persistent managed database for Vercel or another serverless deployment.
- Keep `APP_DEBUG=false` in production.
- Do not commit `.env`, database files, or other credentials.
- Rebuild frontend assets before deployment when CSS or JavaScript changes.
