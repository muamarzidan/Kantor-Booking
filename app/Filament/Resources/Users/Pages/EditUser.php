<?php

namespace App\Filament\Resources\Users\Pages;

use App\Enums\BookingStatus;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (User $record, DeleteAction $action) {
                    $hasActiveBookings = $record->bookings()
                        ->whereIn('status', [
                            BookingStatus::PENDING,
                            BookingStatus::APPROVED,
                            BookingStatus::OVERDUE,
                        ])
                        ->exists();

                    if ($hasActiveBookings) {
                        Notification::make()
                            ->title('Tidak Dapat Menghapus Pengguna')
                            ->body("Pengguna {$record->name} tidak dapat dihapus karena masih memiliki aset yang belum dikembalikan atau pengajuan pinjaman aktif.")
                            ->danger()
                            ->send();

                        $action->halt();
                    }
                }),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
