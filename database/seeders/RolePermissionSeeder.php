<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $permissions = [
                ['name' => 'View dashboard', 'slug' => 'dashboard.view', 'group' => 'dashboard'],
                ['name' => 'View users', 'slug' => 'users.view', 'group' => 'users'],
                ['name' => 'Create users', 'slug' => 'users.create', 'group' => 'users'],
                ['name' => 'Update users', 'slug' => 'users.update', 'group' => 'users'],
                ['name' => 'Delete users', 'slug' => 'users.delete', 'group' => 'users'],
                ['name' => 'Deactivate users', 'slug' => 'users.deactivate', 'group' => 'users'],
                ['name' => 'Manage roles', 'slug' => 'roles.manage', 'group' => 'roles'],
                ['name' => 'View reports', 'slug' => 'reports.view', 'group' => 'reports'],
                ['name' => 'Export reports', 'slug' => 'reports.export', 'group' => 'reports'],
                ['name' => 'View audit logs', 'slug' => 'audit_logs.view', 'group' => 'audit'],
                ['name' => 'Export audit logs', 'slug' => 'audit_logs.export', 'group' => 'audit'],
                ['name' => 'Manage backups', 'slug' => 'backups.manage', 'group' => 'backups'],
                ['name' => 'View patients', 'slug' => 'patients.view', 'group' => 'patients'],
                ['name' => 'Register patients', 'slug' => 'patients.create', 'group' => 'patients'],
                ['name' => 'Update patient demographics', 'slug' => 'patients.update', 'group' => 'patients'],
                ['name' => 'Search patients', 'slug' => 'patients.search', 'group' => 'patients'],
                ['name' => 'Delete patient records', 'slug' => 'patients.delete', 'group' => 'patients'],
                ['name' => 'View medical histories', 'slug' => 'medical_histories.view', 'group' => 'medical_histories'],
                ['name' => 'Create medical histories', 'slug' => 'medical_histories.create', 'group' => 'medical_histories'],
                ['name' => 'Update medical histories', 'slug' => 'medical_histories.update', 'group' => 'medical_histories'],
                ['name' => 'View vital signs', 'slug' => 'vital_signs.view', 'group' => 'nursing'],
                ['name' => 'Record vital signs', 'slug' => 'vital_signs.create', 'group' => 'nursing'],
                ['name' => 'Update vital signs', 'slug' => 'vital_signs.update', 'group' => 'nursing'],
                ['name' => 'View nursing notes', 'slug' => 'nursing_notes.view', 'group' => 'nursing'],
                ['name' => 'Create nursing notes', 'slug' => 'nursing_notes.create', 'group' => 'nursing'],
                ['name' => 'Update nursing notes', 'slug' => 'nursing_notes.update', 'group' => 'nursing'],
                ['name' => 'View appointments', 'slug' => 'appointments.view', 'group' => 'appointments'],
                ['name' => 'Create appointments', 'slug' => 'appointments.create', 'group' => 'appointments'],
                ['name' => 'Update appointments', 'slug' => 'appointments.update', 'group' => 'appointments'],
                ['name' => 'Cancel appointments', 'slug' => 'appointments.cancel', 'group' => 'appointments'],
                ['name' => 'View consultations', 'slug' => 'consultations.view', 'group' => 'consultations'],
                ['name' => 'Create consultations', 'slug' => 'consultations.create', 'group' => 'consultations'],
                ['name' => 'Update consultations', 'slug' => 'consultations.update', 'group' => 'consultations'],
                ['name' => 'View diagnoses', 'slug' => 'diagnoses.view', 'group' => 'diagnoses'],
                ['name' => 'Create diagnoses', 'slug' => 'diagnoses.create', 'group' => 'diagnoses'],
                ['name' => 'Update diagnoses', 'slug' => 'diagnoses.update', 'group' => 'diagnoses'],
                ['name' => 'View prescriptions', 'slug' => 'prescriptions.view', 'group' => 'prescriptions'],
                ['name' => 'Create prescriptions', 'slug' => 'prescriptions.create', 'group' => 'prescriptions'],
                ['name' => 'Update prescriptions', 'slug' => 'prescriptions.update', 'group' => 'prescriptions'],
                ['name' => 'Dispense prescriptions', 'slug' => 'prescriptions.dispense', 'group' => 'prescriptions'],
                ['name' => 'View laboratory requests', 'slug' => 'laboratory_requests.view', 'group' => 'laboratory'],
                ['name' => 'Create laboratory requests', 'slug' => 'laboratory_requests.create', 'group' => 'laboratory'],
                ['name' => 'Update laboratory requests', 'slug' => 'laboratory_requests.update', 'group' => 'laboratory'],
                ['name' => 'View laboratory results', 'slug' => 'laboratory_results.view', 'group' => 'laboratory'],
                ['name' => 'Upload laboratory results', 'slug' => 'laboratory_results.upload', 'group' => 'laboratory'],
                ['name' => 'Verify laboratory results', 'slug' => 'laboratory_results.verify', 'group' => 'laboratory'],
                ['name' => 'View drugs', 'slug' => 'drugs.view', 'group' => 'pharmacy'],
                ['name' => 'Manage drugs', 'slug' => 'drugs.manage', 'group' => 'pharmacy'],
                ['name' => 'Update own profile', 'slug' => 'profile.update', 'group' => 'profile'],
            ];

            foreach ($permissions as $permission) {
                Permission::query()->updateOrCreate(['slug' => $permission['slug']], $permission);
            }

            $roles = [
                'administrator' => ['name' => 'Administrator', 'description' => 'Full system administration and governance.'],
                'doctor' => ['name' => 'Doctor', 'description' => 'Clinical consultation, diagnosis, prescription and laboratory requests.'],
                'nurse' => ['name' => 'Nurse', 'description' => 'Vital signs, nursing observations and clinical record viewing.'],
                'records_officer' => ['name' => 'Records Officer', 'description' => 'Patient registration, demographic updates and patient search.'],
                'laboratory_scientist' => ['name' => 'Laboratory Scientist', 'description' => 'Laboratory request processing, result upload and completion.'],
                'pharmacist' => ['name' => 'Pharmacist', 'description' => 'Prescription dispensing and drug inventory management.'],
            ];

            $roleModels = [];
            foreach ($roles as $slug => $role) {
                $roleModels[$slug] = Role::query()->updateOrCreate(
                    ['slug' => $slug],
                    $role + ['is_system' => true, 'is_active' => true],
                );
            }

            $allPermissions = Permission::query()->pluck('id', 'slug');
            $roleModels['administrator']->permissions()->sync($allPermissions->values()->all());

            $matrix = [
                'doctor' => [
                    'dashboard.view', 'patients.view', 'patients.search', 'medical_histories.view',
                    'medical_histories.create', 'medical_histories.update', 'vital_signs.view', 'nursing_notes.view', 'appointments.view', 'consultations.view',
                    'consultations.create', 'consultations.update', 'diagnoses.view', 'diagnoses.create',
                    'diagnoses.update', 'prescriptions.view', 'prescriptions.create', 'prescriptions.update',
                    'laboratory_requests.view', 'laboratory_requests.create', 'laboratory_requests.update',
                    'laboratory_results.view', 'profile.update',
                ],
                'nurse' => [
                    'dashboard.view', 'patients.view', 'patients.search', 'medical_histories.view',
                    'vital_signs.view', 'vital_signs.create', 'vital_signs.update', 'nursing_notes.view',
                    'nursing_notes.create', 'nursing_notes.update', 'appointments.view', 'consultations.view',
                    'diagnoses.view', 'prescriptions.view', 'laboratory_requests.view',
                    'laboratory_results.view', 'profile.update',
                ],
                'records_officer' => [
                    'dashboard.view', 'patients.view', 'patients.create', 'patients.update', 'patients.search',
                    'appointments.view', 'appointments.create', 'appointments.update', 'appointments.cancel',
                    'profile.update',
                ],
                'laboratory_scientist' => [
                    'dashboard.view', 'patients.view', 'patients.search', 'laboratory_requests.view',
                    'laboratory_requests.update', 'laboratory_results.view', 'laboratory_results.upload',
                    'laboratory_results.verify', 'profile.update',
                ],
                'pharmacist' => [
                    'dashboard.view', 'patients.view', 'patients.search', 'prescriptions.view',
                    'prescriptions.dispense', 'drugs.view', 'drugs.manage', 'profile.update',
                ],
            ];

            foreach ($matrix as $roleSlug => $permissionSlugs) {
                $ids = $allPermissions->only($permissionSlugs)->values()->all();
                $roleModels[$roleSlug]->permissions()->sync($ids);
            }
        });
    }
}
