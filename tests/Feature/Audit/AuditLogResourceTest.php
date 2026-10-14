<?php

use App\Models\AuditLog;
use App\Models\User;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'Super Admin']);
    Role::firstOrCreate(['name' => 'Staff']);
});

test('tamu yang belum melewati admin gate diarahkan ke halaman login gate', function () {
    $this->get('/admin/audit-logs')
        ->assertRedirect(route('admin.gate.show'));
});

test('staf biasa yang telah melewati admin gate dilarang mengakses panel admin audit log', function () {
    $staff = User::factory()->create();
    $staff->assignRole('Staff');

    $this->withSession([
        'admin_gate_passed' => true,
        'admin_gate_expires_at' => now()->addMinutes(240)->timestamp,
    ])
        ->actingAs($staff)
        ->get('/admin/audit-logs')
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('error');
});

test('super admin yang telah melewati gate dapat mengakses halaman daftar audit log', function () {
    $admin = User::factory()->create();
    $admin->assignRole('Super Admin');

    AuditLog::create([
        'user_id' => $admin->id,
        'action' => 'booking.created',
        'auditable_type' => 'App\Models\Booking',
        'auditable_id' => 1,
        'new_values' => ['status' => 'pending'],
    ]);

    $response = $this->withSession([
        'admin_gate_passed' => true,
        'admin_gate_expires_at' => now()->addMinutes(240)->timestamp,
    ])
        ->actingAs($admin)
        ->get('/admin/audit-logs');

    $response->assertSuccessful();
    $response->assertSee('Audit Logs');
    $response->assertSee('booking.created');
});
