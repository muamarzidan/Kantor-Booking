<?php

use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    config([
        'admin_gate.pin_hash' => Hash::make('15200501'),
        'admin_gate.ttl_minutes' => 240,
    ]);
});

test('pin yang benar mengizinkan admin masuk ke halaman login filament', function () {
    $response = $this->post(route('admin.gate.verify'), [
        'pin' => '15200501',
    ]);

    $response->assertRedirect('/admin/auth');
    $this->assertTrue(session('admin_gate_passed'));
});

test('pin yang salah ditolak dengan pesan error', function () {
    $response = $this->post(route('admin.gate.verify'), [
        'pin' => '99999999',
    ]);

    $response->assertSessionHasErrors('pin');
    $this->assertNull(session('admin_gate_passed'));
});

test('percobaan salah berulang kali terkena rate limiting throttle', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('admin.gate.verify'), ['pin' => '11111111']);
    }

    $response = $this->post(route('admin.gate.verify'), ['pin' => '11111111']);
    $response->assertStatus(429);
});

test('pin plaintext pada konfigurasi tetap dapat diverifikasi tanpa error 500', function () {
    config(['admin_gate.pin_hash' => '87654321']);

    $response = $this->post(route('admin.gate.verify'), [
        'pin' => '87654321',
    ]);

    $response->assertRedirect('/admin/auth');
    $this->assertTrue(session('admin_gate_passed'));
});
