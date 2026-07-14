# Phase 4 Manifest — Patient Registration and Management

## Application code

- Patient controller with listing, registration, viewing, editing and soft deletion
- Authorized private passport-photo streaming controller
- Store and update Form Requests
- Patient policy for resource-level authorization
- Patient record transaction service
- Non-sequential human-readable patient number generator
- Nigerian state and clinical reference configuration
- Patient model search/filter scopes and contact helpers

## User interface

- Responsive patient register form
- Patient index with multi-field search and filters
- Patient profile and demographic summary
- Patient edit form
- Next-of-kin and emergency-contact sections
- Private passport upload and preview
- Role-aware patient navigation
- Breadcrumbs, responsive tables and mobile layouts

## Data and security

- Uses existing normalized `patients` and `patient_contacts` tables
- ULID route binding prevents numeric-ID enumeration
- Laravel Policy authorization on every operation
- Private disk storage for passport photographs
- Validation for identity, contact, date, state and image data
- Database transactions for patient and contact consistency
- Create, view, update, delete and passport audit events
- Soft deletion for records retention

## Tests

- Patient registration and validation
- Role restrictions and IDOR resistance
- Search by patient ID, name, phone and email
- Demographic update and private passport access
