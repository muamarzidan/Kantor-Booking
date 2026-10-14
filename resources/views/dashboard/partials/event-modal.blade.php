<div x-show="showEventModal" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
    role="dialog" aria-modal="true" aria-labelledby="event-modal-title"
    @keydown.escape.window="showEventModal = false"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0">

    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
        @click="showEventModal = false" aria-hidden="true"></div>

    <div class="relative w-full max-w-md bg-white border border-slate-200 shadow-2xl rounded-2xl overflow-hidden z-10"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-5 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900" id="event-modal-title">Detail Jadwal Booking</h3>
            <button type="button" @click="showEventModal = false"
                class="text-slate-400 transition hover:text-slate-600 focus:outline-none p-1 cursor-pointer" aria-label="Tutup modal">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>
        <!-- Modal Body -->
        <div class="p-6 space-y-4">
            <div>
                <h4 class="text-lg font-bold text-slate-900" x-text="eventDetail.asset_name"></h4>
                <p class="text-xs text-slate-500">Rincian reservasi aset pada kalender kantor</p>
            </div>
            <div class="space-y-2.5">
                <!-- Peminjam -->
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-brand-50 text-brand border border-brand-100 shrink-0">
                        <x-lucide-user class="w-4 h-4" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">Peminjam</p>
                        <p class="text-xs font-bold text-slate-900" x-text="eventDetail.user_name"></p>
                    </div>
                </div>
                <!-- Periode Tanggal & Jam -->
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-brand-50 text-brand border border-brand-100 shrink-0">
                        <x-lucide-calendar class="w-4 h-4" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">Periode Jadwal</p>
                        <p class="text-xs font-bold text-slate-900" x-text="eventDetail.date_range"></p>
                    </div>
                </div>
                <!-- Status -->
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-brand-50 text-brand border border-brand-100 shrink-0">
                        <x-lucide-check-circle-2 class="w-4 h-4" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">Status</p>
                        <p class="text-xs font-bold text-slate-900" x-text="eventDetail.status"></p>
                    </div>
                </div>
                <!-- Keperluan -->
                <div x-show="eventDetail.reason" class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-brand-50 text-brand border border-brand-100 shrink-0 mt-0.5">
                        <x-lucide-file-text class="w-4 h-4" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">Keperluan</p>
                        <p class="text-xs text-slate-800 leading-relaxed mt-0.5" x-text="eventDetail.reason"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex justify-end p-4 border-t border-slate-200 bg-slate-50">
            <button type="button" @click="showEventModal = false"
                class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-2xs cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
