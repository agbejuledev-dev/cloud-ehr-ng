<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\NursingNote;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<NursingNote> */
class NursingNoteFactory extends Factory
{
    protected $model = NursingNote::class;

    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'nurse_id' => User::factory(),
            'note_type' => fake()->randomElement(['general', 'observation', 'medication', 'handover']),
            'note' => fake()->paragraph(),
            'observed_at' => now(),
        ];
    }
}
