<?php

declare(strict_types=1);

namespace Tests\Feature\Booking;

use App\Enums\AssetStatus;
use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use App\Services\BookingQrCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('BookingQrCodeService menghasilkan SVG data URI yang valid', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->approved()->create([
        'user_id' => $user->id,
    ]);

    $service = new BookingQrCodeService();
    $dataUri = $service->generateDataUri($booking);

    expect($dataUri)->toBeString()
        ->and($dataUri)->toStartWith('data:image/svg+xml;base64,');
});

test('pengguna dapat mengekspor PDF peminjaman yang disetujui lengkap dengan QR Code', function () {
    $user = User::factory()->create();
    $asset = Asset::factory()->create([
        'name' => 'Proyektor Ruang Rapat Lt 3',
        'status' => AssetStatus::BORROWED,
        'serial_number' => 'PRJ-2026-9901',
    ]);

    $booking = Booking::factory()->approved()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
        'reason' => 'Meeting koordinasi bulanan',
    ]);

    $response = $this->actingAs($user)->get("/booking/{$booking->id}/export-pdf");

    $response->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

test('halaman verifikasi publik dapat diakses tanpa login dan menampilkan data peminjaman', function () {
    $user = User::factory()->create(['name' => 'Rian Hidayat']);
    $asset = Asset::factory()->create([
        'name' => 'Laptop ThinkPad X1 Carbon',
        'serial_number' => 'TP-X1-002',
    ]);

    $booking = Booking::factory()->approved()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
        'reason' => 'Pelatihan AI Developer Kantor',
    ]);

    $response = $this->get(route('booking.verify', $booking));

    $response->assertOk()
        ->assertSee('Rian Hidayat')
        ->assertSee('Laptop ThinkPad X1 Carbon')
        ->assertSee('TP-X1-002')
        ->assertSee('DOKUMEN RESMI DAN TERVALIDASI')
        ->assertSee(str_pad((string)$booking->id, 6, '0', STR_PAD_LEFT));
});

test('halaman verifikasi publik menampilkan status pembatalan jika peminjaman dibatalkan', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->cancelled()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->get(route('booking.verify', $booking));

    $response->assertOk()
        ->assertSee('DOKUMEN TIDAK BERLAKU');
});

test('halaman verifikasi publik menolak akses dengan ID integer sekuensial untuk mencegah IDOR', function () {
    $booking = Booking::factory()->approved()->create();

    $this->get("/verify-booking/{$booking->id}")->assertNotFound();
    $this->get("/verify-booking/1")->assertNotFound();
});
