# Phase 13 Access and Reliability Controls

## Privileged account management

Staff administration requires existing `users.*` permissions. Policy authorization is enforced in controllers and form requests. Public ULIDs remain the only route keys for staff records.

## Credential handling

Temporary passwords are generated using Laravel's cryptographically secure password helper, hashed through the User model cast, displayed only through a one-time flash value, and excluded from audit values. Staff must replace temporary credentials before dashboard access.

## Account continuity

The application prevents an administrator from deactivating their own account or removing their own administrator role. It also prevents deactivation or reassignment of the final active administrator.

## Session revocation

Deactivation and administrator-issued password reset rotate remember tokens and delete database-backed sessions for the affected account.

## Operational observability

Request correlation IDs connect web requests to application logs. Slow requests are logged when they exceed the configured threshold. Hourly system diagnostics validate critical runtime dependencies without overlapping executions.
