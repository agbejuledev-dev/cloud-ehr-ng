<?php

use App\Http\Middleware\EnforceAllowedHost;
use App\Http\Middleware\EnforceAuthenticatedSession;
use App\Http\Middleware\EnforceHttps;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsurePasswordHasBeenChanged;
use App\Http\Middleware\RequestTelemetry;
use App\Http\Middleware\RequirePermission;
use App\Http\Middleware\RequireRole;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\VerifyRequestOrigin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->redirectGuestsTo(fn (Request $request): string => route('login'));
        $middleware->redirectUsersTo(fn (Request $request): string => route('dashboard'));

        $middleware->web(append: [
            SecurityHeaders::class,
            RequestTelemetry::class,
            EnforceAllowedHost::class,
            EnforceHttps::class,
            VerifyRequestOrigin::class,
            EnforceAuthenticatedSession::class,
        ]);

        $middleware->alias([
            'account.active' => EnsureAccountIsActive::class,
            'password.changed' => EnsurePasswordHasBeenChanged::class,
            'permission' => RequirePermission::class,
            'role' => RequireRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Domain-specific exception reporting will be expanded in later phases.
    })->create();
