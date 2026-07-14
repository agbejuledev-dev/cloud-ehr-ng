<?php

declare(strict_types=1);

namespace Tests\Feature\Pharmacy;

use App\Models\Drug;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DrugInventoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pharmacist_can_create_update_search_and_view_medicine(): void
    {
        $pharmacist = $this->staffWithRole('pharmacist');
        $payload = $this->payload();

        $response = $this->actingAs($pharmacist)->post(route('drugs.store'), $payload);
        $drug = Drug::query()->firstOrFail();

        $response->assertRedirect(route('drugs.show', $drug));
        $this->assertSame($pharmacist->getKey(), $drug->created_by);
        $this->assertDatabaseHas('audit_logs', ['action' => 'drug.created', 'subject_id' => $drug->getKey()]);

        $payload['stock_quantity'] = 45;
        $payload['reorder_level'] = 50;

        $this->actingAs($pharmacist)
            ->put(route('drugs.update', $drug), $payload)
            ->assertRedirect(route('drugs.show', $drug));

        $this->assertSame(45, $drug->fresh()->stock_quantity);
        $this->assertDatabaseHas('audit_logs', ['action' => 'drug.updated', 'subject_id' => $drug->getKey()]);

        $this->actingAs($pharmacist)
            ->get(route('drugs.index', ['q' => 'Azithromycin']))
            ->assertOk()
            ->assertSee('Azithromycin')
            ->assertSee('Low stock');
    }

    public function test_doctor_cannot_manage_drug_inventory(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $drug = Drug::factory()->create();

        $this->actingAs($doctor)->get(route('drugs.index'))->assertForbidden();
        $this->actingAs($doctor)->post(route('drugs.store'), $this->payload())->assertForbidden();
        $this->actingAs($doctor)->put(route('drugs.update', $drug), $this->payload())->assertForbidden();
    }

    public function test_invalid_stock_and_expiry_are_rejected(): void
    {
        $pharmacist = $this->staffWithRole('pharmacist');
        $payload = $this->payload();
        $payload['stock_quantity'] = -1;
        $payload['expiry_date'] = today()->subDay()->toDateString();
        $payload['dosage_form'] = 'Unknown form';

        $this->actingAs($pharmacist)
            ->post(route('drugs.store'), $payload)
            ->assertSessionHasErrors(['stock_quantity', 'expiry_date', 'dosage_form']);

        $this->assertDatabaseCount('drugs', 0);
    }

    /** @return array<string, mixed> */
    private function payload(): array
    {
        return [
            'generic_name' => 'Azithromycin',
            'brand_name' => 'Zithromax',
            'strength' => '500 mg',
            'dosage_form' => 'Tablet',
            'route' => 'Oral',
            'manufacturer' => 'Demo Pharma Nigeria Ltd',
            'stock_quantity' => 120,
            'reorder_level' => 40,
            'unit' => 'tablet',
            'batch_number' => 'AZM-2026-01',
            'expiry_date' => today()->addYear()->toDateString(),
            'status' => 'active',
        ];
    }

    private function staffWithRole(string $slug): User
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::query()->where('slug', $slug)->firstOrFail();
        $user = User::factory()->create([
            'status' => 'active',
            'deactivated_at' => null,
            'must_change_password' => false,
        ]);
        $user->roles()->attach($role, ['assigned_at' => now()]);

        return $user;
    }
}
