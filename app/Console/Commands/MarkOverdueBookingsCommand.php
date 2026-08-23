<?php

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

        $bookings = Booking::where('status', BookingStatus::APPROVED)
            ->where('end_date', '<', $now)
            ->get();

        if ($bookings->isEmpty()) {
            $this->info('No overdue bookings found.');
            return Command::SUCCESS;
        }

        $updatedCount = 0;
        foreach ($bookings as $booking) {
            $booking->update([
                'status' => BookingStatus::OVERDUE,
                'overdue_at' => $booking->overdue_at ?? $now,
                'viewed_at' => null,
            ]);

            $updatedCount++;
            $this->line("Booking #{$booking->id} marked overdue.");
        }

        $this->info("Completed! {$updatedCount} bookings updated.");

        return Command::SUCCESS;
    }
}
