<?php

declare(strict_types=1);

return [
    'types' => [
        'consultation' => 'General consultation',
        'follow_up' => 'Follow-up review',
        'routine_checkup' => 'Routine check-up',
        'emergency_review' => 'Emergency review',
        'laboratory_review' => 'Laboratory result review',
    ],

    'statuses' => [
        'scheduled' => 'Scheduled',
        'checked_in' => 'Checked in',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'no_show' => 'No show',
    ],

    'durations' => [15, 30, 45, 60, 90, 120],
];
