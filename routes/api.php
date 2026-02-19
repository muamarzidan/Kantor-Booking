<?php

use App\Http\Controllers\Api\UserBookingApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/my-bookings', [UserBookingApiController::class, 'index']);
});