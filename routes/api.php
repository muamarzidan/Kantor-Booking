<?php

use App\Http\Controllers\Api\UserBookingApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Assets Catalog API
    Route::get('/assets', [UserBookingApiController::class, 'assets'])->name('api.assets');

    // Bookings Lifecycle API
    Route::get('/my-bookings', [UserBookingApiController::class, 'index'])->name('api.bookings.index');
    Route::get('/bookings/{booking}', [UserBookingApiController::class, 'show'])->name('api.bookings.show');
    Route::post('/bookings', [UserBookingApiController::class, 'store'])
        ->middleware('throttle:booking-store')
        ->name('api.bookings.store');
    Route::post('/bookings/{booking}/cancel', [UserBookingApiController::class, 'cancel'])->name('api.bookings.cancel');
});
