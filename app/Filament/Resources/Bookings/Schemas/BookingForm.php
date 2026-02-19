<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Enums\BookingStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema; // TETAP PAKAI INI (V5)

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
                    ->helperText('Pastikan aset tersedia sebelum dipinjam.'),
                DateTimePicker::make('start_date')
                    ->label('Mulai Pinjam')
                    ->required(),
                DateTimePicker::make('end_date')
                    ->label('Selesai Pinjam')
                    ->required()
                    ->afterOrEqual('start_date')
                    ->helperText('Tanggal kembali harus sama atau setelah tanggal pinjam.'),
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