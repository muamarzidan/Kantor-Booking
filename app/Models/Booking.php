<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Booking extends Model
{
    protected $guarded = [];

    protected $casts = [
        'status' => BookingStatus::class,
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'viewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'overdue_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    protected function userName(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->user?->name ?? 'User Tidak Dikenal (Resign)';
            }
        );
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('viewed_at')
            ->whereIn('status', [
                BookingStatus::APPROVED,
                BookingStatus::REJECTED,
                BookingStatus::OVERDUE,
            ]);
    }

    public function isUnread(): bool
    {
        return is_null($this->viewed_at) && 
            in_array($this->status, [
                BookingStatus::APPROVED,
                BookingStatus::REJECTED,
                BookingStatus::OVERDUE,
            ], true);
    }

    public static function hasConflict(
        int $assetId,
        string $startDate,
        string $endDate,
        ?int $excludeId = null,
        bool $includePending = true,
        bool $lockForUpdate = false
    ): bool {
        $overlapStatuses = $includePending
            ? [BookingStatus::PENDING, BookingStatus::APPROVED]
            : [BookingStatus::APPROVED];

        $query = static::query()->where('asset_id', $assetId);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $query->where(function ($builder) use ($overlapStatuses, $startDate, $endDate) {
            $builder->where(function ($q) use ($overlapStatuses, $startDate, $endDate) {
                $q->whereIn('status', $overlapStatuses)
                    ->where('start_date', '<=', $endDate)
                    ->where('end_date', '>=', $startDate);
            })->orWhere(function ($q) use ($endDate) {
                $q->where('status', BookingStatus::OVERDUE)
                    ->where('start_date', '<=', $endDate);
            });
        });

        return $query->exists();
    }

    public function markAsViewed(): void
    {
        if ($this->isUnread()) {
            $this->update(['viewed_at' => now()]);
        }
    }
}