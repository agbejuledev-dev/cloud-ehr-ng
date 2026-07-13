<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LaboratoryResult> */
class LaboratoryResultFactory extends Factory
{
    protected $model = LaboratoryResult::class;

    public function definition(): array
    {
        return [
            'laboratory_test_id' => LaboratoryTest::factory(),
            'result_summary' => fake()->paragraph(),
            'result_data' => ['value' => fake()->randomFloat(2, 1, 20), 'unit' => 'mg/dL'],
            'reference_range' => 'Laboratory-specific reference range',
            'interpretation' => fake()->sentence(),
            'entered_by' => User::factory(),
            'status' => 'completed',
            'result_date' => now(),
        ];
    }
}
