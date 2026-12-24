# Umerkot Events Website

A separate Laravel 13 + Blade public website converted from the supplied static HTML template.

The original visual template has been retained: Bootstrap 5.3.3, Bootstrap Icons, the supplied stylesheet, JavaScript, logo, page copy, and image choices are reused. The repeated navigation/footer are now Blade partials.

## Requirements

- PHP 8.3+
- Composer 2
- PHP extensions required by Laravel 13
- MySQL or SQLite (the website itself does not store content locally; CRM content is read through the API)

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open `http://127.0.0.1:8000`.

On Windows, use `copy .env.example .env` instead of `cp`.

## CRM API configuration

Set these values in `.env`:

```dotenv
CRM_API_BASE_URL=https://your-crm-domain.com/
CRM_API_TOKEN=
CRM_API_TIMEOUT=10
```

Endpoint paths are configurable in `.env` and have defaults in `config/crm.php`. The defaults are examples. Replace them with the real public website API endpoints from your CRM.

If `CRM_API_BASE_URL` is not set or the API is unavailable, list pages gracefully show the original template sample content. Contact and booking forms will show an integration error instead of falsely claiming that a request was submitted.

## Pages and routes

| Page | Route |
|---|---|
| Home | `/` |
| About | `/about` |
| Services | `/services` |
| Packages | `/packages` |
| Gallery | `/gallery` |
| Blog | `/blog` |
| Blog detail | `/blog/{slug}` |
| Contact | `/contact` |
| Booking | `/booking` |

Contact and booking forms are server-submitted, CSRF protected, validated in Laravel, and forwarded to the CRM API. The CRM API token stays server-side and is never exposed to browser JavaScript.

## Main code locations

```text
app/
  Http/Controllers/WebsiteController.php
  Providers/AppServiceProvider.php
  Services/CrmApiService.php
config/crm.php
resources/views/
  layouts/app.blade.php
  partials/navbar.blade.php
  partials/footer.blade.php
  pages/
routes/web.php
public/assets/
  css/style.css
  js/main.js
  images/umerkot-events-logo.jpg
```

## Important

The exact CRM routes and response fields were not included with the HTML template ZIP. The API endpoint paths and response contract are therefore configurable placeholders, not claims about routes already present in your CRM. See `CRM_API_INTEGRATION.md` before connecting production APIs.
