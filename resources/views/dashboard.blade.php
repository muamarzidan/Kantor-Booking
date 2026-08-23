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

    {{-- Main Reactive Container --}}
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
            {{-- Flash Alerts --}}
            @include('dashboard.partials.alerts')

            {{-- FullCalendar Event Detail Modal --}}
            @include('dashboard.partials.event-modal')

            {{-- FullCalendar Section --}}
            @include('dashboard.partials.calendar-section')

            {{-- Asset Catalog Grid & Filters --}}
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                @include('dashboard.partials.filters')

                <div class="p-6">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                        @forelse ($assets as $asset)
                            @include('dashboard.partials.asset-card', ['asset' => $asset])
                        @empty
                            <div class="col-span-full">
                                <div class="py-16 text-center border-2 border-gray-300 border-dashed rounded-xl bg-gray-50">
                                    <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                        </path>
                                    </svg>
                                    <p class="mt-4 text-lg font-medium text-gray-600">Tidak ada aset tersedia</p>
                                    <p class="mt-1 text-sm text-gray-500">Belum ada aset yang memenuhi kriteria pencarian Anda</p>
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

            {{-- My Bookings History Table --}}
            @include('dashboard.partials.my-bookings')
        </div>

        {{-- Booking Request Form Modal --}}
        @include('dashboard.partials.booking-modal')
    </div>

    {{-- Calendar Scripts and Styles --}}
    @include('dashboard.partials.calendar-scripts')
</x-app-layout>