<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $unreturnedBookingsCount = $user->bookings()
            ->whereIn('status', [
                BookingStatus::PENDING,
                BookingStatus::APPROVED,
                BookingStatus::OVERDUE,
            ])
            ->count();

        return view('profile.edit', [
            'user' => $user,
            'unreturnedBookingsCount' => $unreturnedBookingsCount,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse|JsonResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);
        $user = $request->user();

        $hasUnreturnedBookings = $user->bookings()
            ->whereIn('status', [
                BookingStatus::PENDING,
                BookingStatus::APPROVED,
                BookingStatus::OVERDUE,
            ])
            ->exists();
        if ($hasUnreturnedBookings) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun tidak dapat dihapus karena Anda masih memiliki pinjaman aktif atau aset yang belum dikembalikan ke kantor.',
                ], 422);
            }

            return Redirect::route('profile.edit')
                ->withErrors([
                    'userDeletion' => 'Akun tidak dapat dihapus karena Anda masih memiliki pinjaman aktif atau aset yang belum dikembalikan ke kantor.',
                ], 'userDeletion')
                ->with('error', 'Akun tidak dapat dihapus karena Anda masih memiliki pinjaman aktif atau aset yang belum dikembalikan ke kantor.');
        }

        Auth::logout();

        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
