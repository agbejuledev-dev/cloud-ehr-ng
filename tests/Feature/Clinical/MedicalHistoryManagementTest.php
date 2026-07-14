<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicalHistoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_can_create_and_version_a_medical_history_with_audit_events(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();

        $this->actingAs($doctor)
            ->post(route('patients.medical-histories.store', $patient), [
                'past_illness' => 'Childhood asthma',
                'current_illness' => 'Intermittent chest discomfort',
                'allergies' => 'Penicillin',
                'smoking_status' => 'never',
                'alcohol_use' => 'occasional',
                'effective_from' => today()->toDateString(),
            ])
            ->assertRedirect();

        $firstHistory = $patient->medicalHistories()->firstOrFail();
        $this->assertTrue($firstHistory->is_current);

        $this->actingAs($doctor)
            ->put(route('patients.medical-histories.update', [$patient, $firstHistory]), [
                'past_illness' => 'Childhood asthma',
                'current_illness' => 'Symptoms resolved after review',
                'allergies' => 'Penicillin and latex',
                'smoking_status' => 'never',
                'alcohol_use' => 'occasional',
                'effective_from' => today()->toDateString(),
            ])
            ->assertRedirect();

        $this->assertSame(2, $patient->medicalHistories()->count());
        $this->assertFalse($firstHistory->refresh()->is_current);
        $this->assertDatabaseHas('medical_histories', [
            'patient_id' => $patient->getKey(),
            'allergies' => 'Penicillin and latex',
            'is_current' => true,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'medical_history.created']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'medical_history.updated']);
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
