# CloudEHR NG — Phase 8 Manifest

Phase 8 implements prescriptions and pharmacy workflow:

- Consultation-linked prescription creation by assigned doctors
- Active medicine selection from the pharmacy catalogue
- Dosage, frequency, duration, quantity and patient instructions
- Pending prescription editing before consultation signing
- Read-only access for nurses and dispensing access for pharmacists
- Prescription queue with patient, medicine, date and status filters
- Transaction-safe dispensing with row locking
- Automatic stock deduction and prevention of duplicate dispensing
- Insufficient-stock, inactive-medicine and expired-batch safeguards
- Drug inventory creation, editing, searching and status management
- Low-stock, reorder-level, batch and expiry monitoring
- Patient and consultation prescription history
- ULID-only routes and cross-patient IDOR protection
- Audit events for prescription and inventory actions
- Non-production demonstration pharmacy records
- Automated authorization, validation, audit and stock-workflow tests

No new migration is required because the Phase 2 schema already created the `drugs` and `prescriptions` tables.
