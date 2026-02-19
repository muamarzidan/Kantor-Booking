<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation #{{ $booking->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 40px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #f59e0b;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #f59e0b;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .booking-info {
            background: #f3f4f6;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .booking-info h2 {
            margin-top: 0;
            color: #1f2937;
            font-size: 20px;
        }
        .info-row {
            margin: 12px 0;
            display: flex;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
        }
        .info-label {
            font-weight: bold;
            width: 180px;
            color: #4b5563;
        }
        .info-value {
            flex: 1;
            color: #1f2937;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }
        .admin-note {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
        }
        .admin-note h3 {
            margin-top: 0;
            color: #92400e;
            font-size: 16px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }
        .signature-section {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 40%;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SURAT KONFIRMASI PEMINJAMAN</h1>
        <p>Booking ID: #{{ $booking->id }}</p>
        <p>Tanggal Cetak: {{ now()->format('d F Y, H:i') }}</p>
    </div>

    <div class="booking-info">
        <h2>Detail Peminjaman</h2>
        
        <div class="info-row">
            <div class="info-label">Nama Peminjam:</div>
            <div class="info-value">{{ $booking->user->name }}</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Email:</div>
            <div class="info-value">{{ $booking->user->email }}</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Barang/Ruangan:</div>
            <div class="info-value">{{ $booking->asset->name }}</div>
        </div>

        <div class="info-row">
            <div class="info-label">Tipe Aset:</div>
            <div class="info-value">{{ $booking->asset->type->getLabel() }}</div>
        </div>
        
        @if($booking->asset->serial_number)
        <div class="info-row">
            <div class="info-label">Serial Number:</div>
            <div class="info-value">{{ $booking->asset->serial_number }}</div>
        </div>
        @endif
        
        <div class="info-row">
            <div class="info-label">Tanggal Pinjam:</div>
            <div class="info-value">{{ $booking->start_date->format('d F Y, H:i') }}</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Tanggal Kembali:</div>
            <div class="info-value">{{ $booking->end_date->format('d F Y, H:i') }}</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Durasi:</div>
            <div class="info-value">{{ $booking->start_date->diffInDays($booking->end_date) + 1 }} hari</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Keperluan:</div>
            <div class="info-value">{{ $booking->reason }}</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Status:</div>
            <div class="info-value">
                <span class="status-badge status-approved">{{ $booking->status->getLabel() }}</span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Disetujui Pada:</div>
            <div class="info-value">{{ $booking->approved_at?->format('d F Y, H:i') ?? '-' }}</div>
        </div>
    </div>

    @if($booking->admin_note)
    <div class="admin-note">
        <h3>📝 Catatan dari Admin:</h3>
        <p>{{ $booking->admin_note }}</p>
    </div>
    @endif

    <div style="background: #fee2e2; padding: 15px; border-left: 4px solid #dc2626; margin: 20px 0;">
        <h3 style="margin-top: 0; color: #991b1b; font-size: 16px;">⚠️ Ketentuan Peminjaman:</h3>
        <ul style="margin: 10px 0; padding-left: 20px; color: #7f1d1d;">
            <li>Peminjam bertanggung jawab penuh atas aset yang dipinjam</li>
            <li>Harap kembalikan aset dalam kondisi baik dan tepat waktu</li>
            <li>Jika terjadi kerusakan atau kehilangan, peminjam wajib melapor</li>
            <li>Keterlambatan pengembalian dapat mengurangi prioritas peminjaman berikutnya</li>
        </ul>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <p>Peminjam,</p>
            <div class="signature-line">{{ $booking->user->name }}</div>
        </div>
        <div class="signature-box">
            <p>Admin / PIC,</p>
            <div class="signature-line">_____________________</div>
        </div>
    </div>

    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh sistem Kantor Booking</p>
        <p>{{ config('app.name') }} &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>
