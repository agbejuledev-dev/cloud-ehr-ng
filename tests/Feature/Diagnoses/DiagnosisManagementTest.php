<?php

declare(strict_types=1);

namespace Tests\Feature\Diagnoses;

use App\Models\Consultation;
use App\Models\Diagnosis;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiagnosisManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_doctor_can_create_update_and_view_diagnosis(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $doctor->getKey(),
            'status' => 'draft',
            'signed_at' => null,
        ]);

        $response = $this->actingAs($doctor)
            ->post(route('patients.consultations.diagnoses.store', [$patient, $consultation]), [
                'diagnosis_code' => 'i10',
                'diagnosis_description' => 'Essential primary hypertension',
                'severity' => 'moderate',
                'diagnosis_type' => 'confirmed',
                'notes' => 'Elevated blood pressure confirmed during clinical assessment.',
                'diagnosed_at' => now()->subMinute()->format('Y-m-d H:i:s'),
            ]);

        $diagnosis = Diagnosis::query()->firstOrFail();

        $response->assertRedirect(route('patients.diagnoses.show', [$patient, $diagnosis]));
        $this->assertSame('I10', $diagnosis->diagnosis_code);
        $this->assertSame($patient->getKey(), $diagnosis->patient_id);
        $this->assertSame($consultation->getKey(), $diagnosis->consultation_id);
        $this->assertSame($doctor->getKey(), $diagnosis->doctor_id);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'diagnosis.created',
            'subject_id' => $diagnosis->getKey(),
        ]);

        $this->actingAs($doctor)
            ->put(route('patients.diagnoses.update', [$patient, $diagnosis]), [
                'diagnosis_code' => 'I10',
                'diagnosis_description' => 'Essential primary hypertension requiring close review',
                'severity' => 'severe',
                'diagnosis_type' => 'confirmed',
                'notes' => 'Treatment plan and follow-up counselling documented.',
                'diagnosed_at' => now()->subMinute()->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect(route('patients.diagnoses.show', [$patient, $diagnosis]));

        $this->assertDatabaseHas('diagnoses', [
            'id' => $diagnosis->getKey(),
            'severity' => 'severe',
            'diagnosis_description' => 'Essential primary hypertension requiring close review',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'diagnosis.updated',
            'subject_id' => $diagnosis->getKey(),
        ]);

        $this->actingAs($doctor)
            ->get(route('patients.diagnoses.show', [$patient, $diagnosis]))
            ->assertOk()
            ->assertSee('I10')
            ->assertSee('Essential primary hypertension requiring close review');
    }

    public function test_nurse_can_view_but_cannot_create_or_update_diagnosis(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $nurse = $this->staffWithRole('nurse');
        $patient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $doctor->getKey(),
            'status' => 'draft',
            'signed_at' => null,
        ]);
        $diagnosis = Diagnosis::factory()->create([
            'patient_id' => $patient->getKey(),
            'consultation_id' => $consultation->getKey(),
            'doctor_id' => $doctor->getKey(),
            'diagnosis_code' => 'B54',
            'diagnosis_description' => 'Malaria, unspecified',
        ]);

        $this->actingAs($nurse)
            ->get(route('patients.diagnoses.show', [$patient, $diagnosis]))
            ->assertOk()
            ->assertSee('Malaria, unspecified');

        $payload = [
            'diagnosis_code' => 'B54',
            'diagnosis_description' => 'Malaria, unspecified',
            'severity' => 'moderate',
            'diagnosis_type' => 'confirmed',
            'diagnosed_at' => now()->subMinute()->format('Y-m-d H:i:s'),
        ];

        $this->actingAs($nurse)
            ->post(route('patients.consultations.diagnoses.store', [$patient, $consultation]), $payload)
            ->assertForbidden();

        $this->actingAs($nurse)
            ->put(route('patients.diagnoses.update', [$patient, $diagnosis]), $payload)
            ->assertForbidden();
    }

    public function test_unassigned_doctor_and_signed_consultation_cannot_change_diagnoses(): void
    {
        $assignedDoctor = $this->staffWithRole('doctor');
        $otherDoctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $assignedDoctor->getKey(),
            'status' => 'draft',
            'signed_at' => null,
        ]);

        $payload = [
            'diagnosis_code' => 'E11.9',
            'diagnosis_description' => 'Type 2 diabetes mellitus without complications',
            'severity' => 'moderate',
            'diagnosis_type' => 'confirmed',
            'diagnosed_at' => now()->subMinute()->format('Y-m-d H:i:s'),
        ];

        $this->actingAs($otherDoctor)
            ->post(route('patients.consultations.diagnoses.store', [$patient, $consultation]), $payload)
            ->assertForbidden();

        $diagnosis = Diagnosis::factory()->create([
            'patient_id' => $patient->getKey(),
            'consultation_id' => $consultation->getKey(),
            'doctor_id' => $assignedDoctor->getKey(),
        ]);

        $consultation->forceFill([
            'status' => 'completed',
            'signed_at' => now(),
        ])->save();

        $this->actingAs($assignedDoctor)
            ->get(route('patients.diagnoses.edit', [$patient, $diagnosis]))
            ->assertForbidden();

        $this->actingAs($assignedDoctor)
            ->put(route('patients.diagnoses.update', [$patient, $diagnosis]), $payload)
            ->assertForbidden();
    }

    public function test_cross_patient_and_numeric_diagnosis_routes_return_not_found(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $otherPatient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $doctor->getKey(),
        ]);
        $diagnosis = Diagnosis::factory()->create([
            'patient_id' => $patient->getKey(),
            'consultation_id' => $consultation->getKey(),
            'doctor_id' => $doctor->getKey(),
        ]);

        $this->actingAs($doctor)
            ->get(route('patients.diagnoses.show', [$otherPatient, $diagnosis]))
            ->assertNotFound();

        $this->actingAs($doctor)
            ->get('/patients/'.$patient->public_id.'/diagnoses/'.$diagnosis->getKey())
            ->assertNotFound();
    }

    public function test_invalid_code_type_and_future_time_are_rejected(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $doctor->getKey(),
            'status' => 'draft',
            'signed_at' => null,
        ]);

        $this->actingAs($doctor)
            ->post(route('patients.consultations.diagnoses.store', [$patient, $consultation]), [
                'diagnosis_code' => 'invalid code!',
                'diagnosis_description' => 'Clinical finding',
                'severity' => 'moderate',
                'diagnosis_type' => 'unknown',
                'diagnosed_at' => now()->addHour()->format('Y-m-d H:i:s'),
            ])
            ->assertSessionHasErrors(['diagnosis_code', 'diagnosis_type', 'diagnosed_at']);

        $this->assertDatabaseCount('diagnoses', 0);
    }

    private function staffWithRole(string $slug): User
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', $slug)->firstOrFail();
        $user = User::factory()->create([
            'status' => 'active',
            'deactivated_at' => null,
            'must_change_password' => false,
        ]);
        $user->roles()->attach($role, ['assigned_at' => now()]);

        return $user;
    }
}
