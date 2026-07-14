<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class VerifyRequestOrigin
{
    /** @var array<int, string> */
    private const SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! config('security.verify_request_origin', true)
            || in_array($request->method(), self::SAFE_METHODS, true)) {
            return $next($request);
        }

        $source = $request->headers->get('Origin') ?: $request->headers->get('Referer');

        if (blank($source)) {
            return $next($request);
        }

        $allowedOrigins = collect([
            $request->getSchemeAndHttpHost(),
            rtrim((string) config('app.url'), '/'),
            ...config('security.trusted_origins', []),
        ])->filter(fn (mixed $origin): bool => is_string($origin) && filled($origin))
            ->map(fn (string $origin): string => $this->normaliseOrigin($origin))
            ->unique();

        abort_unless(
            $allowedOrigins->contains($this->normaliseOrigin($source)),
            Response::HTTP_FORBIDDEN,
            'The request origin could not be verified.',
        );

        return $next($request);
    }

    private function normaliseOrigin(string $value): string
    {
        $parts = parse_url($value);

        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return '';
        }

        $scheme = strtolower((string) $parts['scheme']);
        $host = strtolower((string) $parts['host']);
        $port = isset($parts['port']) ? ':'.(int) $parts['port'] : '';

        return $scheme.'://'.$host.$port;
    }
}
