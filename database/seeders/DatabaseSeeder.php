<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,
            RolePermissionSeeder::class,
            DrugSeeder::class,
        ]);

        if (! app()->isProduction()) {
            $this->call([
                AuthenticationUserSeeder::class,
                PatientDemoSeeder::class,
                ClinicalDemoSeeder::class,
                AppointmentConsultationDemoSeeder::class,
                DiagnosisDemoSeeder::class,
                PharmacyDemoSeeder::class,
                LaboratoryDemoSeeder::class,
            ]);
        }
    }
}
