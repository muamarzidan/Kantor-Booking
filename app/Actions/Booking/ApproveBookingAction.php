<?php

declare(strict_types=1);

namespace App\Actions\Booking;

use App\Enums\ApprovalResult;
use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class ApproveBookingAction
{
    public function execute(Booking $booking, User $admin, ?string $adminNote = null): ApprovalResult
    {
        return DB::transaction(function () use ($booking, $adminNote): ApprovalResult {
            Asset::query()->whereKey($booking->asset_id)->lockForUpdate()->first();

            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if (! $locked->status->canTransitionTo(BookingStatus::APPROVED)) {
                return ApprovalResult::ALREADY_PROCESSED;
            }

            $hasConflict = Booking::query()
                ->overlapping(
                    assetId: $locked->asset_id,
                    start: $locked->start_date,
                    end: $locked->end_date,
                    statuses: [BookingStatus::APPROVED],
                    exceptId: $locked->id
                )
                ->exists();
            if ($hasConflict) {
                return ApprovalResult::CONFLICT;
            }

            $locked->update([
                'status' => BookingStatus::APPROVED,
                'approved_at' => now(),
                'admin_note' => $adminNote ?? $locked->admin_note,
                'viewed_at' => null,
            ]);

            return ApprovalResult::APPROVED;
        }, attempts: 3);
    }
}
