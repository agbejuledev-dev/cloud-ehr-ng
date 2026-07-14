<?php

declare(strict_types=1);

return [
    'priorities' => [
        'routine' => 'Routine',
        'urgent' => 'Urgent',
        'stat' => 'STAT / Emergency',
    ],
    'statuses' => [
        'requested' => 'Requested',
        'sample_collected' => 'Sample collected',
        'processing' => 'Processing',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ],
    'result_statuses' => [
        'draft' => 'Draft',
        'verified' => 'Verified',
    ],
    'specimen_types' => [
        'blood' => 'Blood',
        'urine' => 'Urine',
        'stool' => 'Stool',
        'sputum' => 'Sputum',
        'swab' => 'Swab',
        'tissue' => 'Tissue',
        'other' => 'Other',
    ],
    'catalogue' => [
        'FBC' => ['name' => 'Full Blood Count', 'specimen' => 'blood'],
        'MP' => ['name' => 'Malaria Parasite', 'specimen' => 'blood'],
        'RBS' => ['name' => 'Random Blood Sugar', 'specimen' => 'blood'],
        'FBS' => ['name' => 'Fasting Blood Sugar', 'specimen' => 'blood'],
        'LFT' => ['name' => 'Liver Function Test', 'specimen' => 'blood'],
        'UEC' => ['name' => 'Urea, Electrolytes and Creatinine', 'specimen' => 'blood'],
        'URINALYSIS' => ['name' => 'Urinalysis', 'specimen' => 'urine'],
        'WIDAL' => ['name' => 'Widal Test', 'specimen' => 'blood'],
        'PREG' => ['name' => 'Pregnancy Test', 'specimen' => 'urine'],
        'CULTURE' => ['name' => 'Culture and Sensitivity', 'specimen' => 'other'],
    ],
    'attachment' => [
        'max_kilobytes' => 5120,
        'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
    ],
];
