<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Dashboard Peminjaman Aset') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="#my-bookings"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-indigo-700 transition border border-indigo-200 rounded-lg bg-indigo-50 hover:bg-indigo-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    Lihat Pinjaman Saya
                </a>
                @if ($unreadCount > 0)
                    <form action="{{ route('bookings.mark-all-viewed') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition bg-indigo-600 rounded-lg hover:bg-indigo-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                </path>
                            </svg>
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
        <style>
            [x-cloak] {
                display: none !important;
            }

            .fc .fc-button-primary {
                background-color: #4f46e5;
                border-color: #4f46e5;
            }

            .fc .fc-button-primary:hover {
                background-color: #4338ca;
                border-color: #4338ca;
            }

            .fc .fc-button-primary:not(:disabled).fc-button-active {
                background-color: #4338ca;
                border-color: #4338ca;
            }

            .fc-event {
                cursor: pointer;
            }
        </style>
    @endpush

    {{-- Main Content --}}
    <div x-data="{
        showModal: false,
        selectedAssetId: null,
        selectedAssetName: '',
        selectedAssetImage: '',
        showCalendar: false,
        showEventModal: false,
        eventDetail: {},
        startDate: '',
        endDate: ''
    }">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">
            <!-- Alerts with Auto-hide & Close Button -->
            @if (session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-2"
                    class="relative p-4 mt-4 text-sm text-green-800 border-l-4 border-green-500 rounded-lg bg-green-50"
                    role="alert">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button @click="show = false"
                            class="text-green-600 transition hover:text-green-800 focus:outline-none">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
            @if (session('error'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-2"
                    class="relative p-4 mt-4 text-sm text-red-800 border-l-4 border-red-500 rounded-lg bg-red-50"
                    role="alert">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button @click="show = false"
                            class="text-red-600 transition hover:text-red-800 focus:outline-none">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
            @if ($errors->any())
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-2"
                    class="p-4 mt-4 text-sm text-red-800 border-l-4 border-red-500 rounded-lg bg-red-50" role="alert">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 mt-0.5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <ul class="pl-5 space-y-1 list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button @click="show = false"
                            class="text-red-600 transition hover:text-red-800 focus:outline-none">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
            <!-- Notification Badge Alert -->
            @if ($unreadCount > 0)
                <div class="p-4 mt-4 border-l-4 border-yellow-500 rounded-lg bg-yellow-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                    </path>
                                </svg>
                                <span class="absolute top-0 right-0 flex w-3 h-3">
                                    <span
                                        class="absolute inline-flex w-full h-full bg-yellow-400 rounded-full opacity-75 animate-ping"></span>
                                    <span class="relative inline-flex w-3 h-3 bg-yellow-500 rounded-full"></span>
                                </span>
                            </div>
                            <div>
                                <p class="font-semibold text-yellow-800">Anda memiliki {{ $unreadCount }} notifikasi
                                    baru!</p>
                                <p class="text-sm text-yellow-700">Ada pembaruan status pada pengajuan peminjaman Anda
                                </p>
                            </div>
                        </div>
                        <a href="#my-bookings"
                            class="px-4 py-2 text-sm font-medium text-yellow-800 transition border border-yellow-300 rounded-lg hover:bg-yellow-100">
                            Lihat Riwayat
                        </a>
                    </div>
                </div>
            @endif
            
            <!-- Event Detail Modal (Filament Style) -->
            <div x-show="showEventModal" x-cloak @click.away="showEventModal = false"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
                style="background-color: rgba(0, 0, 0, 0.5);" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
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
                                <div
                                    class="flex items-center justify-center w-10 h-10 bg-indigo-100 rounded-lg shrink-0">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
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

                            <!-- Tanggal -->
                            <div class="flex items-start gap-3 p-3 rounded-lg bg-gray-50">
                                <div
                                    class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-lg shrink-0">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-medium text-gray-500 uppercase">Periode Peminjaman</p>
                                    <p class="text-sm font-semibold text-gray-900" x-text="eventDetail.date_range">
                                    </p>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="flex items-start gap-3 p-3 rounded-lg bg-gray-50">
                                <div
                                    class="flex items-center justify-center w-10 h-10 bg-green-100 rounded-lg shrink-0">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-medium text-gray-500 uppercase">Status</p>
                                    <p class="text-sm font-semibold" x-text="eventDetail.status"
                                        :class="{
                                            'text-gray-600': eventDetail.status === 'Menunggu Persetujuan',
                                            'text-blue-600': eventDetail.status === 'Disetujui',
                                            'text-green-600': eventDetail.status === 'Sudah Dikembalikan',
                                            'text-red-600': eventDetail.status === 'Ditolak'
                                        }">
                                    </p>
                                </div>
                            </div>

                            <!-- Keperluan -->
                            <div x-show="eventDetail.reason" class="flex items-start gap-3 p-3 rounded-lg bg-gray-50">
                                <div
                                    class="flex items-center justify-center w-10 h-10 bg-purple-100 rounded-lg shrink-0">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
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
            <!-- Calendar View Section -->
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-indigo-100 rounded-lg">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">Kalender Ketersediaan Aset</h3>
                                <p class="text-sm text-gray-500">Lihat jadwal booking untuk menghindari konflik waktu
                                </p>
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
                                <p class="text-sm font-medium text-blue-900">Kode Warna</p>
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
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="calendar" class="bg-white rounded-lg"></div>
                </div>
            </div>
            {{-- Main Data --}}
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                {{-- Filter --}}
                <div class="px-6 py-5 border-b border-gray-200">
                    <form method="GET" class="space-y-4" x-data="{ showAdvanced: false, showDateRange: '{{ request('availability') }}' === 'available_range' }">
                        <div class="flex flex-col justify-between w-full gap-2 lg:flex-row">
                            {{-- Filter Search --}}
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari berdasarkan nama atau serial number..."
                                class="w-full lg:max-w-[300px] px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            {{-- Other Filter --}}
                            <div class="flex flex-col w-full gap-4 lg:flex-row lg:justify-end">
                                <div class="flex flex-wrap justify-between gap-2">
                                    {{-- Filter Asset Type --}}
                                    <div
                                        x-data="{
                                            open: false,
                                            value: '{{ request('asset_type') }}',
                                            label: '{{ collect($assetTypes)->firstWhere('value', request('asset_type'))?->getLabel() ?? 'Semua Tipe' }}'
                                        }"
                                        class="relative"
                                    >
                                        <input type="hidden" name="asset_type" x-model="value">
                                        <button
                                            type="button"
                                            @click="open = !open"
                                            class="flex items-center justify-between min-w-[130px] px-4 py-2 text-sm border border-gray-300 rounded-lg bg-white"
                                        >
                                            <span x-text="label"></span>
    
                                            <x-lucide-chevron-down
                                                class="w-4 h-4 transition-transform duration-200"
                                                x-bind:class="open ? 'rotate-180' : ''"
                                            />
                                        </button>
    
                                        <div
                                            x-show="open"
                                            x-transition
                                            @click.outside="open = false"
                                            class="absolute left-0 z-50 w-full mt-1 overflow-hidden bg-white border border-gray-200 rounded-lg shadow-lg"
                                        >
                                            <button
                                                type="button"
                                                @click="
                                                    value='';
                                                    label='Semua Tipe';
                                                    open=false;
                                                "
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Semua Tipe
                                            </button>
    
                                            @foreach ($assetTypes as $type)
                                                <button
                                                    type="button"
                                                    @click="
                                                        value='{{ $type->value }}';
                                                        label='{{ $type->getLabel() }}';
                                                        open=false;
                                                    "
                                                    class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                                >
                                                    {{ $type->getLabel() }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                    {{-- Filter Asset Availability --}}
                                    <div
                                        x-data="{
                                            open:false,
                                            value:'{{ request('availability', 'all') }}',
                                            label:
                                                @js(match(request('availability', 'all')) {
                                                    'available_now' => 'Tersedia Sekarang',
                                                    'available_range' => 'Tersedia di Rentang Tanggal',
                                                    'borrowed' => 'Sedang Dipinjam',
                                                    'maintenance' => 'Dalam Perbaikan',
                                                    default => 'Semua Status'
                                                })
                                        }"
                                        class="relative"
                                    >
                                        <input type="hidden" name="availability" x-model="value">
    
                                        <button
                                            type="button"
                                            @click="open=!open"
                                            class="flex items-center justify-between min-w-[180px] px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg"
                                        >
                                            <span x-text="label"></span>
    
                                            <x-lucide-chevron-down
                                                class="w-4 h-4 transition-transform duration-200"
                                                x-bind:class="open ? 'rotate-180' : ''"
                                            />
                                        </button>
    
                                        <div
                                            x-show="open"
                                            x-transition
                                            @click.outside="open=false"
                                            class="absolute left-0 z-50 w-full mt-1 overflow-hidden bg-white border border-gray-200 rounded-lg shadow-lg"
                                        >
                                            <button
                                                type="button"
                                                @click="
                                                    value='all';
                                                    label='Semua Status';
                                                    showDateRange=false;
                                                    open=false;
                                                "
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Semua Status
                                            </button>
    
                                            <button
                                                type="button"
                                                @click="
                                                    value='available_now';
                                                    label='Tersedia Sekarang';
                                                    showDateRange=false;
                                                    open=false;
                                                "
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Tersedia Sekarang
                                            </button>
    
                                            <button
                                                type="button"
                                                @click="
                                                    value='available_range';
                                                    label='Tersedia di Rentang Tanggal';
                                                    showDateRange=true;
                                                    open=false;
                                                "
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Tersedia di Rentang Tanggal
                                            </button>
    
                                            <button
                                                type="button"
                                                @click="
                                                    value='borrowed';
                                                    label='Sedang Dipinjam';
                                                    showDateRange=false;
                                                    open=false;
                                                "
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Sedang Dipinjam
                                            </button>
    
                                            <button
                                                type="button"
                                                @click="
                                                    value='maintenance';
                                                    label='Dalam Perbaikan';
                                                    showDateRange=false;
                                                    open=false;
                                                "
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Dalam Perbaikan
                                            </button>
                                        </div>
                                    </div>
                                    {{-- Filter Asset Time & Char --}}
                                    <div
                                        x-data="{
                                            open:false,
                                            value:'{{ request('sort_by', 'latest') }}',
                                            label:
                                                @js(match(request('sort_by', 'latest')) {
                                                    'oldest' => 'Terlama',
                                                    'name_asc' => 'Nama A-Z',
                                                    'name_desc' => 'Nama Z-A',
                                                    default => 'Terbaru'
                                                })
                                        }"
                                        class="relative"
                                    >
                                        <input type="hidden" name="sort_by" x-model="value">
    
                                        <button
                                            type="button"
                                            @click="open=!open"
                                            class="flex items-center justify-between min-w-[110px] px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg"
                                        >
                                            <span x-text="label"></span>
    
                                            <x-lucide-chevron-down
                                                class="w-4 h-4 transition-transform duration-200"
                                                x-bind:class="open ? 'rotate-180' : ''"
                                            />
                                        </button>
    
                                        <div
                                            x-show="open"
                                            x-transition
                                            @click.outside="open=false"
                                            class="absolute left-0 z-50 w-full mt-1 overflow-hidden bg-white border border-gray-200 rounded-lg shadow-lg"
                                        >
                                            <button
                                                type="button"
                                                @click="value='latest';label='Terbaru';open=false"
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Terbaru
                                            </button>
    
                                            <button
                                                type="button"
                                                @click="value='oldest';label='Terlama';open=false"
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Terlama
                                            </button>
    
                                            <button
                                                type="button"
                                                @click="value='name_asc';label='Nama A-Z';open=false"
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Nama A-Z
                                            </button>
    
                                            <button
                                                type="button"
                                                @click="value='name_desc';label='Nama Z-A';open=false"
                                                class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                            >
                                                Nama Z-A
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                {{-- Apply Filter --}}
                                <div class="flex w-full gap-2 lg:w-fit">
                                    <button type="submit"
                                        class="w-full px-5 py-2 text-sm font-medium text-white transition bg-indigo-600 rounded-lg xl:w-fit hover:bg-indigo-700 whitespace-nowrap">
                                        Terapkan
                                    </button>
                                    @if (request()->hasAny(['search', 'asset_type', 'availability', 'sort_by', 'available_from', 'available_to']))
                                        <a href="{{ route('dashboard') }}"
                                            class="w-full px-4 py-2 text-sm font-medium text-gray-700 transition border border-gray-300 rounded-lg xl:w-fit hover:bg-gray-50 whitespace-nowrap">
                                            Reset
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div x-show="showDateRange" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="flex flex-wrap gap-2 p-4 border border-indigo-200 rounded-lg bg-indigo-50">
                            <div class="flex items-center gap-2">
                                <label class="text-sm font-medium text-gray-700 whitespace-nowrap">Dari
                                    Tanggal:</label>
                                <input type="date" name="available_from"
                                    value="{{ request('available_from') }}"
                                    class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                            <div class="flex items-center gap-2">
                                <label class="text-sm font-medium text-gray-700 whitespace-nowrap">Sampai
                                    Tanggal:</label>
                                <input type="date" name="available_to" value="{{ request('available_to') }}"
                                    class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                        </div>
                    </form>
                </div>
                {{-- Grid Data --}}
                <div class="p-6">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-4 lg:grid-cols-4">
                        @forelse ($assets as $asset)
                            <div
                                class="relative flex flex-col overflow-hidden transition-all duration-200 border border-gray-200 group rounded-xl hover:shadow-lg hover:-translate-y-1">
                                @php
                                    $isAvailableNow = $asset->isAvailableNow();
                                    $upcomingBooking = $asset->upcomingBookings()->first();
                                    $activeBooking = $asset->activeBooking;
                                @endphp

                                <div class="absolute z-10 top-3 left-3">
                                    @if ($asset->status->value === 'maintenance')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-yellow-800 bg-yellow-100 border border-yellow-300 rounded-full shadow-md">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Perbaikan
                                        </span>
                                    @elseif(!$isAvailableNow)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-red-800 bg-red-100 border border-red-300 rounded-full shadow-md">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Sedang Dipinjam
                                        </span>
                                    @elseif($upcomingBooking)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-blue-800 bg-blue-100 border border-blue-300 rounded-full shadow-md">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Ada Booking
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-green-800 bg-green-100 border border-green-300 rounded-full shadow-md">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Tersedia
                                        </span>
                                    @endif
                                </div>

                                <div class="relative overflow-hidden bg-gray-100 aspect-video">
                                    <img src="{{ $asset->image_url }}"
                                        alt="{{ $asset->name }}"
                                        class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110">
                                    <div class="absolute top-3 right-3">
                                        <span
                                            class="px-3 py-1 text-xs font-semibold text-indigo-800 bg-white rounded-full shadow-md">
                                            {{ $asset->type->getLabel() }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex flex-col justify-between flex-1 p-5">
                                    <div>
                                        @if ($asset->serial_number)
                                            <p class="mb-1 text-xs text-gray-500">SN: {{ $asset->serial_number }}</p>
                                        @endif
                                        <h4 class="mb-2 text-base font-bold text-gray-900">{{ $asset->name }}</h4>
                                        @if (!$isAvailableNow && $activeBooking)
                                            <div class="p-2 mb-3 border border-red-200 rounded-lg bg-red-50">
                                                <p class="text-xs text-red-700">
                                                    <span class="font-semibold">Tersedia kembali:</span><br>
                                                    {{ $activeBooking->end_date->addDay()->format('d M Y') }}
                                                </p>
                                            </div>
                                        @elseif($upcomingBooking)
                                            <div class="p-2 mb-3 border border-blue-200 rounded-lg bg-blue-50">
                                                <p class="text-xs text-blue-700">
                                                    <span class="font-semibold">Booking berikutnya:</span><br>
                                                    {{ $upcomingBooking->start_date->format('d M Y') }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>

                                    <button
                                        @click="selectedAssetId = {{ $asset->id }}; selectedAssetName = '{{ addslashes($asset->name) }}'; selectedAssetImage = '{{ $asset->image_url }}'; startDate = ''; endDate = ''; showModal = true"
                                        class="flex items-center justify-center w-full gap-2 px-4 py-2 font-semibold text-white transition-all duration-200 bg-indigo-600 rounded-lg hover:bg-indigo-700 group">
                                        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        Pinjam Sekarang
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full">
                                <div
                                    class="py-16 text-center border-2 border-gray-300 border-dashed rounded-xl bg-gray-50">
                                    <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                        </path>
                                    </svg>
                                    <p class="mt-4 text-lg font-medium text-gray-600">Tidak ada aset tersedia</p>
                                    <p class="mt-1 text-sm text-gray-500">Belum ada aset yang memenuhi kriteria
                                        pencarian Anda</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    @if ($assets->hasPages())
                        <div class="mt-6">
                            {{ $assets->onEachSide(1)->links() }}
                        </div>
                    @endif
                </div>
            </div>
            <!-- My Bookings History -->
            <div id="my-bookings" class="mb-12 overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Riwayat Pengajuan Saya</h3>
                            @if ($unreadCount > 0)
                                <span
                                    class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">
                                    <span class="flex w-2 h-2 bg-yellow-600 rounded-full"></span>
                                    {{ $unreadCount }} Baru
                                </span>
                            @endif
                        </div>
                        <!-- Filter Status -->
                        <form method="GET" action="#my-bookings">
                            <div
                                x-data="{
                                    open: false,
                                    value: '{{ request('status') }}',
                                    label: @js(
                                        request('status')
                                            ? ($bookingStatuses->firstWhere('value', request('status'))?->getLabel() ?? 'Semua Status')
                                            : 'Semua Status'
                                    )
                                }"
                                class="relative"
                            >
                                <input type="hidden" name="status" x-model="value">

                                <button
                                    type="button"
                                    @click="open = !open"
                                    class="flex items-center justify-between min-w-[180px] px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg"
                                >
                                    <span x-text="label"></span>
                                    <x-lucide-chevron-down
                                        class="w-4 h-4 transition-transform duration-200"
                                        x-bind:class="open ? 'rotate-180' : ''"
                                    />
                                </button>

                                <div
                                    x-show="open"
                                    x-transition
                                    @click.outside="open = false"
                                    class="absolute left-0 z-50 w-full mt-1 overflow-hidden bg-white border border-gray-200 rounded-lg shadow-lg"
                                >
                                    {{-- Semua Status --}}
                                    <button
                                        type="button"
                                        @click="
                                            value = '';
                                            label = 'Semua Status';
                                            open = false;
                                            $nextTick(() => $el.closest('form').submit());
                                        "
                                        class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                    >
                                        Semua Status
                                    </button>

                                    {{-- Dynamic Status --}}
                                    @foreach ($bookingStatuses as $status)
                                        <button
                                            type="button"
                                            @click="
                                                value = '{{ $status->value }}';
                                                label = '{{ $status->getLabel() }}';
                                                open = false;
                                                $nextTick(() => $el.closest('form').submit());
                                            "
                                            class="w-full px-4 py-2 text-left hover:bg-gray-100"
                                        >
                                            {{ $status->getLabel() }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- Table Data Booking History --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Status</th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Barang</th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Jadwal</th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Catatan</th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($myBookings as $booking)
                                <tr
                                    class="transition hover:bg-gray-50 {{ $booking->isUnread() ? 'bg-yellow-50' : '' }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            @php
                                                $badgeColor = match ($booking->status->value) {
                                                    'approved' => 'bg-green-100 text-green-800 border-green-200',
                                                    'rejected' => 'bg-red-100 text-red-800 border-red-200',
                                                    'returned' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                    default => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                };
                                            @endphp
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium border rounded-full {{ $badgeColor }}">
                                                @if ($booking->status->value === 'approved')
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                @elseif($booking->status->value === 'rejected')
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                @elseif($booking->status->value === 'pending')
                                                    <svg class="w-3 h-3 animate-spin" fill="none"
                                                        viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12"
                                                            r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor"
                                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                        </path>
                                                    </svg>
                                                @endif
                                                {{ $booking->status->getLabel() }}
                                            </span>
                                            @if ($booking->isUnread())
                                                <span
                                                    class="flex w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($booking->asset)
                                                <img src="{{ $booking->asset->image_url }}"
                                                    alt="{{ $booking->asset->name }}"
                                                    class="object-cover w-10 h-10 rounded-lg">
                                            @endif
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $booking->asset->name ?? 'Aset tidak tersedia' }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $booking->asset?->type?->getLabel() ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <div class="flex flex-col gap-1">
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4 text-gray-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                {{ $booking->start_date->format('d M Y') }}
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4 text-gray-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                                </svg>
                                                {{ $booking->end_date->format('d M Y') }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        @if ($booking->admin_note)
                                            <div class="max-w-xs">
                                                <p class="font-medium text-gray-900">
                                                    {{ Str::limit($booking->admin_note, 50) }}</p>
                                            </div>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-2">
                                            @if ($booking->status->value === 'approved')
                                                <a href="{{ route('booking.export-pdf', $booking) }}"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-white transition bg-red-600 rounded-lg hover:bg-red-700"
                                                    title="Download PDF">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                        </path>
                                                    </svg>
                                                    PDF
                                                </a>
                                            @endif

                                            @if ($booking->isUnread())
                                                <form action="{{ route('booking.mark-viewed', $booking) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-indigo-600 transition border border-indigo-200 rounded-lg hover:bg-indigo-50"
                                                        title="Tandai Dibaca">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                        Tandai
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        <p class="mt-4 text-lg font-medium text-gray-600">Belum ada riwayat peminjaman
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">Mulai ajukan peminjaman dari katalog di
                                            atas</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($myBookings->hasPages())
                    <div class="px-6 py-4">
                        {{ $myBookings->onEachSide(1)->fragment('my-bookings')->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Booking Modal -->
        <div x-show="showModal" x-cloak style="display: none;" class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 backdrop-blur-sm"
                    @click="showModal = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white shadow-2xl sm:rounded-2xl sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="asset_id" x-bind:value="selectedAssetId" required>

                        <div class="px-6 pt-6 pb-4 bg-white">
                            <div class="flex items-start justify-between mb-6">
                                <div class="flex flex-col">
                                    <h3 class="text-xl font-bold leading-6 text-gray-900" id="modal-title">
                                        Form Peminjaman Aset
                                    </h3>
                                    <p class="text-sm text-gray-500">Isi form berikut untuk mengajukan
                                        peminjaman</p>
                                </div>
                                <button type="button" @click="showModal = false"
                                    class="text-gray-400 transition hover:text-gray-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Selected Asset Preview -->
                            <div
                                class="p-4 mb-6 border-2 border-indigo-100 rounded-xl bg-indigo-50">
                                <div class="flex items-center gap-4">
                                    <img :src="selectedAssetImage" :alt="selectedAssetName"
                                        class="object-cover w-20 h-20 border-2 border-white rounded-lg shadow-md">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600">Aset yang dipilih:</p>
                                        <p class="text-lg font-bold text-indigo-600" x-text="selectedAssetName"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-5">
                                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-gray-700">
                                            <span class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                Tanggal Mulai
                                            </span>
                                        </label>
                                        <input type="date" name="start_date" required
                                            x-model="startDate"
                                            min="{{ now()->format('Y-m-d') }}"
                                            :max="endDate || null"
                                            class="block w-full px-4 py-3 transition border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-gray-700">
                                            <span class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                Tanggal Selesai
                                            </span>
                                        </label>
                                        <input type="date" name="end_date" required
                                            x-model="endDate"
                                            :min="startDate || '{{ now()->format('Y-m-d') }}'"
                                            class="block w-full px-4 py-3 transition border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    </div>
                                </div>
                                <div>
                                    <label class="block mb-2 text-sm font-semibold text-gray-700">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                            Alasan / Keperluan
                                        </span>
                                    </label>
                                    <textarea name="reason" rows="4" required
                                        class="block w-full px-4 py-3 transition border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                        placeholder="Jelaskan untuk keperluan apa aset ini dipinjam (minimal 20 karakter)"></textarea>
                                    <p class="mt-1 text-xs text-gray-500">Deskripsikan dengan jelas keperluan
                                        peminjaman untuk mempercepat persetujuan</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 sm:rounded-b-2xl">
                            <button type="button" @click="showModal = false"
                                class="inline-flex justify-center px-5 py-2 text-base font-medium text-gray-700 transition bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Batal
                            </button>
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2 text-base font-medium text-white transition bg-indigo-600 rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Kirim Pengajuan
                                <svg class="w-4 h-4 rotate-45" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                let calendar;
                let currentAssetFilter = '';

                async function loadAssets() {
                    try {
                        const response = await fetch('{{ route('calendar.assets') }}');
                        const assets = await response.json();
                        const select = document.getElementById('assetFilter');

                        assets.forEach(asset => {
                            const option = document.createElement('option');
                            option.value = asset.id;
                            option.textContent = `${asset.name} (${asset.type})`;
                            select.appendChild(option);
                        });

                        select.addEventListener('change', function() {
                            currentAssetFilter = this.value;
                            if (calendar) {
                                calendar.refetchEvents();
                            }
                        });
                    } catch (error) {
                        console.error('Error loading assets:', error);
                    }
                }

                function initCalendar() {
                    const calendarEl = document.getElementById('calendar');
                    if (!calendarEl || calendar) return;

                    calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,listWeek'
                        },
                        locale: 'id',
                        buttonText: {
                            today: 'Hari Ini',
                            month: 'Bulan',
                            week: 'Minggu',
                            list: 'Daftar'
                        },
                        events: function(info, successCallback, failureCallback) {
                            const url = new URL('{{ route('calendar.bookings') }}', window.location
                            .origin);
                            if (currentAssetFilter) {
                                url.searchParams.append('asset_id', currentAssetFilter);
                            }

                            fetch(url)
                                .then(response => response.json())
                                .then(data => successCallback(data))
                                .catch(error => {
                                    console.error('Error loading events:', error);
                                    failureCallback(error);
                                });
                        },
                        eventClick: function(info) {
                            const props = info.event.extendedProps;
                            const startDate = new Date(info.event.start).toLocaleDateString('id-ID', {
                                weekday: 'long',
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            });
                            const endDate = new Date(info.event.end).toLocaleDateString('id-ID', {
                                weekday: 'long',
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            });

                            // Set event detail data
                            const component = Alpine.$data(document.querySelector('[x-data]'));
                            component.eventDetail = {
                                asset_name: props.asset_name || 'N/A',
                                user_name: props.user_name || 'N/A',
                                status: props.status || 'N/A',
                                date_range: `${startDate} - ${endDate}`,
                                reason: props.reason || ''
                            };
                            component.showEventModal = true;
                        },
                        eventDidMount: function(info) {
                            info.el.title =
                                `${info.event.extendedProps.asset_name} - ${info.event.extendedProps.user_name}`;
                        }
                    });

                    calendar.render();
                }

                const calendarContainer = document.querySelector('[x-data]');
                if (calendarContainer) {
                    const observer = new MutationObserver(function(mutations) {
                        mutations.forEach(function(mutation) {
                            if (mutation.attributeName === 'style' || mutation.attributeName ===
                                'x-show') {
                                const calendarSection = document.querySelector('#calendar').closest(
                                    '[x-show]');
                                if (calendarSection && calendarSection.style.display !== 'none') {
                                    setTimeout(() => {
                                        initCalendar();
                                    }, 100);
                                }
                            }
                        });
                    });

                    const calendarParent = document.querySelector('[x-show="showCalendar"]');
                    if (calendarParent) {
                        observer.observe(calendarParent, {
                            attributes: true,
                            attributeOldValue: true
                        });
                    }
                }

                loadAssets();
            });
        </script>
    @endpush
</x-app-layout>