<?php

declare(strict_types=1);

namespace Tests\Feature\Laboratory;

use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaboratoryResultWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_laboratory_scientist_can_collect_process_save_and_verify_result(): void
    {
        Storage::fake('local');
        $scientist = $this->staffWithRole('laboratory_scientist');
        $test = LaboratoryTest::factory()->create(['status' => 'requested', 'assigned_to' => null]);

        $this->actingAs($scientist)->patch(route('laboratory.collect-sample', $test))->assertRedirect();
        $test->refresh();
        $this->assertSame('sample_collected', $test->status);
        $this->actingAs($scientist)->patch(route('laboratory.begin-processing', $test))->assertRedirect();

        $this->actingAs($scientist)->post(route('laboratory.results.store', $test), [
            'result_summary' => 'Haemoglobin is mildly reduced.',
            'reference_range' => '12–16 g/dL',
            'interpretation' => 'Mild anaemia.',
            'result_date' => now()->format('Y-m-d H:i:s'),
            'result_items' => [['parameter' => 'Haemoglobin', 'value' => '10.8', 'unit' => 'g/dL', 'reference' => '12–16']],
            'attachment' => UploadedFile::fake()->createWithContent('fbc-report.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF"),
        ])->assertRedirect();

        $result = LaboratoryResult::query()->firstOrFail();
        $this->assertSame('draft', $result->status);
        Storage::disk('local')->assertExists($result->attachment_path);
        $this->actingAs($scientist)->get(route('laboratory.results.attachment', $result))->assertOk();
        $this->actingAs($scientist)->patch(route('laboratory.results.verify', [$test, $result]))->assertRedirect();
        $this->assertSame('verified', $result->refresh()->status);
        $this->assertSame('completed', $test->refresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'laboratory.result.verified', 'subject_id' => $result->getKey()]);
    }

    public function test_doctor_cannot_process_or_upload_results_and_verified_result_is_read_only(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $scientist = $this->staffWithRole('laboratory_scientist');
        $test = LaboratoryTest::factory()->create(['status' => 'requested']);

        $this->actingAs($doctor)->patch(route('laboratory.collect-sample', $test))->assertForbidden();
        $test->update(['status' => 'processing', 'assigned_to' => $scientist->getKey()]);
        $payload = ['result_summary' => 'Normal result.', 'result_date' => now()->format('Y-m-d H:i:s')];
        $this->actingAs($doctor)->post(route('laboratory.results.store', $test), $payload)->assertForbidden();

        $result = LaboratoryResult::factory()->create(['laboratory_test_id' => $test->getKey(), 'entered_by' => $scientist->getKey(), 'verified_by' => $scientist->getKey(), 'status' => 'verified', 'verified_at' => now()]);
        $test->update(['status' => 'completed', 'completed_at' => now()]);
        $this->actingAs($scientist)->post(route('laboratory.results.store', $test), $payload)->assertForbidden();
        $this->actingAs($scientist)->patch(route('laboratory.results.verify', [$test, $result]))->assertForbidden();
    }

    public function test_attachment_and_result_route_are_protected_from_cross_record_access(): void
    {
        Storage::fake('local');
        $scientist = $this->staffWithRole('laboratory_scientist');
        $testA = LaboratoryTest::factory()->create(['status' => 'processing']);
        $testB = LaboratoryTest::factory()->create(['status' => 'processing']);
        $result = LaboratoryResult::factory()->create(['laboratory_test_id' => $testB->getKey(), 'entered_by' => $scientist->getKey(), 'status' => 'draft']);

        $this->actingAs($scientist)->patch(route('laboratory.results.verify', [$testA, $result]))->assertNotFound();
        $this->actingAs($scientist)->get('/laboratory-results/'.$result->getKey().'/attachment')->assertNotFound();
    }

    private function staffWithRole(string $slug): User
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', $slug)->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role, ['assigned_at' => now()]);

        return $user;
    }
}
