<?php

declare(strict_types=1);

namespace App\Services\Laboratory;

use App\Models\Consultation;
use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Models\User;
use App\Services\Security\SecureUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

final class LaboratoryWorkflowService
{
    public function __construct(
        private readonly LaboratoryRequestNumberGenerator $numberGenerator,
        private readonly SecureUploadService $secureUploadService,
    ) {}

    /** @param array<string, mixed> $data */
    public function createRequest(Patient $patient, Consultation $consultation, array $data, User $actor): LaboratoryTest
    {
        return DB::transaction(function () use ($patient, $consultation, $data, $actor): LaboratoryTest {
            return LaboratoryTest::query()->create([
                ...Arr::only($data, [
                    'test_code', 'test_name', 'specimen_type', 'priority', 'clinical_indication',
                    'requested_at', 'notes',
                ]),
                'request_number' => $this->numberGenerator->generate(),
                'patient_id' => $patient->getKey(),
                'consultation_id' => $consultation->getKey(),
                'requested_by' => $actor->getKey(),
                'status' => 'requested',
                'requested_at' => $data['requested_at'] ?? now(),
            ]);
        });
    }

    /** @param array<string, mixed> $data */
    public function updateRequest(LaboratoryTest $test, array $data): LaboratoryTest
    {
        if (! in_array($test->status, ['requested'], true)) {
            throw ValidationException::withMessages(['status' => 'Only a newly requested test can be edited.']);
        }

        $test->fill(Arr::only($data, [
            'test_code', 'test_name', 'specimen_type', 'priority', 'clinical_indication',
            'requested_at', 'notes',
        ]))->save();

        return $test->refresh();
    }

    public function collectSample(LaboratoryTest $test, User $actor): LaboratoryTest
    {
        return DB::transaction(function () use ($test, $actor): LaboratoryTest {
            $locked = LaboratoryTest::query()->lockForUpdate()->findOrFail($test->getKey());
            if ($locked->status !== 'requested') {
                throw ValidationException::withMessages(['status' => 'Only requested tests can be marked as collected.']);
            }

            $locked->forceFill([
                'status' => 'sample_collected',
                'assigned_to' => $actor->getKey(),
                'sample_collected_at' => now(),
            ])->save();

            return $locked->refresh();
        });
    }

    public function beginProcessing(LaboratoryTest $test, User $actor): LaboratoryTest
    {
        return DB::transaction(function () use ($test, $actor): LaboratoryTest {
            $locked = LaboratoryTest::query()->lockForUpdate()->findOrFail($test->getKey());
            if ($locked->status !== 'sample_collected') {
                throw ValidationException::withMessages(['status' => 'A sample must be collected before processing begins.']);
            }

            $locked->forceFill(['status' => 'processing', 'assigned_to' => $actor->getKey()])->save();

            return $locked->refresh();
        });
    }

    public function cancelRequest(LaboratoryTest $test): LaboratoryTest
    {
        if (! in_array($test->status, ['requested', 'sample_collected'], true)) {
            throw ValidationException::withMessages(['status' => 'This laboratory request can no longer be cancelled.']);
        }

        $test->forceFill(['status' => 'cancelled'])->save();

        return $test->refresh();
    }

    /** @param array<string, mixed> $data */
    public function saveResult(LaboratoryTest $test, array $data, User $actor, ?UploadedFile $attachment = null): LaboratoryResult
    {
        return DB::transaction(function () use ($test, $data, $actor, $attachment): LaboratoryResult {
            $locked = LaboratoryTest::query()->lockForUpdate()->findOrFail($test->getKey());
            if (! in_array($locked->status, ['sample_collected', 'processing'], true)) {
                throw ValidationException::withMessages(['status' => 'Results can only be entered after sample collection.']);
            }

            $existing = $locked->result()->first();
            if ($existing?->status === 'verified') {
                throw ValidationException::withMessages(['status' => 'A verified result is read-only.']);
            }

            $attachmentData = $this->storeAttachment($locked, $attachment, $existing);
            $result = $locked->result()->updateOrCreate([], [
                ...Arr::only($data, ['result_summary', 'reference_range', 'interpretation', 'result_date']),
                'result_data' => $this->normaliseStructuredData($data),
                'entered_by' => $actor->getKey(),
                'status' => 'draft',
                'result_date' => $data['result_date'] ?? now(),
                ...$attachmentData,
            ]);

            if ($locked->status === 'sample_collected') {
                $locked->forceFill(['status' => 'processing', 'assigned_to' => $actor->getKey()])->save();
            }

            return $result->refresh();
        });
    }

    public function verifyResult(LaboratoryTest $test, LaboratoryResult $result, User $actor): LaboratoryResult
    {
        return DB::transaction(function () use ($test, $result, $actor): LaboratoryResult {
            $lockedTest = LaboratoryTest::query()->lockForUpdate()->findOrFail($test->getKey());
            $lockedResult = LaboratoryResult::query()->lockForUpdate()->findOrFail($result->getKey());

            if ($lockedResult->laboratory_test_id !== $lockedTest->getKey() || $lockedResult->status !== 'draft') {
                throw ValidationException::withMessages(['status' => 'Only a draft result linked to this request can be verified.']);
            }

            $lockedResult->forceFill([
                'status' => 'verified',
                'verified_by' => $actor->getKey(),
                'verified_at' => now(),
            ])->save();

            $lockedTest->forceFill([
                'status' => 'completed',
                'assigned_to' => $actor->getKey(),
                'completed_at' => now(),
            ])->save();

            return $lockedResult->refresh();
        });
    }

    /** @return array<string, mixed> */
    private function normaliseStructuredData(array $data): array
    {
        return array_values(array_filter($data['result_items'] ?? [], fn (array $item): bool => filled($item['parameter'] ?? null)));
    }

    /** @return array<string, mixed> */
    private function storeAttachment(LaboratoryTest $test, ?UploadedFile $attachment, ?LaboratoryResult $existing): array
    {
        if (! $attachment) {
            return [];
        }

        $settings = config('security.uploads.laboratory_result');
        $stored = $this->secureUploadService->storePrivate(
            $attachment,
            'laboratory-results/'.$test->public_id,
            $settings['mime_extensions'],
            (int) $settings['max_kilobytes'],
        );

        if ($existing?->attachment_path) {
            Storage::disk('local')->delete($existing->attachment_path);
        }

        return [
            'attachment_path' => $stored['path'],
            'attachment_mime_type' => $stored['mime_type'],
            'attachment_original_name' => $stored['original_name'],
            'attachment_size_bytes' => $stored['size_bytes'],
        ];
    }
}
