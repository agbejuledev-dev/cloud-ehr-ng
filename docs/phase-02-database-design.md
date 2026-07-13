# Phase 2 — Professional Database Design

## Purpose

Phase 2 implements the normalized relational database for CloudEHR NG. The schema supports clinical collaboration while preserving referential integrity, traceability, search performance and future authorization controls.

## Design principles

- Internal unsigned bigint primary keys are used for efficient joins.
- Public ULIDs are used on externally addressable healthcare records to reduce predictable identifiers in URLs.
- Foreign keys enforce valid relationships between users, patients and clinical records.
- High-use search columns and date/status combinations are indexed.
- Soft deletion is enabled on mutable operational and clinical master records.
- Audit logs are append-only and deliberately do not support soft deletion.
- Patient age is calculated from date of birth rather than stored, preventing stale age values.
- Drug names are snapshotted on prescriptions so historical prescriptions remain meaningful if a drug catalogue entry changes.
- Laboratory attachments store file metadata and a private storage path; the actual files will be protected in the laboratory module.

## Tables introduced

1. departments
2. roles
3. permissions
4. permission_role
5. role_user
6. patients
7. patient_contacts
8. appointments
9. medical_histories
10. vital_signs
11. nursing_notes
12. consultations
13. diagnoses
14. drugs
15. prescriptions
16. laboratory_tests
17. laboratory_results
18. audit_logs
19. notifications

The existing users table is extended with staff identity, department, lifecycle status, login metadata, public ULID and soft deletion.

## Role and permission seed data

The following system roles are created:

- Administrator
- Doctor
- Nurse
- Records Officer
- Laboratory Scientist
- Pharmacist

Permissions are grouped by dashboard, users, roles, reports, audit, backup, patients, medical history, nursing, appointments, consultations, diagnoses, prescriptions, laboratory, pharmacy and profile.

## Nigerian healthcare support

The patient table contains state, local government, nationality, genotype and blood group fields. Emergency contacts and next-of-kin records are normalized in patient_contacts and distinguished by contact_type.

## Migration strategy

Phase 2 migrations are additive. They do not replace the Phase 1 migrations that have already been executed. Run:

```bash
php artisan migrate
php artisan db:seed
```

To inspect migration state:

```bash
php artisan migrate:status
```

## Rollback

During development only:

```bash
php artisan migrate:rollback --step=8
```

Do not roll back production clinical data without a tested backup and restoration plan.
