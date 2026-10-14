<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $startDate = now()->addDays(fake()->numberBetween(1, 5))->setHour(9)->setMinute(0)->setSecond(0);
        $endDate = (clone $startDate)->addHours(fake()->numberBetween(2, 6));

        return [
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => User::factory(),
            'asset_id' => Asset::factory(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => BookingStatus::PENDING,
            'reason' => fake()->sentence(),
            'admin_note' => null,
            'viewed_at' => null,
            'approved_at' => null,
            'rejected_at' => null,
            'overdue_at' => null,
            'returned_at' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => BookingStatus::PENDING,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => BookingStatus::APPROVED,
            'approved_at' => now(),
            'viewed_at' => now(),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn () => [
            'status' => BookingStatus::OVERDUE,
            'start_date' => now()->subDays(2),
            'end_date' => now()->subHour(),
            'approved_at' => now()->subDays(3),
            'overdue_at' => now()->subHour(),
            'viewed_at' => null,
        ]);
    }

    public function returned(): static
    {
        return $this->state(fn () => [
            'status' => BookingStatus::RETURNED,
            'approved_at' => now()->subDays(2),
            'returned_at' => now()->subDay(),
            'viewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => BookingStatus::REJECTED,
            'rejected_at' => now(),
            'admin_note' => 'Aset sedang tidak dapat dipinjam.',
            'viewed_at' => null,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => BookingStatus::CANCELLED,
            'viewed_at' => now(),
        ]);
    }
}
