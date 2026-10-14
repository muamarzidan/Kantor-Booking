<?php

namespace App\Observers;

use App\Models\Asset;
use App\Services\AuditLogger;

class AssetObserver
{
    public function created(Asset $asset): void
    {
        AuditLogger::log('asset.created', $asset, null, $asset->getAttributes());
    }

    public function updated(Asset $asset): void
    {
        $changes = $asset->getChanges();
        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $oldValues = array_intersect_key($asset->getOriginal(), $changes);

        AuditLogger::log('asset.updated', $asset, $oldValues, $changes);
    }

    public function deleting(Asset $asset): void
    {
        $hasActiveBookings = $asset->bookings()
            ->whereIn('status', [
                \App\Enums\BookingStatus::PENDING,
                \App\Enums\BookingStatus::APPROVED,
                \App\Enums\BookingStatus::OVERDUE,
            ])
            ->exists();

        if ($hasActiveBookings || $asset->status === \App\Enums\AssetStatus::BORROWED) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'asset' => "Aset '{$asset->name}' tidak dapat dihapus karena sedang dalam masa peminjaman aktif atau memiliki permohonan yang masih berjalan.",
            ]);
        }
    }

    public function deleted(Asset $asset): void
    {
        AuditLogger::log('asset.deleted', $asset, $asset->getAttributes(), null);
    }
}
