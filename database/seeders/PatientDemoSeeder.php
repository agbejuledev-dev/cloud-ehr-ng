<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class PatientDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $recordsOfficer = User::query()->where('email', 'records@cloudehr.ng')->firstOrFail();

        $patients = [
            [
                'patient_number' => 'EHR-DEMO-0001',
                'first_name' => 'Chiamaka',
                'middle_name' => 'Nneka',
                'surname' => 'Obi',
                'gender' => 'female',
                'date_of_birth' => '1996-04-18',
                'phone' => '08031234567',
                'email' => 'chiamaka.obi@example.test',
                'address' => '14 Awolowo Road, Ikeja, Lagos',
                'state' => 'Lagos',
                'local_government' => 'Ikeja',
                'blood_group' => 'O+',
                'genotype' => 'AA',
                'marital_status' => 'single',
                'occupation' => 'Accountant',
                'religion' => 'Christianity',
                'nationality' => 'Nigerian',
                'next_of_kin' => ['full_name' => 'Emeka Obi', 'relationship' => 'Brother', 'phone' => '08039876543'],
                'emergency_contact' => ['full_name' => 'Grace Obi', 'relationship' => 'Mother', 'phone' => '08035551234'],
            ],
            [
                'patient_number' => 'EHR-DEMO-0002',
                'first_name' => 'Musa',
                'middle_name' => 'Abdullahi',
                'surname' => 'Sani',
                'gender' => 'male',
                'date_of_birth' => '1982-11-02',
                'phone' => '08061234567',
                'email' => null,
                'address' => '22 Zoo Road, Kano',
                'state' => 'Kano',
                'local_government' => 'Nassarawa',
                'blood_group' => 'A+',
                'genotype' => 'AS',
                'marital_status' => 'married',
                'occupation' => 'Civil Engineer',
                'religion' => 'Islam',
                'nationality' => 'Nigerian',
                'next_of_kin' => ['full_name' => 'Aisha Sani', 'relationship' => 'Spouse', 'phone' => '08067778888'],
                'emergency_contact' => ['full_name' => 'Aisha Sani', 'relationship' => 'Spouse', 'phone' => '08067778888'],
            ],
            [
                'patient_number' => 'EHR-DEMO-0003',
                'first_name' => 'Temitope',
                'middle_name' => null,
                'surname' => 'Akinola',
                'gender' => 'female',
                'date_of_birth' => '2001-08-27',
                'phone' => '08111234567',
                'email' => 'temitope.akinola@example.test',
                'address' => '8 Bodija Estate, Ibadan',
                'state' => 'Oyo',
                'local_government' => 'Ibadan North',
                'blood_group' => 'B+',
                'genotype' => 'AA',
                'marital_status' => 'single',
                'occupation' => 'Student',
                'religion' => 'Christianity',
                'nationality' => 'Nigerian',
                'next_of_kin' => ['full_name' => 'Kunle Akinola', 'relationship' => 'Father', 'phone' => '08115550000'],
                'emergency_contact' => ['full_name' => 'Bisi Akinola', 'relationship' => 'Mother', 'phone' => '08116660000'],
            ],
            [
                'patient_number' => 'EHR-DEMO-0004',
                'first_name' => 'Ifeanyi',
                'middle_name' => 'Chukwudi',
                'surname' => 'Nwosu',
                'gender' => 'male',
                'date_of_birth' => '1973-01-14',
                'phone' => '07021234567',
                'email' => 'ifeanyi.nwosu@example.test',
                'address' => '31 New Haven, Enugu',
                'state' => 'Enugu',
                'local_government' => 'Enugu North',
                'blood_group' => 'AB+',
                'genotype' => 'AA',
                'marital_status' => 'married',
                'occupation' => 'Business Owner',
                'religion' => 'Christianity',
                'nationality' => 'Nigerian',
                'next_of_kin' => ['full_name' => 'Ngozi Nwosu', 'relationship' => 'Spouse', 'phone' => '07024445555'],
                'emergency_contact' => ['full_name' => 'Ngozi Nwosu', 'relationship' => 'Spouse', 'phone' => '07024445555'],
            ],
            [
                'patient_number' => 'EHR-DEMO-0005',
                'first_name' => 'Zainab',
                'middle_name' => 'Khadija',
                'surname' => 'Bello',
                'gender' => 'female',
                'date_of_birth' => '1990-06-09',
                'phone' => '09021234567',
                'email' => null,
                'address' => '16 Ahmadu Bello Way, Kaduna',
                'state' => 'Kaduna',
                'local_government' => 'Kaduna North',
                'blood_group' => 'O-',
                'genotype' => 'AS',
                'marital_status' => 'married',
                'occupation' => 'Teacher',
                'religion' => 'Islam',
                'nationality' => 'Nigerian',
                'next_of_kin' => ['full_name' => 'Suleiman Bello', 'relationship' => 'Spouse', 'phone' => '09027778888'],
                'emergency_contact' => ['full_name' => 'Maryam Abdullahi', 'relationship' => 'Sister', 'phone' => '09028889999'],
            ],
            [
                'patient_number' => 'EHR-DEMO-0006',
                'first_name' => 'Ebiere',
                'middle_name' => null,
                'surname' => 'Preye',
                'gender' => 'female',
                'date_of_birth' => '1965-12-23',
                'phone' => '08081234567',
                'email' => 'ebiere.preye@example.test',
                'address' => '5 Imgbi Road, Yenagoa',
                'state' => 'Bayelsa',
                'local_government' => 'Yenagoa',
                'blood_group' => 'A-',
                'genotype' => 'AA',
                'marital_status' => 'widowed',
                'occupation' => 'Retired Nurse',
                'religion' => 'Christianity',
                'nationality' => 'Nigerian',
                'next_of_kin' => ['full_name' => 'Tari Preye', 'relationship' => 'Son', 'phone' => '08083334444'],
                'emergency_contact' => ['full_name' => 'Tari Preye', 'relationship' => 'Son', 'phone' => '08083334444'],
            ],
        ];

        foreach ($patients as $record) {
            $nextOfKin = $record['next_of_kin'];
            $emergencyContact = $record['emergency_contact'];
            unset($record['next_of_kin'], $record['emergency_contact']);

            $patient = Patient::withTrashed()->firstOrNew([
                'patient_number' => $record['patient_number'],
            ]);

            $patient->fill($record + [
                'registered_by' => $recordsOfficer->getKey(),
                'registration_date' => $patient->registration_date ?? now(),
            ]);

            if ($patient->trashed()) {
                $patient->restore();
            }

            $patient->save();

            $patient->contacts()->updateOrCreate(
                ['contact_type' => 'next_of_kin'],
                $nextOfKin + ['is_primary' => true],
            );

            $patient->contacts()->updateOrCreate(
                ['contact_type' => 'emergency_contact'],
                $emergencyContact + ['is_primary' => false],
            );
        }
    }
}
