<?php

declare(strict_types=1);

namespace App\Services\Patient;

use App\Models\Patient;
use Illuminate\Support\Str;
use RuntimeException;

final class PatientNumberGenerator
{
    public function generate(): string
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $number = sprintf(
                'EHR-%s-%s',
                now()->format('Y'),
                Str::upper(Str::random(8)),
            );

            if (! Patient::withTrashed()->where('patient_number', $number)->exists()) {
                return $number;
            }
        }

        throw new RuntimeException('Unable to generate a unique patient number.');
    }
}
