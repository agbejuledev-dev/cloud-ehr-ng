<?php

declare(strict_types=1);

$appHost = parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST);
$configuredHosts = array_filter(array_map(
    static fn (string $host): string => strtolower(trim($host)),
    explode(',', (string) env('SECURITY_ALLOWED_HOSTS', '')),
));

$allowedHosts = array_values(array_unique(array_filter([
    ...$configuredHosts,
    is_string($appHost) ? strtolower($appHost) : null,
    ...in_array((string) env('APP_ENV', 'production'), ['local', 'testing'], true)
        ? ['localhost', '127.0.0.1', '*.test']
        : [],
])));

return [
    'force_https' => env('SECURITY_FORCE_HTTPS', env('APP_ENV') === 'production'),
    'allowed_hosts' => $allowedHosts,
    'verify_request_origin' => env('SECURITY_VERIFY_REQUEST_ORIGIN', true),
    'trusted_origins' => array_values(array_filter(array_map(
        static fn (string $origin): string => rtrim(trim($origin), '/'),
        explode(',', (string) env('SECURITY_TRUSTED_ORIGINS', '')),
    ))),

    'headers' => [
        'hsts_max_age' => (int) env('SECURITY_HSTS_MAX_AGE', 31536000),
        'hsts_include_subdomains' => env('SECURITY_HSTS_INCLUDE_SUBDOMAINS', true),
        'hsts_preload' => env('SECURITY_HSTS_PRELOAD', false),
        'content_security_policy' => env('SECURITY_CONTENT_SECURITY_POLICY', true),
    ],

    'session' => [
        'absolute_timeout_minutes' => (int) env('SECURITY_SESSION_ABSOLUTE_TIMEOUT', 480),
        'bind_user_agent' => env('SECURITY_SESSION_BIND_USER_AGENT', true),
    ],

    'uploads' => [
        'passport' => [
            'max_kilobytes' => 2048,
            'mime_extensions' => [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ],
        ],
        'laboratory_result' => [
            'max_kilobytes' => 5120,
            'mime_extensions' => [
                'application/pdf' => 'pdf',
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
            ],
        ],
    ],

    'backups' => [
        'disk' => env('SECURITY_BACKUP_DISK', 'local'),
        'path' => trim((string) env('SECURITY_BACKUP_PATH', 'backups/database'), '/'),
        'retention_days' => (int) env('SECURITY_BACKUP_RETENTION_DAYS', 30),
        'batch_size' => (int) env('SECURITY_BACKUP_BATCH_SIZE', 250),
        'excluded_tables' => [
            'cache',
            'cache_locks',
            'failed_jobs',
            'job_batches',
            'jobs',
            'password_reset_tokens',
            'sessions',
            'sqlite_sequence',
        ],
    ],
];
