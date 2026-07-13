<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use App\Models\Role;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionMatrixTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_required_role_receives_expected_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $administrator = Role::query()->where('slug', 'administrator')->firstOrFail();
        $doctor = Role::query()->where('slug', 'doctor')->firstOrFail();
        $recordsOfficer = Role::query()->where('slug', 'records_officer')->firstOrFail();
        $pharmacist = Role::query()->where('slug', 'pharmacist')->firstOrFail();

        $this->assertTrue($administrator->permissions()->where('slug', 'audit_logs.view')->exists());
        $this->assertTrue($doctor->permissions()->where('slug', 'diagnoses.create')->exists());
        $this->assertTrue($recordsOfficer->permissions()->where('slug', 'patients.create')->exists());
        $this->assertTrue($pharmacist->permissions()->where('slug', 'prescriptions.dispense')->exists());
        $this->assertFalse($pharmacist->permissions()->where('slug', 'diagnoses.create')->exists());
    }
}
