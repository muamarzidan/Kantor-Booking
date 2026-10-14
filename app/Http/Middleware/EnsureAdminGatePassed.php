<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;

class EnsureAdminGatePassed
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && ! $request->user()->hasRole(UserRole::SUPER_ADMIN->value)) {
            if ($request->expectsJson()) {
                abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
            }

            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman tersebut.');
        }

        $passed = $request->session()->get('admin_gate_passed') === true;
        $expiresAt = $request->session()->get('admin_gate_expires_at');
        if ($passed && $expiresAt && now()->timestamp < $expiresAt) {
            return $next($request);
        }

        $request->session()->forget(['admin_gate_passed', 'admin_gate_expires_at']);

        return redirect()->route('admin.gate.show');
    }
}
