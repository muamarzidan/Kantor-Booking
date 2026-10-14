<div x-show="showModal" x-cloak style="display: none;" class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="modal-title" role="dialog" aria-modal="true" @keydown.escape.window="showModal = false">
    <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        {{-- Backdrop --}}
        <div x-show="showModal" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-xs"
            @click="showModal = false">
        </div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        {{-- Modal Content --}}
        <div x-show="showModal" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white shadow-2xl sm:rounded-2xl sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-200">
            <form action="{{ route('booking.store') }}" method="POST" x-data="{ isSubmitting: false }" @submit="isSubmitting = true">
                @csrf
                <input type="hidden" name="asset_id" x-bind:value="selectedAssetId" required>
                <div class="px-6 pt-6 pb-4 bg-white">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-5">
                        <div class="flex flex-col">
                            <h3 class="text-xl font-bold leading-6 text-slate-900" id="modal-title">
                                Form Peminjaman Aset
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">Tentukan tanggal, jam pemakaian, dan keperluan peminjaman</p>
                        </div>
                        <button type="button" @click="showModal = false"
                            class="text-slate-400 transition hover:text-slate-600 focus:outline-none p-1 cursor-pointer" aria-label="Tutup modal">
                            <x-lucide-x class="w-5 h-5" />
                        </button>
                    </div>
                    <!-- Selected Asset Preview -->
                    <div class="p-3.5 mb-5 border border-brand-100 rounded-xl bg-brand-50/50">
                        <div class="flex items-center gap-3.5">
                            <img :src="selectedAssetImage" :alt="selectedAssetName"
                                class="object-cover w-16 h-16 border border-white rounded-lg shadow-xs bg-slate-100">
                            <div>
                                <p class="text-xs font-semibold text-brand-700 uppercase tracking-wide">Aset Dipilih</p>
                                <p class="text-base font-bold text-slate-900" x-text="selectedAssetName"></p>
                            </div>
                        </div>
                    </div>
                    <!-- Date & Form Fields -->
                    <div class="space-y-4">
                        <!-- Existing Booked Schedule Hint -->
                        <template x-if="selectedAssetBookings && selectedAssetBookings.length > 0">
                            <div class="flex flex-col sm:flex-row justify-between items-center p-3 border border-amber-200 rounded-lg bg-amber-50/80 text-xs">
                                <div class="flex items-center gap-1.5 font-bold text-amber-900">
                                    <x-lucide-alert-triangle class="w-4 h-4 text-amber-600 shrink-0" />
                                    <span>Jadwal yang Sudah Terisi pada Aset Ini:</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="(b, idx) in selectedAssetBookings" :key="idx">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-white border border-amber-300 text-amber-900 font-mono text-[11px] font-medium"
                                            x-text="b.label">
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <!-- Date Pickers + Dedicated Time Pickers -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block mb-1.5 text-xs font-bold text-slate-700">
                                    <span class="flex items-center gap-1.5">
                                        <x-lucide-calendar class="w-3.5 h-3.5 text-slate-500" />
                                        Tanggal Mulai
                                    </span>
                                </label>
                                <input type="date" name="start_date" required
                                    x-model="startDate"
                                    min="{{ now()->format('Y-m-d') }}"
                                    @change="if (!endDate || endDate < startDate) endDate = startDate"
                                    :class="(hasConflict() || hasInvalidTimeRange()) ? 'border-red-400 focus:ring-red-400 focus:border-red-400' : 'border-slate-300 focus:ring-brand focus:border-brand'"
                                    class="block w-full px-3.5 py-2.5 text-sm transition border rounded-lg shadow-2xs focus:ring-2 focus:outline-none">
                            </div>
                            <div>
                                <label class="block mb-1.5 text-xs font-bold text-slate-700">
                                    <span class="flex items-center gap-1.5">
                                        <x-lucide-calendar class="w-3.5 h-3.5 text-slate-500" />
                                        Tanggal Selesai
                                    </span>
                                </label>
                                <input type="date" name="end_date" required
                                    x-model="endDate"
                                    :min="startDate || '{{ now()->format('Y-m-d') }}'"
                                    :class="(hasConflict() || hasInvalidTimeRange()) ? 'border-red-400 focus:ring-red-400 focus:border-red-400' : 'border-slate-300 focus:ring-brand focus:border-brand'"
                                    class="block w-full px-3.5 py-2.5 text-sm transition border rounded-lg shadow-2xs focus:ring-2 focus:outline-none">
                            </div>
                        </div>
                        <!-- Time Pickers (Start Time & End Time) -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block mb-1.5 text-xs font-bold text-slate-700">
                                    <span class="flex items-center gap-1.5">
                                        <x-lucide-clock class="w-3.5 h-3.5 text-slate-500" />
                                        Jam Mulai
                                    </span>
                                </label>
                                <input type="time" name="start_time" required
                                    x-model="startTime"
                                    :class="(hasConflict() || hasInvalidTimeRange()) ? 'border-red-400 focus:ring-red-400 focus:border-red-400' : 'border-slate-300 focus:ring-brand focus:border-brand'"
                                    class="block w-full px-3.5 py-2.5 text-sm transition border rounded-lg shadow-2xs focus:ring-2 focus:outline-none">
                            </div>
                            <div>
                                <label class="block mb-1.5 text-xs font-bold text-slate-700">
                                    <span class="flex items-center gap-1.5">
                                        <x-lucide-clock class="w-3.5 h-3.5 text-slate-500" />
                                        Jam Selesai
                                    </span>
                                </label>
                                <input type="time" name="end_time" required
                                    x-model="endTime"
                                    :class="(hasConflict() || hasInvalidTimeRange()) ? 'border-red-400 focus:ring-red-400 focus:border-red-400' : 'border-slate-300 focus:ring-brand focus:border-brand'"
                                    class="block w-full px-3.5 py-2.5 text-sm transition border rounded-lg shadow-2xs focus:ring-2 focus:outline-none">
                            </div>
                        </div>
                        <!-- Live Invalid Time Alert -->
                        <div x-show="hasInvalidTimeRange()"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="p-3.5 border border-rose-200 rounded-xl bg-rose-50 text-xs text-rose-800 flex items-start gap-2.5">
                            <x-lucide-alert-circle class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                            <div>
                                <p class="font-bold text-rose-900">Jam Pemakaian Tidak Valid!</p>
                                <p class="mt-0.5 leading-relaxed">
                                    Pada tanggal yang sama, jam selesai (<strong x-text="endTime"></strong>) harus lebih akhir dari jam mulai (<strong x-text="startTime"></strong>). Silakan sesuaikan kembali jam yang dipilih.
                                </p>
                            </div>
                        </div>
                        <!-- Live Conflict Warning Alert -->
                        <div x-show="hasConflict()"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="p-3.5 border border-red-200 rounded-xl bg-red-50 text-xs text-red-800 flex items-start gap-2.5">
                            <x-lucide-alert-triangle class="w-5 h-5 text-red-600 shrink-0 mt-0.5" />
                            <div>
                                <p class="font-bold text-red-900">Jadwal Bentrok Terdeteksi!</p>
                                <p class="mt-0.5 leading-relaxed">
                                    Waktu peminjaman yang Anda pilih bertabrakan dengan jadwal yang sudah ada (<strong x-text="getConflictingRange()"></strong>). Pilih jam atau tanggal lain.
                                </p>
                            </div>
                        </div>
                        <!-- Live Duration Calculation -->
                        <div x-show="startDate && !hasConflict() && !hasInvalidTimeRange()"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="flex items-center justify-between p-3 border border-brand-200 rounded-lg bg-brand-50/70">
                            <div class="flex items-center gap-2 text-xs font-semibold text-brand-900">
                                <x-lucide-calendar-days class="w-4 h-4 text-brand-700" />
                                <span>Estimasi Rentang Pemakaian:</span>
                            </div>
                            <span class="px-2.5 py-0.5 text-xs font-bold text-brand bg-white border border-brand-200 rounded-md shadow-2xs"
                                x-text="`${startDate} (${startTime}) s/d ${endDate || startDate} (${endTime})`">
                            </span>
                        </div>
                        <!-- Reason Field -->
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-700">
                                <span class="flex items-center gap-1.5">
                                    <x-lucide-file-text class="w-3.5 h-3.5 text-slate-500" />
                                    Alasan / Keperluan Peminjaman
                                </span>
                            </label>
                            <textarea name="reason" rows="3" required
                                class="block w-full px-3.5 py-2.5 text-sm transition border border-slate-300 rounded-lg shadow-2xs focus:ring-2 focus:ring-brand focus:border-brand focus:outline-none"
                                placeholder="Jelaskan secara ringkas keperluan penggunaan aset ini..."></textarea>
                            <p class="mt-1 text-[11px] text-slate-500">Deskripsikan keperluan secara jelas untuk memudahkan persetujuan admin.</p>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="flex items-center justify-end gap-2.5 px-6 py-4 bg-slate-50 border-t border-slate-200 sm:rounded-b-2xl">
                    <button type="button" @click="showModal = false" :disabled="isSubmitting"
                        class="px-4 py-2 text-xs font-semibold text-slate-700 transition bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none shadow-2xs cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" :disabled="isSubmitting || hasConflict() || hasInvalidTimeRange()"
                        :class="(hasConflict() || hasInvalidTimeRange()) ? 'bg-slate-400 cursor-not-allowed opacity-60' : 'bg-brand hover:bg-brand-800 shadow-xs cursor-pointer'"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2 text-xs font-semibold text-white transition rounded-lg focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!isSubmitting" class="flex items-center gap-1.5">
                            <span>Kirim Pengajuan</span>
                            <x-lucide-send class="w-3.5 h-3.5" />
                        </span>
                        <span x-show="isSubmitting" class="flex items-center gap-1.5">
                            <x-lucide-loader-2 class="w-3.5 h-3.5 animate-spin" />
                            <span>Memproses...</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
