# Phase 7 — Diagnosis Management

## Scope

Phase 7 introduces structured diagnoses within the doctor consultation workflow. Each diagnosis is linked to a patient, consultation and accountable doctor. The module records an optional ICD-style code, a required clinical description, diagnosis type, severity, supporting notes and diagnosis timestamp.

## Workflow

1. An assigned doctor opens a draft consultation.
2. The doctor selects **Add diagnosis**.
3. The diagnosis is validated and linked to the consultation and patient.
4. The diagnosis appears on both the consultation and patient record.
5. The assigned doctor may edit it while the consultation remains a draft.
6. Signing the consultation makes linked diagnoses read-only.

## Role behaviour

- **Administrator:** may manage diagnoses attached to draft consultations.
- **Doctor:** may create and update diagnoses for their own draft consultations.
- **Nurse:** may view diagnoses but cannot create or edit them.
- Other roles receive only the diagnosis permissions assigned in the RBAC matrix.

## Data integrity

The service derives `patient_id`, `consultation_id` and the responsible `doctor_id` from trusted server-side models. These identifiers are never accepted from the browser. Public routes use ULIDs rather than numeric database keys.
