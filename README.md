# CloudEHR NG

**Project:** Development of a Cloud-Based Electronic Health Record (EHR) System for Nigerian Hospitals  
**Completed phase:** 2 — Professional Database Design  
**Backend:** Laravel 12 / PHP 8.3+  
**Frontend:** Blade, Bootstrap 5, JavaScript, AJAX, Vite  
**Database:** MySQL 8+

CloudEHR NG is a secure, modular healthcare application intended to replace paper-based patient record workflows while preserving confidentiality, integrity and availability.

## Completed deliverables

### Phase 1 — Project Setup

- Laravel 12 application foundation.
- MySQL-first configuration.
- Bootstrap 5, Bootstrap Icons, Chart.js, Axios and Vite.
- Database-backed sessions, queue, cache, mail and storage configuration.
- Application health endpoints (`/up` and `/health`).
- PHPUnit, Laravel Pint and GitHub Actions foundations.

### Phase 2 — Database Design

- Hospital departments.
- Six required RBAC roles and granular permission matrix.
- Extended healthcare staff profile fields on users.
- Patient demographics, emergency contacts and next-of-kin records.
- Appointments and rescheduling lineage.
- Medical histories, vital signs and nursing notes.
- Consultations and diagnoses.
- Drug catalogue, prescriptions and dispensing lifecycle.
- Laboratory requests, PDF/file metadata and results.
- Immutable audit-log structure and database notifications.
- Eloquent models, relationships, factories and idempotent seeders.
- Public ULIDs, foreign keys, indexes and soft deletion where appropriate.
- Data dictionary, ER diagram and Chapter Four evidence checklist.

Authentication screens, authorization middleware, clinical interfaces and controllers are introduced in their approved later phases.

## Local requirements

- PHP 8.3 or newer
- Composer 2
- MySQL 8+
- Node.js 20+ and npm
- PHP extensions: `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`

## Phase 2 update commands

From an existing Phase 1 installation:

```bash
php artisan migrate
php artisan db:seed
php artisan test
vendor/bin/pint --test
```

Windows PowerShell:

```powershell
php artisan migrate
php artisan db:seed
php artisan test
vendor\bin\pint --test
```

Inspect the migration state:

```bash
php artisan migrate:status
```

## Fresh installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

## Environment rules

- Never commit `.env` or real patient information.
- Use a unique `APP_KEY` in every environment.
- Use HTTPS and secure cookies in production.
- Use a restricted database account rather than MySQL root.
- Back up the database before destructive migration or rollback operations.
- Do not use real patient data in development, demonstrations or screenshots.

See `docs/phase-02-database-design.md`, `docs/database/phase-02-data-dictionary.md` and `docs/database/cloud-ehr-erd.mmd`.
