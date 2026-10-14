<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Asset;
use App\Models\Booking;
use App\Models\User;
use App\Observers\AssetObserver;
use App\Observers\BookingObserver;
use App\Observers\UserObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! app()->isProduction());

        Asset::observe(AssetObserver::class);
        Booking::observe(BookingObserver::class);
        User::observe(UserObserver::class);

        RateLimiter::for('admin-gate', function (Request $request): array {
            return [
                Limit::perMinute(5)->by('gate:min:'.$request->ip()),
                Limit::perDay(30)->by('gate:day:'.$request->ip()),
            ];
        });

        RateLimiter::for('booking-store', function (Request $request): Limit {
            return Limit::perMinute(10)->by((string) ($request->user()?->id ?? $request->ip()));
        });
    }
}
