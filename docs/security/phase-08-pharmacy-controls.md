# Phase 8 Security Controls

- Laravel policies enforce prescription and drug permissions.
- Form Requests reject unauthorized roles before validation or persistence.
- Consultation ownership and patient ownership are checked before every nested resource action.
- Public ULIDs are used for route model binding; numeric internal IDs are not accepted.
- Prescription creation and editing are restricted to the assigned doctor while the consultation is unsigned.
- Dispensing is restricted to users with `prescriptions.dispense`.
- Database transactions and `lockForUpdate()` prevent double dispensing and stock race conditions.
- Active status, expiry date and available stock are verified again inside the dispensing transaction.
- All displayed free text is escaped by Blade or explicitly escaped before line-break rendering.
- Prescription and inventory actions generate audit records with old and new values.
