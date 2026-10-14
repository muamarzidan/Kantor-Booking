<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminGateController extends Controller
{
    public function show(): View
    {
        return view('admin.gate');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'pin' => ['required', 'digits:8'],
        ]);

        $pinHash = (string) config('admin_gate.pin_hash');
        abort_if(blank($pinHash), 503, 'Admin gate belum dikonfigurasi.');
        $submittedPin = (string) $request->input('pin');
        $isValid = false;
        if (str_starts_with($pinHash, '$2y$') || str_starts_with($pinHash, '$2a$') || str_starts_with($pinHash, '$2b$')) {
            try {
                $isValid = Hash::check($submittedPin, $pinHash);
            } catch (\Throwable) {
                $isValid = false;
            }
        } elseif (hash_equals($pinHash, $submittedPin)) {
            $isValid = true;
        }
        if (! $isValid) {
            return back()->withErrors(['pin' => 'PIN salah. Periksa lagi, lalu coba kembali.']);
        }

        $ttlMinutes = (int) config('admin_gate.ttl_minutes', 240);
        $request->session()->put('admin_gate_passed', true);
        $request->session()->put('admin_gate_expires_at', now()->addMinutes($ttlMinutes)->timestamp);
        $request->session()->regenerate();

        return redirect('/admin/auth');
    }
}
