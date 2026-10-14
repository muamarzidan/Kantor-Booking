<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Bukti Peminjaman #{{ $booking->id }}</title>
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #000000;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000000;
            padding-bottom: 8px;
            margin-bottom: 16px;
        }
        .header h1 {
            font-size: 15px;
            font-weight: bold;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header h2 {
            font-size: 12px;
            font-weight: normal;
            margin: 0 0 6px 0;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 12px;
            font-size: 10px;
        }
        .meta-table td {
            padding: 2px 0;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 14px 0 6px 0;
            border-left: 3px solid #000000;
            padding-left: 6px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #000000;
            padding: 5px 8px;
            vertical-align: top;
            font-size: 10.5px;
        }
        table.data-table th {
            background-color: #f2f2f2;
            text-align: left;
            width: 32%;
            font-weight: bold;
        }
        .verification-table {
            width: 100%;
            border: 1px solid #000000;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .verification-table td {
            padding: 8px;
            vertical-align: middle;
            font-size: 10px;
        }
        .terms-box {
            border: 1px solid #000000;
            padding: 8px 10px;
            margin-bottom: 14px;
            background-color: #fafafa;
        }
        .terms-box ol {
            margin: 4px 0 0 0;
            padding-left: 16px;
            font-size: 10px;
            line-height: 1.4;
        }
        .footer {
            margin-top: 24px;
            border-top: 1px solid #000000;
            padding-top: 6px;
            text-align: center;
            font-size: 9px;
            color: #444444;
        }
    </style>
</head>
<body>
    <!-- Kop / Dokumen Header -->
    <div class="header">
        <h1>SURAT BUKTI PEMINJAMAN ASET KANTOR</h1>
        <h2>Sistem Informasi Manajemen Logistik &amp; Aset &bull; {{ config('app.name', 'Kantorlog') }}</h2>
    </div>

    <!-- Metadata Dokumen -->
    <table class="meta-table">
        <tr>
            <td style="width: 50%;"><strong>No. Referensi:</strong> KTR-{{ str_pad((string)$booking->id, 6, '0', STR_PAD_LEFT) }}</td>
            <td style="width: 50%; text-align: right;"><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
    </table>

    <!-- Rincian Peminjaman -->
    <div class="section-title">I. Rincian Peminjaman Aset</div>
    <table class="data-table">
        <tr>
            <th>Nama Peminjam</th>
            <td>{{ $booking->user?->name ?? 'User' }}</td>
        </tr>
        <tr>
            <th>Email Peminjam</th>
            <td>{{ $booking->user?->email ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nama Barang / Aset</th>
            <td><strong>{{ $booking->asset?->name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <th>Kategori / Tipe Aset</th>
            <td>{{ $booking->asset?->type?->getLabel() ?? '-' }}</td>
        </tr>
        @if($booking->asset?->serial_number)
        <tr>
            <th>Nomor Seri / Kode Inventaris</th>
            <td>{{ $booking->asset->serial_number }}</td>
        </tr>
        @endif
        <tr>
            <th>Waktu Mulai Peminjaman</th>
            <td>{{ $booking->start_date->format('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <th>Waktu Selesai Peminjaman</th>
            <td>{{ $booking->end_date->format('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <th>Keperluan / Alasan</th>
            <td>{{ $booking->reason }}</td>
        </tr>
        <tr>
            <th>Status Peminjaman</th>
            <td><strong>{{ strtoupper($booking->status->getLabel()) }}</strong></td>
        </tr>
        <tr>
            <th>Tanggal Disetujui</th>
            <td>{{ $booking->approved_at?->format('d F Y, H:i') ? $booking->approved_at->format('d F Y, H:i') . ' WIB' : '-' }}</td>
        </tr>
        @if($booking->returned_at)
        <tr>
            <th>Tanggal Dikembalikan</th>
            <td>{{ $booking->returned_at->format('d F Y, H:i') }} WIB</td>
        </tr>
        @endif
        @if($booking->admin_note)
        <tr>
            <th>Catatan Petugas / Admin</th>
            <td>{{ $booking->admin_note }}</td>
        </tr>
        @endif
    </table>

    <!-- Verifikasi Digital QR Code -->
    @if(isset($qrCode))
    <div class="section-title">II. Verifikasi Keaslian Dokumen Digital</div>
    <table class="verification-table">
        <tr>
            <td style="width: 80px; text-align: center; border-right: 1px solid #000000;">
                <img src="{{ $qrCode }}" alt="QR Code" width="75" height="75" style="display: block; margin: 0 auto;" />
            </td>
            <td style="padding-left: 12px;">
                <div style="font-weight: bold; margin-bottom: 2px;">STATUS: DOKUMEN RESMI TERVERIFIKASI</div>
                <div style="color: #222222; margin-bottom: 4px;">
                    Dokumen ini sah dan tercatat pada database sistem {{ config('app.name', 'Kantorlog') }}. Pindai QR Code di samping untuk melihat status dan integritas berkas secara online.
                </div>
                <div style="font-family: monospace; font-size: 8.5px; color: #111111;">
                    {{ $verificationUrl ?? route('booking.verify', $booking) }}
                </div>
            </td>
        </tr>
    </table>
    @endif

    <!-- Ketentuan -->
    <div class="section-title">{{ isset($qrCode) ? 'III.' : 'II.' }} Ketentuan Peminjaman &amp; Penggunaan Aset</div>
    <div class="terms-box">
        <ol>
            <li>Peminjam wajib menjaga kondisi, fungsi, kebersihan, dan keamanan aset selama masa peminjaman.</li>
            <li>Aset wajib diserahkan kembali kepada petugas paling lambat pada waktu selesai yang tercantum pada surat ini.</li>
            <li>Segala bentuk kehilangan, keterlambatan pengembalian, atau kerusakan menjadi tanggung jawab peminjam sesuai regulasi kantor.</li>
        </ol>
    </div>

    <!-- Footer Dokumen -->
    <div class="footer">
        Surat bukti ini dihasilkan otomatis oleh Sistem Kantorlog.
    </div>
</body>
</html>
