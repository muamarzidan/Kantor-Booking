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
            ->whereNotNull('approved_at')
            ->orWhereNull('viewed_at')
            ->whereNotNull('rejected_at');
    }

    public function isUnread(): bool
    {
        return is_null($this->viewed_at) && 
            ($this->status === BookingStatus::APPROVED || $this->status === BookingStatus::REJECTED);
    }

    public function markAsViewed(): void
    {
        if ($this->isUnread()) {
            $this->update(['viewed_at' => now()]);
        }
    }
}