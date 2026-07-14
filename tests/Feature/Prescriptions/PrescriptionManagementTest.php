<?php

declare(strict_types=1);

namespace Tests\Feature\Prescriptions;

use App\Models\Consultation;
use App\Models\Drug;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrescriptionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_doctor_can_create_update_and_view_pending_prescription(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $doctor->getKey(),
            'status' => 'draft',
            'signed_at' => null,
        ]);
        $drug = Drug::factory()->create([
            'generic_name' => 'Paracetamol',
            'strength' => '500 mg',
            'dosage_form' => 'Tablet',
            'status' => 'active',
            'stock_quantity' => 100,
        ]);

        $response = $this->actingAs($doctor)
            ->post(route('patients.consultations.prescriptions.store', [$patient, $consultation]), $this->payload($drug));

        $prescription = Prescription::query()->firstOrFail();
        $response->assertRedirect(route('patients.prescriptions.show', [$patient, $prescription]));
        $this->assertSame($drug->getKey(), $prescription->drug_id);
        $this->assertSame($patient->getKey(), $prescription->patient_id);
        $this->assertSame($consultation->getKey(), $prescription->consultation_id);
        $this->assertSame($doctor->getKey(), $prescription->doctor_id);
        $this->assertSame('pending', $prescription->status);
        $this->assertStringContainsString('Paracetamol', $prescription->drug_name);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'prescription.created',
            'subject_id' => $prescription->getKey(),
        ]);

        $updatedPayload = $this->payload($drug) + [];
        $updatedPayload['dosage'] = '2 tablets';
        $updatedPayload['quantity'] = 12;

        $this->actingAs($doctor)
            ->put(route('patients.prescriptions.update', [$patient, $prescription]), $updatedPayload)
            ->assertRedirect(route('patients.prescriptions.show', [$patient, $prescription]));

        $this->assertDatabaseHas('prescriptions', [
            'id' => $prescription->getKey(),
            'dosage' => '2 tablets',
            'quantity' => 12,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'prescription.updated',
            'subject_id' => $prescription->getKey(),
        ]);

        $this->actingAs($doctor)
            ->get(route('patients.prescriptions.show', [$patient, $prescription]))
            ->assertOk()
            ->assertSee($prescription->prescription_number)
            ->assertSee('Paracetamol');
    }

    public function test_nurse_can_view_but_cannot_create_or_update_prescription(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $nurse = $this->staffWithRole('nurse');
        $patient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $doctor->getKey(),
            'status' => 'draft',
        ]);
        $drug = Drug::factory()->create(['status' => 'active']);
        $prescription = $this->prescription($patient, $consultation, $doctor, $drug);

        $this->actingAs($nurse)
            ->get(route('patients.prescriptions.show', [$patient, $prescription]))
            ->assertOk()
            ->assertSee($prescription->prescription_number);

        $this->actingAs($nurse)
            ->post(route('patients.consultations.prescriptions.store', [$patient, $consultation]), $this->payload($drug))
            ->assertForbidden();

        $this->actingAs($nurse)
            ->put(route('patients.prescriptions.update', [$patient, $prescription]), $this->payload($drug))
            ->assertForbidden();
    }

    public function test_unassigned_doctor_and_signed_consultation_cannot_change_prescriptions(): void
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
        $drug = Drug::factory()->create(['status' => 'active']);

        $this->actingAs($otherDoctor)
            ->post(route('patients.consultations.prescriptions.store', [$patient, $consultation]), $this->payload($drug))
            ->assertForbidden();

        $prescription = $this->prescription($patient, $consultation, $assignedDoctor, $drug);
        $consultation->forceFill(['status' => 'completed', 'signed_at' => now()])->save();

        $this->actingAs($assignedDoctor)
            ->get(route('patients.prescriptions.edit', [$patient, $prescription]))
            ->assertForbidden();

        $this->actingAs($assignedDoctor)
            ->put(route('patients.prescriptions.update', [$patient, $prescription]), $this->payload($drug))
            ->assertForbidden();
    }

    public function test_cross_patient_and_numeric_prescription_routes_return_not_found(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $otherPatient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $doctor->getKey(),
        ]);
        $drug = Drug::factory()->create();
        $prescription = $this->prescription($patient, $consultation, $doctor, $drug);

        $this->actingAs($doctor)
            ->get(route('patients.prescriptions.show', [$otherPatient, $prescription]))
            ->assertNotFound();

        $this->actingAs($doctor)
            ->get('/patients/'.$patient->public_id.'/prescriptions/'.$prescription->getKey())
            ->assertNotFound();
    }

    /** @return array<string, mixed> */
    private function payload(Drug $drug): array
    {
        return [
            'drug_public_id' => $drug->public_id,
            'dosage' => '1 tablet',
            'frequency' => 'Twice daily',
            'duration' => '5 days',
            'instructions' => 'Take after meals.',
            'quantity' => 10,
            'prescribed_at' => now()->subMinute()->format('Y-m-d H:i:s'),
        ];
    }

    private function prescription(Patient $patient, Consultation $consultation, User $doctor, Drug $drug): Prescription
    {
        return Prescription::factory()->create([
            'patient_id' => $patient->getKey(),
            'consultation_id' => $consultation->getKey(),
            'doctor_id' => $doctor->getKey(),
            'drug_id' => $drug->getKey(),
            'drug_name' => $drug->display_name,
            'status' => 'pending',
        ]);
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
