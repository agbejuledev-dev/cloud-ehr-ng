<?php

declare(strict_types=1);

return [
    'prescription_statuses' => [
        'pending' => 'Pending dispensing',
        'dispensed' => 'Dispensed',
        'cancelled' => 'Cancelled',
    ],
    'drug_statuses' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],
    'dosage_forms' => [
        'Tablet', 'Capsule', 'Syrup', 'Suspension', 'Injection', 'Cream', 'Ointment',
        'Inhaler', 'Drops', 'Powder', 'Suppository', 'Solution',
    ],
    'routes' => [
        'Oral', 'Intravenous', 'Intramuscular', 'Subcutaneous', 'Topical', 'Inhalation',
        'Ophthalmic', 'Otic', 'Rectal', 'Sublingual',
    ],
    'units' => [
        'tablet', 'capsule', 'bottle', 'vial', 'ampoule', 'sachet', 'tube', 'inhaler', 'unit',
    ],
    'frequencies' => [
        'Once daily', 'Twice daily', 'Three times daily', 'Four times daily',
        'Every 4 hours', 'Every 6 hours', 'Every 8 hours', 'Every 12 hours',
        'At night', 'As required',
    ],
];
