<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminGateController extends Controller
{
    public function show()
    {
        return view('admin.gate');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'pin' => ['required', 'digits:8'],
        ]);

        $expectedPin = config('admin_gate.pin');
        $submittedPin = (string) $request->input('pin');

        if (! hash_equals((string) $expectedPin, $submittedPin)) {
            return back()->withErrors(['pin' => 'Kode akses tidak valid.']);
        }

        $request->session()->put('admin_gate_passed', true);
        $request->session()->put('admin_gate_expires_at', now()->addHours(4)->timestamp);
        $request->session()->regenerate();

        return redirect('/admin/auth');
    }
}
