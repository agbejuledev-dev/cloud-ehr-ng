<?php

declare(strict_types=1);

namespace Tests\Feature\Appointments;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_records_officer_can_schedule_check_in_and_cancel_an_appointment(): void
    {
        $recordsOfficer = $this->staffWithRole('records_officer');
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $department = Department::factory()->create(['is_active' => true]);
        $scheduledAt = now()->addDays(2)->setTime(9, 0);

        $response = $this->actingAs($recordsOfficer)->post(route('appointments.store'), [
            'patient_public_id' => $patient->public_id,
            'department_public_id' => $department->public_id,
            'assigned_doctor_public_id' => $doctor->public_id,
            'scheduled_at' => $scheduledAt->format('Y-m-d H:i:s'),
            'duration_minutes' => 30,
            'appointment_type' => 'consultation',
            'reason' => 'Persistent headache.',
            'notes' => 'First visit.',
        ]);

        $appointment = Appointment::query()->firstOrFail();

        $response->assertRedirect(route('appointments.show', $appointment));
        $this->assertSame('scheduled', $appointment->status);
        $this->assertSame($doctor->getKey(), $appointment->assigned_doctor_id);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'appointment.created',
            'subject_id' => $appointment->getKey(),
        ]);

        $this->actingAs($recordsOfficer)
            ->patch(route('appointments.check-in', $appointment))
            ->assertRedirect();

        $appointment->refresh();
        $this->assertSame('checked_in', $appointment->status);
        $this->assertNotNull($appointment->checked_in_at);

        $this->actingAs($recordsOfficer)
            ->patch(route('appointments.cancel', $appointment), [
                'cancellation_reason' => 'Patient requested a different date.',
            ])
            ->assertRedirect();

        $appointment->refresh();
        $this->assertSame('cancelled', $appointment->status);
        $this->assertSame('Patient requested a different date.', $appointment->cancellation_reason);
    }

    public function test_doctor_schedule_conflicts_are_rejected(): void
    {
        $recordsOfficer = $this->staffWithRole('records_officer');
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $department = Department::factory()->create(['is_active' => true]);
        $scheduledAt = now()->addDays(3)->setTime(10, 0);

        Appointment::factory()->create([
            'patient_id' => $patient->getKey(),
            'department_id' => $department->getKey(),
            'assigned_doctor_id' => $doctor->getKey(),
            'created_by' => $recordsOfficer->getKey(),
            'scheduled_at' => $scheduledAt,
            'ends_at' => $scheduledAt->copy()->addMinutes(30),
            'status' => 'scheduled',
        ]);

        $this->actingAs($recordsOfficer)
            ->from(route('appointments.create'))
            ->post(route('appointments.store'), [
                'patient_public_id' => $patient->public_id,
                'department_public_id' => $department->public_id,
                'assigned_doctor_public_id' => $doctor->public_id,
                'scheduled_at' => $scheduledAt->copy()->addMinutes(15)->format('Y-m-d H:i:s'),
                'duration_minutes' => 30,
                'appointment_type' => 'follow_up',
                'reason' => 'Overlapping review.',
            ])
            ->assertRedirect(route('appointments.create'))
            ->assertSessionHasErrors('scheduled_at');

        $this->assertSame(1, Appointment::query()->count());
    }

    public function test_nurse_cannot_schedule_appointments_and_numeric_ids_are_not_route_keys(): void
    {
        $nurse = $this->staffWithRole('nurse');
        $recordsOfficer = $this->staffWithRole('records_officer');
        $appointment = Appointment::factory()->create([
            'created_by' => $recordsOfficer->getKey(),
        ]);

        $this->actingAs($nurse)
            ->post(route('appointments.store'), [])
            ->assertForbidden();

        $this->actingAs($recordsOfficer)
            ->get('/appointments/'.$appointment->getKey())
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
