# CloudEHR NG — Phase 6 Manifest

Phase 6 implements appointment coordination and doctor consultations:

- Appointment schedule, search and status filters
- Patient, department and doctor assignment
- ULID-only public route identifiers
- Automatic appointment-number generation
- Doctor time-slot conflict detection
- Check-in and cancellation workflows
- Mandatory cancellation reasons
- Doctor-only consultation drafting
- Assigned-doctor enforcement for appointment consultations
- Consultation editing and irreversible signing
- Automatic appointment completion after consultation signing
- Role policies for administrators, doctors, nurses and records officers
- Audit events for appointment and consultation operations
- Demo appointment and consultation records
- Automated authorization, IDOR and workflow tests

No new migration is required because the Phase 2 schema already created the `appointments` and `consultations` tables.
