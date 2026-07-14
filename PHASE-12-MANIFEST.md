# Phase 12 Manifest — Security Hardening and Data Protection

Phase 12 hardens the CloudEHR NG application before performance testing and cloud deployment.

## Included

- Approved-host validation with wildcard support
- Same-origin verification for state-changing requests
- CSP nonce integration for Vite assets
- Anti-framing, no-sniff, referrer, permissions and cross-origin response headers
- Production HTTPS forcing and conditional HSTS
- Absolute authenticated-session lifetime and user-agent binding
- No-store protection for authenticated and authentication-related responses
- Content-detected MIME validation for private patient and laboratory uploads
- Random ULID filenames and sanitized original attachment names
- Application-encrypted, SHA-256-verifiable database backups
- Scheduled pruning of expired backups, reset tokens and sessions
- Public-ULID regression matrix across externally routed healthcare models
- Automated security, upload, backup and session tests
- Chapter Four and security documentation
