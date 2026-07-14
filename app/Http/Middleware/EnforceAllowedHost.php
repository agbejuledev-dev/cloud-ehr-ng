<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnforceAllowedHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());
        $allowedHosts = config('security.allowed_hosts', []);

        if (! is_array($allowedHosts) || $allowedHosts === []) {
            abort(Response::HTTP_BAD_REQUEST, 'The request host is not configured.');
        }

        $isAllowed = collect($allowedHosts)->contains(
            fn (mixed $allowedHost): bool => is_string($allowedHost)
                && $this->matches($host, strtolower($allowedHost)),
        );

        abort_unless($isAllowed, Response::HTTP_BAD_REQUEST, 'The request host is not allowed.');

        return $next($request);
    }

    private function matches(string $host, string $allowedHost): bool
    {
        if ($allowedHost === $host) {
            return true;
        }

        if (! str_starts_with($allowedHost, '*.')) {
            return false;
        }

        $suffix = substr($allowedHost, 1);

        return str_ends_with($host, $suffix)
            && $host !== ltrim($suffix, '.');
    }
}
