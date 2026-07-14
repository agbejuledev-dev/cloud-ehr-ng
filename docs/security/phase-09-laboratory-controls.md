# Phase 9 Security Controls

- Authorization is enforced by Laravel policies and FormRequest authorization.
- Public ULIDs prevent predictable numeric route identifiers.
- Parent-child ownership checks return 404 for mismatched records.
- Result attachments are stored on the private local disk and streamed only after policy checks.
- Uploads are restricted by extension, MIME validation and file size.
- Verified results are immutable through the application workflow.
- Every request, status transition, result save, verification and view is auditable.
