<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', [
            'user' => request()->user()->loadMissing(['department', 'roles']),
        ]);
    }

    public function update(ProfileUpdateRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user();
        $oldValues = $user->only(['first_name', 'middle_name', 'last_name', 'email', 'phone']);
        $validated = $request->validated();

        $validated['name'] = trim(implode(' ', array_filter([
            $validated['first_name'],
            $validated['middle_name'] ?? null,
            $validated['last_name'],
        ])));

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->fill($validated)->save();

        $auditLogger->record(
            $request,
            'edit',
            'profile.updated',
            $user,
            $user,
            'The authenticated user updated their profile.',
            $oldValues,
            $user->only(['first_name', 'middle_name', 'last_name', 'email', 'phone']),
        );

        return back()->with('status', 'Profile updated successfully.');
    }
}
