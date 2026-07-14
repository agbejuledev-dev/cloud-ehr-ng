<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasPublicUlid, Notifiable, SoftDeletes;

    protected $fillable = [
        'department_id',
        'staff_id',
        'name',
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'phone',
        'password',
        'status',
        'must_change_password',
        'last_login_at',
        'last_login_ip',
        'deactivated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'last_login_at' => 'datetime',
            'deactivated_at' => 'datetime',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withPivot(['assigned_by', 'assigned_at']);
    }

    public function hasRole(string $role): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->contains('slug', $role);
        }

        return $this->roles()->where('slug', $role)->exists();
    }

    /** @param array<int, string> $roles */
    public function hasAnyRole(array $roles): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->contains(fn (Role $role): bool => in_array($role->slug, $roles, true));
        }

        return $this->roles()->whereIn('slug', $roles)->exists();
    }

    public function hasPermission(string $permission): bool
    {
        return $this->roles()
            ->where('is_active', true)
            ->whereHas('permissions', fn ($query) => $query->where('slug', $permission))
            ->exists();
    }

    public function isActive(): bool
    {
        return $this->getRawOriginal('status', 'active') === 'active'
            && $this->getRawOriginal('deactivated_at') === null
            && $this->getRawOriginal('deleted_at') === null;
    }

    public function primaryRole(): ?Role
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->first();
        }

        return $this->roles()->orderBy('name')->first();
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function registeredPatients(): HasMany
    {
        return $this->hasMany(Patient::class, 'registered_by');
    }

    public function assignedAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'assigned_doctor_id');
    }

    public function createdAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'created_by');
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'doctor_id');
    }

    public function diagnoses(): HasMany
    {
        return $this->hasMany(Diagnosis::class, 'doctor_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'doctor_id');
    }

    public function dispensedPrescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'dispensed_by');
    }

    public function requestedLaboratoryTests(): HasMany
    {
        return $this->hasMany(LaboratoryTest::class, 'requested_by');
    }

    public function assignedLaboratoryTests(): HasMany
    {
        return $this->hasMany(LaboratoryTest::class, 'assigned_to');
    }

    public function enteredLaboratoryResults(): HasMany
    {
        return $this->hasMany(LaboratoryResult::class, 'entered_by');
    }

    public function verifiedLaboratoryResults(): HasMany
    {
        return $this->hasMany(LaboratoryResult::class, 'verified_by');
    }

    public function recordedVitalSigns(): HasMany
    {
        return $this->hasMany(VitalSign::class, 'recorded_by');
    }

    public function nursingNotes(): HasMany
    {
        return $this->hasMany(NursingNote::class, 'nurse_id');
    }
}
