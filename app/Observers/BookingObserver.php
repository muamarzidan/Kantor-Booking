<?php

namespace App\Observers;

use App\Enums\BookingStatus;
use App\Models\Booking;

class BookingObserver
{
    public function updated(Booking $booking): void
    {
        if ($booking->isDirty('status')) {
            $this->handleStatusChange($booking);
        }
    }

    public function deleted(Booking $booking): void
    {
        $booking->asset?->updateStatusBasedOnBookings();
    }

    protected function handleStatusChange(Booking $booking): void
    {
        if (in_array($booking->status, [BookingStatus::APPROVED, BookingStatus::RETURNED, BookingStatus::REJECTED])) {
            $booking->asset?->updateStatusBasedOnBookings();
        }
    }
}
