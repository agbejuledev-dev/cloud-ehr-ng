<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Database\Factories\DrugFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Drug extends Model
{
    /** @use HasFactory<DrugFactory> */
    use HasFactory, HasPublicUlid, SoftDeletes;

    protected $fillable = [
        'generic_name', 'brand_name', 'strength', 'dosage_form', 'route', 'manufacturer',
        'stock_quantity', 'reorder_level', 'unit', 'batch_number', 'expiry_date', 'status',
        'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return ['expiry_date' => 'date'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }
}
