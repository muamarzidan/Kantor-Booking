<?php

declare(strict_types=1);

namespace App\Actions\Booking;

use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class RejectBookingAction
{
    public function execute(Booking $booking, User $admin, ?string $adminNote = null): bool
    {
        return DB::transaction(function () use ($booking, $adminNote): bool {
            Asset::query()->whereKey($booking->asset_id)->lockForUpdate()->first();
            
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if (! $locked->status->canTransitionTo(BookingStatus::REJECTED)) {
                return false;
            }

            $locked->update([
                'status' => BookingStatus::REJECTED,
                'rejected_at' => now(),
                'admin_note' => $adminNote ?? $locked->admin_note,
                'viewed_at' => null,
            ]);

            return true;
        }, attempts: 3);
    }
}
