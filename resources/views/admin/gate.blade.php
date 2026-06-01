<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Gate</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-md border shadow-2xl rounded-2xl border-slate-800 bg-slate-900">
            <div class="px-6 py-5 border-b border-slate-800">
                <h1 class="text-lg font-semibold">Admin Access Verification</h1>
                <p class="mt-1 text-sm text-slate-400">Masukkan 8 digit kode untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('admin.gate.verify') }}" class="px-6 py-6 space-y-4">
                @csrf

                <div>
                    <label for="pin" class="block text-sm font-medium text-slate-300">Kode Akses</label>
                    <input id="pin" name="pin" type="password" inputmode="numeric" pattern="[0-9]{8}" maxlength="8"
                        class="w-full px-3 py-2 mt-2 border rounded-lg border-slate-700 bg-slate-950 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Masukkan 8 digit" required autofocus>
                    @error('pin')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">
                    Verifikasi
                </button>
            </form>
        </div>
    </div>
</body>
</html>
