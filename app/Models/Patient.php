<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    /** @use HasFactory<PatientFactory> */
    use HasFactory, HasPublicUlid, SoftDeletes;

    protected $fillable = [
        'patient_number', 'first_name', 'middle_name', 'surname', 'gender', 'date_of_birth',
        'phone', 'email', 'address', 'state', 'local_government', 'blood_group', 'genotype',
        'marital_status', 'occupation', 'religion', 'nationality', 'passport_path',
        'registered_by', 'registration_date',
    ];

    protected $appends = ['age', 'full_name'];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date', 'registration_date' => 'datetime'];
    }

    protected function age(): Attribute
    {
        return Attribute::get(fn (): int => $this->date_of_birth->age);
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn (): string => trim(implode(' ', array_filter([
            $this->first_name, $this->middle_name, $this->surname,
        ]))));
    }

    /** @param Builder<Patient> $query */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $term = trim((string) $term);
        $like = '%'.$term.'%';

        $query->where(function (Builder $searchQuery) use ($like): void {
            $searchQuery
                ->where('patient_number', 'like', $like)
                ->orWhere('first_name', 'like', $like)
                ->orWhere('middle_name', 'like', $like)
                ->orWhere('surname', 'like', $like)
                ->orWhere('phone', 'like', $like)
                ->orWhere('email', 'like', $like);
        });
    }

    /** @param Builder<Patient> $query @param array<string, mixed> $filters */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->search($filters['q'] ?? null)
            ->when(filled($filters['gender'] ?? null), fn (Builder $builder): Builder => $builder->where('gender', $filters['gender']))
            ->when(filled($filters['state'] ?? null), fn (Builder $builder): Builder => $builder->where('state', $filters['state']))
            ->when(filled($filters['blood_group'] ?? null), fn (Builder $builder): Builder => $builder->where('blood_group', $filters['blood_group']))
            ->when(filled($filters['registered_from'] ?? null), fn (Builder $builder): Builder => $builder->whereDate('registration_date', '>=', $filters['registered_from']))
            ->when(filled($filters['registered_to'] ?? null), fn (Builder $builder): Builder => $builder->whereDate('registration_date', '<=', $filters['registered_to']));
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(PatientContact::class);
    }

    public function nextOfKin(): ?PatientContact
    {
        return $this->contacts->firstWhere('contact_type', 'next_of_kin');
    }

    public function emergencyContact(): ?PatientContact
    {
        return $this->contacts->firstWhere('contact_type', 'emergency_contact');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalHistories(): HasMany
    {
        return $this->hasMany(MedicalHistory::class);
    }

    public function vitalSigns(): HasMany
    {
        return $this->hasMany(VitalSign::class);
    }

    public function nursingNotes(): HasMany
    {
        return $this->hasMany(NursingNote::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function diagnoses(): HasMany
    {
        return $this->hasMany(Diagnosis::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function laboratoryTests(): HasMany
    {
        return $this->hasMany(LaboratoryTest::class);
    }
}
