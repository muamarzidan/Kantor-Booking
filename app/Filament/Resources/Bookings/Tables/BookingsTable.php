<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Support\Facades\DB;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Peminjam')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('asset.name')
                    ->label('Barang')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('start_date')
                    ->label('Mulai')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Selesai')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('admin_note')
                    ->label('Catatan Admin')
                    ->limit(50)
                    ->toggleable()
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Booking $record) => $record->status === BookingStatus::PENDING)
                    ->form([
                        Textarea::make('admin_note')
                            ->label('Catatan untuk Peminjam (Opsional)')
                            ->placeholder('Contoh: Harap dijaga dengan baik, kembalikan sebelum jam 5 sore')
                            ->maxLength(500),
                    ])
                    ->action(function (Booking $record, array $data) {
                        $result = DB::transaction(function () use ($record, $data) {
                            $booking = Booking::whereKey($record->id)->lockForUpdate()->first();

                            if (! $booking || $booking->status !== BookingStatus::PENDING) {
                                return 'already_processed';
                            }

                            $conflict = Booking::hasConflict(
                                (int) $booking->asset_id,
                                $booking->start_date->toDateTimeString(),
                                $booking->end_date->toDateTimeString(),
                                (int) $booking->id,
                                false,
                                true
                            );

                            if ($conflict) {
                                return 'conflict';
                            }

                            $booking->update([
                                'status' => BookingStatus::APPROVED,
                                'approved_at' => now(),
                                'admin_note' => $data['admin_note'] ?? null,
                                'viewed_at' => null,
                            ]);

                            return 'approved';
                        });

                        if ($result === 'approved') {
                            Notification::make()
                                ->title('Peminjaman Disetujui')
                                ->body("Booking #{$record->id} oleh {$record->userName} telah disetujui.")
                                ->success()
                                ->send();
                            return;
                        }

                        if ($result === 'already_processed') {
                            Notification::make()
                                ->title('Booking sudah diproses')
                                ->warning()
                                ->send();
                            return;
                        }

                        Notification::make()
                            ->title('Konflik Booking')
                            ->body('Aset sudah dibooking pada rentang waktu tersebut. Booking ini dilewati.')
                            ->danger()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Booking $record) => $record->status === BookingStatus::PENDING)
                    ->form([
                        Textarea::make('admin_note')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->placeholder('Berikan alasan mengapa booking ini ditolak')
                            ->maxLength(500),
                    ])
                    ->action(function (Booking $record, array $data) {
                        $record->update([
                            'status' => BookingStatus::REJECTED,
                            'rejected_at' => now(),
                            'admin_note' => $data['admin_note'],
                            'viewed_at' => null, // Reset viewed status untuk notifikasi
                        ]);

                        Notification::make()
                            ->title('Peminjaman Ditolak')
                            ->body("Booking #{$record->id} oleh {$record->userName} telah ditolak.")
                            ->danger()
                            ->send();
                    }),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}