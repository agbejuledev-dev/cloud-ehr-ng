<?php

declare(strict_types=1);

namespace Tests\Feature\Laboratory;

use App\Models\Consultation;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaboratoryRequestManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_doctor_can_create_update_and_view_laboratory_request(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $consultation = Consultation::factory()->create(['patient_id' => $patient->getKey(), 'doctor_id' => $doctor->getKey(), 'status' => 'draft']);

        $response = $this->actingAs($doctor)->post(route('patients.consultations.laboratory-tests.store', [$patient, $consultation]), [
            'test_code' => 'FBC', 'test_name' => 'Full Blood Count', 'specimen_type' => 'blood', 'priority' => 'urgent',
            'clinical_indication' => 'Persistent fever and pallor.', 'requested_at' => now()->format('Y-m-d H:i:s'), 'notes' => null,
        ]);

        $test = LaboratoryTest::query()->firstOrFail();
        $response->assertRedirect(route('laboratory.show', $test));
        $this->assertSame($doctor->getKey(), $test->requested_by);
        $this->assertDatabaseHas('audit_logs', ['action' => 'laboratory.request.created', 'subject_id' => $test->getKey()]);
        $this->actingAs($doctor)->get(route('laboratory.show', $test))->assertOk()->assertSee('Full Blood Count');
        $this->actingAs($doctor)->put(route('laboratory.update', $test), [
            'test_code' => 'FBC', 'test_name' => 'Full Blood Count and Differential', 'specimen_type' => 'blood', 'priority' => 'routine',
            'clinical_indication' => 'Persistent fever and pallor.', 'requested_at' => now()->format('Y-m-d H:i:s'), 'notes' => 'Updated request.',
        ])->assertRedirect(route('laboratory.show', $test));
        $this->assertDatabaseHas('laboratory_tests', ['id' => $test->getKey(), 'test_name' => 'Full Blood Count and Differential']);
    }

    public function test_unassigned_doctor_nurse_and_signed_consultation_cannot_create_request(): void
    {
        $assigned = $this->staffWithRole('doctor');
        $otherDoctor = $this->staffWithRole('doctor');
        $nurse = $this->staffWithRole('nurse');
        $patient = Patient::factory()->create();
        $consultation = Consultation::factory()->create(['patient_id' => $patient->getKey(), 'doctor_id' => $assigned->getKey(), 'status' => 'draft']);
        $payload = ['test_name' => 'Malaria Parasite', 'test_code' => 'MP', 'specimen_type' => 'blood', 'priority' => 'routine', 'clinical_indication' => 'Fever.', 'requested_at' => now()->format('Y-m-d H:i:s')];

        $this->actingAs($otherDoctor)->post(route('patients.consultations.laboratory-tests.store', [$patient, $consultation]), $payload)->assertForbidden();
        $this->actingAs($nurse)->post(route('patients.consultations.laboratory-tests.store', [$patient, $consultation]), $payload)->assertForbidden();
        $consultation->update(['status' => 'completed', 'signed_at' => now()]);
        $this->actingAs($assigned)->post(route('patients.consultations.laboratory-tests.store', [$patient, $consultation]), $payload)->assertForbidden();
    }

    public function test_cross_patient_and_numeric_laboratory_routes_return_not_found(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $consultation = Consultation::factory()->create(['doctor_id' => $doctor->getKey(), 'status' => 'draft']);
        $otherPatient = Patient::factory()->create();
        $payload = ['test_name' => 'Malaria Parasite', 'test_code' => 'MP', 'specimen_type' => 'blood', 'priority' => 'routine', 'clinical_indication' => 'Fever.', 'requested_at' => now()->format('Y-m-d H:i:s')];

        $this->actingAs($doctor)->post(route('patients.consultations.laboratory-tests.store', [$otherPatient, $consultation]), $payload)->assertNotFound();
        $test = LaboratoryTest::factory()->forConsultation($consultation)->create();
        $this->actingAs($doctor)->get('/laboratory/'.$test->getKey())->assertNotFound();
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
