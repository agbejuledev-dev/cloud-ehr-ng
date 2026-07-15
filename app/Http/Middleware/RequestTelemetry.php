<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class RequestTelemetry
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = (string) config('performance.request_id_header', 'X-Request-ID');
        $requestId = $this->requestId((string) $request->headers->get($header, ''));
        $startedAt = hrtime(true);

        Log::withContext([
            'request_id' => $requestId,
            'route' => $request->route()?->getName(),
            'method' => $request->method(),
        ]);

        $response = $next($request);
        $durationMilliseconds = (hrtime(true) - $startedAt) / 1_000_000;

        $response->headers->set($header, $requestId);
        $response->headers->set('Server-Timing', 'app;dur='.number_format($durationMilliseconds, 2, '.', ''));

        if ($durationMilliseconds >= (float) config('performance.slow_request_milliseconds', 1500)) {
            Log::warning('Slow HTTP request detected.', [
                'duration_ms' => round($durationMilliseconds, 2),
                'path' => '/'.ltrim($request->path(), '/'),
                'status_code' => $response->getStatusCode(),
                'user_id' => $request->user()?->getKey(),
            ]);
        }

        return $response;
    }

    private function requestId(string $candidate): string
    {
        $candidate = strtoupper(trim($candidate));

        if (preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $candidate) === 1) {
            return $candidate;
        }

        return (string) Str::ulid();
    }
}
