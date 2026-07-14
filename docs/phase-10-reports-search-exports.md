# Phase 10 — Reports, Search, Exports and Dashboard Charts

## Reporting workspace

The administrator reporting workspace presents operational metrics for a validated date range of no more than 366 days. It summarizes registrations, appointments, consultations, diagnoses, prescriptions, laboratory requests, staff activity, workflow statuses, common diagnoses and pharmacy stock readiness.

Charts are rendered with accessible Blade and CSS components, so no external charting dependency or third-party analytics service receives hospital data.

## Permission-aware global search

Global search only queries modules the signed-in staff member is permitted to view. Results use model ULIDs and public hospital reference numbers. Internal numeric database identifiers are not displayed or accepted as route keys.

## CSV exports

Administrators with `reports.export` can stream six CSV report types. Exports:

- use selected reporting dates;
- avoid loading the full dataset into memory;
- include public identifiers instead of internal IDs;
- neutralize values beginning with spreadsheet formula characters;
- set private no-store response headers; and
- create an attributable audit event.

## Dashboard charts

Each role receives a seven-day trend relevant to its work: registrations, assigned appointments, vital signs, completed laboratory tests or dispensed prescriptions.
