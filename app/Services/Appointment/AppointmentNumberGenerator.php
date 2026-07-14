<?php

declare(strict_types=1);

namespace App\Services\Appointment;

use App\Models\Appointment;
use Illuminate\Support\Str;

final class AppointmentNumberGenerator
{
    public function generate(): string
    {
        do {
            $number = 'APT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Appointment::withTrashed()->where('appointment_number', $number)->exists());

        return $number;
    }
}
