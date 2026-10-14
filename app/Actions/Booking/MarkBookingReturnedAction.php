<?php

declare(strict_types=1);

namespace App\Actions\Booking;

use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class MarkBookingReturnedAction
{
    public function execute(Booking $booking, User $admin): void
    {
        DB::transaction(function () use ($booking): void {
            Asset::query()->whereKey($booking->asset_id)->lockForUpdate()->first();

            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if (! $locked->status->canTransitionTo(BookingStatus::RETURNED)) {
                throw ValidationException::withMessages([
                    'booking' => 'Status peminjaman ini tidak dapat ditandai sebagai dikembalikan.',
                ]);
            }
            
            $locked->update([
                'status' => BookingStatus::RETURNED,
                'returned_at' => now(),
            ]);
        }, attempts: 3);
    }
}
