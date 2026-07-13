# CloudEHR NG

**Project:** Development of a Cloud-Based Electronic Health Record (EHR) System for Nigerian Hospitals  
**Phase:** 1 — Project Setup  
**Backend:** Laravel 12 / PHP 8.3+  
**Frontend:** Blade, Bootstrap 5, JavaScript, AJAX, Vite  
**Database:** MySQL

CloudEHR NG is being developed as a secure, modular healthcare application that replaces paper-based patient record workflows while preserving confidentiality, integrity and availability.

## Phase 1 deliverables

- Laravel 12 application foundation.
- MySQL-first environment configuration.
- Bootstrap 5, Bootstrap Icons, Chart.js, Axios and Vite.
- Database-backed encrypted sessions.
- Queue, cache, mail and storage configuration.
- Application health endpoints (`/up` and `/health`).
- Base Blade layout and responsive healthcare-themed foundation screen.
- PHPUnit test foundation.
- GitHub Actions continuous integration.
- Production environment template.
- Architecture and Chapter Four evidence documentation.

Domain tables, RBAC, authentication screens and clinical modules are intentionally reserved for their approved phases.

## Local requirements

- PHP 8.3 or newer
- Composer 2
- MySQL 8+
- Node.js 20+ and npm
- PHP extensions: `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`

## Installation

```bash
git clone <repository-url> cloud-ehr-ng
cd cloud-ehr-ng
composer install
cp .env.example .env
php artisan key:generate
```

Create the database:

```sql
CREATE DATABASE cloud_ehr_ng
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Update `.env` with your MySQL credentials, then run:

```bash
php artisan migrate
npm install
npm run build
composer run dev
```

Open `http://localhost:8000`.

### Windows PowerShell alternative

```powershell
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
composer run dev
```

## Testing

```bash
php artisan test
vendor/bin/pint --test
```

Manual checks:

1. Open `/` and confirm the Phase 1 screen loads.
2. Open `/up` and confirm Laravel reports the application is available.
3. Open `/health` and confirm JSON reports `healthy` and `database: connected`.
4. Confirm `storage/logs/laravel.log` contains no startup error.

## Environment rules

- Never commit `.env`.
- Use `.env.production.example` only as a deployment reference.
- Generate a unique `APP_KEY` for every environment.
- Use HTTPS in production.
- Use a restricted database account rather than the MySQL root user.
- Do not store real patient information in development or screenshots.

See `docs/phase-01-project-setup.md` for the implementation explanation and `docs/architecture/adr-001-modular-monolith.md` for the architecture decision.
