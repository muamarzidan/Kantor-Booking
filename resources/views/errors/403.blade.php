<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak | Kantorlog</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-mono-code {
            font-family: 'JetBrains Mono', monospace;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex flex-col justify-center items-center p-4">
    <!-- Logo -->
    <div class="flex items-baseline gap-1 mb-6">
        <span class="text-3xl font-bold tracking-tight text-brand">Kantor<span class="text-primary">log</span></span>
        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider font-mono-code">App</span>
    </div>

    <!-- Error Card -->
    <div class="w-full max-w-md bg-white border border-slate-200 shadow-xl rounded-2xl overflow-hidden text-center p-8">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center">
            <x-lucide-shield-alert class="w-8 h-8" />
        </div>

        <span class="inline-block px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-rose-700 bg-rose-100 rounded-full font-mono mb-2">
            Error 403 &bull; Forbidden
        </span>

        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">
            Akses Ditolak
        </h1>

        <p class="mt-2 text-xs text-slate-600 leading-relaxed">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki izin yang diperlukan untuk mengakses halaman ini.' }}
        </p>

        <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row gap-2.5 justify-center">
            <a href="{{ url('/') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-xs font-bold text-white transition rounded-xl bg-brand hover:bg-slate-800 shadow-xs cursor-pointer">
                <x-lucide-arrow-left class="w-4 h-4" />
                <span>Kembali ke Beranda</span>
            </a>
            @if(url()->previous() && url()->previous() !== url()->current())
                <a href="{{ url()->previous() }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition cursor-pointer">
                    Halaman Sebelumnya
                </a>
            @endif
        </div>
    </div>

    <!-- Footer -->
    <p class="mt-6 text-[11px] text-slate-400 text-center font-medium">
        &copy; {{ date('Y') }} Kantorlog App &bull; Sistem Manajemen Peminjaman Aset Kantor
    </p>
</body>
</html>
