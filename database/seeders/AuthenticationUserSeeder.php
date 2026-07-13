<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AuthenticationUserSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'CloudEHR@2026!';

    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('Demo authentication users were not created in production.');

            return;
        }

        $accounts = [
            ['role' => 'administrator', 'department' => 'ADMIN', 'staff_id' => 'ADMIN-001', 'first_name' => 'System', 'last_name' => 'Administrator', 'email' => 'admin@cloudehr.ng'],
            ['role' => 'doctor', 'department' => 'OPD', 'staff_id' => 'DOC-001', 'first_name' => 'Adaeze', 'last_name' => 'Okafor', 'email' => 'doctor@cloudehr.ng'],
            ['role' => 'nurse', 'department' => 'NUR', 'staff_id' => 'NUR-001', 'first_name' => 'Amina', 'last_name' => 'Bello', 'email' => 'nurse@cloudehr.ng'],
            ['role' => 'records_officer', 'department' => 'HIM', 'staff_id' => 'HIM-001', 'first_name' => 'Tunde', 'last_name' => 'Adebayo', 'email' => 'records@cloudehr.ng'],
            ['role' => 'laboratory_scientist', 'department' => 'LAB', 'staff_id' => 'LAB-001', 'first_name' => 'Chinwe', 'last_name' => 'Eze', 'email' => 'laboratory@cloudehr.ng'],
            ['role' => 'pharmacist', 'department' => 'PHARM', 'staff_id' => 'PHA-001', 'first_name' => 'Ibrahim', 'last_name' => 'Musa', 'email' => 'pharmacist@cloudehr.ng'],
        ];

        foreach ($accounts as $account) {
            $department = Department::query()->where('code', $account['department'])->firstOrFail();
            $role = Role::query()->where('slug', $account['role'])->firstOrFail();
            $name = $account['first_name'].' '.$account['last_name'];

            $user = User::query()->firstOrCreate(
                ['email' => $account['email']],
                [
                    'department_id' => $department->getKey(),
                    'staff_id' => $account['staff_id'],
                    'name' => $name,
                    'first_name' => $account['first_name'],
                    'last_name' => $account['last_name'],
                    'phone' => null,
                    'password' => Hash::make(self::DEMO_PASSWORD),
                    'status' => 'active',
                    'must_change_password' => false,
                    'deactivated_at' => null,
                    'email_verified_at' => now(),
                ],
            );

            $user->roles()->sync([
                $role->getKey() => ['assigned_at' => now()],
            ]);
        }
    }
}
