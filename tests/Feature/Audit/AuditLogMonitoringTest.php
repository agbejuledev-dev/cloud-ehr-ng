<?php

declare(strict_types=1);

namespace Tests\Feature\Audit;

use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use LogicException;
use Tests\TestCase;

class AuditLogMonitoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_filter_and_open_append_only_audit_records(): void
    {
        $administrator = $this->staffWithRole('administrator');
        $patient = Patient::factory()->create();
        $log = AuditLog::query()->create([
            'user_id' => $administrator->getKey(),
            'event' => 'patient',
            'action' => 'patient.updated',
            'subject_type' => $patient->getMorphClass(),
            'subject_id' => $patient->getKey(),
            'subject_public_id' => $patient->public_id,
            'description' => 'Updated patient demographic record.',
            'ip_address' => '127.0.0.1',
            'http_method' => 'PUT',
            'route_name' => 'patients.update',
            'status_code' => 200,
            'created_at' => now(),
        ]);

        $this->actingAs($administrator)
            ->get(route('audit-logs.index', ['q' => 'patient.updated']))
            ->assertOk()
            ->assertSee('Audit Trail &amp; Activity Monitoring', false)
            ->assertSee('patient.updated')
            ->assertSee('Append-only event register');

        $this->actingAs($administrator)
            ->get(route('audit-logs.show', $log))
            ->assertOk()
            ->assertSee($log->public_id)
            ->assertSee('Updated patient demographic record.');
    }

    public function test_non_administrator_cannot_view_or_export_audit_records(): void
    {
        $doctor = $this->staffWithRole('doctor');

        $this->actingAs($doctor)->get(route('audit-logs.index'))->assertForbidden();
        $this->actingAs($doctor)->get(route('audit-logs.export'))->assertForbidden();
    }

    public function test_numeric_audit_identifier_cannot_be_used_as_route_key(): void
    {
        $administrator = $this->staffWithRole('administrator');
        $log = $this->auditLog($administrator);

        $this->actingAs($administrator)
            ->get('/audit-logs/'.$log->getKey())
            ->assertNotFound();
    }

    public function test_audit_logger_redacts_credentials_recursively(): void
    {
        $administrator = $this->staffWithRole('administrator');
        $request = Request::create('/profile', 'PUT', server: [
            'REMOTE_ADDR' => '10.10.10.10',
            'HTTP_USER_AGENT' => 'Mozilla/5.0 Chrome/125.0',
        ]);
        $request->setUserResolver(fn (): User => $administrator);

        $log = app(AuditLogger::class)->record(
            request: $request,
            event: 'security',
            action: 'security.redaction_test',
            user: $administrator,
            oldValues: ['password' => 'old-secret'],
            newValues: ['profile' => ['api_token' => 'token-value'], 'name' => 'Safe Name'],
        );

        $this->assertSame('[REDACTED]', $log->old_values['password']);
        $this->assertSame('[REDACTED]', $log->new_values['profile']['api_token']);
        $this->assertSame('Safe Name', $log->new_values['name']);
    }

    public function test_administrator_can_export_formula_safe_audit_csv_and_export_is_audited(): void
    {
        $administrator = $this->staffWithRole('administrator');
        AuditLog::query()->create([
            'user_id' => $administrator->getKey(),
            'event' => 'security',
            'action' => 'security.reviewed',
            'description' => '=FORMULA',
            'status_code' => 200,
            'created_at' => now(),
        ]);

        $response = $this->actingAs($administrator)->get(route('audit-logs.export', [
            'start_date' => today()->toDateString(),
            'end_date' => today()->toDateString(),
        ]));

        $response->assertOk();
        $content = $response->streamedContent();
        $this->assertStringContainsString("'=FORMULA", $content);
        $this->assertStringNotContainsString('subject_id', strtolower($content));
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $administrator->getKey(),
            'action' => 'audit_log.exported',
        ]);
    }

    public function test_audit_records_cannot_be_updated_or_deleted_through_the_model(): void
    {
        $administrator = $this->staffWithRole('administrator');
        $log = $this->auditLog($administrator);

        try {
            $log->update(['description' => 'Tampered']);
            $this->fail('Updating an audit record should throw an exception.');
        } catch (LogicException $exception) {
            $this->assertStringContainsString('append-only', $exception->getMessage());
        }

        $this->expectException(LogicException::class);
        $log->delete();
    }

    public function test_audit_period_cannot_exceed_366_days(): void
    {
        $administrator = $this->staffWithRole('administrator');

        $this->actingAs($administrator)
            ->get(route('audit-logs.index', [
                'start_date' => today()->subDays(500)->toDateString(),
                'end_date' => today()->toDateString(),
            ]))
            ->assertSessionHasErrors('start_date');
    }

    private function auditLog(User $user): AuditLog
    {
        return AuditLog::query()->create([
            'user_id' => $user->getKey(),
            'event' => 'authentication',
            'action' => 'authentication.login_succeeded',
            'description' => 'User signed in.',
            'status_code' => 200,
            'created_at' => now(),
        ]);
    }

    private function staffWithRole(string $slug): User
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', $slug)->firstOrFail();
        $user = User::factory()->create(['must_change_password' => false]);
        $user->roles()->attach($role, ['assigned_at' => now()]);

        return $user;
    }
}
