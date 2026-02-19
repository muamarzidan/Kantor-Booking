<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Dashboard Peminjaman Aset') }}
            </h2>
            @if($unreadCount > 0)
            <form action="{{ route('bookings.mark-all-viewed') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition bg-indigo-600 rounded-lg hover:bg-indigo-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                    Tandai Semua Dibaca
                </button>
            </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12" x-data="{ showModal: false, selectedAssetId: null, selectedAssetName: '', selectedAssetImage: '' }">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">

            <!-- Alerts -->
            @if (session('success'))
                <div class="relative p-4 text-sm text-green-800 border-l-4 border-green-500 rounded-lg bg-green-50" role="alert">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="relative p-4 text-sm text-red-800 border-l-4 border-red-500 rounded-lg bg-red-50" role="alert">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 text-sm text-red-800 border-l-4 border-red-500 rounded-lg bg-red-50" role="alert">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <ul class="pl-5 space-y-1 list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Notification Badge Alert -->
            @if($unreadCount > 0)
            <div class="p-4 border-l-4 border-yellow-500 rounded-lg bg-yellow-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="absolute top-0 right-0 flex w-3 h-3">
                                <span class="absolute inline-flex w-full h-full bg-yellow-400 rounded-full opacity-75 animate-ping"></span>
                                <span class="relative inline-flex w-3 h-3 bg-yellow-500 rounded-full"></span>
                            </span>
                        </div>
                        <div>
                            <p class="font-semibold text-yellow-800">Anda memiliki {{ $unreadCount }} notifikasi baru!</p>
                            <p class="text-sm text-yellow-700">Ada pembaruan status pada pengajuan peminjaman Anda</p>
                        </div>
                    </div>
                    <a href="#my-bookings" class="px-4 py-2 text-sm font-medium text-yellow-800 transition border border-yellow-300 rounded-lg hover:bg-yellow-100">
                        Lihat Riwayat
                    </a>
                </div>
            </div>
            @endif

            <!-- Available Assets Section -->
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Katalog Aset Tersedia</h3>
                            <p class="mt-1 text-sm text-gray-500">Pilih aset yang ingin Anda pinjam untuk keperluan kantor</p>
                        </div>

                        <!-- Search & Filter -->
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <form method="GET" class="flex gap-2">
                                <input type="text" name="search" value="{{ request('search') }}" 
                                    placeholder="Cari aset..." 
                                    class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <select name="asset_type" class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    <option value="">Semua Tipe</option>
                                    @foreach($assetTypes as $type)
                                        <option value="{{ $type->value }}" {{ request('asset_type') == $type->value ? 'selected' : '' }}>
                                            {{ $type->getLabel() }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white transition bg-indigo-600 rounded-lg hover:bg-indigo-700">
                                    Filter
                                </button>
                                @if(request('search') || request('asset_type'))
                                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-700 transition border border-gray-300 rounded-lg hover:bg-gray-50">
                                        Reset
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                   <div class="grid grid-cols-1 gap-6 md:grid-cols-4 lg:grid-cols-4">
                        @forelse ($assets as $asset)
                            <div class="relative flex flex-col overflow-hidden transition-all duration-200 border border-gray-200 group rounded-xl hover:shadow-lg hover:-translate-y-1">
                                <!-- Asset Image -->
                                <div class="relative overflow-hidden bg-gray-100 aspect-video">
                                    <img src="{{ $asset->image ? asset('storage/' . $asset->image) : 'https://placehold.co/600x400/e5e7eb/6b7280?text=No+Image' }}"
                                        alt="{{ $asset->name }}" 
                                        class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110">
                                    <div class="absolute top-3 right-3">
                                        <span class="px-3 py-1 text-xs font-semibold text-indigo-800 bg-white rounded-full shadow-md">
                                            {{ $asset->type->getLabel() }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Asset Info -->
                                <div class="flex flex-col justify-between flex-1 p-5">
                                    <div>
                                        <h4 class="mb-2 text-lg font-bold text-gray-900">{{ $asset->name }}</h4>
                                        @if($asset->serial_number)
                                            <p class="mb-2 text-xs text-gray-500">SN: {{ $asset->serial_number }}</p>
                                        @endif
                                        <p class="mb-4 text-sm text-gray-600 line-clamp-2">
                                            {{ $asset->description ?? 'Tidak ada deskripsi tersedia.' }}
                                        </p>
                                    </div>

                                    <button
                                        @click="selectedAssetId = {{ $asset->id }}; selectedAssetName = '{{ addslashes($asset->name) }}'; selectedAssetImage = '{{ $asset->image ? asset('storage/' . $asset->image) : 'https://placehold.co/600x400/e5e7eb/6b7280?text=No+Image' }}'; showModal = true"
                                        class="flex items-center justify-center w-full gap-2 px-4 py-3 font-semibold text-white transition-all duration-200 bg-indigo-600 rounded-lg hover:bg-indigo-700 group">
                                        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        Pinjam Sekarang
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full">
                                <div class="py-16 text-center border-2 border-gray-300 border-dashed rounded-xl bg-gray-50">
                                    <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <p class="mt-4 text-lg font-medium text-gray-600">Tidak ada aset tersedia</p>
                                    <p class="mt-1 text-sm text-gray-500">Belum ada aset yang memenuhi kriteria pencarian Anda</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- My Bookings History -->
            <div id="my-bookings" class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Riwayat Pengajuan Saya</h3>
                            @if($unreadCount > 0)
                                <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">
                                    <span class="flex w-2 h-2 bg-yellow-600 rounded-full"></span>
                                    {{ $unreadCount }} Baru
                                </span>
                            @endif
                        </div>

                        <!-- Status Filter -->
                        <form method="GET" action="#my-bookings">
                            <select name="status" onchange="this.form.submit()" 
                                class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <option value="">Semua Status</option>
                                @foreach($bookingStatuses as $status)
                                    <option value="{{ $status->value }}" {{ request('status') == $status->value ? 'selected' : '' }}>
                                        {{ $status->getLabel() }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status</th>
                                <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Barang</th>
                                <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Jadwal</th>
                                <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Catatan</th>
                                <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($myBookings as $booking)
                                <tr class="transition hover:bg-gray-50 {{ $booking->isUnread() ? 'bg-yellow-50' : '' }}">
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
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium border rounded-full {{ $badgeColor }}">
                                                @if($booking->status->value === 'approved')
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                @elseif($booking->status->value === 'rejected')
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                    </svg>
                                                @elseif($booking->status->value === 'pending')
                                                    <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                @endif
                                                {{ $booking->status->getLabel() }}
                                            </span>
                                            @if($booking->isUnread())
                                                <span class="flex w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($booking->asset->image)
                                                <img src="{{ asset('storage/' . $booking->asset->image) }}" alt="{{ $booking->asset->name }}" class="object-cover w-10 h-10 rounded-lg">
                                            @endif
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $booking->asset->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $booking->asset->type->getLabel() }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <div class="flex flex-col gap-1">
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                {{ $booking->start_date->format('d M Y') }}
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                                </svg>
                                                {{ $booking->end_date->format('d M Y') }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        @if($booking->admin_note)
                                            <div class="max-w-xs">
                                                <p class="font-medium text-gray-900">{{ Str::limit($booking->admin_note, 50) }}</p>
                                            </div>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-2">
                                            @if($booking->status->value === 'approved')
                                                <a href="{{ route('booking.export-pdf', $booking) }}" 
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-white transition bg-red-600 rounded-lg hover:bg-red-700"
                                                    title="Download PDF">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    PDF
                                                </a>
                                            @endif
                                            
                                            @if($booking->isUnread())
                                                <form action="{{ route('booking.mark-viewed', $booking) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" 
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-indigo-600 transition border border-indigo-200 rounded-lg hover:bg-indigo-50"
                                                        title="Tandai Dibaca">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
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
                                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="mt-4 text-lg font-medium text-gray-600">Belum ada riwayat peminjaman</p>
                                        <p class="mt-1 text-sm text-gray-500">Mulai ajukan peminjaman dari katalog di atas</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Booking Modal -->
        <div x-show="showModal" 
            x-cloak
            style="display: none;" 
            class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title" 
            role="dialog" 
            aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showModal" 
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 backdrop-blur-sm" 
                    @click="showModal = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showModal" 
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white shadow-2xl sm:rounded-2xl sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="asset_id" x-bind:value="selectedAssetId">

                        <div class="px-6 pt-6 pb-4 bg-white">
                            <div class="flex items-start justify-between mb-6">
                                <div class="flex items-center gap-4">
                                    <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-xl">
                                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold leading-6 text-gray-900" id="modal-title">
                                            Form Peminjaman Aset
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-500">Isi form berikut untuk mengajukan peminjaman</p>
                                    </div>
                                </div>
                                <button type="button" @click="showModal = false" class="text-gray-400 transition hover:text-gray-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Selected Asset Preview -->
                            <div class="p-4 mb-6 border-2 border-indigo-100 rounded-xl bg-gradient-to-r from-indigo-50 to-purple-50">
                                <div class="flex items-center gap-4">
                                    <img :src="selectedAssetImage" :alt="selectedAssetName" class="object-cover w-20 h-20 border-2 border-white rounded-lg shadow-md">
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
                                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                Tanggal Mulai
                                            </span>
                                        </label>
                                        <input type="date" name="start_date" required
                                            min="{{ now()->format('Y-m-d') }}"
                                            class="block w-full px-4 py-3 transition border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-gray-700">
                                            <span class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                Tanggal Selesai
                                            </span>
                                        </label>
                                        <input type="date" name="end_date" required
                                            min="{{ now()->format('Y-m-d') }}"
                                            class="block w-full px-4 py-3 transition border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    </div>
                                </div>
                                <div>
                                    <label class="block mb-2 text-sm font-semibold text-gray-700">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            Alasan / Keperluan
                                        </span>
                                    </label>
                                    <textarea name="reason" rows="4" required
                                        class="block w-full px-4 py-3 transition border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                        placeholder="Jelaskan untuk keperluan apa aset ini dipinjam (minimal 20 karakter)"></textarea>
                                    <p class="mt-1 text-xs text-gray-500">Deskripsikan dengan jelas keperluan peminjaman untuk mempercepat persetujuan</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 sm:rounded-b-2xl">
                            <button type="button" @click="showModal = false"
                                class="inline-flex justify-center px-6 py-3 text-base font-medium text-gray-700 transition bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Batal
                            </button>
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 text-base font-medium text-white transition rounded-lg shadow-sm bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
