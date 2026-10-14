<?php

namespace App\Filament\Resources\Assets\Tables;

use App\Enums\AssetStatus;
use App\Enums\BookingStatus;
use App\Models\Asset;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class AssetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->circular()
                    ->toggleable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->badge()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('serial_number')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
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
            ])
            ->recordActionsColumnLabel('Aksi')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (\Illuminate\Database\Eloquent\Collection $records, DeleteBulkAction $action) {
                            $blocked = [];
                            foreach ($records as $record) {
                                if ($record->status === AssetStatus::BORROWED || $record->bookings()->whereIn('status', [
                                    BookingStatus::PENDING,
                                    BookingStatus::APPROVED,
                                    BookingStatus::OVERDUE,
                                ])->exists()) {
                                    $blocked[] = $record->name;
                                }
                            }

                            if (!empty($blocked)) {
                                Notification::make()
                                    ->title('Tidak Dapat Menghapus Beberapa Aset')
                                    ->body('Aset berikut sedang dipinjam atau memiliki permohonan aktif: ' . implode(', ', $blocked))
                                    ->danger()
                                    ->send();

                                $action->halt();
                            }
                        }),
                ]),
            ]);
    }
}
