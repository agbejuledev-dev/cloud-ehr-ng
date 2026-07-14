<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Consultation;
use App\Models\Diagnosis;
use App\Models\Drug;
use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use App\Models\MedicalHistory;
use App\Models\NursingNote;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\VitalSign;
use App\Services\Security\SecureUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SecureUploadAndBackupTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_upload_uses_content_detected_extension_and_random_name(): void
    {
        Storage::fake('local');
        $service = app(SecureUploadService::class);
        $settings = config('security.uploads.passport');
        $file = UploadedFile::fake()->image('../../patient-shell.php', 300, 300);

        $stored = $service->storePrivate(
            $file,
            'patients/security-test/passport',
            $settings['mime_extensions'],
            $settings['max_kilobytes'],
        );

        Storage::disk('local')->assertExists($stored['path']);
        $this->assertStringEndsWith('.jpg', $stored['path']);
        $this->assertStringNotContainsString('.php', $stored['path']);
        $this->assertStringNotContainsString('..', $stored['original_name']);
    }

    public function test_disguised_laboratory_attachment_is_rejected(): void
    {
        Storage::fake('local');
        $service = app(SecureUploadService::class);
        $settings = config('security.uploads.laboratory_result');

        $this->expectException(ValidationException::class);

        $service->storePrivate(
            UploadedFile::fake()->createWithContent('result.pdf', 'this is not a PDF file'),
            'laboratory-results/security-test',
            $settings['mime_extensions'],
            $settings['max_kilobytes'],
        );
    }

    public function test_encrypted_database_backup_can_be_created_and_verified(): void
    {
        Storage::fake('local');
        Patient::factory()->create([
            'first_name' => 'Encrypted',
            'surname' => 'BackupPatient',
        ]);

        $this->artisan('ehr:backup-database --verify')->assertSuccessful();

        $backup = collect(Storage::disk('local')->files('backups/database'))
            ->first(fn (string $file): bool => str_ends_with($file, '.ehrbak'));

        $this->assertIsString($backup);
        Storage::disk('local')->assertExists($backup.'.manifest.json');
        $this->assertStringNotContainsString('BackupPatient', Storage::disk('local')->get($backup));
    }

    public function test_public_routes_use_non_sequential_identifiers(): void
    {
        $models = [
            Patient::class,
            Appointment::class,
            Consultation::class,
            Diagnosis::class,
            Prescription::class,
            Drug::class,
            LaboratoryTest::class,
            LaboratoryResult::class,
            MedicalHistory::class,
            VitalSign::class,
            NursingNote::class,
            AuditLog::class,
        ];

        foreach ($models as $model) {
            $this->assertSame('public_id', (new $model)->getRouteKeyName(), $model);
        }
    }
}
