# Phase 11 Security Controls

## Least privilege

Audit pages and exports require explicit audit permissions. The standard role matrix grants those permissions only to the Administrator role.

## Confidentiality

The central sanitizer recursively redacts passwords, secrets, tokens, authorization values, cookies, sessions and private keys before old or new values are persisted. Exports deliberately omit before/after payloads and internal database identifiers.

## Integrity

Audit records use an append-only model. Update and delete operations throw an exception. Audit inspection and export operations are themselves recorded.

## IDOR prevention

Audit detail routes bind by public ULID. Numeric primary keys cannot resolve through the route.

## Export safety

CSV output uses private no-store headers, has a configurable row limit and prefixes cells beginning with spreadsheet formula characters.
