<div x-show="showEventModal" x-cloak @click.away="showEventModal = false"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
    style="background-color: rgba(0, 0, 0, 0.5);"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0">
    <div @click.stop class="relative w-full max-w-md bg-white shadow-2xl rounded-xl"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95">

        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Detail Booking</h3>
            <button @click="showEventModal = false"
                class="text-gray-400 transition hover:text-gray-600 focus:outline-none">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <!-- Modal Body -->
        <div class="p-6 space-y-4">
            <div>
                <h4 class="mb-1 text-xl font-bold text-gray-900" x-text="eventDetail.asset_name"></h4>
                <p class="text-sm text-gray-500">Informasi lengkap peminjaman aset</p>
            </div>
            <div class="space-y-3">
                <!-- Peminjam -->
                <div class="flex items-start gap-3 p-3 rounded-lg bg-gray-50">
                    <div class="flex items-center justify-center w-10 h-10 bg-indigo-100 rounded-lg shrink-0">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-gray-500 uppercase">Peminjam</p>
                        <p class="text-sm font-semibold text-gray-900" x-text="eventDetail.user_name"></p>
                    </div>
                </div>
                <!-- Periode Tanggal -->
                <div class="flex items-start gap-3 p-3 rounded-lg bg-gray-50">
                    <div class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-lg shrink-0">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-gray-500 uppercase">Periode Peminjaman</p>
                        <p class="text-sm font-semibold text-gray-900" x-text="eventDetail.date_range"></p>
                    </div>
                </div>
                <!-- Status -->
                <div class="flex items-start gap-3 p-3 rounded-lg bg-gray-50">
                    <div class="flex items-center justify-center w-10 h-10 bg-green-100 rounded-lg shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-gray-500 uppercase">Status</p>
                        <p class="text-sm font-semibold" x-text="eventDetail.status"
                            :class="{
                                'text-gray-600': eventDetail.status === 'Menunggu Persetujuan' || eventDetail.status === 'Dibatalkan',
                                'text-blue-600': eventDetail.status === 'Disetujui',
                                'text-green-600': eventDetail.status === 'Sudah Dikembalikan',
                                'text-red-600': eventDetail.status === 'Ditolak' || eventDetail.status === 'Terlambat'
                            }">
                        </p>
                    </div>
                </div>
                <!-- Keperluan -->
                <div x-show="eventDetail.reason" class="flex items-start gap-3 p-3 rounded-lg bg-gray-50">
                    <div class="flex items-center justify-center w-10 h-10 bg-purple-100 rounded-lg shrink-0">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-gray-500 uppercase">Keperluan</p>
                        <p class="text-sm text-gray-900" x-text="eventDetail.reason"></p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Footer -->
        <div class="flex justify-end gap-3 p-6 border-t border-gray-200 bg-gray-50">
            <button @click="showEventModal = false"
                class="px-4 py-2 text-sm font-medium text-gray-700 transition bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                Tutup
            </button>
        </div>
    </div>
</div>
