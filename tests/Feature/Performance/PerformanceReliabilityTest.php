<?php

declare(strict_types=1);

namespace Tests\Feature\Performance;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Services\Performance\DashboardCacheService;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class PerformanceReliabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_dynamic_response_contains_request_correlation_and_timing_headers(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertHeader('X-Request-ID');

        $requestId = (string) $response->headers->get('X-Request-ID');
        $this->assertMatchesRegularExpression('/^[0-9A-HJKMNP-TV-Z]{26}$/', $requestId);
        $this->assertStringStartsWith('app;dur=', (string) $response->headers->get('Server-Timing'));
    }

    public function test_dashboard_payload_is_cached_for_a_short_period(): void
    {
        $administrator = $this->administrator();
        Cache::flush();

        $this->actingAs($administrator)->get(route('dashboard'))->assertOk();

        $cache = app(DashboardCacheService::class);
        $this->assertTrue(Cache::has($cache->key($administrator)));

        $this->actingAs($administrator)->get(route('dashboard'))->assertOk();
    }

    public function test_system_diagnostics_command_checks_database_cache_storage_and_key(): void
    {
        Storage::fake('local');

        $this->artisan('ehr:system-diagnostics')
            ->expectsOutput('[PASS] Database: Database connection is available.')
            ->expectsOutput('[PASS] Cache: Cache read and write checks passed.')
            ->expectsOutput('[PASS] Private storage: Private storage read and write checks passed.')
            ->assertSuccessful();
    }

    private function administrator(): User
    {
        $this->seed([DepartmentSeeder::class, RolePermissionSeeder::class]);
        $role = Role::query()->where('slug', 'administrator')->firstOrFail();
        $department = Department::query()->where('is_active', true)->firstOrFail();
        $user = User::factory()->create(['department_id' => $department->getKey()]);
        $user->roles()->sync([
            $role->getKey() => ['assigned_at' => now()],
        ]);

        return $user;
    }
}
