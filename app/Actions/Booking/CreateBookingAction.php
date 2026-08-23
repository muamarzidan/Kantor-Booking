<?php

namespace App\Actions\Booking;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateBookingAction
{
    public function execute(User $user, array $validatedData): Booking
    {
        return DB::transaction(function () use ($user, $validatedData) {
            $conflict = Booking::hasConflict(
                (int) $validatedData['asset_id'],
                (string) $validatedData['start_date'],
                (string) $validatedData['end_date'],
                null,
                true,
                true
            );

            if ($conflict) {
                throw ValidationException::withMessages([
                    'asset_id' => 'Aset ini sudah dibooking pada rentang waktu tersebut. Silakan pilih waktu lain atau lihat kalender untuk cek ketersediaan.',
                ]);
            }

            return $user->bookings()->create([
                'asset_id' => $validatedData['asset_id'],
                'start_date' => $validatedData['start_date'],
                'end_date' => $validatedData['end_date'],
                'reason' => $validatedData['reason'],
                'status' => BookingStatus::PENDING,
            ]);
        });
    }
}