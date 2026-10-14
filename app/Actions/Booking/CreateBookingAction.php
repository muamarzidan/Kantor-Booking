<?php

declare(strict_types=1);

namespace App\Actions\Booking;

use App\Data\CreateBookingData;
use App\Enums\AssetStatus;
use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CreateBookingAction
{
    public function execute(User $user, CreateBookingData $data): Booking
    {
        return DB::transaction(function () use ($user, $data): Booking {
            $asset = Asset::query()
                ->whereKey($data->assetId)
                ->lockForUpdate()
                ->firstOrFail();
            if ($asset->status === AssetStatus::MAINTENANCE) {
                throw ValidationException::withMessages([
                    'asset_id' => 'Aset sedang dalam masa pemeliharaan dan tidak dapat dipinjam.',
                ]);
            }

            $hasConflict = Booking::query()
                ->overlapping($asset->id, $data->start, $data->end)
                ->exists();
            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'asset_id' => 'Jadwal bentrok. Aset ini sudah dipesan pada rentang jam tersebut. Silakan pilih jam atau aset lain.',
                ]);
            }

            return $user->bookings()->create([
                'asset_id' => $asset->id,
                'start_date' => $data->start,
                'end_date' => $data->end,
                'reason' => $data->reason,
                'status' => BookingStatus::PENDING,
            ]);
        }, attempts: 3);
    }
}
