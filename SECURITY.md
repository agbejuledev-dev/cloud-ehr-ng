# Security Policy

This repository is an academic healthcare system and must be handled as security-sensitive software.

## Reporting vulnerabilities

Do not publish vulnerability details in public issues. Report them privately to the project maintainer with reproduction steps, affected route/module and potential impact.

## Data handling rules

- Never use real patient information for development, tests or demonstrations.
- Never commit `.env`, database dumps, private keys, logs or uploaded medical files.
- Rotate any credential that is exposed.
- Use HTTPS and secure cookies in production.
- Apply least privilege to cloud, database and storage accounts.

## Supported branch

Security fixes are applied to the active `main` branch during project development.

## Phase 3 authentication controls

- Staff-only login; public registration is disabled.
- Five-attempt login throttling per normalized email and IP address.
- Active-account checks at login and during authenticated requests.
- Encrypted database-backed sessions with regeneration after authentication.
- Session invalidation and CSRF-token rotation on logout.
- Strong password policy and expiring password-reset tokens.
- Generic password-recovery responses to reduce account enumeration.
- Remember-token rotation after password reset and password change.
- Role and permission middleware for protected routes.
- Authentication and profile audit events containing IP, browser, route and timestamp, but never passwords or reset tokens.

## Phase 12 security hardening and data protection

- Approved-host validation blocks host-header poisoning and unrecognized domains.
- Unsafe requests with a supplied `Origin` or `Referer` must match the application origin.
- Browser responses receive CSP, anti-framing, MIME-sniffing, referrer, permissions and cross-origin headers.
- HTTPS is forced in production and HSTS is emitted only over secure requests.
- Authenticated sessions have an absolute lifetime and are bound to a browser user-agent fingerprint.
- Sensitive dynamic responses use private, no-store cache directives.
- Patient photographs and laboratory attachments are stored privately using server-detected MIME types and random ULID filenames.
- Database backups are line-by-line encrypted using the Laravel application key and protected by SHA-256 manifests.
- Scheduled maintenance prunes expired backups, password-reset tokens and server-side sessions.
- Public model binding continues to use non-sequential ULIDs to reduce IDOR exposure.

## Phase 13 privileged-account controls

Administrator staff management uses policy and permission checks, public ULID route keys, one-time temporary credentials, forced password replacement, database-session revocation, and safeguards protecting the final active administrator. Operational telemetry adds request correlation IDs and configurable slow-request logging.
