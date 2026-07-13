# Phase 2 Data Dictionary

| Table | Purpose | Important keys and indexes |
|---|---|---|
| departments | Hospital organizational units | unique public_id, name, code; active index |
| roles | RBAC role definitions | unique slug and name |
| permissions | Granular actions | unique slug; group index |
| permission_role | Role-permission mapping | composite primary key; cascading foreign keys |
| role_user | User-role assignment | composite primary key; assigned_by audit reference |
| users | Healthcare workforce accounts | public_id, staff_id and email unique; department/status index |
| patients | Patient demographics and identifiers | patient_number and public_id unique; name, phone, email, location and DOB indexes |
| patient_contacts | Emergency contact and next-of-kin records | patient/contact_type composite index |
| appointments | Scheduling and rescheduling | appointment_number unique; doctor, patient, status and scheduled date indexes |
| medical_histories | Versionable patient history | patient/current composite index |
| vital_signs | Time-series clinical observations | patient/measured_at composite index |
| nursing_notes | Nursing observations and handover notes | patient/observed_at composite index |
| consultations | Doctor encounters | patient/date and doctor/date indexes |
| diagnoses | Coded and descriptive diagnoses | diagnosis code/date and patient/date indexes |
| drugs | Pharmacy catalogue and stock metadata | generic identity and status/expiry indexes |
| prescriptions | Medication orders and dispensing lifecycle | prescription_number unique; patient/date and status/date indexes |
| laboratory_tests | Test request queue | request_number unique; status/priority/date queue index |
| laboratory_results | One result per requested test | laboratory_test_id unique; result/verification dates indexed |
| audit_logs | Immutable accountability trail | user/date and event/date indexes; polymorphic subject |
| notifications | Laravel database notifications | UUID primary key; polymorphic recipient and read_at index |

## Key relationship rules

- Deleting a patient is soft by default and cannot cascade-delete clinical records.
- Deleting a laboratory request cascades its result only during a hard database removal.
- Deleting a user sets clinical author references to null so records remain available.
- Deleting a department sets staff and appointment department references to null.
- Role and permission pivot rows are removed automatically when their parent is removed.
- Prescriptions and clinical encounters keep their patient relationships with restricted hard deletion.
