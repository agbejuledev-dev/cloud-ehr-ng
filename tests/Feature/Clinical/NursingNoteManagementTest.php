<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NursingNoteManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_nurse_can_create_and_update_an_audited_nursing_note(): void
    {
        $nurse = $this->staffWithRole('nurse');
        $patient = Patient::factory()->create();

        $this->actingAs($nurse)
            ->post(route('patients.nursing-notes.store', $patient), [
                'note_type' => 'observation',
                'note' => 'Patient is alert, comfortable and responding appropriately.',
                'observed_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect();

        $note = $patient->nursingNotes()->firstOrFail();

        $this->actingAs($nurse)
            ->put(route('patients.nursing-notes.update', [$patient, $note]), [
                'note_type' => 'handover',
                'note' => 'Patient remains stable. Continue routine monitoring during the next shift.',
                'observed_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('nursing_notes', [
            'id' => $note->getKey(),
            'note_type' => 'handover',
            'nurse_id' => $nurse->getKey(),
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'nursing_note.created']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'nursing_note.updated']);
    }

    public function test_cross_patient_nursing_note_update_returns_not_found(): void
    {
        $nurse = $this->staffWithRole('nurse');
        $firstPatient = Patient::factory()->create();
        $secondPatient = Patient::factory()->create();
        $note = $firstPatient->nursingNotes()->create([
            'nurse_id' => $nurse->getKey(),
            'note_type' => 'general',
            'note' => 'Original patient-specific nursing note.',
            'observed_at' => now(),
        ]);

        $this->actingAs($nurse)
            ->put(route('patients.nursing-notes.update', [$secondPatient, $note]), [
                'note_type' => 'general',
                'note' => 'Attempted cross-patient update should not be accepted.',
                'observed_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->assertNotFound();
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
