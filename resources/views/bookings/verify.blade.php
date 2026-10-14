<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Surat Peminjaman #{{ $booking->id }} - {{ config('app.name', 'Kantorlog') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen py-10 px-4 sm:px-6 lg:px-8 flex flex-col justify-center items-center">
    <div class="max-w-xl w-full">
        <!-- Logo & Header -->
        <div class="flex gap-1 justify-center mb-5">
            <span class="text-2xl font-bold tracking-tight text-brand">Kantor<span class="text-primary">log</span></span>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider font-mono-code">App</span>
        </div>

        <!-- Verification Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
            @php
                $status = $booking->status;
                $isApproved = in_array($status, [\App\Enums\BookingStatus::APPROVED, \App\Enums\BookingStatus::RETURNED], true);
                $isPending = $status === \App\Enums\BookingStatus::PENDING;
                $isOverdue = $status === \App\Enums\BookingStatus::OVERDUE;
                $isInactive = in_array($status, [\App\Enums\BookingStatus::REJECTED, \App\Enums\BookingStatus::CANCELLED], true);
            @endphp
            <!-- Status -->
            @if($isApproved)
                <div class="bg-emerald-500/10 border-b border-emerald-500/20 p-4 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
                        <x-lucide-check class="w-4 h-4" />
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-emerald-800 uppercase tracking-wider">Status Keabsahan</div>
                        <div class="text-[11px] font-bold text-emerald-950">DOKUMEN RESMI DAN TERVALIDASI</div>
                    </div>
                </div>
            @elseif($isPending)
                <div class="bg-amber-500/10 border-b border-amber-500/20 p-4 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center shrink-0">
                        <x-lucide-clock class="w-4 h-4" />
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-amber-800 uppercase tracking-wider">Status Keabsahan</div>
                        <div class="text-[11px] font-bold text-amber-950">MENUNGGU PERSETUJUAN ADMIN</div>
                    </div>
                </div>
            @elseif($isOverdue)
                <div class="bg-rose-500/10 border-b border-rose-500/20 p-4 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0">
                        <x-lucide-alert-triangle class="w-4 h-4" />
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-rose-800 uppercase tracking-wider">Status Keabsahan</div>
                        <div class="text-[11px] font-bold text-rose-950">MELEBIHI TENGGAT WAKTU (OVERDUE)</div>
                    </div>
                </div>
            @else
                <div class="bg-slate-500/10 border-b border-slate-500/20 p-4 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-slate-500 text-white flex items-center justify-center shrink-0">
                        <x-lucide-x class="w-4 h-4" />
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-slate-700 uppercase tracking-wider">Status Keabsahan</div>
                        <div class="text-[11px] font-bold text-slate-900">DOKUMEN TIDAK BERLAKU ({{ strtoupper($status->getLabel()) }})</div>
                    </div>
                </div>
            @endif
            <!-- Main Content -->
            <div class="p-6 sm:p-6 space-y-4">
                <!-- Reference Badge -->
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-200">
                    <div>
                        <span class="text-xs text-slate-500 font-medium">Nomor Referensi</span>
                        <div class="text-lg font-mono font-bold text-slate-900">
                            KTR-{{ str_pad((string)$booking->id, 6, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-500 font-medium">Status Peminjaman</span>
                        <div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $isApproved ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $isPending ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ $isOverdue ? 'bg-rose-100 text-rose-800' : '' }}
                                {{ $isInactive ? 'bg-slate-100 text-slate-800' : '' }}">
                                {{ $booking->status->getLabel() }}
                            </span>
                        </div>
                    </div>
                </div>
                <!-- Info Table -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Nama Peminjam</span>
                        <p class="font-semibold text-slate-900">{{ $booking->user?->name ?? 'Pengguna' }}</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Email Peminjam</span>
                        <p class="font-semibold text-slate-900">{{ $booking->user?->email ?? '-' }}</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Nama Aset</span>
                        <p class="font-semibold text-slate-900">{{ $booking->asset?->name ?? '-' }}</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Tipe Aset</span>
                        <p class="font-semibold text-slate-900">{{ $booking->asset?->type?->getLabel() ?? '-' }}</p>
                    </div>
                    @if($booking->asset?->serial_number)
                    <div class="space-y-1 sm:col-span-2">
                        <span class="text-xs text-slate-500 font-medium">Nomor Seri / Serial</span>
                        <p class="font-mono text-xs text-slate-800 bg-slate-100 px-2 py-1 rounded inline-block">{{ $booking->asset->serial_number }}</p>
                    </div>
                    @endif
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Waktu Mulai</span>
                        <p class="font-medium text-slate-900">{{ $booking->start_date->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Waktu Selesai</span>
                        <p class="font-medium text-slate-900">{{ $booking->end_date->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    <div class="space-y-1 sm:col-span-2">
                        <span class="text-xs text-slate-500 font-medium">Keperluan</span>
                        <p class="text-slate-700 bg-slate-50 p-3 rounded-lg border border-slate-100">{{ $booking->reason }}</p>
                    </div>
                    @if($booking->approved_at)
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Disetujui Pada</span>
                        <p class="text-slate-800">{{ $booking->approved_at->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    @endif
                    @if($booking->returned_at)
                    <div class="space-y-1">
                        <span class="text-xs text-slate-500 font-medium">Dikembalikan Pada</span>
                        <p class="text-slate-800">{{ $booking->returned_at->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    @endif
                </div>
                @if($booking->admin_note)
                <div class="p-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900">
                    <span class="font-semibold block mb-0.5">Catatan Administrator:</span>
                    {{ $booking->admin_note }}
                </div>
                @endif
            </div>
        </div>

        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-sky-600 hover:text-sky-700 transition">
                <x-lucide-arrow-left class="w-4 h-4" />
                Kembali ke Beranda Kantorlog
            </a>
        </div>
    </div>
</body>
</html>
