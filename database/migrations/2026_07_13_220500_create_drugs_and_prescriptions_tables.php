<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drugs', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('generic_name', 160)->index();
            $table->string('brand_name', 160)->nullable()->index();
            $table->string('strength', 80)->nullable();
            $table->string('dosage_form', 80)->nullable()->index();
            $table->string('route', 80)->nullable();
            $table->string('manufacturer', 160)->nullable();
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('reorder_level')->default(0);
            $table->string('unit', 40)->default('unit');
            $table->string('batch_number', 80)->nullable()->index();
            $table->date('expiry_date')->nullable()->index();
            $table->string('status', 30)->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['generic_name', 'strength', 'dosage_form'], 'drugs_identity_index');
            $table->index(['status', 'expiry_date'], 'drugs_status_expiry_index');
        });

        Schema::create('prescriptions', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('prescription_number', 40)->unique();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('consultation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('drug_id')->nullable()->constrained()->nullOnDelete();
            $table->string('drug_name', 200);
            $table->string('dosage', 100);
            $table->string('frequency', 100);
            $table->string('duration', 100);
            $table->text('instructions')->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->timestamp('prescribed_at')->useCurrent()->index();
            $table->foreignId('dispensed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dispensed_at')->nullable()->index();
            $table->text('dispensing_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'prescribed_at'], 'prescriptions_patient_date_index');
            $table->index(['status', 'prescribed_at'], 'prescriptions_status_date_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('drugs');
    }
};
