<?php

declare(strict_types=1);

return [
    /*
     * Maximum days ahead a user can make a booking.
     */
    'max_advance_days' => (int) env('BOOKING_MAX_ADVANCE_DAYS', 90),

    /*
     * Maximum booking duration in days.
     */
    'max_duration_days' => (int) env('BOOKING_MAX_DURATION_DAYS', 14),

    /*
     * Maximum active pending bookings allowed per user.
     */
    'max_pending_per_user' => (int) env('BOOKING_MAX_PENDING_PER_USER', 5),

    /*
     * Minimum duration of a booking in minutes.
     */
    'min_duration_minutes' => (int) env('BOOKING_MIN_DURATION_MINUTES', 30),
];
