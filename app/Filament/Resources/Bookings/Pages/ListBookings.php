<?php

declare(strict_types=1);

namespace App\Filament\Resources\Bookings\Pages;

use App\Actions\Booking\ApproveBookingAction;
use App\Actions\Booking\RejectBookingAction;
use App\Enums\ApprovalResult;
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
                    $action = app(ApproveBookingAction::class);
                    $bookings = Booking::query()
                        ->where('status', BookingStatus::PENDING)
                        ->orderBy('start_date')
                        ->get();

                    if ($bookings->isEmpty()) {
                        Notification::make()
                            ->title('Tidak ada antrean pending')
                            ->warning()
                            ->send();

                        return;
                    }

                    $approvedCount = 0;
                    $skippedCount = 0;
                    $admin = auth()->user();

                    foreach ($bookings as $booking) {
                        $result = $action->execute($booking, $admin, $data['admin_note'] ?? null);

                        if ($result === ApprovalResult::APPROVED) {
                            $approvedCount++;
                        } else {
                            $skippedCount++;
                        }
                    }

                    Notification::make()
                        ->title('Proses Persetujuan Selesai')
                        ->body("Disetujui: {$approvedCount}. Dilewati/Bentrok: {$skippedCount}.")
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
                    $action = app(RejectBookingAction::class);
                    $bookings = Booking::query()
                        ->where('status', BookingStatus::PENDING)
                        ->get();
                    if ($bookings->isEmpty()) {
                        Notification::make()
                            ->title('Tidak ada antrean pending')
                            ->warning()
                            ->send();

                        return;
                    }

                    $admin = auth()->user();
                    foreach ($bookings as $booking) {
                        $action->execute($booking, $admin, $data['admin_note']);
                    }

                    Notification::make()
                        ->title('Semua pengajuan pending telah ditolak')
                        ->danger()
                        ->send();
                }),

            CreateAction::make()
                ->label('Buat booking')
                ->extraAttributes([
                    'style' => 'background-color: #004d8c !important; color: white !important; margin-left: 20px;',
                ]),
        ];
    }
}
