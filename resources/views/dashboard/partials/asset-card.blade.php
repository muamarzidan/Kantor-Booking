@php
    $isAvailableNow = $asset->isAvailableNow();
    $upcomingBooking = $asset->upcomingBookings()->first();
    $activeBooking = $asset->activeBooking;
@endphp

<div class="relative flex flex-col overflow-hidden transition-all duration-200 border border-gray-200 group rounded-xl">
    {{-- Status Badge Overlay --}}
    <div class="absolute z-10 top-3 left-3">
        @if ($asset->status->value === 'maintenance')
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-yellow-800 bg-yellow-100 border border-yellow-300 rounded-full shadow-md">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                        clip-rule="evenodd" />
                </svg>
                Perbaikan
            </span>
        @elseif(!$isAvailableNow)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-red-800 bg-red-100 border border-red-300 rounded-full shadow-md">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
                Sedang Dipinjam
            </span>
        @elseif($upcomingBooking)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-blue-800 bg-blue-100 border border-blue-300 rounded-full shadow-md">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                        clip-rule="evenodd" />
                </svg>
                Ada Booking
            </span>
        @else
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-green-800 bg-green-100 border border-green-300 rounded-full shadow-md">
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
        <img src="{{ $asset->image_url }}" alt="{{ $asset->name }}"
            class="object-cover w-full h-full transition-transform duration-300">
        <div class="absolute top-3 right-3">
            <span class="px-3 py-1 text-xs font-semibold text-indigo-800 bg-white rounded-full shadow-md">
                {{ $asset->type->getLabel() }}
            </span>
        </div>
    </div>

    <div class="flex flex-col justify-between flex-1 p-5">
        <div>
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
