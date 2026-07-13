<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordHasBeenChanged
{
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        if ($request->user()?->must_change_password) {
            return redirect()->route('password.change.edit')
                ->with('warning', 'You must create a new password before accessing the system.');
        }

        return $next($request);
    }
}
