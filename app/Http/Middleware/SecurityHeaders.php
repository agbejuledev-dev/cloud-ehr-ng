<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = Str::random(40);
        Vite::useCspNonce($nonce);

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), geolocation=(), microphone=(), payment=(), usb=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');

        if (config('security.headers.content_security_policy', true)) {
            $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy($nonce, $request));
        }

        if ($request->user() || $this->isSensitiveRoute($request)) {
            $response->headers->set('Cache-Control', 'no-store, private, max-age=0, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', $this->hstsValue());
        }

        header_remove('X-Powered-By');

        return $response;
    }

    private function contentSecurityPolicy(string $nonce, Request $request): string
    {
        $directives = [
            "default-src 'self'",
            "base-uri 'self'",
            "connect-src 'self'",
            "font-src 'self' data:",
            "form-action 'self'",
            "frame-ancestors 'none'",
            "img-src 'self' data: blob:",
            "media-src 'self'",
            "object-src 'none'",
            "script-src 'self' 'nonce-{$nonce}'",
            "style-src 'self' 'unsafe-inline'",
        ];

        if ($request->isSecure()) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives).';';
    }

    private function hstsValue(): string
    {
        $value = 'max-age='.(int) config('security.headers.hsts_max_age', 31536000);

        if (config('security.headers.hsts_include_subdomains', true)) {
            $value .= '; includeSubDomains';
        }

        if (config('security.headers.hsts_preload', false)) {
            $value .= '; preload';
        }

        return $value;
    }

    private function isSensitiveRoute(Request $request): bool
    {
        return $request->routeIs(
            'login',
            'login.store',
            'password.*',
            'patients.*',
            'appointments.*',
            'laboratory.*',
            'prescriptions.*',
            'drugs.*',
            'reports.*',
            'audit-logs.*',
        );
    }
}
