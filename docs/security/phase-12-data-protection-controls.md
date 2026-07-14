# Phase 12 Security Controls

| Threat | Control | Evidence |
|---|---|---|
| Host-header poisoning | Approved-host middleware | `HttpSecurityControlsTest` |
| Cross-site state-changing requests | Origin and referer validation plus Laravel CSRF | `HttpSecurityControlsTest` |
| Clickjacking | CSP `frame-ancestors 'none'` and `X-Frame-Options: DENY` | Response-header assertions |
| Script injection | Nonced CSP for Vite scripts and Blade escaping | CSP assertion and existing feature tests |
| Sensitive response caching | Authenticated and authentication responses use `no-store` | Cache-header assertion |
| Stolen long-lived session | Absolute timeout, user-agent binding, session invalidation and CSRF rotation | Session-security test |
| Malicious file extension | Server-side MIME detection and approved MIME map | Secure-upload tests |
| Filename traversal | Basename normalization and random ULID storage name | Secure-upload tests |
| Plaintext backup exposure | Per-record application encryption | Encrypted-backup test |
| Backup corruption | SHA-256 manifest plus decrypt-and-count verification | Backup command `--verify` |
| Sequential ID enumeration | Public ULID model binding | Cross-module route-key regression test |

## Operational requirements

- Store the application key in the cloud secret manager, never in source control.
- Restrict backup storage to the application service account and backup operators.
- Copy verified backups to a separate failure domain according to hospital policy.
- Test restoration in an isolated environment before production launch.
- Keep `APP_DEBUG=false`, secure cookies enabled and the host/origin allowlists exact in production.
