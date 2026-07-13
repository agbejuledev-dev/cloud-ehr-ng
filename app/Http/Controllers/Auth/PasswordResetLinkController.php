<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
        ]);

        $email = Str::lower(trim($validated['email']));
        $user = User::query()->where('email', $email)->first();

        Password::sendResetLink(['email' => $email]);

        $auditLogger->record(
            $request,
            'password_reset_requested',
            'authentication.password_reset_requested',
            $user,
            $user,
            'A password reset link was requested.',
            newValues: ['email' => $email],
            statusCode: 202,
        );

        return back()->with(
            'status',
            'If an active account exists for that email address, a password reset link has been sent.',
        );
    }
}
