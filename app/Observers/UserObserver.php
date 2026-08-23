<?php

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
        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $oldValues = array_intersect_key($user->getOriginal(), $changes);

        AuditLogger::log('user.updated', $user, $oldValues, $changes);
    }

    public function deleted(User $user): void
    {
        AuditLogger::log('user.deleted', $user, $user->getAttributes(), null);
    }
}
