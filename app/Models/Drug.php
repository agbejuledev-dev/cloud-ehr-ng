<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Database\Factories\DrugFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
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

    protected $appends = ['display_name', 'is_low_stock', 'is_expired'];

    protected function casts(): array
    {
        return ['expiry_date' => 'date'];
    }

    protected function displayName(): Attribute
    {
        return Attribute::get(fn (): string => trim(implode(' ', array_filter([
            $this->generic_name,
            $this->strength,
            $this->dosage_form ? '('.$this->dosage_form.')' : null,
        ]))));
    }

    protected function isLowStock(): Attribute
    {
        return Attribute::get(fn (): bool => $this->stock_quantity <= $this->reorder_level);
    }

    protected function isExpired(): Attribute
    {
        return Attribute::get(fn (): bool => $this->expiry_date?->lt(today()) === true);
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
