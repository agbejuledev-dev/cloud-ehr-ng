<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Database\Factories\LaboratoryResultFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaboratoryResult extends Model
{
    /** @use HasFactory<LaboratoryResultFactory> */
    use HasFactory, HasPublicUlid, SoftDeletes;

    protected $fillable = [
        'laboratory_test_id', 'result_summary', 'result_data', 'reference_range', 'interpretation',
        'attachment_path', 'attachment_mime_type', 'attachment_original_name', 'attachment_size_bytes',
        'entered_by', 'verified_by', 'status', 'result_date', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['result_data' => 'array', 'result_date' => 'datetime', 'verified_at' => 'datetime'];
    }

    public function laboratoryTest(): BelongsTo
    {
        return $this->belongsTo(LaboratoryTest::class);
    }

    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
