<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'user_id',
        'asset_id',
        'start_date',
        'end_date',
        'status',
        'reason',
        'admin_note',
        'viewed_at',
        'approved_at',
        'rejected_at',
        'overdue_at',
        'returned_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (empty($booking->uuid)) {
                $booking->uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'status' => BookingStatus::class,
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'viewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'overdue_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    protected function userName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->user?->name ?? 'Akun Tidak Aktif'
        );
    }

    public function scopeStatus(Builder $query, BookingStatus|string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeUnread(Builder $query): Builder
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

    /**
     * @param  list<BookingStatus>  $statuses
     */
    public function scopeOverlapping(
        Builder $query,
        int $assetId,
        CarbonInterface $start,
        CarbonInterface $end,
        array $statuses = [BookingStatus::PENDING, BookingStatus::APPROVED],
        ?int $exceptId = null
    ): Builder {
        return $query->where('asset_id', $assetId)
            ->when($exceptId, fn (Builder $q) => $q->whereKeyNot($exceptId))
            ->where(function (Builder $builder) use ($statuses, $start, $end) {
                $builder->where(function (Builder $q) use ($statuses, $start, $end) {
                    $q->whereIn('status', $statuses)
                        ->where('start_date', '<', $end)
                        ->where('end_date', '>', $start);
                })->orWhere(function (Builder $q) use ($end) {
                    $q->where('status', BookingStatus::OVERDUE)
                        ->where('start_date', '<', $end);
                });
            });
    }

    public static function hasConflict(
        int $assetId,
        CarbonInterface|string $startDate,
        CarbonInterface|string $endDate,
        ?int $excludeId = null,
        bool $includePending = true
    ): bool {
        $start = $startDate instanceof CarbonInterface ? $startDate : Carbon::parse($startDate);
        $end = $endDate instanceof CarbonInterface ? $endDate : Carbon::parse($endDate);

        $statuses = $includePending
            ? [BookingStatus::PENDING, BookingStatus::APPROVED]
            : [BookingStatus::APPROVED];

        return static::query()
            ->overlapping($assetId, $start, $end, $statuses, $excludeId)
            ->exists();
    }

    public function markAsViewed(): void
    {
        if ($this->isUnread()) {
            $this->update(['viewed_at' => now()]);
        }
    }
}
