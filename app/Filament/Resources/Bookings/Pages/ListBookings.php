<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Enums\BookingStatus;
use App\Filament\Resources\Bookings\BookingResource;
use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListBookings extends ListRecords
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approveAllPending')
                ->label('Setujui Semua')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->form([
                    Textarea::make('admin_note')
                        ->label('Catatan untuk Peminjam (Opsional)')
                        ->maxLength(500),
                ])
                ->action(function (array $data) {
                    $bookings = Booking::where('status', BookingStatus::PENDING)->get();

                    if ($bookings->isEmpty()) {
                        Notification::make()
                            ->title('Tidak ada booking pending')
                            ->warning()
                            ->send();
                        return;
                    }

                    foreach ($bookings as $booking) {
                        $booking->update([
                            'status' => BookingStatus::APPROVED,
                            'approved_at' => now(),
                            'admin_note' => $data['admin_note'] ?? null,
                            'viewed_at' => null,
                        ]);
                    }

                    Notification::make()
                        ->title('Semua booking pending disetujui')
                        ->success()
                        ->send();
                }),
            Action::make('rejectAllPending')
                ->label('Tolak Semua')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->form([
                    Textarea::make('admin_note')
                        ->label('Alasan Penolakan')
                        ->required()
                        ->maxLength(500),
                ])
                ->action(function (array $data) {
                    $bookings = Booking::where('status', BookingStatus::PENDING)->get();

                    if ($bookings->isEmpty()) {
                        Notification::make()
                            ->title('Tidak ada booking pending')
                            ->warning()
                            ->send();
                        return;
                    }

                    foreach ($bookings as $booking) {
                        $booking->update([
                            'status' => BookingStatus::REJECTED,
                            'rejected_at' => now(),
                            'admin_note' => $data['admin_note'],
                            'viewed_at' => null,
                        ]);
                    }

                    Notification::make()
                        ->title('Semua booking pending ditolak')
                        ->danger()
                        ->send();
                }),
            CreateAction::make()
            ->extraAttributes([
                'style' => 'margin-left: 20px;',
            ]),
        ];
    }
}
