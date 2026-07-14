<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class AppointmentConsultationDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $doctor = User::query()->where('email', 'doctor@cloudehr.ng')->first();
        $recordsOfficer = User::query()->where('email', 'records@cloudehr.ng')->first();
        $department = Department::query()->where('code', 'OPD')->first();
        $patients = Patient::query()->orderBy('id')->limit(3)->get();

        if ($doctor === null || $recordsOfficer === null || $department === null || $patients->count() < 3) {
            return;
        }

        $scheduled = Appointment::query()->updateOrCreate(
            ['appointment_number' => 'APT-DEMO-0001'],
            [
                'patient_id' => $patients[0]->getKey(),
                'department_id' => $department->getKey(),
                'assigned_doctor_id' => $doctor->getKey(),
                'created_by' => $recordsOfficer->getKey(),
                'scheduled_at' => now()->addDay()->setTime(9, 0),
                'ends_at' => now()->addDay()->setTime(9, 30),
                'appointment_type' => 'consultation',
                'reason' => 'Persistent headache and fatigue.',
                'status' => 'scheduled',
                'notes' => 'Phase 6 demonstration appointment.',
            ],
        );

        Appointment::query()->updateOrCreate(
            ['appointment_number' => 'APT-DEMO-0002'],
            [
                'patient_id' => $patients[1]->getKey(),
                'department_id' => $department->getKey(),
                'assigned_doctor_id' => $doctor->getKey(),
                'created_by' => $recordsOfficer->getKey(),
                'scheduled_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 30),
                'appointment_type' => 'follow_up',
                'reason' => 'Review response to treatment.',
                'status' => 'scheduled',
                'notes' => 'Phase 6 follow-up demonstration.',
            ],
        );

        $completed = Appointment::query()->updateOrCreate(
            ['appointment_number' => 'APT-DEMO-0003'],
            [
                'patient_id' => $patients[2]->getKey(),
                'department_id' => $department->getKey(),
                'assigned_doctor_id' => $doctor->getKey(),
                'created_by' => $recordsOfficer->getKey(),
                'scheduled_at' => now()->subDay()->setTime(10, 0),
                'ends_at' => now()->subDay()->setTime(10, 30),
                'appointment_type' => 'routine_checkup',
                'reason' => 'Routine wellness review.',
                'status' => 'completed',
                'checked_in_at' => now()->subDay()->setTime(9, 50),
                'completed_at' => now()->subDay()->setTime(10, 25),
                'notes' => 'Phase 6 completed visit demonstration.',
            ],
        );

        $completed->consultation()->updateOrCreate(
            ['patient_id' => $patients[2]->getKey()],
            [
                'doctor_id' => $doctor->getKey(),
                'symptoms' => 'No acute symptoms.',
                'chief_complaint' => 'Routine wellness review.',
                'clinical_notes' => 'Patient is clinically stable. No red-flag symptoms identified.',
                'treatment_plan' => 'Continue healthy lifestyle and return for annual review.',
                'follow_up_date' => now()->addYear()->toDateString(),
                'status' => 'completed',
                'consulted_at' => now()->subDay()->setTime(10, 5),
                'signed_at' => now()->subDay()->setTime(10, 25),
            ],
        );
    }
}
