<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VitalSignManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_nurse_can_record_validated_vital_signs_with_automatic_bmi(): void
    {
        $nurse = $this->staffWithRole('nurse');
        $patient = Patient::factory()->create();

        $this->actingAs($nurse)
            ->post(route('patients.vital-signs.store', $patient), [
                'systolic_bp' => 120,
                'diastolic_bp' => 80,
                'pulse_rate' => 74,
                'respiratory_rate' => 18,
                'temperature_celsius' => 36.8,
                'oxygen_saturation' => 98,
                'height_cm' => 170,
                'weight_kg' => 68,
                'pain_score' => 2,
                'measured_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect();

        $vital = $patient->vitalSigns()->firstOrFail();
        $this->assertSame('23.53', $vital->bmi);
        $this->assertSame($nurse->getKey(), $vital->recorded_by);
        $this->assertDatabaseHas('audit_logs', ['action' => 'vital_sign.created']);
    }

    public function test_future_measurement_and_invalid_blood_pressure_are_rejected(): void
    {
        $nurse = $this->staffWithRole('nurse');
        $patient = Patient::factory()->create();

        $this->actingAs($nurse)
            ->from(route('patients.clinical-records.index', $patient))
            ->post(route('patients.vital-signs.store', $patient), [
                'systolic_bp' => 70,
                'diastolic_bp' => 90,
                'measured_at' => now()->addHour()->format('Y-m-d H:i:s'),
            ])
            ->assertSessionHasErrors(['systolic_bp', 'measured_at']);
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
