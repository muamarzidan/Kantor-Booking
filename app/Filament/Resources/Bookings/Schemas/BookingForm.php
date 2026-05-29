<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Peminjam')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('asset_id')
                    ->relationship('asset', 'name')
                    ->label('Barang')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->helperText('Pastikan aset tersedia sebelum dipinjam.')
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if ($state && $get('start_date') && $get('end_date')) {
                            $conflict = Booking::where('asset_id', $state)
                                ->whereIn('status', ['pending', 'approved'])
                                ->when($get('id'), fn($q, $id) => $q->where('id', '!=', $id))
                                ->where(function ($query) use ($get) {
                                    $start = $get('start_date');
                                    $end = $get('end_date');
                                    $query->where('start_date', '<=', $end)
                                          ->where('end_date', '>=', $start);
                                })->exists();
                            
                            if ($conflict) {
                                $set('asset_id', null);
                                \Filament\Notifications\Notification::make()
                                    ->title('Konflik Booking')
                                    ->body('Aset ini sudah dibooking pada rentang waktu tersebut. Pilih aset lain atau ubah tanggal.')
                                    ->danger()
                                    ->send();
                            }
                        }
                    }),
                DateTimePicker::make('start_date')
                    ->label('Mulai Pinjam')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if ($state && $get('asset_id') && $get('end_date')) {
                            $conflict = Booking::where('asset_id', $get('asset_id'))
                                ->whereIn('status', ['pending', 'approved'])
                                ->when($get('id'), fn($q, $id) => $q->where('id', '!=', $id))
                                ->where(function ($query) use ($state, $get) {
                                    $query->where('start_date', '<=', $get('end_date'))
                                          ->where('end_date', '>=', $state);
                                })->exists();
                            
                            if ($conflict) {
                                $set('asset_id', null);
                                \Filament\Notifications\Notification::make()
                                    ->title('Konflik Booking')
                                    ->body('Aset ini sudah dibooking pada rentang waktu tersebut.')
                                    ->danger()
                                    ->send();
                            }
                        }
                    }),
                DateTimePicker::make('end_date')
                    ->label('Selesai Pinjam')
                    ->required()
                    ->afterOrEqual('start_date')
                    ->helperText('Tanggal kembali harus sama atau setelah tanggal pinjam.')
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if ($state && $get('asset_id') && $get('start_date')) {
                            $conflict = Booking::where('asset_id', $get('asset_id'))
                                ->whereIn('status', ['pending', 'approved'])
                                ->when($get('id'), fn($q, $id) => $q->where('id', '!=', $id))
                                ->where(function ($query) use ($state, $get) {
                                    $query->where('start_date', '<=', $state)
                                          ->where('end_date', '>=', $get('start_date'));
                                })->exists();
                            
                            if ($conflict) {
                                $set('asset_id', null);
                                \Filament\Notifications\Notification::make()
                                    ->title('Konflik Booking')
                                    ->body('Aset ini sudah dibooking pada rentang waktu tersebut.')
                                    ->danger()
                                    ->send();
                            }
                        }
                    }),
                Select::make('status')
                    ->options(BookingStatus::class)
                    ->default('pending')
                    ->required(),
                Textarea::make('reason')
                    ->label('Keperluan')
                    ->columnSpanFull(),
                Textarea::make('admin_note')
                    ->label('Catatan Admin')
                    ->placeholder('Catatan untuk peminjam (ditampilkan di dashboard user)')
                    ->columnSpanFull()
                    ->maxLength(500),
            ]);
    }
}