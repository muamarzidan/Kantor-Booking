<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BookingApiResource;
use Illuminate\Http\Request;

class UserBookingApiController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()
            ->bookings()
            ->with('asset')
            ->latest()
            ->get();

        return BookingApiResource::collection($bookings);
    }
}