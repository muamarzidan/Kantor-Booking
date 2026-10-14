<?php

namespace App\Filament\Resources\Assets\Pages;

use App\Enums\AssetStatus;
use App\Enums\BookingStatus;
use App\Filament\Resources\Assets\AssetResource;
use App\Models\Asset;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditAsset extends EditRecord
{
    protected static string $resource = AssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (Asset $record, DeleteAction $action) {
                    $hasActiveBookings = $record->bookings()
                        ->whereIn('status', [
                            BookingStatus::PENDING,
                            BookingStatus::APPROVED,
                            BookingStatus::OVERDUE,
                        ])
                        ->exists();

                    if ($hasActiveBookings || $record->status === AssetStatus::BORROWED) {
                        Notification::make()
                            ->title('Tidak Dapat Menghapus Aset')
                            ->body("Aset '{$record->name}' tidak dapat dihapus karena sedang dalam masa peminjaman aktif atau memiliki permohonan yang masih berjalan.")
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
