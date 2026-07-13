<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_has_a_public_ulid_and_calculated_age(): void
    {
        $patient = Patient::factory()->create([
            'first_name' => 'Ada',
            'middle_name' => 'Nneka',
            'surname' => 'Okafor',
            'date_of_birth' => now()->subYears(30)->toDateString(),
        ]);

        $this->assertSame(26, strlen($patient->public_id));
        $this->assertSame('public_id', $patient->getRouteKeyName());
        $this->assertSame(30, $patient->age);
        $this->assertSame('Ada Nneka Okafor', $patient->full_name);
    }
}
