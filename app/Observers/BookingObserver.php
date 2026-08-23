<?php

namespace App\Observers;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Services\AuditLogger;

class BookingObserver
{
    public function created(Booking $booking): void
    {
        AuditLogger::log('booking.created', $booking, null, $booking->getAttributes());
    }

    public function updated(Booking $booking): void
    {
        $changes = $booking->getChanges();
        unset($changes['updated_at']);

        if (!empty($changes)) {
            $oldValues = array_intersect_key($booking->getOriginal(), $changes);
            $action = array_key_exists('status', $changes)
                ? 'booking.status_changed'
                : 'booking.updated';

            AuditLogger::log($action, $booking, $oldValues, $changes);
        }

        if ($booking->wasChanged('status')) {
            $this->handleStatusChange($booking);
        }
    }

    public function deleted(Booking $booking): void
    {
        AuditLogger::log('booking.deleted', $booking, $booking->getAttributes(), null);
        $booking->asset?->updateStatusBasedOnBookings();
    }

    protected function handleStatusChange(Booking $booking): void
    {
        if (in_array($booking->status, [
            BookingStatus::APPROVED,
            BookingStatus::RETURNED,
            BookingStatus::REJECTED,
            BookingStatus::OVERDUE,
            BookingStatus::CANCELLED,
        ], true)) {
            $booking->asset?->updateStatusBasedOnBookings();
        }
    }
}
