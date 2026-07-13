# ADR-001: Modular Monolith Architecture

- **Status:** Accepted
- **Date:** 2026-07-13

## Context

The EHR contains related healthcare workflows that must share transactions, authorization, audit records and a relational database. The project must remain understandable for academic implementation while being suitable for cloud deployment and future scaling.

## Decision

Use a Laravel modular monolith. The system is deployed as one Laravel application, while code is separated by domain boundaries such as Identity, Patients, Clinical Records, Laboratory, Pharmacy, Appointments, Reporting and Audit.

The initial Laravel folders remain conventional. As each phase is implemented, domain services, policies, requests and actions will be grouped consistently within the application rather than creating independent microservices.

## Consequences

### Benefits

- Strong transactional consistency for clinical workflows.
- One RBAC and audit model.
- Simpler cloud deployment and lower project risk.
- Clear mapping between methodology modules and implementation code.
- Modules can later be extracted if operational scale requires it.

### Trade-offs

- One application release contains all modules.
- Poor boundaries could create coupling, so service and policy boundaries must be reviewed in every phase.
- Horizontal scaling requires shared database/session/cache services.
