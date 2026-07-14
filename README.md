# CloudEHR NG

**Project:** Development of a Cloud-Based Electronic Health Record (EHR) System for Nigerian Hospitals  
**Completed phase:** 3 — Authentication and Access Foundation  
**Backend:** Laravel 12 / PHP 8.3+  
**Frontend:** Blade, Bootstrap 5, JavaScript, AJAX, Vite  
**Database:** MySQL 8+

CloudEHR NG is a secure, modular healthcare application intended to replace paper-based patient record workflows while preserving confidentiality, integrity and availability.

## Completed phases

### Phase 1 — Project Setup

Laravel 12, MySQL, Blade, Bootstrap, Vite, secure database sessions, health endpoints, tests, CI and cloud-ready configuration.

### Phase 2 — Database Design

Departments, RBAC, patients, appointments, medical histories, vital signs, consultations, diagnoses, prescriptions, laboratory records, audit logs, notifications, models, factories, seeders, ER diagram and data dictionary.

### Phase 3 — Authentication

- Staff login and logout.
- Remember-me authentication.
- Login throttling after repeated failures.
- Inactive and deactivated account blocking.
- Session regeneration and secure logout invalidation.
- Forgot-password and token-based password reset.
- Strong password policy: 12+ characters, mixed case, number and symbol.
- Forced password-change middleware for temporary passwords.
- Profile viewing and updates.
- Password changes that terminate other database sessions.
- Role and permission middleware aliases.
- Role-aware authenticated dashboard foundation.
- Authentication and profile audit events.
- Six development-only demonstration accounts.
- Feature tests for login, logout, password reset, profile, authorization and auditing.

Public registration is intentionally disabled. Hospital staff accounts are created by administrators in the later user-management phase.

## Applying the Phase 3 patch

From the extracted patch folder in Windows PowerShell:

```powershell
Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass -Force
.\apply-phase-3.ps1 -ProjectPath "C:\path\to\cloud-ehr-ng-phase-1"
```

Then, from the Laravel project:

```powershell
php artisan optimize:clear
php artisan db:seed
npm run build
php artisan test
vendor\bin\pint --test
```

No new migration is required in Phase 3 because the authentication tables and staff lifecycle columns were created in Phases 1 and 2.

## Development login accounts

The following accounts are created only when `APP_ENV` is not `production`:

| Role | Email |
|---|---|
| Administrator | `admin@cloudehr.ng` |
| Doctor | `doctor@cloudehr.ng` |
| Nurse | `nurse@cloudehr.ng` |
| Records Officer | `records@cloudehr.ng` |
| Laboratory Scientist | `laboratory@cloudehr.ng` |
| Pharmacist | `pharmacist@cloudehr.ng` |

Development password for all six accounts:

```text
CloudEHR@2026!
```

Never use these demonstration credentials in production. The seeder refuses to create them when the application environment is production.

## Password-reset email during local development

The default local mailer writes outgoing messages to `storage/logs/laravel.log`. Request a reset link, then inspect the latest reset URL with:

```powershell
Get-Content .\storage\logs\laravel.log -Tail 100
```

Production must use an approved SMTP or transactional email provider and HTTPS.

## Environment and security rules

- Never commit `.env`, credentials, reset tokens or real patient information.
- Keep `APP_DEBUG=false` in production.
- Use HTTPS and `SESSION_SECURE_COOKIE=true` in production.
- Use a unique `APP_KEY` in every environment.
- Use a restricted MySQL account, not `root`.
- Do not run development seeders against a production database.
- Do not use real patient data in development, demonstrations or screenshots.

See `docs/phase-03-authentication.md` and `docs/chapter-four-evidence/phase-03-checklist.md`.

## Phase 4 — Patient Registration and Management

Phase 4 adds the authorized patient master index, complete demographic registration, next-of-kin and emergency contacts, private passport storage, search, patient profiles, updates, soft deletion, policies, audit events and automated tests.
