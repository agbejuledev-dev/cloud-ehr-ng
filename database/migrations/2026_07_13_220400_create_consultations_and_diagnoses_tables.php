<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('symptoms')->nullable();
            $table->text('chief_complaint');
            $table->longText('clinical_notes')->nullable();
            $table->longText('treatment_plan')->nullable();
            $table->date('follow_up_date')->nullable()->index();
            $table->string('status', 30)->default('draft')->index();
            $table->timestamp('consulted_at')->useCurrent()->index();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'consulted_at'], 'consultations_patient_date_index');
            $table->index(['doctor_id', 'consulted_at'], 'consultations_doctor_date_index');
        });

        Schema::create('diagnoses', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('consultation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('diagnosis_code', 30)->nullable()->index();
            $table->text('diagnosis_description');
            $table->string('severity', 30)->default('moderate')->index();
            $table->string('diagnosis_type', 30)->default('confirmed')->index();
            $table->text('notes')->nullable();
            $table->timestamp('diagnosed_at')->useCurrent()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'diagnosed_at'], 'diagnoses_patient_date_index');
            $table->index(['diagnosis_code', 'diagnosed_at'], 'diagnoses_code_date_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
        Schema::dropIfExists('consultations');
    }
};
