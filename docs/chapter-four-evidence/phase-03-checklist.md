# Chapter Four Evidence — Phase 3

Capture screenshots without exposing passwords, reset tokens or private credentials.

## 4.1 System Implementation

- `php artisan route:list` showing login, logout, password-reset, dashboard and profile routes.
- Phase 3 folder structure under `app/Http/Controllers/Auth`, `app/Http/Middleware`, `app/Http/Requests` and `app/Services`.
- Successful `php artisan db:seed` output.

## 4.2 User Interfaces

- Public landing page with Staff Login button.
- Staff login screen.
- Forgot-password screen.
- Authenticated dashboard.
- Profile screen.
- Change-password screen.
- Inactive-account error response using a test account only.

## 4.3 Database Implementation

Use MySQL to show development users and audit events without displaying password hashes:

```sql
SELECT staff_id, name, email, status, last_login_at FROM users;
SELECT event, action, ip_address, browser, created_at FROM audit_logs ORDER BY id DESC LIMIT 20;
```

## 4.4 Testing

- Successful `php artisan test` output.
- Successful `vendor\bin\pint --test` output.
- A test case showing an unauthorized user receives HTTP 403.
- A test case showing an inactive account cannot log in.

## 4.5 Performance Evaluation

Record login response time with browser developer tools or PowerShell:

```powershell
Measure-Command { Invoke-WebRequest "http://cloud-ehr-ng.test/login" -UseBasicParsing | Out-Null }
```

Do not claim a benchmark until it has been measured on the actual deployment environment.

## 4.6 Discussion of Results

Discuss how authentication supports confidentiality by restricting access, integrity by associating changes with authenticated staff, and availability by providing controlled password recovery without administrator intervention.
