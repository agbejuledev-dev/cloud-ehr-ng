<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\Audit\AuditValueSanitizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

final class AuditLogger
{
    public function __construct(private readonly AuditValueSanitizer $sanitizer) {}

    public function record(
        Request $request,
        string $event,
        string $action,
        ?User $user = null,
        ?Model $subject = null,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        int $statusCode = 200,
    ): AuditLog {
        return AuditLog::query()->create([
            'user_id' => $user?->getKey(),
            'event' => $event,
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'subject_public_id' => $subject?->getAttribute('public_id'),
            'description' => $description,
            'old_values' => $this->sanitizer->sanitize($oldValues),
            'new_values' => $this->sanitizer->sanitize($newValues),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'browser' => $this->browserName($request->userAgent()),
            'route_name' => $request->route()?->getName(),
            'http_method' => $request->method(),
            'status_code' => $statusCode,
            'created_at' => now(),
        ]);
    }

    private function browserName(?string $userAgent): ?string
    {
        if (blank($userAgent)) {
            return null;
        }

        return match (true) {
            str_contains($userAgent, 'Edg/') => 'Microsoft Edge',
            str_contains($userAgent, 'OPR/'), str_contains($userAgent, 'Opera') => 'Opera',
            str_contains($userAgent, 'Chrome/') => 'Google Chrome',
            str_contains($userAgent, 'Firefox/') => 'Mozilla Firefox',
            str_contains($userAgent, 'Safari/') => 'Apple Safari',
            default => mb_substr($userAgent, 0, 120),
        };
    }
}
