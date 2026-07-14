<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Database\Factories\MedicalHistoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalHistory extends Model
{
    /** @use HasFactory<MedicalHistoryFactory> */
    use HasFactory, HasPublicUlid, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'recorded_by',
        'past_illness',
        'current_illness',
        'family_history',
        'allergies',
        'operations',
        'immunization',
        'blood_pressure_history',
        'lifestyle',
        'smoking_status',
        'alcohol_use',
        'drug_history',
        'notes',
        'effective_from',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
