<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdminGatePassed
{
    public function handle(Request $request, Closure $next)
    {
        $passed = $request->session()->get('admin_gate_passed') === true;
        $expiresAt = $request->session()->get('admin_gate_expires_at');
        if ($passed && $expiresAt && now()->timestamp < $expiresAt) {
            return $next($request);
        }

        $request->session()->forget(['admin_gate_passed', 'admin_gate_expires_at']);

        return redirect()->route('admin.gate.show');
    }
}