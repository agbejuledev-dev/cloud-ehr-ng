<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Patient> */
class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'patient_number' => 'EHR-'.now()->format('Y').'-'.strtoupper(Str::random(8)),
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->optional()->firstName(),
            'surname' => fake()->lastName(),
            'gender' => fake()->randomElement(['male', 'female']),
            'date_of_birth' => fake()->dateTimeBetween('-95 years', '-1 day'),
            'phone' => fake()->numerify('080########'),
            'email' => fake()->optional()->safeEmail(),
            'address' => fake()->address(),
            'state' => fake()->randomElement(['Lagos', 'Oyo', 'Ogun', 'Osun', 'Kwara', 'FCT']),
            'local_government' => fake()->city(),
            'blood_group' => fake()->optional()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'O+', 'O-']),
            'genotype' => fake()->optional()->randomElement(['AA', 'AS', 'AC', 'SS']),
            'marital_status' => fake()->randomElement(['single', 'married', 'divorced', 'widowed']),
            'occupation' => fake()->jobTitle(),
            'religion' => fake()->optional()->randomElement(['Christianity', 'Islam', 'Traditional', 'Other']),
            'nationality' => 'Nigerian',
            'registered_by' => User::factory(),
            'registration_date' => now(),
        ];
    }
}
