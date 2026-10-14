<?php

declare(strict_types=1);

namespace App\Filament\Resources\AuditLogs\Tables;

use App\Models\AuditLog;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i:s')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Aktor')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Sistem Otomatis'),

                TextColumn::make('action')
                    ->label('Aksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'booking.created', 'asset.created', 'user.created' => 'success',
                        'booking.status_changed', 'booking.updated', 'asset.updated' => 'warning',
                        'booking.cancelled' => 'gray',
                        'booking.deleted', 'asset.deleted', 'user.deleted' => 'danger',
                        default => 'info',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('auditable_type')
                    ->label('Model')
                    ->formatStateUsing(fn (?string $state): string => $state ? class_basename($state) : '—')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('auditable_id')
                    ->label('ID Record')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('action')
                    ->label('Filter Aksi')
                    ->options([
                        'booking.created' => 'Booking Dibuat',
                        'booking.status_changed' => 'Status Booking Berubah',
                        'booking.cancelled' => 'Booking Dibatalkan',
                        'booking.deleted' => 'Booking Dihapus',
                        'asset.created' => 'Aset Ditambahkan',
                        'asset.updated' => 'Aset Diperbarui',
                        'asset.deleted' => 'Aset Dihapus',
                        'user.created' => 'User Dibuat',
                        'user.deleted' => 'User Dihapus',
                    ]),

                SelectFilter::make('auditable_type')
                    ->label('Filter Model')
                    ->options([
                        'App\Models\Booking' => 'Booking',
                        'App\Models\Asset' => 'Asset',
                        'App\Models\User' => 'User',
                    ]),
            ])
            ->recordActions([
                Action::make('viewDetails')
                    ->label('Detail Perubahan')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading(fn (AuditLog $record): string => "Detail Audit Log #{$record->id} — {$record->action}")
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(fn (AuditLog $record) => view('filament.resources.audit-logs.diff-modal', ['log' => $record])),
            ]);
    }
}
