<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Database\Factories\LaboratoryTestFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaboratoryTest extends Model
{
    /** @use HasFactory<LaboratoryTestFactory> */
    use HasFactory, HasPublicUlid, SoftDeletes;

    protected $fillable = [
        'request_number', 'patient_id', 'consultation_id', 'requested_by', 'assigned_to', 'test_code',
        'test_name', 'specimen_type', 'priority', 'clinical_indication', 'status', 'requested_at',
        'sample_collected_at', 'completed_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'sample_collected_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function result(): HasOne
    {
        return $this->hasOne(LaboratoryResult::class);
    }

    /** @param Builder<LaboratoryTest> $query */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNotIn('status', ['completed', 'cancelled']);
    }
}
