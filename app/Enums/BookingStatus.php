<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum BookingStatus: string implements HasColor, HasLabel
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case RETURNED = 'returned';
    case OVERDUE = 'overdue';
    case CANCELLED = 'cancelled';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Persetujuan',
            self::APPROVED => 'Disetujui',
            self::REJECTED => 'Ditolak',
            self::RETURNED => 'Sudah Dikembalikan',
            self::OVERDUE => 'Terlambat',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::APPROVED => 'success',
            self::REJECTED => 'danger',
            self::RETURNED => 'success',
            self::OVERDUE => 'danger',
            self::CANCELLED => 'gray',
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, match ($this) {
            self::PENDING => [self::APPROVED, self::REJECTED, self::CANCELLED],
            self::APPROVED => [self::RETURNED, self::OVERDUE, self::CANCELLED],
            self::OVERDUE => [self::RETURNED],
            default => [],
        }, true);
    }

    /**
     * Return FullCalendar color attributes
     * @return array{backgroundColor: string, borderColor: string, textColor: string}
     */
    public function calendarColor(): array
    {
        return match ($this) {
            self::PENDING => [
                'backgroundColor' => '#fef3c7',
                'borderColor' => '#d97706',
                'textColor' => '#92400e',
            ],
            self::APPROVED => [
                'backgroundColor' => '#e0f2fe',
                'borderColor' => '#0284c7',
                'textColor' => '#0369a1',
            ],
            self::OVERDUE => [
                'backgroundColor' => '#fee2e2',
                'borderColor' => '#dc2626',
                'textColor' => '#991b1b',
            ],
            self::RETURNED => [
                'backgroundColor' => '#dcfce7',
                'borderColor' => '#16a34a',
                'textColor' => '#15803d',
            ],
            default => [
                'backgroundColor' => '#f1f5f9',
                'borderColor' => '#94a3b8',
                'textColor' => '#475569',
            ],
        };
    }
}
