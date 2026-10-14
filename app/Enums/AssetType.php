<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AssetType: string implements HasLabel
{
    case ITEM = 'item';
    case ROOM = 'room';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::ITEM => 'Barang',
            self::ROOM => 'Ruangan',
        };
    }
}
