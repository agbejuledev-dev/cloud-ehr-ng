<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationHealthTest extends TestCase
{
    use RefreshDatabase;

    public function test_detailed_health_endpoint_is_restricted_to_administrators(): void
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

        $this->get(route('health'))->assertRedirect(route('login'));

        $this->actingAs($nurse)
            ->getJson(route('health'))
            ->assertForbidden();

        $this->actingAs($administrator)
            ->getJson(route('health'))
            ->assertOk()
            ->assertJsonPath('status', 'healthy')
            ->assertJsonPath('database', 'connected');
    }

    public function test_public_readiness_endpoint_remains_available_for_cloud_monitoring(): void
    {
        $this->get('/up')->assertOk();
    }
}
