<?php

namespace App\Filament\Resources\Assets\Schemas;

use App\Enums\AssetStatus;
use App\Enums\AssetType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AssetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('assets')
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->maxSize(2048),
                Select::make('type')
                    ->options(AssetType::class)
                    ->required(),
                Select::make('status')
                    ->options(AssetStatus::class)
                    ->default('available')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('serial_number'),
            ]);
    }
}
