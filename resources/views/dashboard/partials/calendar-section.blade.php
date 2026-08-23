<div class="overflow-hidden bg-white shadow sm:rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 bg-indigo-100 rounded-lg">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Kalender Ketersediaan Aset</h3>
                    <p class="text-sm text-gray-500">Lihat jadwal booking untuk menghindari konflik waktu</p>
                </div>
            </div>
            <button @click="showCalendar = !showCalendar"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition bg-indigo-600 rounded-lg hover:bg-indigo-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                    </path>
                </svg>
                <span x-text="showCalendar ? 'Sembunyikan' : 'Tampilkan'"></span>
            </button>
        </div>
    </div>

    <div x-show="showCalendar" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2" class="p-6"
        style="display: none;">

        <div class="mb-4">
            <label class="block mb-2 text-sm font-medium text-gray-700">Filter per Aset (opsional)</label>
            <select id="assetFilter"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg sm:w-64 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">Semua Aset</option>
            </select>
        </div>

        <div class="p-4 mb-4 border border-blue-200 rounded-lg bg-blue-50">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd"></path>
                </svg>
                <div class="flex-1">
                    <p class="text-sm font-medium text-blue-900">Kode Warna Status</p>
                    <div class="flex flex-wrap gap-3 mt-2">
                        <span class="inline-flex items-center gap-2 text-xs">
                            <span class="w-3 h-3 bg-gray-500 rounded"></span>
                            <span class="text-gray-700">Menunggu Persetujuan</span>
                        </span>
                        <span class="inline-flex items-center gap-2 text-xs">
                            <span class="w-3 h-3 bg-blue-500 rounded"></span>
                            <span class="text-gray-700">Disetujui</span>
                        </span>
                        <span class="inline-flex items-center gap-2 text-xs">
                            <span class="w-3 h-3 bg-green-500 rounded"></span>
                            <span class="text-gray-700">Sudah Dikembalikan</span>
                        </span>
                        <span class="inline-flex items-center gap-2 text-xs">
                            <span class="w-3 h-3 bg-red-600 rounded"></span>
                            <span class="text-gray-700">Terlambat</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div id="calendar" class="bg-white rounded-lg"></div>
    </div>
</div>
