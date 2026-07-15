<?php

declare(strict_types=1);

return [
    'dashboard_cache_seconds' => (int) env('PERFORMANCE_DASHBOARD_CACHE_SECONDS', 20),
    'slow_request_milliseconds' => (float) env('PERFORMANCE_SLOW_REQUEST_MILLISECONDS', 1500),
    'request_id_header' => env('PERFORMANCE_REQUEST_ID_HEADER', 'X-Request-ID'),
    'staff_temporary_password_length' => (int) env('STAFF_TEMPORARY_PASSWORD_LENGTH', 18),
];
