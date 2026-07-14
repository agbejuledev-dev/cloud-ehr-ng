# Phase 6 — Appointments and Consultations

## Appointment workflow

Records officers and administrators can create appointments for an existing patient, assign a department and doctor, choose a visit type and reserve a time window. The application generates a non-sequential appointment number and rejects overlapping active appointments for the same doctor.

Supported workflow states are:

- `scheduled`
- `checked_in`
- `completed`
- `cancelled`
- `no_show`

Cancellation requires a reason. Check-in and cancellation changes are audited.

## Consultation workflow

A doctor can start a consultation for a patient. When the consultation is linked to an appointment, only the assigned doctor or an administrator may author it. Consultation records begin in `draft` state and can be edited only by their author. Signing changes the record to `completed`, adds a signing timestamp and completes the linked appointment.

Signed consultations are read-only so the original clinical record is preserved.

## Role boundaries

| Role | Appointment access | Consultation access |
|---|---|---|
| Administrator | Full | Full |
| Records Officer | Create, update, check in, cancel | None |
| Doctor | View assigned appointments | Create/update/sign own records |
| Nurse | View | View |
| Laboratory Scientist | None | None |
| Pharmacist | None | None |

## Route security

Appointments and consultations use the models' ULID route keys. Nested consultation routes also verify that the consultation belongs to the patient in the URL. This prevents numeric-ID enumeration and cross-patient object access.
