<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_histories', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('past_illness')->nullable();
            $table->text('current_illness')->nullable();
            $table->text('family_history')->nullable();
            $table->text('allergies')->nullable();
            $table->text('operations')->nullable();
            $table->text('immunization')->nullable();
            $table->text('blood_pressure_history')->nullable();
            $table->text('lifestyle')->nullable();
            $table->string('smoking_status', 40)->nullable()->index();
            $table->string('alcohol_use', 40)->nullable()->index();
            $table->text('drug_history')->nullable();
            $table->text('notes')->nullable();
            $table->date('effective_from')->nullable();
            $table->boolean('is_current')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'is_current'], 'medical_histories_current_index');
        });

        Schema::create('vital_signs', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('systolic_bp')->nullable();
            $table->unsignedSmallInteger('diastolic_bp')->nullable();
            $table->unsignedSmallInteger('pulse_rate')->nullable();
            $table->unsignedSmallInteger('respiratory_rate')->nullable();
            $table->decimal('temperature_celsius', 4, 1)->nullable();
            $table->unsignedTinyInteger('oxygen_saturation')->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->decimal('weight_kg', 6, 2)->nullable();
            $table->decimal('bmi', 5, 2)->nullable();
            $table->decimal('blood_glucose_mmol_l', 5, 2)->nullable();
            $table->unsignedTinyInteger('pain_score')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('measured_at')->useCurrent()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'measured_at'], 'vital_signs_patient_date_index');
        });

        Schema::create('nursing_notes', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('nurse_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('note_type', 50)->default('general')->index();
            $table->longText('note');
            $table->timestamp('observed_at')->useCurrent()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'observed_at'], 'nursing_notes_patient_date_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nursing_notes');
        Schema::dropIfExists('vital_signs');
        Schema::dropIfExists('medical_histories');
    }
};
