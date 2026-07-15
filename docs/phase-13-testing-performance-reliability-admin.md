# Phase 13 — Testing, Performance, Reliability and Staff Administration

Phase 13 completes administrator staff-account governance and introduces lightweight performance and reliability controls suitable for the CloudEHR deployment phase.

## Staff-account governance

Administrators can create staff accounts, assign an active hospital department and exactly one active system role, update staff identity information, deactivate or reactivate accounts, and generate a one-time temporary password. Password values are never added to audit records.

Critical safeguards prevent self-deactivation, self-removal of the administrator role, and deactivation or reassignment of the final active administrator. Deactivation and password reset rotate the remember token and revoke database-backed sessions.

## Performance controls

The role dashboard and seven-day trend payload are cached for a short configurable period. This reduces repeated aggregate queries while keeping operational information appropriately fresh.

Every dynamic HTTP response receives a correlation identifier and a `Server-Timing` measurement. Requests exceeding the configured threshold are logged as slow requests with route, path, status and authenticated user context.

## Reliability controls

The `ehr:system-diagnostics` command validates database connectivity, cache read/write behaviour, private-storage access and application-key configuration. The scheduler runs diagnostics hourly without overlapping executions.

## Configuration

- `PERFORMANCE_DASHBOARD_CACHE_SECONDS`
- `PERFORMANCE_SLOW_REQUEST_MILLISECONDS`
- `PERFORMANCE_REQUEST_ID_HEADER`
- `STAFF_TEMPORARY_PASSWORD_LENGTH`
