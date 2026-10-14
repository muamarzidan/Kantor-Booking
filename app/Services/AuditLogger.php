<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    protected static bool $enabled = true;

    public static function log(
        string $action,
        Model $model,
        ?array $oldValues = null,
        ?array $newValues = null,
        array $metadata = []
    ): void {
        if (! static::$enabled) {
            return;
        }

        $oldValues = static::sanitize($oldValues);
        $newValues = static::sanitize($newValues);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => $model->getMorphClass(),
            'auditable_id' => $model->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'metadata' => empty($metadata) ? null : $metadata,
        ]);
    }

    public static function withoutLogging(callable $callback)
    {
        $previous = static::$enabled;
        static::$enabled = false;

        try {
            return $callback();
        } finally {
            static::$enabled = $previous;
        }
    }

    protected static function sanitize(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        unset($values['password'], $values['remember_token']);

        return $values;
    }
}
