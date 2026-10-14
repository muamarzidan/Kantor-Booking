<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\User;
use App\Services\AuditLogger;

class UserObserver
{
    public function created(User $user): void
    {
        AuditLogger::log('user.created', $user, null, $user->getAttributes());
    }

    public function updated(User $user): void
    {
        $changes = $user->getChanges();
        unset($changes['updated_at'], $changes['remember_token'], $changes['password']);

        if (empty($changes)) {
            return;
        }

        $oldValues = array_intersect_key($user->getOriginal(), $changes);

        AuditLogger::log('user.updated', $user, $oldValues, $changes);
    }

    public function deleting(User $user): void
    {
        $hasUnreturned = $user->bookings()
            ->whereIn('status', [
                \App\Enums\BookingStatus::PENDING,
                \App\Enums\BookingStatus::APPROVED,
                \App\Enums\BookingStatus::OVERDUE,
            ])
            ->exists();

        if ($hasUnreturned) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'user' => 'Pengguna tidak dapat dihapus karena masih memiliki aset yang belum dikembalikan atau pengajuan pinjaman aktif.',
            ]);
        }
    }

    public function deleted(User $user): void
    {
        AuditLogger::log('user.deleted', $user, $user->getAttributes(), null);
    }
}
