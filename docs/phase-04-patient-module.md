# Phase 4 — Patient Registration and Management

Phase 4 implements the electronic master patient index that replaces paper demographic folders. Authorized records officers can register and update patients, while clinical professionals can search and view records according to their RBAC permissions.

## Implemented workflow

1. A records officer opens **Register Patient**.
2. The server validates demographics, Nigerian state, contacts and optional photograph.
3. The patient, next of kin and emergency contact are saved in one database transaction.
4. A non-sequential patient number is generated in the format `EHR-YYYY-XXXXXXXX`.
5. The optional passport photograph is stored on Laravel's private disk.
6. An audit event records the responsible staff member, IP address, browser, route and timestamp.
7. Authorized staff access the patient by public ULID rather than the internal numeric database key.

## Search

The patient index supports patient number, first/middle/surname, phone and email searches. Gender, state, blood group and registration-date filters are available. Queries use Eloquent parameter binding and indexed columns from Phase 2.

## Authorization

- Administrator: view, create, edit and archive
- Records Officer: view, create and edit
- Doctor, Nurse, Laboratory Scientist and Pharmacist: view and search
- Numeric database IDs do not resolve in public routes
- Passport files are never exposed through the public storage directory

## Testing

Run:

```powershell
php artisan test --testsuite=Feature --filter=Patient
vendor\bin\pint --test
```
