<?php

declare(strict_types=1);

namespace Tests\Feature\Authentication;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAwareDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_hospital_role_receives_its_own_dashboard_workspace(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $expectations = [
            'administrator' => 'System oversight and governance',
            'doctor' => 'Coordinate safe, informed patient care',
            'nurse' => 'Keep patient observations current',
            'records_officer' => 'Maintain accurate patient records',
            'laboratory_scientist' => 'Move test requests to verified results',
            'pharmacist' => 'Support safe dispensing and stock control',
        ];

        foreach ($expectations as $roleSlug => $headline) {
            $user = User::factory()->create(['must_change_password' => false]);
            $role = Role::query()->where('slug', $roleSlug)->firstOrFail();
            $user->roles()->attach($role, ['assigned_at' => now()]);

            $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee($role->name)
                ->assertSee($headline);
        }
    }

    public function test_system_health_and_security_posture_are_visible_only_to_administrators(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $administrator = User::factory()->create(['must_change_password' => false]);
        $administrator->roles()->attach(
            Role::query()->where('slug', 'administrator')->firstOrFail(),
            ['assigned_at' => now()],
        );

        $nurse = User::factory()->create(['must_change_password' => false]);
        $nurse->roles()->attach(
            Role::query()->where('slug', 'nurse')->firstOrFail(),
            ['assigned_at' => now()],
        );

        $this->actingAs($administrator)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('System health')
            ->assertSee('Security posture');

        $this->actingAs($nurse)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('System health')
            ->assertDontSee('Security posture')
            ->assertSee('Nursing workspace');
    }
}
