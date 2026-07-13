<?php

declare(strict_types=1);

namespace Tests\Feature\Authentication;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SessionAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_staff_member_can_sign_in_and_out_with_auditing(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', 'doctor')->firstOrFail();
        $user = User::factory()->create([
            'email' => 'doctor@example.test',
            'password' => Hash::make('CloudEHR@2026!'),
            'must_change_password' => false,
        ]);
        $user->roles()->attach($role, ['assigned_at' => now()]);

        $response = $this->post(route('login.store'), [
            'email' => 'doctor@example.test',
            'password' => 'CloudEHR@2026!',
            'remember' => true,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'event' => 'login',
            'action' => 'authentication.login',
        ]);

        $logout = $this->post(route('logout'));

        $logout->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'event' => 'logout',
            'action' => 'authentication.logout',
        ]);
    }

    public function test_invalid_credentials_are_rejected_and_audited(): void
    {
        $user = User::factory()->create([
            'email' => 'nurse@example.test',
            'password' => Hash::make('CloudEHR@2026!'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'nurse@example.test',
            'password' => 'WrongPassword@2026',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'event' => 'failed_login',
            'action' => 'authentication.login_failed',
        ]);
    }

    public function test_inactive_account_cannot_sign_in(): void
    {
        $user = User::factory()->inactive()->create([
            'email' => 'inactive@example.test',
            'password' => Hash::make('CloudEHR@2026!'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'inactive@example.test',
            'password' => 'CloudEHR@2026!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'action' => 'authentication.inactive_account',
        ]);
    }

    public function test_login_page_is_available_to_guests(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Staff authentication');
    }
}
