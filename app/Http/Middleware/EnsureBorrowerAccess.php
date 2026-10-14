<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBorrowerAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->hasRole(UserRole::SUPER_ADMIN->value)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.',
                ], 403);
            }

            try {
                Notification::make()
                    ->title('Akses Ditolak')
                    ->body('Akun ini tidak memiliki izin untuk mengakses portal peminjaman karyawan.')
                    ->danger()
                    ->send();
            } catch (\Throwable) {
                // Ignore if Filament notification system is unavailable
            }

            return redirect('/admin')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman tersebut.');
        }

        return $next($request);
    }
}
