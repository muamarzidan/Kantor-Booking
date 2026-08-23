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

    public function deleted(Asset $asset): void
    {
        AuditLogger::log('asset.deleted', $asset, $asset->getAttributes(), null);
    }
}
