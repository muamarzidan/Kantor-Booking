<?php

declare(strict_types=1);

use App\Enums\UserRole;
use App\Models\User;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => UserRole::SUPER_ADMIN->value]);
    Role::firstOrCreate(['name' => UserRole::STAFF->value]);
});

test('super admin yang mengakses dashboard portal peminjam dialihkan ke panel admin dengan pesan error', function () {
    $admin = User::factory()->create();
    $admin->assignRole(UserRole::SUPER_ADMIN->value);

    $response = $this->actingAs($admin)->get('/dashboard');

    $response->assertRedirect('/admin');
    $response->assertSessionHas('error', 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman tersebut.');
});

test('super admin yang mencoba submit booking dialihkan dengan pesan error', function () {
    $admin = User::factory()->create();
    $admin->assignRole(UserRole::SUPER_ADMIN->value);

    $response = $this->actingAs($admin)->post('/dashboard/booking', [
        'asset_id' => 1,
        'start_date' => '2026-10-20',
        'start_time' => '08:00',
        'end_date' => '2026-10-20',
        'end_time' => '10:00',
        'reason' => 'Keperluan dinas',
    ]);

    $response->assertRedirect('/admin');
    $response->assertSessionHas('error');
});

test('super admin yang mengakses root diarahkan ke panel admin', function () {
    $admin = User::factory()->create();
    $admin->assignRole(UserRole::SUPER_ADMIN->value);

    $response = $this->actingAs($admin)->get('/');

    $response->assertRedirect('/admin');
});

test('staff dapat mengakses portal peminjam dashboard dengan sukses', function () {
    $staff = User::factory()->create();
    $staff->assignRole(UserRole::STAFF->value);

    $response = $this->actingAs($staff)->get('/dashboard');

    $response->assertOk();
});

test('staff dilarang mengakses panel admin dan dialihkan ke dashboard dengan pesan toast error', function () {
    $staff = User::factory()->create();
    $staff->assignRole(UserRole::STAFF->value);

    $response = $this->actingAs($staff)
        ->withSession([
            'admin_gate_passed' => true,
            'admin_gate_expires_at' => now()->addMinutes(240)->timestamp,
        ])
        ->get('/admin');

    $response->assertRedirect(route('dashboard'));
    $response->assertSessionHas('error', 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman tersebut.');
});

test('staff yang belum melewati gate pin juga dialihkan ke dashboard dengan pesan toast error', function () {
    $staff = User::factory()->create();
    $staff->assignRole(UserRole::STAFF->value);

    $response = $this->actingAs($staff)->get('/admin');

    $response->assertRedirect(route('dashboard'));
    $response->assertSessionHas('error', 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman tersebut.');
});

test('super admin yang mengakses via API json tetap menerima status 403 envelope', function () {
    $admin = User::factory()->create();
    $admin->assignRole(UserRole::SUPER_ADMIN->value);

    $response = $this->actingAs($admin)->getJson('/dashboard');

    $response->assertStatus(403);
    $response->assertJson([
        'success' => false,
        'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.',
    ]);
});
