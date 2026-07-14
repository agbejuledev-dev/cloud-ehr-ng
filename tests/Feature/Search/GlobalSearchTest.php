<?php

declare(strict_types=1);

namespace Tests\Feature\Search;

use App\Models\Appointment;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_records_officer_search_is_limited_to_authorized_modules(): void
    {
        $recordsOfficer = $this->staffWithRole('records_officer');
        $patient = Patient::factory()->create([
            'patient_number' => 'EHR-2026-SEARCH10',
            'first_name' => 'Secure',
            'middle_name' => null,
            'surname' => 'Search',
        ]);
        Appointment::factory()->create([
            'patient_id' => $patient->getKey(),
            'appointment_number' => 'APT-SEARCH10',
            'reason' => 'SEARCH10 follow-up',
        ]);
        Prescription::factory()->create([
            'patient_id' => $patient->getKey(),
            'prescription_number' => 'RX-SEARCH10',
            'drug_name' => 'SEARCH10 Medicine',
        ]);

        $this->actingAs($recordsOfficer)
            ->get(route('search.index', ['q' => 'SEARCH10']))
            ->assertOk()
            ->assertSee('EHR-2026-SEARCH10')
            ->assertSee('APT-SEARCH10')
            ->assertDontSee('RX-SEARCH10')
            ->assertDontSee('Prescriptions');
    }

    public function test_doctor_can_search_clinical_records_available_to_doctor_role(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create(['first_name' => 'Clinical', 'middle_name' => null, 'surname' => 'Lookup']);
        Prescription::factory()->create([
            'patient_id' => $patient->getKey(),
            'prescription_number' => 'RX-CLINICAL10',
            'drug_name' => 'Clinical Search Medicine',
            'doctor_id' => $doctor->getKey(),
        ]);
        LaboratoryTest::factory()->create([
            'patient_id' => $patient->getKey(),
            'request_number' => 'LAB-CLINICAL10',
            'test_name' => 'Clinical Search Panel',
            'requested_by' => $doctor->getKey(),
        ]);

        $this->actingAs($doctor)
            ->get(route('search.index', ['q' => 'CLINICAL10']))
            ->assertOk()
            ->assertSee('RX-CLINICAL10')
            ->assertSee('LAB-CLINICAL10')
            ->assertSee('Prescriptions')
            ->assertSee('Laboratory');
    }

    public function test_search_page_opens_without_query_and_rejects_one_character_query(): void
    {
        $nurse = $this->staffWithRole('nurse');

        $this->actingAs($nurse)
            ->get(route('search.index'))
            ->assertOk()
            ->assertSee('Start a secure search');

        $this->actingAs($nurse)
            ->get(route('search.index', ['q' => 'x']))
            ->assertSessionHasErrors('q');
    }

    private function staffWithRole(string $slug): User
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', $slug)->firstOrFail();
        $user = User::factory()->create(['must_change_password' => false]);
        $user->roles()->attach($role, ['assigned_at' => now()]);

        return $user;
    }
}
