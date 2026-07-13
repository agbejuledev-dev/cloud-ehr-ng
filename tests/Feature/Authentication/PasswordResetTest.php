<?php

declare(strict_types=1);

namespace Tests\Feature\Authentication;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_link_can_be_requested_without_revealing_account_existence(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'doctor@example.test']);

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'event' => 'password_reset_requested',
        ]);
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'records@example.test',
            'must_change_password' => true,
        ]);
        $token = null;

        $this->post(route('password.email'), ['email' => $user->email]);

        Notification::assertSentTo(
            $user,
            ResetPassword::class,
            function (ResetPassword $notification) use (&$token): bool {
                $token = $notification->token;

                return true;
            },
        );

        $response = $this->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewCloudEHR@2026!',
            'password_confirmation' => 'NewCloudEHR@2026!',
        ]);

        $response->assertRedirect(route('login'));
        $freshUser = $user->fresh();
        $this->assertTrue(Hash::check('NewCloudEHR@2026!', $freshUser->password));
        $this->assertFalse($freshUser->must_change_password);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'event' => 'password_reset',
        ]);
    }
}
