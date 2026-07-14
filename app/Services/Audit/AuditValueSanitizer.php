<?php

declare(strict_types=1);

namespace App\Services\Audit;

final class AuditValueSanitizer
{
    /** @var array<int, string> */
    private array $sensitiveFragments;

    public function __construct()
    {
        $this->sensitiveFragments = config('audit.sensitive_key_fragments', [
            'password',
            'secret',
            'token',
            'authorization',
            'cookie',
            'session',
            'api_key',
            'private_key',
            'remember_token',
        ]);
    }

    /**
     * @param  array<string|int, mixed>|null  $values
     * @return array<string|int, mixed>|null
     */
    public function sanitize(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        $sanitized = [];

        foreach ($values as $key => $value) {
            if ($this->isSensitiveKey((string) $key)) {
                $sanitized[$key] = '[REDACTED]';

                continue;
            }

            $sanitized[$key] = is_array($value) ? $this->sanitize($value) : $value;
        }

        return $sanitized;
    }

    private function isSensitiveKey(string $key): bool
    {
        $normalized = mb_strtolower($key);

        foreach ($this->sensitiveFragments as $fragment) {
            if (str_contains($normalized, mb_strtolower($fragment))) {
                return true;
            }
        }

        return false;
    }
}
