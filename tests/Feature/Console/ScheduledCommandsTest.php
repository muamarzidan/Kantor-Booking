<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Enums\AssetStatus;
use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('command bookings:mark-overdue mengubah booking approved yang lewat batas waktu menjadi overdue', function () {
    $user = User::factory()->create();

    $overdueBooking = Booking::factory()->approved()->create([
        'user_id' => $user->id,
        'start_date' => now()->subDays(2),
        'end_date' => now()->subHour(),
        'viewed_at' => now()->subDay(),
    ]);

    $activeBooking = Booking::factory()->approved()->create([
        'user_id' => $user->id,
        'start_date' => now()->subHour(),
        'end_date' => now()->addHours(3),
        'viewed_at' => now()->subHour(),
    ]);

    $pendingBooking = Booking::factory()->pending()->create([
        'user_id' => $user->id,
        'start_date' => now()->subDays(2),
        'end_date' => now()->subHour(),
    ]);

    $this->artisan('bookings:mark-overdue')
        ->assertSuccessful()
        ->expectsOutputToContain('1 bookings updated');

    $overdueBooking->refresh();
    expect($overdueBooking->status)->toBe(BookingStatus::OVERDUE)
        ->and($overdueBooking->overdue_at)->not->toBeNull()
        ->and($overdueBooking->viewed_at)->toBeNull();

    expect($activeBooking->refresh()->status)->toBe(BookingStatus::APPROVED);
    expect($pendingBooking->refresh()->status)->toBe(BookingStatus::PENDING);
});

test('command assets:update-status memperbarui status aset menjadi BORROWED saat ada booking aktif', function () {
    $user = User::factory()->create();

    $asset = Asset::factory()->create([
        'status' => AssetStatus::AVAILABLE,
    ]);

    Booking::factory()->approved()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
        'start_date' => now()->subHour(),
        'end_date' => now()->addHours(2),
    ]);

    $this->artisan('assets:update-status')
        ->assertSuccessful();

    expect($asset->refresh()->status)->toBe(AssetStatus::BORROWED);
});

test('command assets:update-status mengembalikan status aset menjadi AVAILABLE saat tidak ada booking aktif', function () {
    $asset = Asset::factory()->create([
        'status' => AssetStatus::BORROWED,
    ]);

    $this->artisan('assets:update-status')
        ->assertSuccessful();

    expect($asset->refresh()->status)->toBe(AssetStatus::AVAILABLE);
});

test('command assets:update-status tidak mengubah status aset yang berstatus MAINTENANCE', function () {
    $asset = Asset::factory()->create([
        'status' => AssetStatus::MAINTENANCE,
    ]);

    $this->artisan('assets:update-status')
        ->assertSuccessful();

    expect($asset->refresh()->status)->toBe(AssetStatus::MAINTENANCE);
});
