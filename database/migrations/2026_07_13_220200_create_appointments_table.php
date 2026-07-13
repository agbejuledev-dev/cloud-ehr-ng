<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('appointment_number', 40)->unique();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('rescheduled_from_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->timestamp('scheduled_at')->index();
            $table->timestamp('ends_at')->nullable();
            $table->string('appointment_type', 50)->default('consultation')->index();
            $table->text('reason')->nullable();
            $table->string('status', 30)->default('scheduled')->index();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'scheduled_at'], 'appointments_patient_schedule_index');
            $table->index(['assigned_doctor_id', 'scheduled_at'], 'appointments_doctor_schedule_index');
            $table->index(['status', 'scheduled_at'], 'appointments_status_schedule_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
