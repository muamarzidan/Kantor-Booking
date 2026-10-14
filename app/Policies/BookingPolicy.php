<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;

final class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $this->view($user, $booking) && $booking->status === BookingStatus::PENDING;
    }

    public function exportPdf(User $user, Booking $booking): bool
    {
        return $this->view($user, $booking)
            && in_array($booking->status, [BookingStatus::APPROVED, BookingStatus::RETURNED], true);
    }

    public function markViewed(User $user, Booking $booking): bool
    {
        return $this->view($user, $booking);
    }
}
