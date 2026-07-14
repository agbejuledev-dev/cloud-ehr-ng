# Phase 11 — Audit Trail and Activity Monitoring

## Purpose

Phase 11 provides an administrator-only governance workspace for investigating who performed an action, what changed, when it occurred, which request produced it and whether the request succeeded.

## Workflow

Administrators can filter activity by date, actor, event group, action, HTTP method, response status, IP address, route, description or subject public identifier. Audit detail pages expose the recorded before and after states while keeping credentials and tokens redacted.

The audit register uses public ULIDs in routes. Numeric database identifiers are not accepted. CSV exports omit internal identifiers and neutralize spreadsheet formula prefixes.

## Integrity controls

Audit entries are created through the central `AuditLogger`. The `AuditLog` model rejects updates and deletions, establishing an append-only application workflow. Viewing and exporting audit data creates additional audit events so administrative inspection remains traceable.
