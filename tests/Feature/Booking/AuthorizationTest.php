<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;

test('melarang user lain mengakses dan memodifikasi booking milik pengguna berbeda', function (string $method, string $route) {
    $owner = User::factory()->create();
    $attacker = User::factory()->create();

    $booking = Booking::factory()->create([
        'user_id' => $owner->id,
        'status' => BookingStatus::PENDING,
    ]);

    $this->actingAs($attacker)
        ->{$method}(route($route, $booking))
        ->assertForbidden();
})->with([
    'cancel' => ['post', 'booking.cancel'],
    'mark viewed' => ['post', 'booking.mark-viewed'],
]);

test('pemilik dapat membatalkan pengajuan yang masih pending', function () {
    $owner = User::factory()->create();
    $booking = Booking::factory()->pending()->create([
        'user_id' => $owner->id,
    ]);

    $this->actingAs($owner)
        ->post(route('booking.cancel', $booking))
        ->assertRedirect();

    expect($booking->fresh()->status)->toBe(BookingStatus::CANCELLED);
});

test('pemilik tidak dapat membatalkan pengajuan yang sudah disetujui', function () {
    $owner = User::factory()->create();
    $booking = Booking::factory()->approved()->create([
        'user_id' => $owner->id,
    ]);

    $this->actingAs($owner)
        ->post(route('booking.cancel', $booking))
        ->assertForbidden();

    expect($booking->fresh()->status)->toBe(BookingStatus::APPROVED);
});
