<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class EnforceAuthenticatedSession
{
    private const AUTHENTICATED_AT = 'security.authenticated_at';

    private const USER_AGENT_FINGERPRINT = 'security.user_agent_fingerprint';

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return $next($request);
        }

        $now = now()->timestamp;
        $authenticatedAt = (int) $request->session()->get(self::AUTHENTICATED_AT, $now);
        $request->session()->put(self::AUTHENTICATED_AT, $authenticatedAt);

        $absoluteTimeout = (int) config('security.session.absolute_timeout_minutes', 480);

        if ($absoluteTimeout > 0 && ($now - $authenticatedAt) > ($absoluteTimeout * 60)) {
            return $this->terminateSession($request, 'Your secure session expired. Please sign in again.');
        }

        if (config('security.session.bind_user_agent', true)) {
            $fingerprint = hash('sha256', (string) $request->userAgent());
            $storedFingerprint = $request->session()->get(self::USER_AGENT_FINGERPRINT);

            if (is_string($storedFingerprint) && ! hash_equals($storedFingerprint, $fingerprint)) {
                return $this->terminateSession($request, 'Your secure session was closed because the browser identity changed.');
            }

            $request->session()->put(self::USER_AGENT_FINGERPRINT, $fingerprint);
        }

        return $next($request);
    }

    private function terminateSession(Request $request, string $message): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('warning', $message);
    }
}
