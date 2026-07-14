<?php

declare(strict_types=1);

namespace App\Services\Prescription;

use App\Models\Prescription;
use Illuminate\Support\Str;

final class PrescriptionNumberGenerator
{
    public function generate(): string
    {
        do {
            $number = 'RX-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Prescription::query()->where('prescription_number', $number)->exists());

        return $number;
    }
}
