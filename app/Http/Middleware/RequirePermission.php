<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePermission
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        abort_unless($user, 401);

        if ($user->hasRole('administrator')) {
            return $next($request);
        }

        $authorized = collect($permissions)->contains(
            fn (string $permission): bool => $user->hasPermission($permission),
        );

        abort_unless($authorized, 403, 'You are not authorized to perform this action.');

        return $next($request);
    }
}
