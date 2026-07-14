# Chapter Four Evidence — Phase 12

Capture the following implementation and validation evidence:

- [ ] Browser response showing CSP, anti-framing and no-store headers
- [ ] Rejected unapproved host request
- [ ] Rejected cross-origin POST request
- [ ] Session termination after fingerprint change or absolute timeout
- [ ] Private upload path with random ULID filename
- [ ] Rejection of a disguised attachment
- [ ] Successful `ehr:backup-database --verify` output
- [ ] Encrypted `.ehrbak` file and non-sensitive manifest
- [ ] `php artisan schedule:list` showing daily security maintenance
- [ ] Full automated test output
- [ ] Pint formatting output

Document that production HSTS evidence requires an HTTPS request and that backup decryption depends on controlled access to the correct application key.
