<?php

declare(strict_types=1);

namespace App\Filament\Resources\Bookings\Tables;

use App\Actions\Booking\ApproveBookingAction;
use App\Actions\Booking\MarkBookingReturnedAction;
use App\Actions\Booking\RejectBookingAction;
use App\Enums\ApprovalResult;
use App\Enums\BookingStatus;
use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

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
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Selesai')
                    ->dateTime('d M Y, H:i')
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
                    ->dateTime('d M Y, H:i')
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
                            ->placeholder('Contoh: Harap dijaga dengan baik, kembalikan tepat waktu.')
                            ->maxLength(500),
                    ])
                    ->action(function (Booking $record, array $data) {
                        $result = app(ApproveBookingAction::class)->execute($record, auth()->user(), $data['admin_note'] ?? null);
                        if ($result === ApprovalResult::APPROVED) {
                            Notification::make()
                                ->title('Peminjaman Disetujui')
                                ->body("Booking #{$record->id} oleh {$record->userName} telah disetujui.")
                                ->success()
                                ->send();

                            return;
                        }
                        if ($result === ApprovalResult::ALREADY_PROCESSED) {
                            Notification::make()
                                ->title('Sudah Diproses')
                                ->body('Pengajuan ini sudah diproses sebelumnya.')
                                ->warning()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title('Jadwal Bentrok')
                            ->body('Aset sudah dipesan pada rentang jam tersebut. Pengajuan ini dilewati.')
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
                            ->placeholder('Berikan alasan mengapa booking ini ditolak.')
                            ->maxLength(500),
                    ])
                    ->action(function (Booking $record, array $data) {
                        app(RejectBookingAction::class)->execute($record, auth()->user(), $data['admin_note']);

                        Notification::make()
                            ->title('Peminjaman Ditolak')
                            ->body("Booking #{$record->id} oleh {$record->userName} telah ditolak.")
                            ->danger()
                            ->send();
                    }),

                Action::make('markReturned')
                    ->label('Tandai Dikembalikan')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pengembalian Aset')
                    ->modalDescription('Pastikan barang fisik telah diterima kembali dalam kondisi baik.')
                    ->visible(fn (Booking $record) => in_array($record->status, [BookingStatus::APPROVED, BookingStatus::OVERDUE], true))
                    ->action(function (Booking $record) {
                        app(MarkBookingReturnedAction::class)->execute($record, auth()->user());

                        Notification::make()
                            ->title('Aset Telah Dikembalikan')
                            ->body("Aset #{$record->asset?->name} telah ditandai selesai dan tersedia kembali.")
                            ->success()
                            ->send();
                    }),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
