<?php

namespace App\Rules;

use App\Models\Booking;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoBookingConflict implements ValidationRule
{
    public function __construct(
        private int $assetId,
        private string $startDate,
        private string $endDate,
        private ?int $excludeBookingId = null
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $conflict = Booking::hasConflict(
            $this->assetId,
            $this->startDate,
            $this->endDate,
            $this->excludeBookingId,
            true
        );

        if ($conflict) {
            $fail('Aset ini sudah dibooking pada rentang waktu tersebut. Silakan pilih waktu lain atau lihat kalender untuk cek ketersediaan.');
        }
    }
}
