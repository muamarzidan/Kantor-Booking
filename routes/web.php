<?php

use App\Enums\UserRole;
use App\Http\Controllers\AdminGateController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Middleware\EnsureBorrowerAccess;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }
    if (auth()->user()->hasRole(UserRole::SUPER_ADMIN->value)) {
        return redirect('/admin');
    }

    return redirect()->route('dashboard');
});

Route::get('/admin/login', [AdminGateController::class, 'show'])->name('admin.gate.show');
Route::post('/admin/login', [AdminGateController::class, 'verify'])
    ->middleware('throttle:admin-gate')
    ->name('admin.gate.verify');

// Public Digital Verification Route (QR Code target)
Route::get('/verify-booking/{booking:uuid}', [UserDashboardController::class, 'verifyBooking'])
    ->whereUuid('booking')
    ->middleware('throttle:60,1')
    ->name('booking.verify');

Route::middleware(['auth', 'verified'])->group(function () {
    // Portal Peminjaman (Hanya untuk Staff / Peminjam, dilarang untuk Super Admin)
    Route::middleware(EnsureBorrowerAccess::class)->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::post('/dashboard/booking', [UserDashboardController::class, 'storeBooking'])
            ->middleware('throttle:booking-store')
            ->name('booking.store');
        Route::post('/booking/{booking}/mark-viewed', [UserDashboardController::class, 'markAsViewed'])->name('booking.mark-viewed');
        Route::post('/bookings/mark-all-viewed', [UserDashboardController::class, 'markAllAsViewed'])->name('bookings.mark-all-viewed');
        Route::post('/booking/{booking}/cancel', [UserDashboardController::class, 'cancelBooking'])->name('booking.cancel');
        Route::get('/booking/{booking}/export-pdf', [UserDashboardController::class, 'exportPdf'])->name('booking.export-pdf');

        // Calendar API Routes
        Route::get('/api/calendar/bookings', [CalendarController::class, 'getBookings'])->name('calendar.bookings');
        Route::get('/api/calendar/assets', [CalendarController::class, 'getAssets'])->name('calendar.assets');
    });

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
