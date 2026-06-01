<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdminGatePassed
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->session()->get('admin_gate_passed') === true) {
            return $next($request);
        }

        return redirect()->route('admin.gate.show');
    }
}
