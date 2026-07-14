<?php

declare(strict_types=1);

return [
    'default_period_days' => 30,
    'maximum_period_days' => 366,
    'export_row_limit' => 100000,
    'sensitive_key_fragments' => [
        'password',
        'secret',
        'token',
        'authorization',
        'cookie',
        'session',
        'api_key',
        'private_key',
        'remember_token',
    ],
];
