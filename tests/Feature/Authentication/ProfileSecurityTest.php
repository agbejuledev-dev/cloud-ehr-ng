<?php

declare(strict_types=1);

namespace Tests\Feature\Authentication;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_must_change_temporary_password_before_opening_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', 'doctor')->firstOrFail();
        $user = User::factory()->create(['must_change_password' => true]);
        $user->roles()->attach($role, ['assigned_at' => now()]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('password.change.edit'));
    }

    public function test_authorized_user_can_update_profile_and_change_password(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', 'doctor')->firstOrFail();
        $user = User::factory()->create([
            'password' => Hash::make('CloudEHR@2026!'),
            'must_change_password' => false,
        ]);
        $user->roles()->attach($role, ['assigned_at' => now()]);

        $profileResponse = $this->actingAs($user)->put(route('profile.update'), [
            'first_name' => 'Adaeze',
            'middle_name' => 'Nneka',
            'last_name' => 'Okafor',
            'email' => 'adaeze.okafor@example.test',
            'phone' => '08012345678',
        ]);

        $profileResponse->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->getKey(),
            'name' => 'Adaeze Nneka Okafor',
            'email' => 'adaeze.okafor@example.test',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'action' => 'profile.updated',
        ]);

        $passwordResponse = $this->actingAs($user)->put(route('password.change.update'), [
            'current_password' => 'CloudEHR@2026!',
            'password' => 'UpdatedCloudEHR@2026!',
            'password_confirmation' => 'UpdatedCloudEHR@2026!',
        ]);

        $passwordResponse->assertRedirect(route('dashboard'));
        $this->assertTrue(Hash::check('UpdatedCloudEHR@2026!', $user->fresh()->password));
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'event' => 'password_changed',
        ]);
    }

    public function test_user_without_dashboard_permission_is_forbidden(): void
    {
        $user = User::factory()->create(['must_change_password' => false]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();
    }
}
