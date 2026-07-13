<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('patient_number', 40)->unique();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('surname', 100);
            $table->string('gender', 20)->index();
            $table->date('date_of_birth')->index();
            $table->string('phone', 30)->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->text('address');
            $table->string('state', 100)->index();
            $table->string('local_government', 120)->index();
            $table->string('blood_group', 10)->nullable()->index();
            $table->string('genotype', 10)->nullable()->index();
            $table->string('marital_status', 30)->nullable();
            $table->string('occupation', 120)->nullable();
            $table->string('religion', 80)->nullable();
            $table->string('nationality', 80)->default('Nigerian');
            $table->string('passport_path')->nullable();
            $table->foreignId('registered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('registration_date')->useCurrent()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['surname', 'first_name'], 'patients_name_index');
            $table->index(['state', 'local_government'], 'patients_location_index');
        });

        Schema::create('patient_contacts', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('contact_type', 30)->index();
            $table->string('full_name', 160);
            $table->string('relationship', 80)->nullable();
            $table->string('phone', 30);
            $table->string('alternate_phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['patient_id', 'contact_type'], 'patient_contacts_type_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_contacts');
        Schema::dropIfExists('patients');
    }
};
