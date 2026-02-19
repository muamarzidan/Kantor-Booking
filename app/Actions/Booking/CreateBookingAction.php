<?php

namespace App\Actions\Booking;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;

class CreateBookingAction
{
    public function execute(User $user, array $validatedData): Booking
    {
        return $user->bookings()->create([
            'asset_id' => $validatedData['asset_id'],
            'start_date' => $validatedData['start_date'],
            'end_date' => $validatedData['end_date'],
            'reason' => $validatedData['reason'],
            'status' => BookingStatus::PENDING,
        ]);
    }
}