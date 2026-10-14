<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\BookingStatus;
use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->label('Roles')
                    ->badge()
                    ->separator(', ')
                    ->sortable(),
                TextColumn::make('email_verified_at')
                    ->label('Verified')
                    ->dateTime()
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
            ])
            ->recordActionsColumnLabel('Aksi')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (\Illuminate\Database\Eloquent\Collection $records, DeleteBulkAction $action) {
                            $blocked = [];
                            foreach ($records as $record) {
                                if ($record->bookings()->whereIn('status', [
                                    BookingStatus::PENDING,
                                    BookingStatus::APPROVED,
                                    BookingStatus::OVERDUE,
                                ])->exists()) {
                                    $blocked[] = $record->name;
                                }
                            }

                            if (!empty($blocked)) {
                                Notification::make()
                                    ->title('Tidak Dapat Menghapus Beberapa Pengguna')
                                    ->body('Pengguna berikut masih memiliki pinjaman aktif / aset belum dikembalikan: ' . implode(', ', $blocked))
                                    ->danger()
                                    ->send();

                                $action->halt();
                            }
                        }),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }
}
