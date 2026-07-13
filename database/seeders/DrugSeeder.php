<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Drug;
use Illuminate\Database\Seeder;

class DrugSeeder extends Seeder
{
    public function run(): void
    {
        $drugs = [
            ['generic_name' => 'Paracetamol', 'strength' => '500 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral'],
            ['generic_name' => 'Amoxicillin', 'strength' => '500 mg', 'dosage_form' => 'Capsule', 'route' => 'Oral'],
            ['generic_name' => 'Metformin', 'strength' => '500 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral'],
            ['generic_name' => 'Amlodipine', 'strength' => '5 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral'],
            ['generic_name' => 'Artemether/Lumefantrine', 'strength' => '20/120 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral'],
            ['generic_name' => 'Ceftriaxone', 'strength' => '1 g', 'dosage_form' => 'Injection', 'route' => 'Intravenous'],
            ['generic_name' => 'Omeprazole', 'strength' => '20 mg', 'dosage_form' => 'Capsule', 'route' => 'Oral'],
            ['generic_name' => 'Salbutamol', 'strength' => '100 mcg', 'dosage_form' => 'Inhaler', 'route' => 'Inhalation'],
            ['generic_name' => 'Oral Rehydration Salts', 'strength' => 'Standard sachet', 'dosage_form' => 'Powder', 'route' => 'Oral'],
            ['generic_name' => 'Ferrous Sulphate', 'strength' => '200 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral'],
        ];

        foreach ($drugs as $drug) {
            Drug::query()->updateOrCreate(
                ['generic_name' => $drug['generic_name'], 'strength' => $drug['strength'], 'dosage_form' => $drug['dosage_form']],
                $drug + ['stock_quantity' => 0, 'reorder_level' => 20, 'unit' => 'unit', 'status' => 'active'],
            );
        }
    }
}
