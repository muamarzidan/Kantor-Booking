<?php

declare(strict_types=1);

namespace App\Actions\Booking;

use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CancelBookingAction
{
    public function execute(Booking $booking, User $actor, ?string $reason = null): void
    {
        DB::transaction(function () use ($booking, $reason): void {
            Asset::query()->whereKey($booking->asset_id)->lockForUpdate()->first();
            
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if (! $locked->status->canTransitionTo(BookingStatus::CANCELLED)) {
                throw ValidationException::withMessages([
                    'booking' => 'Pengajuan ini sudah diproses dan tidak dapat dibatalkan.',
                ]);
            }

            $updateData = [
                'status' => BookingStatus::CANCELLED,
            ];

            if ($reason !== null && trim($reason) !== '') {
                $updateData['admin_note'] = 'Dibatalkan oleh peminjam: ' . trim($reason);
            }

            $locked->update($updateData);
        }, attempts: 3);
    }
}
