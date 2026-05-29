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
        $conflict = Booking::where('asset_id', $this->assetId)
            ->whereIn('status', ['pending', 'approved'])
            ->when($this->excludeBookingId, fn($q) => $q->where('id', '!=', $this->excludeBookingId))
            ->where(function ($query) {
                $query->where('start_date', '<=', $this->endDate)
                      ->where('end_date', '>=', $this->startDate);
            })
            ->exists();

        if ($conflict) {
            $fail('Aset ini sudah dibooking pada rentang waktu tersebut. Silakan pilih waktu lain atau lihat kalender untuk cek ketersediaan.');
        }
    }
}
