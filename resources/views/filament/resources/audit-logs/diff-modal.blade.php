<div class="space-y-4 text-sm">
    {{-- Info Card --}}
    <div class="grid grid-cols-2 gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl">
        <div>
            <span class="block text-xs font-semibold text-slate-500">Aktor / Pengguna</span>
            <span class="font-bold text-slate-800">{{ $log->user?->name ?? 'Sistem (Otomatis)' }}</span>
            @if ($log->user?->email)
                <span class="block text-xs text-slate-400 font-mono">({{ $log->user->email }})</span>
            @endif
        </div>
        <div>
            <span class="block text-xs font-semibold text-slate-500">Waktu Pencatatan</span>
            <span class="font-semibold text-slate-800">{{ $log->created_at->translatedFormat('d F Y, H:i:s') }}</span>
        </div>
        <div>
            <span class="block text-xs font-semibold text-slate-500">Objek / Model</span>
            <span class="font-mono font-semibold text-slate-700">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</span>
        </div>
        <div>
            <span class="block text-xs font-semibold text-slate-500">Jenis Aksi</span>
            <span class="inline-flex px-2 py-0.5 text-xs font-bold rounded bg-slate-200 text-slate-800 font-mono">{{ $log->action }}</span>
        </div>
    </div>

    {{-- Comparison Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Old Values --}}
        <div class="border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-3.5 py-2 bg-rose-50 border-b border-rose-100 flex items-center justify-between">
                <span class="text-xs font-bold text-rose-800">Nilai Sebelum (Old Values)</span>
                @if (empty($log->old_values))
                    <span class="text-[10px] text-rose-500 font-semibold">(Kosong / Data Baru)</span>
                @endif
            </div>
            <div class="p-3 bg-white max-h-80 overflow-y-auto">
                @if (!empty($log->old_values))
                    <pre class="text-xs font-mono bg-slate-50 p-2.5 rounded-lg border border-slate-100 text-slate-700 whitespace-pre-wrap leading-relaxed">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
                @else
                    <p class="text-xs text-slate-400 italic py-6 text-center">Tidak ada data sebelumnya (aksi pembuatan data baru).</p>
                @endif
            </div>
        </div>
        {{-- New Values --}}
        <div class="border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-3.5 py-2 bg-emerald-50 border-b border-emerald-100 flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-800">Nilai Sesudah (New Values)</span>
                @if (empty($log->new_values))
                    <span class="text-[10px] text-emerald-500 font-semibold">(Data Dihapus)</span>
                @endif
            </div>
            <div class="p-3 bg-white max-h-80 overflow-y-auto">
                @if (!empty($log->new_values))
                    <pre class="text-xs font-mono bg-slate-50 p-2.5 rounded-lg border border-slate-100 text-slate-700 whitespace-pre-wrap leading-relaxed">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
                @else
                    <p class="text-xs text-slate-400 italic py-6 text-center">Data dihapus dari sistem.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Metadata (if any) --}}
    @if (!empty($log->metadata))
        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
            <span class="block text-xs font-bold text-slate-600 mb-1">Metadata Tambahan:</span>
            <pre class="text-xs font-mono text-slate-600 whitespace-pre-wrap">{{ json_encode($log->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        </div>
    @endif
</div>
