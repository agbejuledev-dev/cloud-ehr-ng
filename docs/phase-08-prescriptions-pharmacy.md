# Phase 8 — Prescriptions and Pharmacy

## Scope

Phase 8 connects the doctor consultation workflow to the hospital pharmacy. A prescription is represented as one medication line linked to a patient and consultation. The medicine name is copied into the prescription as a clinical snapshot while the inventory relationship remains available for stock control.

## Doctor workflow

An assigned doctor may add or edit prescriptions while the consultation remains a draft. Signing the consultation makes its prescriptions immutable. Doctors select only active catalogue medicines and record dosage, frequency, duration, quantity, instructions and prescription time.

## Pharmacist workflow

Pharmacists receive a searchable queue of pending and dispensed prescriptions. Dispensing runs inside a database transaction with row locks on the prescription and medicine. The operation verifies status, stock, medicine activity and expiry, then deducts the prescribed quantity and records the authenticated dispenser and timestamp.

## Inventory workflow

Pharmacists and administrators can maintain medicine identity, manufacturer, batch, expiry date, stock quantity, reorder level, unit and active status. The interface surfaces low-stock and expired items.

## Evidence

Feature tests cover doctor creation and editing, nurse read-only access, assigned-doctor controls, signed-consultation immutability, pharmacist dispensing, stock deduction, duplicate-dispense prevention, insufficient stock, expired medicine, inventory management and ULID-based IDOR protection.
