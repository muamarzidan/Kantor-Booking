<div x-show="showCancelModal" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
    role="dialog" aria-modal="true" aria-labelledby="cancel-modal-title"
    @keydown.escape.window="showCancelModal = false"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0">

    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
        @click="showCancelModal = false" aria-hidden="true"></div>

    <div class="relative w-full max-w-md bg-white border border-slate-200 shadow-2xl rounded-2xl overflow-hidden z-10"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95">
        <form :action="cancelFormAction" method="POST">
            @csrf
            <!-- Modal Header & Body -->
            <div class="p-6 pb-4">
                <div class="flex items-start gap-4">
                    <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-red-50 text-red-600 border border-red-100 shrink-0">
                        <x-lucide-alert-triangle class="w-6 h-6" />
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 leading-snug" id="cancel-modal-title">
                            Batalkan Pengajuan Peminjaman?
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            Pengajuan peminjaman untuk aset ini akan dibatalkan dari antrean persetujuan.
                        </p>
                    </div>
                </div>
                <!-- Booking Info Card -->
                <div class="p-3.5 mt-4 border border-slate-200 rounded-xl bg-slate-50 space-y-1.5">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500">Aset:</span>
                        <span class="font-bold text-slate-900" x-text="cancelAssetName"></span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500">Jadwal:</span>
                        <span class="font-medium text-slate-800 font-mono text-[11px]" x-text="cancelBookingDate"></span>
                    </div>
                </div>
                <!-- Optional Cancellation Reason -->
                <div class="mt-4">
                    <label for="cancellation_reason" class="block text-xs font-semibold text-slate-700 mb-1">
                        Alasan Pembatalan <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <textarea id="cancellation_reason" name="cancellation_reason" rows="2"
                        placeholder="Contoh: Jadwal diundur atau agenda dibatalkan..."
                        class="w-full text-xs rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500 shadow-2xs placeholder:text-slate-400 resize-none"></textarea>
                </div>
            </div>

            <!-- Modal Actions -->
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
                <button type="button" @click="showCancelModal = false"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-2xs cursor-pointer">
                    Tutup / Kembali
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-red-600 rounded-lg hover:bg-red-700 transition shadow-xs cursor-pointer">
                    <x-lucide-x class="w-3.5 h-3.5" />
                    <span>Ya, Batalkan</span>
                </button>
            </div>
        </form>
    </div>
</div>
