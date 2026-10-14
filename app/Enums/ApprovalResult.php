<?php

declare(strict_types=1);

namespace App\Enums;

enum ApprovalResult: string
{
    case APPROVED = 'approved';
    case CONFLICT = 'conflict';
    case ALREADY_PROCESSED = 'already_processed';

    public function getLabel(): string
    {
        return match ($this) {
            self::APPROVED => 'Peminjaman berhasil disetujui.',
            self::CONFLICT => 'Gagal: Jadwal bentrok dengan peminjaman lain.',
            self::ALREADY_PROCESSED => 'Pengajuan sudah diproses sebelumnya.',
        };
    }
}
