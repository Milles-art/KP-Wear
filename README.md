# KP Wear

Laravel 13 storefront and backend for KP Wear (Kipanya): social sign-in,
OTP authentication, a wear shop with cart and checkout, Selcom payments,
orders, and an admin area.

## Requirements

- PHP 8.4+ with the usual Laravel extensions (`mbstring`, `dom`, `curl`,
  `sqlite3`/`pdo_sqlite`, `bcmath`, `zip`, `xml`, `fileinfo`, `tokenizer`)
- Composer 2
- Node.js 22+ and npm (only to build the frontend assets)
- SQLite (default) or MySQL/MariaDB

## Setup

```sh
composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite   # when using SQLite
php artisan migrate

npm ci
npm run build
```

Start the app:

```sh
php artisan serve          # http://localhost:8000
php artisan queue:work     # optional locally; mail and queued work
php artisan schedule:work  # stock expiry, guest-cart pruning, payment reconcile
```

## Configuration

All settings live in `.env` (see `.env.example`).

- **App**: `APP_URL`, `APP_ENV`, `APP_DEBUG`, `TRUSTED_PROXIES`,
  `CORS_ALLOWED_ORIGINS`, `KP_WEB_SESSION_COOKIE` / `KP_WEB_SESSION_DOMAIN`.
- **Social sign-in**: `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` /
  `GOOGLE_REDIRECT_URI` and the equivalent `FACEBOOK_*` values.
- **SMS OTP**: `NOTIFY_AFRICA_API_KEY`, `NOTIFY_AFRICA_SENDER_ID` (the log
  gateway is used when no key is configured outside production).
- **Payments**: `SELCOM_BASE_URL`, `SELCOM_API_KEY`, `SELCOM_API_SECRET`,
  `SELCOM_VENDOR_ID`, `SELCOM_REDIRECT_URL`, `SELCOM_CANCEL_URL`,
  `SELCOM_WEBHOOK_URL` and `SELCOM_ALLOWED_REDIRECT_HOSTS`.
- **Mail**: standard `MAIL_*` settings.

### Production safety

`app/Support/ProductionSecurityGuard.php` refuses to boot when `APP_ENV` is
`production` and the deployment is unsafe: missing `APP_KEY`, debug mode on,
non-HTTPS URLs without `APP_FORCE_HTTPS`, insecure/unencrypted session cookies,
wildcard or localhost CORS origins, untrusted proxies, OTP codes exposed, or
incomplete Selcom/Notify Africa credentials. Configure the real values before
deploying.

## Testing

```sh
php artisan test
```

Tests use an in-memory SQLite database (see `phpunit.xml`) and cover the
foundation, auth, account, admin, commerce and public page flows. The same
suite runs in GitHub Actions (`.github/workflows/ci.yml`) together with
`composer audit` and `npm audit --audit-level=high`.

## Frontend assets

Vite + Tailwind CSS 4:

```sh
npm run dev    # watch during development
npm run build  # production assets in public/build
```

## Structure

- `app/Http/Controllers/Web` - public pages and account/commerce flows
- `app/Http/Controllers/Api` - JSON endpoints (Sanctum)
- `app/Http/Controllers/Admin` - admin area
- `app/Services`, `app/Integrations` - payments, SMS, social auth
- `routes/` - web, API and scheduled console routes
- `resources/views/pages` - Blade pages (only edit when explicitly asked)
