<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Admin - KantorLog</title>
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
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex flex-col justify-center items-center gap-4">
    <!-- Header Logo -->
    <div class="flex gap-1">
        <span class="text-4xl font-bold tracking-tight text-brand">Kantor<span class="text-primary">log</span></span>
        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider font-mono-code">App</span>
    </div> 
    
    <!-- Main Content -->
    <div class="flex items-center justify-center">
        <div class="w-full max-w-md bg-white border border-slate-200 shadow-xl rounded-2xl overflow-hidden p-6">
            <!-- Header -->
            <div class="bg-white text-center mb-8">
                <h1 class="text-xl font-bold tracking-tight text-slate-900">
                    Akses Gate Admin
                </h1>
                <p class="mt-1 text-xs text-slate-500">
                    Masukkan 8 digit kode otorisasi PIN untuk membuka dashboard admin
                </p>
            </div>
            @if (session('error'))
                <div class="mx-6 mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-medium flex items-center gap-2.5 shadow-2xs">
                    <x-lucide-alert-circle class="w-4 h-4 shrink-0 text-rose-600" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            <!-- PIN Form -->
            <form method="POST" action="{{ route('admin.gate.verify') }}">
                @csrf
                <div>
                    <div class="relative">
                        <input id="pin" name="pin" type="password" inputmode="numeric" pattern="[0-9]{8}" maxlength="8"
                            class="w-full px-4 py-3 text-center tracking-[0.5em] text-lg font-bold border border-slate-300 rounded-xl bg-slate-50 text-slate-900 focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand/20 transition outline-none"
                            placeholder="••••••••" required autofocus>
                    </div>
                    @error('pin')
                        <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Action Button - Submit -->
                <button type="submit"
                    class="w-full py-3 px-4 mt-8 text-xs font-bold tracking-wide uppercase text-white transition rounded-xl bg-brand hover:bg-brand-800 shadow-sm cursor-pointer">
                    Verifikasi
                </button>
            </form>
        </div>
    </div>
</body>
</html>
