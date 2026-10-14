<div x-show="showNoteModal" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
    role="dialog" aria-modal="true" aria-labelledby="note-modal-title"
    @keydown.escape.window="showNoteModal = false"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0">

    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
        @click="showNoteModal = false" aria-hidden="true"></div>

    <div class="relative w-full max-w-md bg-white border border-slate-200 shadow-2xl rounded-2xl overflow-hidden z-10"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-5 border-b border-slate-200">
            <div class="flex items-center gap-2.5">
                <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-brand-50 text-brand border border-brand-100">
                    <x-lucide-message-square class="w-4 h-4" />
                </div>
                <h3 class="text-base font-bold text-slate-900" id="note-modal-title">Catatan dari Admin</h3>
            </div>
            <button type="button" @click="showNoteModal = false"
                class="text-slate-400 transition hover:text-slate-600 focus:outline-none p-1 cursor-pointer" aria-label="Tutup modal">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>
        <!-- Modal Body -->
        <div class="p-6 space-y-4">
            <!-- Asset & Status Info -->
            <div class="p-3.5 border border-slate-200 rounded-xl bg-slate-50 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-500 uppercase">Aset / Ruangan</p>
                    <p class="text-xs font-bold text-slate-900" x-text="noteDetail.asset_name"></p>
                    <p class="text-[11px] text-slate-600 mt-0.5" x-text="noteDetail.date"></p>
                </div>
                <div>
                    <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-lg border"
                        :class="{
                            'bg-rose-50 text-rose-800 border-rose-200': noteDetail.status_color === 'rejected' || noteDetail.status_color === 'overdue',
                            'bg-emerald-50 text-emerald-800 border-emerald-200': noteDetail.status_color === 'approved' || noteDetail.status_color === 'returned',
                            'bg-slate-100 text-slate-700 border-slate-200': noteDetail.status_color === 'pending' || noteDetail.status_color === 'cancelled'
                        }"
                        x-text="noteDetail.status">
                    </span>
                </div>
            </div>

            <!-- Full Note Box -->
            <div>
                <label class="block mb-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                    Pesan Lengkap Admin:
                </label>
                <div class="p-4 text-xs text-slate-800 border border-brand-100 rounded-xl bg-brand-50/40 leading-relaxed whitespace-pre-line font-medium"
                    x-text="noteDetail.note">
                </div>
            </div>
        </div>
        <!-- Modal Footer -->
        <div class="flex justify-end p-4 border-t border-slate-200 bg-slate-50">
            <button type="button" @click="showNoteModal = false"
                class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-2xs cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
