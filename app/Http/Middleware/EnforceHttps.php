<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnforceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('security.force_https', false) || $request->isSecure()) {
            return $next($request);
        }

        $secureUrl = 'https://'.$request->getHost().$request->getRequestUri();

        return new RedirectResponse($secureUrl, Response::HTTP_MOVED_PERMANENTLY);
    }
}
