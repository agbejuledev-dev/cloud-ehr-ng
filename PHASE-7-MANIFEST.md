# CloudEHR NG — Phase 7 Manifest

Phase 7 implements secure diagnosis management:

- Consultation-linked diagnosis creation
- ICD-style diagnosis code capture and normalization
- Provisional, differential, confirmed and ruled-out diagnosis types
- Mild, moderate, severe and critical severity classification
- Diagnosis detail and edit interfaces
- Patient-level recent diagnosis history
- Consultation-level diagnosis timeline
- Assigned-doctor enforcement
- Signed-consultation immutability
- Nurse read-only diagnosis access
- ULID-only diagnosis routes and cross-patient IDOR protection
- Audit events for diagnosis creation, viewing and updates
- Non-production demonstration diagnosis data
- Automated authorization, validation, audit and workflow tests

No new migration is required because the Phase 2 schema already created the `diagnoses` table.
