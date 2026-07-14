<?php

declare(strict_types=1);

namespace Tests\Feature\Patients;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_records_officer_can_register_patient_with_contacts_and_audit_log(): void
    {
        $user = $this->staffWithRole('records_officer');

        $response = $this->actingAs($user)->post(route('patients.store'), $this->validPayload());

        $patient = Patient::query()->firstOrFail();

        $response->assertRedirect(route('patients.show', $patient));
        $this->assertMatchesRegularExpression('/^EHR-\d{4}-[A-Z0-9]{8}$/', $patient->patient_number);
        $this->assertSame('Adaeze Nneka Okafor', $patient->full_name);
        $this->assertDatabaseHas('patient_contacts', [
            'patient_id' => $patient->getKey(),
            'contact_type' => 'next_of_kin',
            'full_name' => 'Chinedu Okafor',
        ]);
        $this->assertDatabaseHas('patient_contacts', [
            'patient_id' => $patient->getKey(),
            'contact_type' => 'emergency_contact',
            'full_name' => 'Ngozi Okafor',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'action' => 'patient.created',
            'subject_id' => $patient->getKey(),
        ]);
    }

    public function test_patient_registration_rejects_future_birth_date_and_invalid_state(): void
    {
        $user = $this->staffWithRole('records_officer');
        $payload = $this->validPayload();
        $payload['date_of_birth'] = now()->addDay()->format('Y-m-d');
        $payload['state'] = 'Invalid State';

        $this->actingAs($user)
            ->post(route('patients.store'), $payload)
            ->assertSessionHasErrors(['date_of_birth', 'state']);

        $this->assertDatabaseCount('patients', 0);
    }

    /** @return array<string, mixed> */
    private function validPayload(): array
    {
        return [
            'first_name' => 'adaeze',
            'middle_name' => 'nneka',
            'surname' => 'okafor',
            'gender' => 'female',
            'date_of_birth' => '1995-05-14',
            'phone' => '08012345678',
            'email' => 'adaeze.patient@example.test',
            'address' => '12 Hospital Road, Ikeja',
            'state' => 'Lagos',
            'local_government' => 'Ikeja',
            'blood_group' => 'O+',
            'genotype' => 'AA',
            'marital_status' => 'single',
            'occupation' => 'Software Developer',
            'religion' => 'Christianity',
            'nationality' => 'Nigerian',
            'next_of_kin' => [
                'full_name' => 'Chinedu Okafor',
                'relationship' => 'Brother',
                'phone' => '08023456789',
                'alternate_phone' => null,
                'address' => '12 Hospital Road, Ikeja',
            ],
            'emergency_contact' => [
                'full_name' => 'Ngozi Okafor',
                'relationship' => 'Mother',
                'phone' => '08034567890',
                'alternate_phone' => null,
                'address' => '12 Hospital Road, Ikeja',
            ],
        ];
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
