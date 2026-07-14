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

class PrescriptionDispensingTest extends TestCase
{
    use RefreshDatabase;

    public function test_pharmacist_can_dispense_once_and_stock_is_deducted_atomically(): void
    {
        $pharmacist = $this->staffWithRole('pharmacist');
        [$patient, $prescription, $drug] = $this->pendingPrescription(stock: 20, quantity: 6);
        $showRoute = route('patients.prescriptions.show', [$patient, $prescription]);

        $this->actingAs($pharmacist)
            ->from($showRoute)
            ->patch(route('patients.prescriptions.dispense', [$patient, $prescription]), [
                'dispensing_notes' => 'Patient counselled on dose timing.',
            ])
            ->assertRedirect($showRoute);

        $prescription->refresh();
        $drug->refresh();
        $this->assertSame('dispensed', $prescription->status);
        $this->assertSame($pharmacist->getKey(), $prescription->dispensed_by);
        $this->assertNotNull($prescription->dispensed_at);
        $this->assertSame(14, $drug->stock_quantity);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'prescription.dispensed',
            'subject_id' => $prescription->getKey(),
        ]);

        $this->actingAs($pharmacist)
            ->patch(route('patients.prescriptions.dispense', [$patient, $prescription]))
            ->assertForbidden();

        $this->assertSame(14, $drug->fresh()->stock_quantity);
    }

    public function test_insufficient_stock_and_expired_medicine_are_not_dispensed(): void
    {
        $pharmacist = $this->staffWithRole('pharmacist');
        [$patient, $prescription, $drug] = $this->pendingPrescription(stock: 3, quantity: 10);

        $this->actingAs($pharmacist)
            ->from(route('patients.prescriptions.show', [$patient, $prescription]))
            ->patch(route('patients.prescriptions.dispense', [$patient, $prescription]))
            ->assertSessionHasErrors('prescription');

        $this->assertSame('pending', $prescription->fresh()->status);
        $this->assertSame(3, $drug->fresh()->stock_quantity);

        $drug->forceFill(['stock_quantity' => 30, 'expiry_date' => today()->subDay()])->save();

        $this->actingAs($pharmacist)
            ->from(route('patients.prescriptions.show', [$patient, $prescription]))
            ->patch(route('patients.prescriptions.dispense', [$patient, $prescription]))
            ->assertSessionHasErrors('prescription');

        $this->assertSame('pending', $prescription->fresh()->status);
        $this->assertSame(30, $drug->fresh()->stock_quantity);
    }

    public function test_doctor_cannot_dispense_prescription(): void
    {
        $doctor = $this->staffWithRole('doctor');
        [$patient, $prescription] = $this->pendingPrescription(stock: 20, quantity: 5);

        $this->actingAs($doctor)
            ->patch(route('patients.prescriptions.dispense', [$patient, $prescription]))
            ->assertForbidden();
    }

    /** @return array{Patient, Prescription, Drug} */
    private function pendingPrescription(int $stock, int $quantity): array
    {
        $doctor = $this->staffWithRole('doctor');
        $patient = Patient::factory()->create();
        $consultation = Consultation::factory()->create([
            'patient_id' => $patient->getKey(),
            'doctor_id' => $doctor->getKey(),
            'status' => 'draft',
        ]);
        $drug = Drug::factory()->create([
            'stock_quantity' => $stock,
            'reorder_level' => 2,
            'status' => 'active',
            'expiry_date' => today()->addYear(),
        ]);
        $prescription = Prescription::factory()->create([
            'patient_id' => $patient->getKey(),
            'consultation_id' => $consultation->getKey(),
            'doctor_id' => $doctor->getKey(),
            'drug_id' => $drug->getKey(),
            'drug_name' => $drug->display_name,
            'quantity' => $quantity,
            'status' => 'pending',
        ]);

        return [$patient, $prescription, $drug];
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
