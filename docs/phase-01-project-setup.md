# Phase 1 — Project Setup

## 1. Purpose

This phase establishes the technical foundation for the cloud-based EHR without implementing business modules prematurely. It ensures every later module is built on consistent Laravel conventions, environment isolation, database connectivity, frontend asset compilation, automated testing and cloud health monitoring.

## 2. What was built

### Application foundation

- Laravel 12 project skeleton requiring PHP 8.3+.
- Africa/Lagos timezone and Nigerian Faker locale.
- MySQL as the primary database.
- Laravel database-backed cache, queue and session configuration.
- Encrypted server-side session payloads.

### Frontend foundation

- Blade layout.
- Bootstrap 5 and Bootstrap Icons.
- Chart.js for later dashboard statistics.
- Axios configured for AJAX and Laravel XSRF handling.
- Responsive blue-and-white healthcare design tokens.

### Operations foundation

- `/up`: framework liveness endpoint.
- `/health`: application and database readiness endpoint.
- `.env.example` for development.
- `.env.production.example` for HTTPS and secure cookies.
- CI workflow covering style, tests and asset compilation.

### Quality foundation

- PHPUnit configuration.
- Feature tests for the home and health endpoints.
- Unit test confirming PHP compatibility.
- Laravel Pint quality command.

## 3. Folder structure

```text
app/
  Http/Controllers/       Request entry points
  Models/                 Eloquent entities
  Providers/              Application bootstrapping
bootstrap/                Laravel application creation and providers
config/                   Environment-driven configuration
database/
  factories/              Test data factories
  migrations/             Schema changes
  seeders/                Controlled sample/reference data
docs/                     Architecture and academic evidence
public/                    Web server document root
resources/
  js/                      AJAX and JavaScript entry point
  scss/                    Bootstrap and healthcare theme
  views/                   Blade templates
routes/                    HTTP and console routes
storage/                   Logs, private files, sessions and cache
tests/                     Unit and feature tests
```

## 4. Security relevance

The foundation supports the confidentiality, integrity and availability objectives as follows:

- **Confidentiality:** `.env` isolation, private default filesystem, encrypted database sessions, HTTP-only cookies and no real data in development.
- **Integrity:** strict MySQL mode, framework validation foundation, CSRF-aware Axios configuration, automated tests and source control CI.
- **Availability:** database health check, queue configuration, cache configuration and deployable environment separation.

Full RBAC, policies, audit logging, encryption of selected clinical fields, session timeout enforcement and advanced HTTP security controls are completed in their scheduled phases.

## 5. How to test

Run:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan test
php artisan serve
```

Expected automated result: all Phase 1 tests pass.

Expected browser result:

- `/` returns HTTP 200 and displays the EHR foundation page.
- `/up` returns HTTP 200.
- `/health` returns HTTP 200 with `status=healthy` and `database=connected`.

## 6. Chapter Four evidence

Capture these screenshots after setup:

1. Terminal showing `php artisan --version`.
2. Terminal showing successful migrations.
3. Terminal showing the passing test suite.
4. Browser showing the Phase 1 landing screen.
5. Browser showing `/health` JSON.
6. MySQL client showing the initial framework tables.

These support Section 4.1 System Implementation and provide baseline evidence for Sections 4.3 and 4.4.
