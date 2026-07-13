# Phase 3 Manifest

## Authentication controllers

- Authenticated session controller
- Password-reset-link controller
- New-password controller
- Authenticated password-change controller
- Profile controller
- Role-aware dashboard controller

## Requests and services

- Login request with rate limiting and active-account validation
- Profile update request
- Password update request
- Central authentication audit logger

## Middleware

- Active-account enforcement
- Forced password change
- Role authorization
- Permission authorization

## Interfaces

- Staff login
- Forgot password
- Reset password
- Authenticated dashboard
- Profile editor
- Password change
- Public landing page Phase 3 update

## Seed data

- Six non-production demonstration users, one for each required role

## Tests

- Session authentication and audit tests
- Password reset tests
- Profile, password and permission tests

## Documentation

- Phase 3 implementation guide
- Authentication threat-control matrix
- Chapter Four evidence checklist
