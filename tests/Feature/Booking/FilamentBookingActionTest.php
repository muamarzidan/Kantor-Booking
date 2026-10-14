<?php

declare(strict_types=1);

namespace Tests\Feature\Booking;

use App\Enums\BookingStatus;
use App\Filament\Resources\Bookings\Pages\ListBookings;
use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'Super Admin']);
    Role::firstOrCreate(['name' => 'Staff']);
});

test('admin dapat menyetujui booking dari tabel filament tanpa error type mismatch', function () {
    $admin = User::factory()->create();
    $admin->assignRole('Super Admin');

    $asset = Asset::factory()->create();
    $user = User::factory()->create();

    $booking = Booking::factory()->pending()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
    ]);

    $this->actingAs($admin);

    Livewire::test(ListBookings::class)
        ->callTableAction('approve', $booking, [
            'admin_note' => 'Disetujui via Filament',
        ])
        ->assertHasNoTableActionErrors();

    expect($booking->refresh()->status)->toBe(BookingStatus::APPROVED)
        ->and($booking->admin_note)->toBe('Disetujui via Filament')
        ->and($booking->approved_at)->not->toBeNull();
});

test('admin dapat menolak booking dari tabel filament', function () {
    $admin = User::factory()->create();
    $admin->assignRole('Super Admin');

    $asset = Asset::factory()->create();
    $user = User::factory()->create();

    $booking = Booking::factory()->pending()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
    ]);

    $this->actingAs($admin);

    Livewire::test(ListBookings::class)
        ->callTableAction('reject', $booking, [
            'admin_note' => 'Alat sedang diperlukan divisi lain',
        ])
        ->assertHasNoTableActionErrors();

    expect($booking->refresh()->status)->toBe(BookingStatus::REJECTED)
        ->and($booking->admin_note)->toBe('Alat sedang diperlukan divisi lain');
});
