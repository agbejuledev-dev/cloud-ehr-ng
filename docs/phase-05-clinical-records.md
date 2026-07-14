# Phase 5 — Medical History, Vital Signs and Nursing Notes

## Medical history

An authorized doctor or administrator creates a current medical-history revision. Updating the history does not destroy the former version: the service marks the former row as non-current and inserts a new current revision. This supports longitudinal review and auditability.

## Vital signs

Nurses and administrators can capture blood pressure, pulse, respiration, temperature, oxygen saturation, height, weight, blood glucose and pain score. Server-side validation enforces clinically plausible input boundaries. BMI is computed on the server from height and weight rather than trusted from browser input.

## Nursing notes

Nursing notes are chronological, typed observations. The authenticated nurse, observation time, record time and subsequent edits are auditable.

## Authorization and IDOR protection

Policies enforce role permissions. Public ULIDs are used for route binding. Nested update controllers verify that the medical history, vital-sign entry or nursing note belongs to the patient in the URL before permitting any mutation.
