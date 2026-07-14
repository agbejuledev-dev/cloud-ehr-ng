# Phase 7 Diagnosis Security Controls

- Diagnosis routes use public ULIDs through model route binding.
- The controller verifies that the diagnosis or consultation belongs to the patient in the URL.
- Form Request authorization runs before validation for create and update operations.
- The policy restricts diagnosis creation to the assigned doctor or an administrator.
- Diagnosis updates are denied once the linked consultation is signed.
- Nurses have read-only access through the permission matrix.
- Patient, consultation and doctor foreign keys are assigned on the server.
- Diagnosis codes are normalized to uppercase and validated using a conservative ICD-style pattern.
- Future diagnosis timestamps and unsupported type or severity values are rejected.
- All create, view and update operations generate audit-log events with request metadata.
- Blade output is escaped; multiline clinical notes are escaped before line-break rendering.
