<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AssetStatus;
use App\Enums\AssetType;
use App\Enums\BookingStatus;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'type',
        'status',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'type' => AssetType::class,
            'status' => AssetStatus::class,
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return '';
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        $path = ltrim($this->image, '/');

        return Storage::disk('public')->url($path);
    }

    public function activeBooking(): HasOne
    {
        return $this->hasOne(Booking::class)
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('status', BookingStatus::APPROVED)
                        ->where('start_date', '<=', now())
                        ->where('end_date', '>=', now());
                })->orWhere('status', BookingStatus::OVERDUE);
            });
    }

    public function upcomingBookings(): HasMany
    {
        return $this->hasMany(Booking::class)
            ->where('status', BookingStatus::APPROVED)
            ->where('start_date', '>', now())
            ->orderBy('start_date');
    }

    public function blockingBookings(): HasMany
    {
        return $this->hasMany(Booking::class)
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::APPROVED, BookingStatus::OVERDUE])
            ->where('end_date', '>=', now())
            ->orderBy('start_date');
    }

    public function isAvailableNow(): bool
    {
        if ($this->status === AssetStatus::MAINTENANCE) {
            return false;
        }

        return ! $this->activeBooking()->exists();
    }

    public function isAvailableInRange(CarbonInterface|string $startDate, CarbonInterface|string $endDate): bool
    {
        if ($this->status === AssetStatus::MAINTENANCE) {
            return false;
        }

        return ! Booking::hasConflict(
            $this->id,
            $startDate,
            $endDate,
            null,
            true
        );
    }

    public function getNextAvailableDate(): Carbon
    {
        if ($this->isAvailableNow()) {
            return now();
        }

        $nextBookingEnd = $this->activeBooking()
            ->orWhere(function ($query) {
                $query->where('start_date', '>', now())
                    ->where('status', BookingStatus::APPROVED);
            })
            ->orderBy('end_date')
            ->first()?->end_date;

        return $nextBookingEnd ? Carbon::parse($nextBookingEnd)->addMinute() : now();
    }

    public function updateStatusBasedOnBookings(): void
    {
        if ($this->status === AssetStatus::MAINTENANCE) {
            return;
        }

        $hasActiveBooking = $this->activeBooking()->exists();

        if ($hasActiveBooking && $this->status !== AssetStatus::BORROWED) {
            $this->update(['status' => AssetStatus::BORROWED]);
        } elseif (! $hasActiveBooking && $this->status === AssetStatus::BORROWED) {
            $this->update(['status' => AssetStatus::AVAILABLE]);
        }
    }

    public function scopeAvailableNow(Builder $query): Builder
    {
        return $query->where('status', '!=', AssetStatus::MAINTENANCE)
            ->whereDoesntHave('bookings', function ($q) {
                $q->where(function ($builder) {
                    $builder->where(function ($inner) {
                        $inner->where('status', BookingStatus::APPROVED)
                            ->where('start_date', '<=', now())
                            ->where('end_date', '>=', now());
                    })->orWhere('status', BookingStatus::OVERDUE);
                });
            });
    }

    public function scopeAvailableInRange(Builder $query, CarbonInterface|string $startDate, CarbonInterface|string $endDate): Builder
    {
        $start = $startDate instanceof CarbonInterface ? $startDate : Carbon::parse($startDate);
        $end = $endDate instanceof CarbonInterface ? $endDate : Carbon::parse($endDate);

        return $query->where('status', '!=', AssetStatus::MAINTENANCE)
            ->whereDoesntHave('bookings', function ($q) use ($start, $end) {
                $q->overlapping($this->id ?? 0, $start, $end);
            });
    }
}
