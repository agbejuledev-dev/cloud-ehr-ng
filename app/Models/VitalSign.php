<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Database\Factories\VitalSignFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VitalSign extends Model
{
    /** @use HasFactory<VitalSignFactory> */
    use HasFactory, HasPublicUlid, SoftDeletes;

    protected $fillable = [
        'patient_id', 'appointment_id', 'recorded_by', 'systolic_bp', 'diastolic_bp', 'pulse_rate',
        'respiratory_rate', 'temperature_celsius', 'oxygen_saturation', 'height_cm', 'weight_kg',
        'bmi', 'blood_glucose_mmol_l', 'pain_score', 'notes', 'measured_at',
    ];

    protected function casts(): array
    {
        return [
            'temperature_celsius' => 'decimal:1', 'height_cm' => 'decimal:2', 'weight_kg' => 'decimal:2',
            'bmi' => 'decimal:2', 'blood_glucose_mmol_l' => 'decimal:2', 'measured_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
