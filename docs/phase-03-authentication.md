# Phase 3 — Authentication and Access Foundation

## Purpose

Phase 3 establishes the secure identity boundary for CloudEHR NG. Only authenticated, active hospital staff members can enter the protected application. Authorization decisions are based on the roles and permissions created in Phase 2.

## Implemented workflows

### Staff login

- Accepts a normalized email address and password.
- Supports a remember-me option for trusted devices.
- Regenerates the session identifier after successful authentication.
- Updates the staff member's last-login timestamp and IP address.
- Records successful and failed attempts in the audit log.
- Applies a five-attempt rate limit per email and IP combination.
- Rejects inactive, deactivated and soft-deleted accounts.

### Logout

- Records the logout event.
- Logs out the session guard.
- Invalidates the server-side session.
- Regenerates the CSRF token.

### Password recovery

- Uses Laravel's password broker and the `password_reset_tokens` table.
- Returns the same user-facing message whether or not an account exists, reducing account enumeration.
- Applies route-level throttling to reset-link and password-reset submissions.
- Uses expiring, one-time reset tokens.
- Rotates the remember token after a successful reset.

### Password policy

All new passwords must contain at least 12 characters, letters, uppercase and lowercase characters, numbers and symbols.

### Forced password change

The `password.changed` middleware redirects a staff member whose `must_change_password` value is true to the password-change page before protected modules can be opened.

### Profile management

Authenticated staff can update their names, email address and phone number. Staff ID, department, status and roles are read-only. Profile changes are audited.

### Role-based access control

The following middleware aliases are registered:

- `account.active`
- `password.changed`
- `role`
- `permission`

The administrator role bypasses permission checks. Other staff roles must possess at least one permission passed to the `permission` middleware.

## Audit events introduced

- `authentication.login`
- `authentication.login_failed`
- `authentication.inactive_account`
- `authentication.rate_limited`
- `authentication.logout`
- `authentication.inactive_session_terminated`
- `authentication.password_reset_requested`
- `authentication.password_reset`
- `authentication.password_changed`
- `profile.updated`

Passwords and reset tokens are never written to the audit log.

## Demonstration accounts

The `AuthenticationUserSeeder` creates one account for each required role in non-production environments. It refuses to create demonstration accounts when `APP_ENV=production`.

## Testing

Run:

```powershell
php artisan test
vendor\bin\pint --test
```

The Phase 3 tests cover valid login, invalid login, inactive accounts, logout, password-reset requests, token-based resets, forced password changes, profile updates, password changes, permissions and audit records.

## Local password-reset demonstration

With `MAIL_MAILER=log`, reset emails are written to `storage/logs/laravel.log`. In production, configure an approved SMTP service, queue delivery and HTTPS reset links.
