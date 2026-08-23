<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum AssetStatus: string implements HasLabel, HasColor
{
    case AVAILABLE = 'available';
    case BORROWED = 'borrowed';
    case MAINTENANCE = 'maintenance';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::AVAILABLE => 'Tersedia',
            self::BORROWED => 'Sedang Dipinjam',
            self::MAINTENANCE => 'Perbaikan',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::AVAILABLE => 'success',
            self::BORROWED => 'warning',
            self::MAINTENANCE => 'danger',
        };
    }
}