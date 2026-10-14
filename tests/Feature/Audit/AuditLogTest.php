<?php

declare(strict_types=1);

namespace Tests\Feature\Audit;

use App\Actions\Booking\ApproveBookingAction;
use App\Actions\Booking\CancelBookingAction;
use App\Enums\AssetStatus;
use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('audit log mencatat pembuatan permohonan booking (booking.created) dengan aktor yang sesuai', function () {
    $user = User::factory()->create();
    $asset = Asset::factory()->create();

    $this->actingAs($user);

    $booking = Booking::factory()->pending()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
        'reason' => 'Presentasi Proyek Strategis',
    ]);

    $log = AuditLog::query()
        ->where('auditable_type', Booking::class)
        ->where('auditable_id', $booking->id)
        ->where('action', 'booking.created')
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->user_id)->toBe($user->id)
        ->and($log->old_values)->toBeNull()
        ->and($log->new_values['reason'])->toBe('Presentasi Proyek Strategis')
        ->and($log->new_values['status'])->toBe(BookingStatus::PENDING->value);
});

test('audit log mencatat persetujuan booking (booking.status_changed) beserta old_values dan new_values', function () {
    $admin = User::factory()->create();
    $user = User::factory()->create();
    $asset = Asset::factory()->create(['status' => AssetStatus::AVAILABLE]);

    $booking = Booking::factory()->pending()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
    ]);

    $this->actingAs($admin);

    app(ApproveBookingAction::class)->execute($booking, $admin, 'Disetujui untuk keperluan dinas');

    $log = AuditLog::query()
        ->where('auditable_type', Booking::class)
        ->where('auditable_id', $booking->id)
        ->where('action', 'booking.status_changed')
        ->latest('id')
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->user_id)->toBe($admin->id)
        ->and($log->old_values['status'])->toBe(BookingStatus::PENDING->value)
        ->and($log->new_values['status'])->toBe(BookingStatus::APPROVED->value)
        ->and($log->new_values['admin_note'])->toBe('Disetujui untuk keperluan dinas')
        ->and($log->new_values)->toHaveKey('approved_at');
});

test('audit log mencatat pembatalan booking (booking.cancelled) saat permohonan dibatalkan pengguna', function () {
    $user = User::factory()->create();
    $asset = Asset::factory()->create();

    $booking = Booking::factory()->pending()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
    ]);

    $this->actingAs($user);

    app(CancelBookingAction::class)->execute($booking, $user);

    $log = AuditLog::query()
        ->where('auditable_type', Booking::class)
        ->where('auditable_id', $booking->id)
        ->where('action', 'booking.cancelled')
        ->latest('id')
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->user_id)->toBe($user->id)
        ->and($log->old_values['status'])->toBe(BookingStatus::PENDING->value)
        ->and($log->new_values['status'])->toBe(BookingStatus::CANCELLED->value);
});

test('audit log mencatat penghapusan booking (booking.deleted)', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
    ]);

    $this->actingAs($user);

    $bookingId = $booking->id;
    $booking->delete();

    $log = AuditLog::query()
        ->where('auditable_type', Booking::class)
        ->where('auditable_id', $bookingId)
        ->where('action', 'booking.deleted')
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->user_id)->toBe($user->id)
        ->and($log->old_values)->not->toBeNull()
        ->and($log->new_values)->toBeNull();
});

test('audit log mencatat siklus hidup asset secara otomatis (created, updated, deleted)', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    $asset = Asset::factory()->create([
        'name' => 'Proyektor Sony X1',
    ]);

    $createLog = AuditLog::query()
        ->where('auditable_type', Asset::class)
        ->where('auditable_id', $asset->id)
        ->where('action', 'asset.created')
        ->first();

    expect($createLog)->not->toBeNull()
        ->and($createLog->user_id)->toBe($admin->id)
        ->and($createLog->new_values['name'])->toBe('Proyektor Sony X1');

    $asset->update([
        'name' => 'Proyektor Sony X1 Pro Max',
    ]);

    $updateLog = AuditLog::query()
        ->where('auditable_type', Asset::class)
        ->where('auditable_id', $asset->id)
        ->where('action', 'asset.updated')
        ->first();

    expect($updateLog)->not->toBeNull()
        ->and($updateLog->user_id)->toBe($admin->id)
        ->and($updateLog->old_values['name'])->toBe('Proyektor Sony X1')
        ->and($updateLog->new_values['name'])->toBe('Proyektor Sony X1 Pro Max');

    $assetId = $asset->id;
    $asset->delete();

    $deleteLog = AuditLog::query()
        ->where('auditable_type', Asset::class)
        ->where('auditable_id', $assetId)
        ->where('action', 'asset.deleted')
        ->first();

    expect($deleteLog)->not->toBeNull()
        ->and($deleteLog->user_id)->toBe($admin->id)
        ->and($deleteLog->old_values)->not->toBeNull()
        ->and($deleteLog->new_values)->toBeNull();
});

test('audit log menyaring data sensitif seperti password saat user diperbarui', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    $user = User::factory()->create([
        'name' => 'Nama Lama',
    ]);

    $user->update([
        'name' => 'Nama Baru',
        'password' => bcrypt('password-baru-rahasia-123'),
    ]);

    $updateLog = AuditLog::query()
        ->where('auditable_type', User::class)
        ->where('auditable_id', $user->id)
        ->where('action', 'user.updated')
        ->first();

    expect($updateLog)->not->toBeNull()
        ->and($updateLog->new_values['name'])->toBe('Nama Baru')
        ->and($updateLog->new_values)->not->toHaveKey('password')
        ->and($updateLog->new_values)->not->toHaveKey('remember_token');
});

test('audit log dapat dinonaktifkan sementara via withoutLogging', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    AuditLogger::withoutLogging(function () use ($user) {
        Booking::factory()->create([
            'user_id' => $user->id,
            'reason' => 'Booking Siluman Tanpa Audit Log',
        ]);
    });

    $log = AuditLog::query()
        ->where('action', 'booking.created')
        ->where('new_values->reason', 'Booking Siluman Tanpa Audit Log')
        ->first();

    expect($log)->toBeNull();
});
