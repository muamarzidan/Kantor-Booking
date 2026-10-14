<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Console\Command;

class MarkOverdueBookingsCommand extends Command
{
    protected $signature = 'bookings:mark-overdue';
    protected $description = 'Mark approved bookings as overdue when end date has passed';

    public function handle(): int
    {
        $now = now();
        $updatedCount = 0;

        Booking::query()
            ->where('status', BookingStatus::APPROVED)
            ->where('end_date', '<', $now)
            ->lazyById(200)
            ->each(function (Booking $booking) use ($now, &$updatedCount) {
                $booking->update([
                    'status' => BookingStatus::OVERDUE,
                    'overdue_at' => $booking->overdue_at ?? $now,
                    'viewed_at' => null,
                ]);

                $updatedCount++;
                $this->line("Booking #{$booking->id} marked overdue.");
            });

        $this->info("Completed! {$updatedCount} bookings updated.");

        return Command::SUCCESS;
    }
}
