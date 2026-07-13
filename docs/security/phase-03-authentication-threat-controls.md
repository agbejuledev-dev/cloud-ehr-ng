# Phase 3 Authentication Threat Controls

| Threat | Control implemented |
|---|---|
| Credential stuffing | Per-email-and-IP rate limiting and lockout auditing |
| Brute-force password guessing | Five-attempt login threshold and delayed retry |
| Session fixation | Session ID regeneration after login and password change |
| Session reuse after logout | Session invalidation and CSRF-token regeneration |
| Unauthorized inactive staff access | Login-time and request-time account status checks |
| Account enumeration | Generic forgot-password response |
| Weak passwords | Central 12-character mixed-case, numeric and symbol rule |
| Stolen persistent-login cookie | Remember-token rotation during password reset/change |
| Excessive permissions | Role and permission middleware backed by the Phase 2 matrix |
| Predictable audit gaps | Authentication, recovery and profile events recorded with IP, browser, route and timestamp |
| Public self-registration | Registration is deliberately absent; staff provisioning remains an administrator function |
| Password disclosure | Password fields are hidden, hashed and excluded from audit values |

## Residual risks deferred to later phases

- Multi-factor authentication is outside the approved methodology and is not enabled.
- Centralized security alerting and audit-log review UI are implemented in the Audit Log phase.
- Production SMTP, cloud secrets, TLS enforcement and managed session infrastructure are completed in the deployment and security phases.
