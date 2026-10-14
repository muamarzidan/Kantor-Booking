<?php

use App\Actions\Booking\ApproveBookingAction;
use App\Actions\Booking\MarkBookingReturnedAction;
use App\Enums\AssetStatus;
use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;

test('menjalankan siklus peminjaman lengkap: pending -> approved -> overdue -> returned', function () {
    $admin = User::factory()->create();
    $user = User::factory()->create();
    $asset = Asset::factory()->create(['status' => AssetStatus::AVAILABLE]);

    $booking = Booking::factory()->pending()->create([
        'asset_id' => $asset->id,
        'user_id' => $user->id,
        'start_date' => now()->addHour(),
        'end_date' => now()->addHours(3),
    ]);

    app(ApproveBookingAction::class)->execute($booking, $admin, 'Disetujui');
    expect($booking->fresh()->status)->toBe(BookingStatus::APPROVED)
        ->and($booking->fresh()->approved_at)->not->toBeNull();

    $this->travelTo(now()->addHours(2));
    $this->artisan('assets:update-status')->assertSuccessful();
    expect($asset->fresh()->status)->toBe(AssetStatus::BORROWED);

    $this->travelTo(now()->addHours(4));
    $this->artisan('bookings:mark-overdue')->assertSuccessful();
    expect($booking->fresh()->status)->toBe(BookingStatus::OVERDUE);

    app(MarkBookingReturnedAction::class)->execute($booking->fresh(), $admin);
    expect($booking->fresh()->status)->toBe(BookingStatus::RETURNED)
        ->and($booking->fresh()->returned_at)->not->toBeNull();

    $this->artisan('assets:update-status')->assertSuccessful();
    expect($asset->fresh()->status)->toBe(AssetStatus::AVAILABLE);
});

test('aset yang sedang aktif dipinjam tidak dapat dihapus', function () {
    $user = User::factory()->create();
    $asset = Asset::factory()->create(['status' => AssetStatus::BORROWED]);

    Booking::factory()->approved()->create([
        'asset_id' => $asset->id,
        'user_id' => $user->id,
        'status' => BookingStatus::APPROVED,
    ]);

    expect(fn () => $asset->delete())
        ->toThrow(\Illuminate\Validation\ValidationException::class);

    $this->assertNotSoftDeleted($asset);
});

test('aset yang semua peminjamannya sudah selesai dapat dihapus', function () {
    $user = User::factory()->create();
    $asset = Asset::factory()->create(['status' => AssetStatus::AVAILABLE]);

    Booking::factory()->create([
        'asset_id' => $asset->id,
        'user_id' => $user->id,
        'status' => BookingStatus::RETURNED,
    ]);

    $asset->delete();

    $this->assertSoftDeleted($asset);
});

