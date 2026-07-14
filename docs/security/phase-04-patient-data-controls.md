# Phase 4 Patient Data Security Controls

- Resource authorization is enforced by `PatientPolicy`, not only by hidden buttons.
- Route model binding uses a public ULID, reducing predictable record enumeration.
- Internal numeric patient primary keys are not accepted by patient URLs.
- Passport images are stored on the private filesystem and streamed only after authorization.
- File validation restricts type, size and dimensions.
- Eloquent parameter binding protects search filters from SQL injection.
- Blade escaping protects rendered demographics from stored XSS.
- CSRF tokens protect create, update and archive requests.
- Database transactions keep patient and contact records consistent.
- Soft deletion preserves records for retention, investigation and recovery.
- Audit records attribute patient creation, viewing, modification, archiving and passport access.
