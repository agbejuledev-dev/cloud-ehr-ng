<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class StaffUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_create_staff_account_with_one_time_temporary_password(): void
    {
        $administrator = $this->staffWithRole('administrator');
        $doctorRole = Role::query()->where('slug', 'doctor')->firstOrFail();
        $department = Department::query()->where('code', 'OPD')->firstOrFail();

        $response = $this->actingAs($administrator)->post(route('admin.staff.store'), [
            'department_id' => $department->getKey(),
            'role_id' => $doctorRole->getKey(),
            'staff_id' => 'DOC-024',
            'first_name' => 'Ngozi',
            'middle_name' => 'Amaka',
            'last_name' => 'Okoye',
            'email' => 'ngozi.okoye@cloudehr.ng',
            'phone' => '08012345678',
        ]);

        $staffUser = User::query()->where('staff_id', 'DOC-024')->firstOrFail();

        $response->assertRedirect(route('admin.staff.show', $staffUser))
            ->assertSessionHas('temporary_password');

        $this->assertTrue($staffUser->must_change_password);
        $this->assertTrue($staffUser->isActive());
        $this->assertTrue($staffUser->hasRole('doctor'));
        $this->assertSame($department->getKey(), $staffUser->department_id);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.created',
            'subject_id' => $staffUser->getKey(),
        ]);
    }

    public function test_administrator_can_update_deactivate_reactivate_and_reset_staff_account(): void
    {
        $administrator = $this->staffWithRole('administrator');
        $staffUser = $this->staffWithRole('doctor');
        $nurseRole = Role::query()->where('slug', 'nurse')->firstOrFail();
        $nursing = Department::query()->where('code', 'NUR')->firstOrFail();

        $this->actingAs($administrator)->put(route('admin.staff.update', $staffUser), [
            'department_id' => $nursing->getKey(),
            'role_id' => $nurseRole->getKey(),
            'staff_id' => $staffUser->staff_id,
            'first_name' => 'Aisha',
            'middle_name' => null,
            'last_name' => 'Bello',
            'email' => 'aisha.bello@cloudehr.ng',
            'phone' => '08087654321',
        ])->assertRedirect(route('admin.staff.show', $staffUser));

        $staffUser->refresh();
        $this->assertSame('Aisha Bello', $staffUser->name);
        $this->assertTrue($staffUser->hasRole('nurse'));
        $this->assertSame($nursing->getKey(), $staffUser->department_id);

        $this->actingAs($administrator)
            ->patch(route('admin.staff.deactivate', $staffUser))
            ->assertRedirect();

        $this->assertFalse($staffUser->refresh()->isActive());

        $this->actingAs($administrator)
            ->patch(route('admin.staff.reactivate', $staffUser))
            ->assertRedirect();

        $this->assertTrue($staffUser->refresh()->isActive());
        $oldPassword = $staffUser->password;

        $response = $this->actingAs($administrator)
            ->patch(route('admin.staff.reset-password', $staffUser));

        $response->assertRedirect()->assertSessionHas('temporary_password');
        $staffUser->refresh();

        $this->assertTrue($staffUser->must_change_password);
        $this->assertNotSame($oldPassword, $staffUser->password);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.temporary_password_reset',
            'subject_id' => $staffUser->getKey(),
        ]);
    }

    public function test_non_administrator_cannot_manage_staff_accounts(): void
    {
        $doctor = $this->staffWithRole('doctor');
        $target = $this->staffWithRole('nurse');

        $this->actingAs($doctor)->get(route('admin.staff.index'))->assertForbidden();
        $this->actingAs($doctor)->get(route('admin.staff.show', $target))->assertForbidden();
        $this->actingAs($doctor)->patch(route('admin.staff.deactivate', $target))->assertForbidden();
    }

    public function test_administrator_cannot_deactivate_self_or_remove_final_administrator_role(): void
    {
        $administrator = $this->staffWithRole('administrator');
        $doctorRole = Role::query()->where('slug', 'doctor')->firstOrFail();

        $this->actingAs($administrator)
            ->patch(route('admin.staff.deactivate', $administrator))
            ->assertSessionHasErrors('status');

        $this->actingAs($administrator)->from(route('admin.staff.edit', $administrator))
            ->put(route('admin.staff.update', $administrator), [
                'department_id' => $administrator->department_id,
                'role_id' => $doctorRole->getKey(),
                'staff_id' => $administrator->staff_id,
                'first_name' => $administrator->first_name,
                'middle_name' => $administrator->middle_name,
                'last_name' => $administrator->last_name,
                'email' => $administrator->email,
                'phone' => $administrator->phone,
            ])
            ->assertRedirect(route('admin.staff.edit', $administrator))
            ->assertSessionHasErrors('role_id');

        $this->assertTrue($administrator->refresh()->hasRole('administrator'));
        $this->assertTrue($administrator->isActive());
    }

    public function test_numeric_database_identifier_is_not_a_staff_route_key(): void
    {
        $administrator = $this->staffWithRole('administrator');
        $target = $this->staffWithRole('doctor');

        $this->actingAs($administrator)
            ->get('/administration/staff/'.$target->getKey())
            ->assertNotFound();
    }

    private function staffWithRole(string $slug): User
    {
        $this->seed([DepartmentSeeder::class, RolePermissionSeeder::class]);
        $role = Role::query()->where('slug', $slug)->firstOrFail();
        $department = Department::query()->where('is_active', true)->firstOrFail();
        $user = User::factory()->create(['department_id' => $department->getKey()]);
        $user->roles()->sync([
            $role->getKey() => ['assigned_at' => now()],
        ]);

        return $user;
    }
}
