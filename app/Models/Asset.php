<?php

namespace App\Models;

use App\Enums\AssetStatus;
use App\Enums\AssetType;
use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class Asset extends Model
{
    use SoftDeletes, HasFactory;

    protected $guarded = [];

    protected $casts = [
        'type' => AssetType::class,
        'status' => AssetStatus::class,
    ];

    public function bookings()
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

    public function activeBooking()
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

    public function upcomingBookings()
    {
        return $this->hasMany(Booking::class)
            ->where('status', BookingStatus::APPROVED)
            ->where('start_date', '>', now())
            ->orderBy('start_date');
    }

    public function isAvailableNow(): bool
    {
        if ($this->status === AssetStatus::MAINTENANCE) {
            return false;
        }

        return !$this->activeBooking()->exists();
    }

    public function isAvailableInRange($startDate, $endDate): bool
    {
        if ($this->status === AssetStatus::MAINTENANCE) {
            return false;
        }

        return !Booking::hasConflict(
            $this->id,
            (string) $startDate,
            (string) $endDate,
            null,
            true
        );
    }

    public function getNextAvailableDate()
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

        return $nextBookingEnd ? $nextBookingEnd->addDay() : now();
    }

    public function updateStatusBasedOnBookings(): void
    {
        if ($this->status === AssetStatus::MAINTENANCE) {
            return;
        }

        $hasActiveBooking = $this->activeBooking()->exists();

        if ($hasActiveBooking && $this->status !== AssetStatus::BORROWED) {
            $this->update(['status' => AssetStatus::BORROWED]);
        } elseif (!$hasActiveBooking && $this->status === AssetStatus::BORROWED) {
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

    public function scopeAvailableInRange(Builder $query, $startDate, $endDate): Builder
    {
        return $query->where('status', '!=', AssetStatus::MAINTENANCE)
            ->whereDoesntHave('bookings', function ($q) use ($startDate, $endDate) {
                $q->where(function ($builder) use ($startDate, $endDate) {
                    $builder->where(function ($inner) use ($startDate, $endDate) {
                        $inner->where('status', BookingStatus::APPROVED)
                            ->where('start_date', '<=', $endDate)
                            ->where('end_date', '>=', $startDate);
                    })->orWhere(function ($inner) use ($endDate) {
                        $inner->where('status', BookingStatus::OVERDUE)
                            ->where('start_date', '<=', $endDate);
                    });
                });
            });
    }
}
