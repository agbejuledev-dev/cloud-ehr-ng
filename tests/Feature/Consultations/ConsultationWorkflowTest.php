<?php

declare(strict_types=1);

namespace Tests\Feature\Consultations;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConsultationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_doctor_can_create_update_and_sign_consultation(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $appointment = Appointment::factory()->create([
            'patient_id' => $patient->getKey(),
            'assigned_doctor_id' => $doctor->getKey(),
            'status' => 'checked_in',
            'scheduled_at' => now()->subMinutes(10),
            'ends_at' => now()->addMinutes(20),
        ]);

        $response = $this->actingAs($doctor)
            ->post(route('patients.consultations.store', $patient), [
                'appointment_public_id' => $appointment->public_id,
                'chief_complaint' => 'Severe headache.',
                'symptoms' => 'Headache, nausea and light sensitivity.',
                'clinical_notes' => 'Patient is alert and haemodynamically stable.',
                'treatment_plan' => 'Analgesia, hydration and clinical observation.',
                'follow_up_date' => now()->addWeek()->toDateString(),
                'consulted_at' => now()->subMinute()->format('Y-m-d H:i:s'),
            ]);

        $consultation = Consultation::query()->firstOrFail();

        $response->assertRedirect(route('patients.consultations.show', [$patient, $consultation]));
        $this->assertSame('draft', $consultation->status);
        $this->assertSame($doctor->getKey(), $consultation->doctor_id);
        $this->assertSame($appointment->getKey(), $consultation->appointment_id);

        $this->actingAs($doctor)
            ->put(route('patients.consultations.update', [$patient, $consultation]), [
                'chief_complaint' => 'Severe recurrent headache.',
                'symptoms' => 'Headache and nausea.',
                'clinical_notes' => 'Neurological examination is non-focal.',
                'treatment_plan' => 'Continue observation and request diagnostic review.',
                'follow_up_date' => now()->addWeek()->toDateString(),
                'consulted_at' => now()->subMinute()->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect(route('patients.consultations.show', [$patient, $consultation]));

        $this->actingAs($doctor)
            ->patch(route('patients.consultations.sign', [$patient, $consultation]))
            ->assertRedirect(route('patients.consultations.show', [$patient, $consultation]));

        $consultation->refresh();
        $appointment->refresh();

        $this->assertSame('completed', $consultation->status);
        $this->assertNotNull($consultation->signed_at);
        $this->assertSame('completed', $appointment->status);
        $this->assertNotNull($appointment->completed_at);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'consultation.signed',
            'subject_id' => $consultation->getKey(),
        ]);

        $this->actingAs($doctor)
            ->get(route('patients.consultations.edit', [$patient, $consultation]))
            ->assertForbidden();
    }

    public function test_unassigned_doctor_and_nurse_cannot_create_consultation(): void
    {
        $assignedDoctor = $this->staffWithRole('doctor');
        $otherDoctor = $this->staffWithRole('doctor');
        $nurse = $this->staffWithRole('nurse');
        $patient = Patient::factory()->create();
        $appointment = Appointment::factory()->create([
            'patient_id' => $patient->getKey(),
            'assigned_doctor_id' => $assignedDoctor->getKey(),
            'status' => 'checked_in',
        ]);

        $payload = [
            'appointment_public_id' => $appointment->public_id,
            'chief_complaint' => 'Clinical review.',
            'consulted_at' => now()->subMinute()->format('Y-m-d H:i:s'),
        ];

        $this->actingAs($otherDoctor)
            ->post(route('patients.consultations.store', $patient), $payload)
            ->assertForbidden();

        $this->actingAs($nurse)
            ->post(route('patients.consultations.store', $patient), $payload)
            ->assertForbidden();

        $this->assertDatabaseCount('consultations', 0);
    }

    public function test_cross_patient_consultation_route_returns_not_found(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $otherPatient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $doctor->getKey(),
        ]);

        $this->actingAs($doctor)
            ->get(route('patients.consultations.show', [$otherPatient, $consultation]))
            ->assertNotFound();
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
