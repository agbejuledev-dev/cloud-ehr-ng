# Phase 5 Clinical Data Controls

- Laravel policies enforce least privilege for each clinical model.
- Doctors own medical-history creation and revision permissions.
- Nurses own vital-sign and nursing-note creation/update permissions.
- All clinical roles require patient-view permission before clinical access.
- Nested-resource ownership checks return 404 for cross-patient mutation attempts.
- Form Requests validate ranges, timestamps, note length and allowed enumerations.
- BMI is calculated server-side.
- Public ULIDs prevent direct exposure of sequential database identifiers.
- Creation, update and clinical-view actions are written to the audit log.
- Previous medical-history revisions are retained rather than overwritten.
