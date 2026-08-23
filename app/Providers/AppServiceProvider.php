<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Asset;
use App\Models\User;
use App\Observers\AssetObserver;
use App\Observers\BookingObserver;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Asset::observe(AssetObserver::class);
        Booking::observe(BookingObserver::class);
        User::observe(UserObserver::class);
    }
}
