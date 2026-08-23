<?php

use App\Http\Controllers\AdminGateController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', [AdminGateController::class, 'show'])->name('admin.gate.show');
Route::post('/admin/login', [AdminGateController::class, 'verify'])
    ->middleware('throttle:5,1')
    ->name('admin.gate.verify');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard & Booking Routes
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/booking', [UserDashboardController::class, 'storeBooking'])->name('booking.store');
    Route::post('/booking/{booking}/mark-viewed', [UserDashboardController::class, 'markAsViewed'])->name('booking.mark-viewed');
    Route::post('/bookings/mark-all-viewed', [UserDashboardController::class, 'markAllAsViewed'])->name('bookings.mark-all-viewed');
    Route::post('/booking/{booking}/cancel', [UserDashboardController::class, 'cancelBooking'])->name('booking.cancel');
    Route::get('/booking/{booking}/export-pdf', [UserDashboardController::class, 'exportPdf'])->name('booking.export-pdf');
    
    // Calendar API Routes
    Route::get('/api/calendar/bookings', [CalendarController::class, 'getBookings'])->name('calendar.bookings');
    Route::get('/api/calendar/assets', [CalendarController::class, 'getAssets'])->name('calendar.assets');
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
