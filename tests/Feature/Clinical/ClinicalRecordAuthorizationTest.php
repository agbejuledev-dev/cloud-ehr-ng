<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicalRecordAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_clinical_roles_can_open_patient_clinical_records(): void
    {
        $patient = Patient::factory()->create();

        $this->actingAs($this->staffWithRole('doctor'))
            ->get(route('patients.clinical-records.index', $patient))
            ->assertOk()
            ->assertSee('Clinical Records');

        $this->actingAs($this->staffWithRole('nurse'))
            ->get(route('patients.clinical-records.index', $patient))
            ->assertOk();

        $this->actingAs($this->staffWithRole('records_officer'))
            ->get(route('patients.clinical-records.index', $patient))
            ->assertForbidden();
    }

    public function test_doctor_cannot_record_nursing_observations_and_nurse_cannot_replace_medical_history(): void
    {
        $patient = Patient::factory()->create();

        $this->actingAs($this->staffWithRole('doctor'))
            ->post(route('patients.vital-signs.store', $patient), [
                'pulse_rate' => 72,
                'measured_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->assertForbidden();

        $this->actingAs($this->staffWithRole('nurse'))
            ->post(route('patients.medical-histories.store', $patient), [
                'current_illness' => 'Clinical assessment',
                'effective_from' => today()->toDateString(),
            ])
            ->assertForbidden();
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
