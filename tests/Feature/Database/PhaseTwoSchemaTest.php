<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use Database\Seeders\DepartmentSeeder;
use Database\Seeders\DrugSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PhaseTwoSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_phase_two_tables_and_critical_columns_exist(): void
    {
        $tables = [
            'departments', 'roles', 'permissions', 'permission_role', 'role_user', 'patients',
            'patient_contacts', 'appointments', 'medical_histories', 'vital_signs', 'nursing_notes',
            'consultations', 'diagnoses', 'drugs', 'prescriptions', 'laboratory_tests',
            'laboratory_results', 'audit_logs', 'notifications',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Expected table [$table] was not created.");
        }

        $this->assertTrue(Schema::hasColumns('patients', [
            'public_id', 'patient_number', 'first_name', 'surname', 'gender', 'date_of_birth',
            'state', 'local_government', 'blood_group', 'genotype', 'registered_by', 'deleted_at',
        ]));

        $this->assertTrue(Schema::hasColumns('users', [
            'public_id', 'department_id', 'staff_id', 'status', 'last_login_at', 'deactivated_at', 'deleted_at',
        ]));

        $this->assertTrue(Schema::hasColumns('laboratory_results', [
            'laboratory_test_id', 'result_summary', 'result_data', 'attachment_path', 'verified_by', 'verified_at',
        ]));
    }

    public function test_reference_data_seeders_are_idempotent(): void
    {
        $this->seed([DepartmentSeeder::class, RolePermissionSeeder::class, DrugSeeder::class]);
        $this->seed([DepartmentSeeder::class, RolePermissionSeeder::class, DrugSeeder::class]);

        $this->assertDatabaseCount('roles', 6);
        $this->assertDatabaseHas('roles', ['slug' => 'administrator']);
        $this->assertDatabaseHas('roles', ['slug' => 'laboratory_scientist']);
        $this->assertDatabaseHas('permissions', ['slug' => 'patients.create']);
        $this->assertDatabaseHas('permissions', ['slug' => 'prescriptions.dispense']);
        $this->assertDatabaseHas('departments', ['code' => 'LAB']);
        $this->assertDatabaseHas('drugs', ['generic_name' => 'Paracetamol', 'strength' => '500 mg']);
    }
}
