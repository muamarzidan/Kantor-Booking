<?php

use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;

test('menolak pengajuan yang bentrok dengan booking yang sedang aktif', function (BookingStatus $existingStatus) {
    $user = User::factory()->create();
    $asset = Asset::factory()->create();

    Booking::factory()->create([
        'asset_id' => $asset->id,
        'user_id' => $user->id,
        'start_date' => now()->addDay()->setHour(9)->setMinute(0)->setSecond(0),
        'end_date' => now()->addDay()->setHour(12)->setMinute(0)->setSecond(0),
        'status' => $existingStatus,
    ]);

    $this->actingAs($user)
        ->post(route('booking.store'), [
            'asset_id' => $asset->id,
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'reason' => 'Rapat Koordinasi Tim',
        ])
        ->assertSessionHasErrors('asset_id');
})->with([
    BookingStatus::PENDING,
    BookingStatus::APPROVED,
]);

test('mengizinkan pengajuan dengan jam bersinggungan di ujung batas tanpa irisan', function () {
    $user = User::factory()->create();
    $asset = Asset::factory()->create();

    Booking::factory()->create([
        'asset_id' => $asset->id,
        'user_id' => $user->id,
        'start_date' => now()->addDay()->setHour(8)->setMinute(0)->setSecond(0),
        'end_date' => now()->addDay()->setHour(10)->setMinute(0)->setSecond(0),
        'status' => BookingStatus::APPROVED,
    ]);

    $this->actingAs($user)
        ->post(route('booking.store'), [
            'asset_id' => $asset->id,
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'reason' => 'Rapat Sesi 2',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard'));

    expect(Booking::where('asset_id', $asset->id)->count())->toBe(2);
});

test('mengizinkan pengajuan baru di atas booking yang statusnya sudah selesai', function (BookingStatus $inactiveStatus) {
    $user = User::factory()->create();
    $asset = Asset::factory()->create();

    Booking::factory()->create([
        'asset_id' => $asset->id,
        'user_id' => $user->id,
        'start_date' => now()->addDay()->setHour(9)->setMinute(0)->setSecond(0),
        'end_date' => now()->addDay()->setHour(12)->setMinute(0)->setSecond(0),
        'status' => $inactiveStatus,
    ]);

    $this->actingAs($user)
        ->post(route('booking.store'), [
            'asset_id' => $asset->id,
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'reason' => 'Pengajuan Pengganti',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard'));
})->with([
    BookingStatus::REJECTED,
    BookingStatus::CANCELLED,
    BookingStatus::RETURNED,
]);
