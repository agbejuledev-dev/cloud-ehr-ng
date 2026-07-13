<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Administration', 'code' => 'ADMIN', 'description' => 'Hospital administration and system governance.'],
            ['name' => 'Health Records', 'code' => 'HIM', 'description' => 'Patient registration and health information management.'],
            ['name' => 'Outpatient Department', 'code' => 'OPD', 'description' => 'General outpatient consultations and follow-up care.'],
            ['name' => 'Emergency Department', 'code' => 'ED', 'description' => 'Emergency and urgent clinical services.'],
            ['name' => 'Nursing Services', 'code' => 'NUR', 'description' => 'Nursing care, observations and vital signs.'],
            ['name' => 'Medical Laboratory', 'code' => 'LAB', 'description' => 'Diagnostic laboratory testing and result management.'],
            ['name' => 'Pharmacy', 'code' => 'PHARM', 'description' => 'Medication inventory and dispensing services.'],
            ['name' => 'Radiology', 'code' => 'RAD', 'description' => 'Diagnostic imaging services.'],
            ['name' => 'Paediatrics', 'code' => 'PAED', 'description' => 'Medical care for infants, children and adolescents.'],
            ['name' => 'Obstetrics and Gynaecology', 'code' => 'OBGYN', 'description' => 'Maternal and reproductive healthcare services.'],
            ['name' => 'Surgery', 'code' => 'SURG', 'description' => 'Surgical assessment, procedures and follow-up care.'],
        ];

        foreach ($departments as $department) {
            Department::query()->updateOrCreate(['code' => $department['code']], $department + ['is_active' => true]);
        }
    }
}
