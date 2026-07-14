# Phase 10 Security Controls

- Reports require `reports.view`; downloads additionally require `reports.export`.
- Report periods are validated and limited to 366 days to reduce resource abuse.
- Export requests are rate limited and audit logged.
- CSV cells beginning with `=`, `+`, `-` or `@` are prefixed to prevent formula execution.
- Export responses use `private, no-store` and `nosniff` headers.
- Global search is permission aware and omits unauthorized modules.
- Search terms are validated, length limited and passed through parameterized Eloquent queries.
- All result links use ULID route keys rather than sequential database IDs.
- Charts are generated locally without sending clinical data to external services.
