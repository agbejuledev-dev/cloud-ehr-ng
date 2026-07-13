<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratory_tests', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('request_number', 40)->unique();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('consultation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('test_code', 40)->nullable()->index();
            $table->string('test_name', 180)->index();
            $table->string('specimen_type', 100)->nullable();
            $table->string('priority', 20)->default('routine')->index();
            $table->text('clinical_indication')->nullable();
            $table->string('status', 30)->default('requested')->index();
            $table->timestamp('requested_at')->useCurrent()->index();
            $table->timestamp('sample_collected_at')->nullable();
            $table->timestamp('completed_at')->nullable()->index();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'requested_at'], 'laboratory_tests_patient_date_index');
            $table->index(['status', 'priority', 'requested_at'], 'laboratory_tests_queue_index');
        });

        Schema::create('laboratory_results', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('laboratory_test_id')->unique()->constrained()->cascadeOnDelete();
            $table->longText('result_summary');
            $table->json('result_data')->nullable();
            $table->text('reference_range')->nullable();
            $table->longText('interpretation')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_mime_type', 120)->nullable();
            $table->string('attachment_original_name')->nullable();
            $table->unsignedBigInteger('attachment_size_bytes')->nullable();
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('draft')->index();
            $table->timestamp('result_date')->useCurrent()->index();
            $table->timestamp('verified_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratory_results');
        Schema::dropIfExists('laboratory_tests');
    }
};
