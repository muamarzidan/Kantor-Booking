<?php

namespace App\Filament\Widgets;

use App\Models\Asset;
use App\Models\Booking;
use App\Enums\BookingStatus;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        return [
            Stat::make('Pending Bookings', Booking::where('status', BookingStatus::PENDING)->count())
                ->description('Butuh persetujuan segera')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Total Aset', Asset::count())
                ->description('Semua barang & ruangan')
                ->color('success'),

            Stat::make('Sedang Dipinjam', Booking::where('status', BookingStatus::APPROVED)->count())
                ->description('Barang keluar')
                ->color('danger'),
        ];
    }
}
