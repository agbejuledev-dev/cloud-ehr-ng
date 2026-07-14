<?php

declare(strict_types=1);

namespace Tests\Feature\Patients;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_can_view_patient_but_cannot_edit_demographics(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();

        $this->actingAs($doctor)->get(route('patients.show', $patient))->assertOk();
        $this->actingAs($doctor)->get(route('patients.edit', $patient))->assertForbidden();
    }

    public function test_nurse_cannot_register_or_archive_patient(): void
    {
        $nurse = $this->staffWithRole('nurse');
        $patient = Patient::factory()->create();

        $this->actingAs($nurse)->get(route('patients.create'))->assertForbidden();
        $this->actingAs($nurse)->delete(route('patients.destroy', $patient))->assertForbidden();
    }

    public function test_numeric_database_identifier_cannot_be_used_to_access_patient_route(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();

        $this->actingAs($doctor)
            ->get('/patients/'.$patient->getKey())
            ->assertNotFound();
    }

    private function staffWithRole(string $slug): User
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', $slug)->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role, ['assigned_at' => now()]);

        return $user;
    }
}
