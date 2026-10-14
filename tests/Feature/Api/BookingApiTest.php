<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Enums\AssetStatus;
use App\Enums\AssetType;
use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('tamu yang tidak terotentikasi mendapatkan respon 401 saat mengakses API aset', function () {
    $response = $this->getJson('/api/assets');

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'message' => 'Unauthenticated. Token tidak valid atau sesi telah berakhir.',
            'errors' => null,
        ]);
});

test('tamu yang tidak terotentikasi mendapatkan respon 401 saat mengakses API booking', function () {
    $response = $this->getJson('/api/my-bookings');

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'message' => 'Unauthenticated. Token tidak valid atau sesi telah berakhir.',
        ]);
});

test('pengguna terotentikasi dapat memuat katalog aset via API dengan format terstandardisasi', function () {
    $user = User::factory()->create();

    Asset::factory()->create([
        'name' => 'Proyektor Epson EB-X400',
        'type' => AssetType::ITEM,
        'status' => AssetStatus::AVAILABLE,
    ]);

    Asset::factory()->create([
        'name' => 'Ruang Rapat Utama Lt 2',
        'type' => AssetType::ROOM,
        'status' => AssetStatus::AVAILABLE,
    ]);

    $response = $this->actingAs($user, 'sanctum')->getJson('/api/assets');

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'type',
                    'type_label',
                    'status',
                    'status_label',
                    'description',
                    'serial_number',
                    'image_url',
                ],
            ],
            'meta' => [
                'current_page',
                'last_page',
                'per_page',
                'total',
            ],
        ])
        ->assertJson([
            'success' => true,
            'message' => 'Katalog aset berhasil dimuat.',
        ]);

    expect($response->json('meta.total'))->toBe(2);
});

test('pengguna terotentikasi dapat memfilter katalog aset berdasarkan kata kunci', function () {
    $user = User::factory()->create();

    Asset::factory()->create([
        'name' => 'Laptop Dell Latitude 5420',
        'status' => AssetStatus::AVAILABLE,
    ]);

    Asset::factory()->create([
        'name' => 'Ruang Aula Serbaguna',
        'status' => AssetStatus::AVAILABLE,
    ]);

    $response = $this->actingAs($user, 'sanctum')->getJson('/api/assets?search=Laptop');

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->toHaveCount(1)
        ->and($data[0]['name'])->toBe('Laptop Dell Latitude 5420');
});

test('pengguna hanya dapat melihat riwayat peminjaman miliknya sendiri via API', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    Booking::factory()->create([
        'user_id' => $user->id,
        'reason' => 'Peminjaman Pribadi User 1',
    ]);

    Booking::factory()->create([
        'user_id' => $otherUser->id,
        'reason' => 'Peminjaman Milik Orang Lain',
    ]);

    $response = $this->actingAs($user, 'sanctum')->getJson('/api/my-bookings');

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'reason',
                    'status',
                    'status_label',
                    'start_date',
                    'end_date',
                    'asset' => [
                        'id',
                        'name',
                    ],
                ],
            ],
        ]);

    $data = $response->json('data');
    expect($data)->toHaveCount(1)
        ->and($data[0]['reason'])->toBe('Peminjaman Pribadi User 1');
});

test('pengguna dapat melihat detail permohonan peminjaman miliknya', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'reason' => 'Presentasi Klien Tahunan',
    ]);

    $response = $this->actingAs($user, 'sanctum')->getJson("/api/bookings/{$booking->id}");

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Detail peminjaman berhasil dimuat.',
            'data' => [
                'id' => $booking->id,
                'reason' => 'Presentasi Klien Tahunan',
            ],
        ]);
});

test('pengguna dilarang melihat detail peminjaman milik orang lain via API', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $otherBooking = Booking::factory()->create([
        'user_id' => $otherUser->id,
    ]);

    $response = $this->actingAs($user, 'sanctum')->getJson("/api/bookings/{$otherBooking->id}");

    $response->assertStatus(403)
        ->assertJson([
            'success' => false,
            'message' => 'Forbidden. Anda tidak memiliki hak akses untuk aksi ini.',
        ]);
});

test('pengguna dapat mengajukan peminjaman aset baru via API', function () {
    $user = User::factory()->create();
    $asset = Asset::factory()->create(['status' => AssetStatus::AVAILABLE]);

    $startDate = now()->addDays(2)->format('Y-m-d');
    $endDate = now()->addDays(2)->format('Y-m-d');

    $payload = [
        'asset_id' => $asset->id,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'start_time' => '09:00',
        'end_time' => '11:00',
        'reason' => 'Rapat koordinasi tim engineering via API',
    ];

    $response = $this->actingAs($user, 'sanctum')->postJson('/api/bookings', $payload);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Permohonan peminjaman berhasil dikirim dan menunggu persetujuan admin.',
        ])
        ->assertJsonPath('data.reason', 'Rapat koordinasi tim engineering via API')
        ->assertJsonPath('data.status', BookingStatus::PENDING->value);

    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'asset_id' => $asset->id,
        'reason' => 'Rapat koordinasi tim engineering via API',
        'status' => BookingStatus::PENDING->value,
    ]);
});

test('pengajuan peminjaman via API dengan data tidak valid menghasilkan respon 422 terstandardisasi', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')->postJson('/api/bookings', [
        'asset_id' => 999999, // tidak ada
        'start_date' => now()->subDay()->format('Y-m-d'), // masa lalu
        'reason' => '',
    ]);

    $response->assertStatus(422)
        ->assertJsonStructure([
            'success',
            'message',
            'errors' => [
                'asset_id',
                'start_date',
                'reason',
            ],
        ])
        ->assertJson([
            'success' => false,
            'message' => 'Validasi gagal. Periksa kembali data yang dikirim.',
        ]);
});

test('pengguna dapat membatalkan peminjaman berstatus pending via API', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->pending()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user, 'sanctum')->postJson("/api/bookings/{$booking->id}/cancel");

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Permohonan peminjaman berhasil dibatalkan.',
        ])
        ->assertJsonPath('data.status', BookingStatus::CANCELLED->value);

    expect($booking->refresh()->status)->toBe(BookingStatus::CANCELLED);
});

test('pengguna tidak dapat membatalkan peminjaman yang sudah approved via API', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->approved()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user, 'sanctum')->postJson("/api/bookings/{$booking->id}/cancel");

    $response->assertStatus(403);
    expect($booking->refresh()->status)->toBe(BookingStatus::APPROVED);
});
