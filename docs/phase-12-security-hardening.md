# Phase 12 — Security Hardening and Data Protection

## Objective

Prepare CloudEHR NG for security testing and cloud deployment by adding defense-in-depth controls around HTTP traffic, browser execution, authenticated sessions, private uploads and recoverable backups.

## HTTP and browser controls

The web middleware stack now validates the request host, checks supplied origins on unsafe requests, binds authenticated sessions to a browser fingerprint and adds browser security headers. Content Security Policy uses the Laravel Vite nonce so generated JavaScript tags remain compatible without allowing unrestricted inline scripts.

Production URL generation is forced to HTTPS. HSTS is returned only when the incoming request is secure, which avoids breaking local HTTP development.

## Session protection

Authenticated sessions retain Laravel's encrypted server-side storage and add an eight-hour configurable absolute lifetime. A changed user-agent fingerprint terminates the session, invalidates the server-side session identifier and rotates the CSRF token.

## Private-file protection

Patient passports and laboratory attachments remain outside the public web root. File extensions are derived from server-side content detection rather than client filenames. Files receive random ULID names, and original names are normalized before being stored as metadata.

## Backup and recovery evidence

`php artisan ehr:backup-database --verify` streams database records into an application-encrypted backup format. Every record line is encrypted using the Laravel application key. A separate manifest contains only counts, metadata and a SHA-256 checksum. Verification decrypts every line and compares the record counts and checksum.

The scheduler runs `ehr:prune-security-data` daily to remove backups beyond retention and clear expired reset-token and session records.

## Configuration

Production must define the real host and origin:

```dotenv
SECURITY_FORCE_HTTPS=true
SECURITY_ALLOWED_HOSTS=ehr.example.ng
SECURITY_TRUSTED_ORIGINS=https://ehr.example.ng
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=strict
```

The application key must be protected because it encrypts sessions and Phase 12 backup records. Losing the key makes encrypted backups unrecoverable.
