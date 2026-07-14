# Phase 6 Security Controls

- Laravel policies enforce appointment and consultation permissions.
- Doctors see only appointments assigned to their account.
- Consultation creation for an appointment verifies the assigned doctor.
- Signed consultation records cannot be modified.
- Doctor scheduling conflicts are checked within a database transaction.
- Patient, department and staff selections use public ULIDs instead of numeric keys.
- Nested consultation routes reject cross-patient records with HTTP 404.
- Appointment and consultation create, view, update, check-in, cancellation and signing events are audited.
- Cancellation reasons are required and retained.
- All write requests use Laravel validation and CSRF protection.
- Blade output is escaped; formatted clinical text is escaped before line-break rendering.
