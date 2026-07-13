<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => Str::lower(trim((string) $this->input('email'))),
            'remember' => $this->boolean('remember'),
        ]);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    public function authenticate(AuditLogger $auditLogger): User
    {
        $this->ensureIsNotRateLimited($auditLogger);

        $user = User::query()->where('email', $this->string('email')->toString())->first();
        $passwordMatches = $user
            ? Hash::check($this->string('password')->toString(), $user->password)
            : Hash::check($this->string('password')->toString(), Hash::make(Str::random(32)));

        if (! $user || ! $passwordMatches) {
            RateLimiter::hit($this->throttleKey(), 60);

            $auditLogger->record(
                $this,
                'failed_login',
                'authentication.login_failed',
                $user,
                $user,
                'A sign-in attempt failed because the credentials were invalid.',
                newValues: [
                    'attempted_email' => $this->string('email')->toString(),
                    'reason' => 'invalid_credentials',
                ],
                statusCode: 422,
            );

            throw ValidationException::withMessages([
                'email' => __('The provided credentials do not match our records.'),
            ]);
        }

        if (! $user->isActive()) {
            RateLimiter::hit($this->throttleKey(), 60);

            $auditLogger->record(
                $this,
                'failed_login',
                'authentication.inactive_account',
                $user,
                $user,
                'A sign-in attempt was rejected because the account is inactive.',
                newValues: ['reason' => 'inactive_account'],
                statusCode: 403,
            );

            throw ValidationException::withMessages([
                'email' => __('This account is unavailable. Contact a system administrator.'),
            ]);
        }

        Auth::login($user, $this->boolean('remember'));
        RateLimiter::clear($this->throttleKey());

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $this->ip(),
        ])->save();

        $auditLogger->record(
            $this,
            'login',
            'authentication.login',
            $user,
            $user,
            'The user signed in successfully.',
            newValues: ['remember_me' => $this->boolean('remember')],
        );

        return $user;
    }

    private function ensureIsNotRateLimited(AuditLogger $auditLogger): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        $auditLogger->record(
            $this,
            'failed_login',
            'authentication.rate_limited',
            description: 'A sign-in attempt was blocked by rate limiting.',
            newValues: [
                'attempted_email' => $this->string('email')->toString(),
                'retry_after_seconds' => $seconds,
                'reason' => 'rate_limited',
            ],
            statusCode: 429,
        );

        throw ValidationException::withMessages([
            'email' => __('Too many sign-in attempts. Try again in :seconds seconds.', [
                'seconds' => $seconds,
            ]),
        ]);
    }

    private function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')->toString()).'|'.$this->ip());
    }
}
