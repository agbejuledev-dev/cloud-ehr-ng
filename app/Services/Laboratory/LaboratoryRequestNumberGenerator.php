<?php

declare(strict_types=1);

namespace App\Services\Laboratory;

use App\Models\LaboratoryTest;
use Illuminate\Support\Str;

final class LaboratoryRequestNumberGenerator
{
    public function generate(): string
    {
        do {
            $number = 'LAB-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (LaboratoryTest::withTrashed()->where('request_number', $number)->exists());

        return $number;
    }
}
