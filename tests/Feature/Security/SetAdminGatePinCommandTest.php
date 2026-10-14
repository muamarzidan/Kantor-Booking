<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

test('artisan gate:set-pin dengan argumen valid berhasil menyimpan hash ke env', function () {
    $tempEnv = base_path('.env.testing.pin');
    File::put($tempEnv, "ADMIN_GATE_PIN_HASH=\"\"\n");

    try {
        $this->artisan('gate:set-pin', ['pin' => '87654321'])
            ->expectsOutputToContain('PIN Admin Gate berhasil diperbarui')
            ->assertSuccessful();

        $this->assertTrue(Hash::check('87654321', (string) config('admin_gate.pin_hash')));
    } finally {
        if (File::exists($tempEnv)) {
            File::delete($tempEnv);
        }
    }
});

test('artisan gate:set-pin menolak pin yang bukan 8 digit angka', function () {
    $this->artisan('gate:set-pin', ['pin' => '123'])
        ->expectsOutputToContain('PIN wajib terdiri dari tepat 8 digit angka')
        ->assertFailed();

    $this->artisan('gate:set-pin', ['pin' => 'abcdefgh'])
        ->expectsOutputToContain('PIN wajib terdiri dari tepat 8 digit angka')
        ->assertFailed();
});
