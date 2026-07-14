<?php

declare(strict_types=1);

namespace Tests\Feature\Patients;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PatientSearchAndUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_records_officer_can_search_by_patient_number_name_phone_and_email(): void
    {
        $user = $this->staffWithRole('records_officer');
        $target = Patient::factory()->create([
            'patient_number' => 'EHR-2026-SEARCH01',
            'first_name' => 'Olumide',
            'middle_name' => null,
            'surname' => 'Balogun',
            'phone' => '08099998888',
            'email' => 'olumide@example.test',
        ]);
        Patient::factory()->create(['first_name' => 'Different', 'surname' => 'Person']);

        foreach (['SEARCH01', 'Olumide', '08099998888', 'olumide@example.test'] as $term) {
            $this->actingAs($user)
                ->get(route('patients.index', ['q' => $term]))
                ->assertOk()
                ->assertSee($target->patient_number)
                ->assertSee('Olumide Balogun');
        }
    }

    public function test_records_officer_can_update_demographics_and_replace_private_passport(): void
    {
        Storage::fake('local');
        $user = $this->staffWithRole('records_officer');
        $patient = Patient::factory()->create([
            'first_name' => 'Old',
            'surname' => 'Name',
            'email' => 'old@example.test',
        ]);
        $patient->contacts()->create([
            'contact_type' => 'next_of_kin',
            'full_name' => 'Old Contact',
            'relationship' => 'Sibling',
            'phone' => '08011112222',
            'is_primary' => true,
        ]);
        $patient->contacts()->create([
            'contact_type' => 'emergency_contact',
            'full_name' => 'Old Emergency',
            'relationship' => 'Friend',
            'phone' => '08033334444',
            'is_primary' => false,
        ]);

        $payload = [
            'first_name' => 'New',
            'middle_name' => 'Middle',
            'surname' => 'Name',
            'gender' => 'male',
            'date_of_birth' => '1988-09-11',
            'phone' => '08055556666',
            'email' => 'new@example.test',
            'address' => 'Updated hospital address',
            'state' => 'Ogun',
            'local_government' => 'Abeokuta South',
            'blood_group' => 'A+',
            'genotype' => 'AS',
            'marital_status' => 'married',
            'occupation' => 'Engineer',
            'religion' => 'Christianity',
            'nationality' => 'Nigerian',
            'passport' => UploadedFile::fake()->image('passport.jpg', 300, 300),
            'next_of_kin' => [
                'full_name' => 'New Contact',
                'relationship' => 'Spouse',
                'phone' => '08077778888',
                'alternate_phone' => null,
                'address' => 'Same address',
            ],
            'emergency_contact' => [
                'full_name' => 'Emergency Person',
                'relationship' => 'Friend',
                'phone' => '08099990000',
                'alternate_phone' => null,
                'address' => 'Nearby address',
            ],
        ];

        $this->actingAs($user)
            ->put(route('patients.update', $patient), $payload)
            ->assertRedirect(route('patients.show', $patient));

        $patient->refresh();
        $this->assertSame('New Middle Name', $patient->full_name);
        $this->assertNotNull($patient->passport_path);
        Storage::disk('local')->assertExists($patient->passport_path);
        $this->actingAs($user)->get(route('patients.passport', $patient))->assertOk();
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'patient.updated',
            'subject_id' => $patient->getKey(),
        ]);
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
