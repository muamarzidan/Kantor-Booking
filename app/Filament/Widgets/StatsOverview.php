<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use App\Models\Asset;
use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $currentlyBorrowedCount = Booking::query()
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('status', BookingStatus::APPROVED)
                        ->where('start_date', '<=', now())
                        ->where('end_date', '>=', now());
                })->orWhere('status', BookingStatus::OVERDUE);
            })
            ->count();

        return [
            Stat::make('Menunggu Persetujuan', Booking::where('status', BookingStatus::PENDING)->count())
                ->description('Perlu segera Anda tinjau')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Total Aset', Asset::count())
                ->description('Semua barang & ruangan')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),

            Stat::make('Sedang Dipinjam', $currentlyBorrowedCount)
                ->description('Aset yang sedang aktif digunakan')
                ->descriptionIcon('heroicon-m-arrow-right-start-on-rectangle')
                ->color('info'),
        ];
    }
}
