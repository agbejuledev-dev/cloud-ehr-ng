<?php

declare(strict_types=1);

namespace Tests\Feature\Reports;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTrendTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_dashboard_displays_seven_day_trend_chart(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', 'records_officer')->firstOrFail();
        $user = User::factory()->create(['must_change_password' => false]);
        $user->roles()->attach($role, ['assigned_at' => now()]);
        Patient::factory()->create(['registration_date' => now()]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Seven-day trend')
            ->assertSee('Patient registrations')
            ->assertSee('7-day total');
    }
}
