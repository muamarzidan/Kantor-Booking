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
}