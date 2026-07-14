<?php

declare(strict_types=1);

namespace Tests\Feature\Reports;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationalReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_view_filtered_operational_reports(): void
    {
        $administrator = $this->staffWithRole('administrator');
        $patient = Patient::factory()->create([
            'patient_number' => 'EHR-2026-REPORT01',
            'registration_date' => now()->subDays(2),
        ]);
        Appointment::factory()->create([
            'patient_id' => $patient->getKey(),
            'scheduled_at' => now()->subDay(),
            'ends_at' => now()->subDay()->addMinutes(30),
        ]);

        $this->actingAs($administrator)
            ->get(route('reports.index', [
                'start_date' => now()->subDays(7)->toDateString(),
                'end_date' => today()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Hospital operations at a glance')
            ->assertSee('Patients registered')
            ->assertSee('Daily hospital workload')
            ->assertSee('Download CSV reports');
    }

    public function test_non_administrator_cannot_view_or_export_reports(): void
    {
        $doctor = $this->staffWithRole('doctor');

        $this->actingAs($doctor)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($doctor)->get(route('reports.export', ['report' => 'patients']))->assertForbidden();
    }

    public function test_administrator_can_export_audited_csv_without_internal_ids(): void
    {
        $administrator = $this->staffWithRole('administrator');
        Patient::factory()->create([
            'patient_number' => 'EHR-2026-CSV01',
            'first_name' => '=FORMULA',
            'middle_name' => null,
            'surname' => 'Protected',
            'registration_date' => now(),
        ]);

        $response = $this->actingAs($administrator)->get(route('reports.export', [
            'report' => 'patients',
            'start_date' => today()->toDateString(),
            'end_date' => today()->toDateString(),
        ]));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));
        $content = $response->streamedContent();
        $this->assertStringContainsString('EHR-2026-CSV01', $content);
        $this->assertStringContainsString("'=FORMULA Protected", $content);
        $this->assertStringNotContainsString('patient_id', strtolower($content));
        $this->assertDatabaseHas('audit_logs', ['action' => 'report.exported', 'user_id' => $administrator->getKey()]);
    }

    public function test_report_period_cannot_exceed_366_days(): void
    {
        $administrator = $this->staffWithRole('administrator');

        $this->actingAs($administrator)
            ->get(route('reports.index', [
                'start_date' => today()->subDays(500)->toDateString(),
                'end_date' => today()->toDateString(),
            ]))
            ->assertSessionHasErrors('start_date');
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
