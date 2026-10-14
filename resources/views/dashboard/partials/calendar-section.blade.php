<div id="calendar-section" class="overflow-hidden bg-white border border-slate-200 shadow-sm rounded-2xl">
    <!-- Action Button -->
    <div class="px-6 py-4 border-b border-slate-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 bg-brand-50 text-brand rounded-xl border border-brand-100">
                    <x-lucide-calendar class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Kalender Ketersediaan Aset</h3>
                    <p class="text-xs text-slate-500">Lihat jadwal booking untuk menghindari konflik waktu</p>
                </div>
            </div>
            <button @click="showCalendar = !showCalendar"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white transition rounded-lg bg-brand hover:bg-brand-800 shadow-xs cursor-pointer">
                <span x-text="showCalendar ? 'Tutup' : 'Buka'"></span>
            </button>
        </div>
    </div>
    <!-- Action Button -->
    <div x-show="showCalendar" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2" class="p-6"
        style="display: none;">

        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-4">
            <div class="w-full sm:w-auto">
                <label class="block mb-1.5 text-xs font-bold text-slate-700">Filter per Aset</label>
                <select id="assetFilter"
                    class="cursor-pointer w-full px-3 py-2 text-xs border border-slate-300 rounded-lg sm:w-64 focus:ring-2 focus:ring-brand focus:border-brand bg-white shadow-xs">
                    <option value="">Semua Aset</option>
                </select>
            </div>
            <div class="p-3 border border-brand-100 rounded-xl bg-brand-50/50">
                <div class="flex items-center gap-2">
                    <div class="flex flex-wrap gap-x-4 gap-y-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700">
                            <span class="w-2.5 h-2.5 bg-amber-500 rounded-full"></span>
                            <span>Menunggu Persetujuan</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700">
                            <span class="w-2.5 h-2.5 bg-brand rounded-full"></span>
                            <span>Disetujui</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700">
                            <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full"></span>
                            <span>Sudah Dikembalikan</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700">
                            <span class="w-2.5 h-2.5 bg-rose-600 rounded-full"></span>
                            <span>Terlambat</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div id="calendar" class="bg-white rounded-xl"></div>
    </div>
</div>
