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
            ['generic_name' => 'Paracetamol', 'brand_name' => 'Panadol', 'strength' => '500 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral', 'stock_quantity' => 420, 'reorder_level' => 80, 'unit' => 'tablet', 'batch_number' => 'PCM-2601', 'expiry_date' => now()->addYears(2)->toDateString()],
            ['generic_name' => 'Amoxicillin', 'brand_name' => null, 'strength' => '500 mg', 'dosage_form' => 'Capsule', 'route' => 'Oral', 'stock_quantity' => 180, 'reorder_level' => 50, 'unit' => 'capsule', 'batch_number' => 'AMX-2604', 'expiry_date' => now()->addMonths(18)->toDateString()],
            ['generic_name' => 'Metformin', 'brand_name' => null, 'strength' => '500 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral', 'stock_quantity' => 240, 'reorder_level' => 60, 'unit' => 'tablet', 'batch_number' => 'MET-2602', 'expiry_date' => now()->addYears(2)->toDateString()],
            ['generic_name' => 'Amlodipine', 'brand_name' => null, 'strength' => '5 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral', 'stock_quantity' => 32, 'reorder_level' => 40, 'unit' => 'tablet', 'batch_number' => 'AML-2603', 'expiry_date' => now()->addMonths(14)->toDateString()],
            ['generic_name' => 'Artemether/Lumefantrine', 'brand_name' => 'Lonart', 'strength' => '20/120 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral', 'stock_quantity' => 96, 'reorder_level' => 30, 'unit' => 'tablet', 'batch_number' => 'AL-2608', 'expiry_date' => now()->addMonths(20)->toDateString()],
            ['generic_name' => 'Ceftriaxone', 'brand_name' => null, 'strength' => '1 g', 'dosage_form' => 'Injection', 'route' => 'Intravenous', 'stock_quantity' => 24, 'reorder_level' => 25, 'unit' => 'vial', 'batch_number' => 'CTX-2605', 'expiry_date' => now()->addMonths(10)->toDateString()],
            ['generic_name' => 'Omeprazole', 'brand_name' => null, 'strength' => '20 mg', 'dosage_form' => 'Capsule', 'route' => 'Oral', 'stock_quantity' => 140, 'reorder_level' => 35, 'unit' => 'capsule', 'batch_number' => 'OMP-2602', 'expiry_date' => now()->addMonths(22)->toDateString()],
            ['generic_name' => 'Salbutamol', 'brand_name' => 'Ventolin', 'strength' => '100 mcg', 'dosage_form' => 'Inhaler', 'route' => 'Inhalation', 'stock_quantity' => 18, 'reorder_level' => 10, 'unit' => 'inhaler', 'batch_number' => 'SAL-2601', 'expiry_date' => now()->addMonths(16)->toDateString()],
            ['generic_name' => 'Oral Rehydration Salts', 'brand_name' => null, 'strength' => 'Standard sachet', 'dosage_form' => 'Powder', 'route' => 'Oral', 'stock_quantity' => 75, 'reorder_level' => 25, 'unit' => 'sachet', 'batch_number' => 'ORS-2607', 'expiry_date' => now()->addMonths(24)->toDateString()],
            ['generic_name' => 'Ferrous Sulphate', 'brand_name' => null, 'strength' => '200 mg', 'dosage_form' => 'Tablet', 'route' => 'Oral', 'stock_quantity' => 150, 'reorder_level' => 45, 'unit' => 'tablet', 'batch_number' => 'FER-2606', 'expiry_date' => now()->addMonths(30)->toDateString()],
        ];

        foreach ($drugs as $drug) {
            Drug::query()->updateOrCreate(
                ['generic_name' => $drug['generic_name'], 'strength' => $drug['strength'], 'dosage_form' => $drug['dosage_form']],
                $drug + ['status' => 'active'],
            );
        }
    }
}
