<x-app-layout>
    {{-- Main Reactive Container --}}
    <div x-data="{
        showModal: false,
        selectedAssetId: null,
        selectedAssetName: '',
        selectedAssetImage: '',
        selectedAssetBookings: [],
        showCalendar: false,
        showEventModal: false,
        eventDetail: {},
        showNoteModal: false,
        noteDetail: {},
        showCancelModal: false,
        cancelFormAction: '',
        cancelAssetName: '',
        cancelBookingDate: '',
        isFiltering: false,
        startDate: '',
        endDate: '',
        startTime: '08:00',
        endTime: '17:00',
        calculateDays(start, end) {
            if (!start || !end) return 0;
            const s = new Date(start);
            const e = new Date(end);
            const diff = e - s;
            if (diff < 0) return 0;
            return Math.ceil(diff / (1000 * 60 * 60 * 24)) + 1;
        },
        hasInvalidTimeRange() {
            if (!this.startDate) return false;
            const effectiveEnd = this.endDate || this.startDate;
            if (this.startDate === effectiveEnd) {
                if (this.startTime && this.endTime && this.endTime <= this.startTime) {
                    return true;
                }
            }
            return false;
        },
        hasConflict() {
            if (!this.startDate || !this.selectedAssetBookings || !this.selectedAssetBookings.length) return false;
            if (this.hasInvalidTimeRange()) return false;
            const endDate = this.endDate || this.startDate;
            const userStart = new Date(`${this.startDate}T${this.startTime || '08:00'}:00`).getTime();
            const userEnd = new Date(`${endDate}T${this.endTime || '17:00'}:00`).getTime();

            return this.selectedAssetBookings.some(b => {
                const bStart = new Date(b.start).getTime();
                const bEnd = new Date(b.end).getTime();
                return (userStart < bEnd && userEnd > bStart);
            });
        },
        getConflictingRange() {
            if (!this.startDate || !this.selectedAssetBookings || !this.selectedAssetBookings.length) return null;
            const endDate = this.endDate || this.startDate;
            const userStart = new Date(`${this.startDate}T${this.startTime || '08:00'}:00`).getTime();
            const userEnd = new Date(`${endDate}T${this.endTime || '17:00'}:00`).getTime();

            const conflict = this.selectedAssetBookings.find(b => {
                const bStart = new Date(b.start).getTime();
                const bEnd = new Date(b.end).getTime();
                return (userStart < bEnd && userEnd > bStart);
            });
            return conflict ? conflict.label : null;
        }
    }"
    @start-filtering.window="isFiltering = true"
    @calendar-event-selected.window="eventDetail = $event.detail; showEventModal = true">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">
            {{-- Flash Alerts --}}
            @include('dashboard.partials.alerts')

            {{-- FullCalendar Event Detail Modal --}}
            @include('dashboard.partials.event-modal')

            {{-- Admin Full Note Detail Modal --}}
            @include('dashboard.partials.note-modal')

            {{-- Cancel Booking Confirmation Modal --}}
            @include('dashboard.partials.cancel-modal')

            {{-- FullCalendar Section --}}
            @include('dashboard.partials.calendar-section')

            {{-- Asset Catalog Grid & Live Filters --}}
            <div class="overflow-hidden bg-white border border-slate-200 shadow-sm rounded-2xl">
                @include('dashboard.partials.filters')
                <div class="relative p-6">
                    <!-- Loading Overlay for Live Filters -->
                    <div x-show="isFiltering" x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        class="absolute inset-0 z-20 flex items-center justify-center bg-white/70 backdrop-blur-xs rounded-b-2xl">
                        <div class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-brand bg-white border border-brand-200 rounded-xl shadow-lg">
                            <x-lucide-loader-2 class="w-4 h-4 animate-spin text-primary" />
                            <span>Memuat aset...</span>
                        </div>
                    </div>
                    <!-- Main Content -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4" :class="isFiltering ? 'opacity-40 transition-opacity' : ''">
                        @forelse ($assets as $asset)
                            @include('dashboard.partials.asset-card', ['asset' => $asset])
                        @empty
                            <div class="col-span-full">
                                <div class="py-16 text-center border-2 border-slate-200 border-dashed rounded-xl bg-slate-50">
                                    <x-lucide-inbox class="w-12 h-12 mx-auto text-slate-400" />
                                    <p class="mt-3 text-sm font-bold text-slate-700">Tidak ada aset ditemukan</p>
                                    <p class="mt-1 text-xs text-slate-500">Silakan sesuaikan kata kunci pencarian atau filter yang dipilih</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    @if ($assets->hasPages())
                        <div class="mt-6 pt-4 border-t border-slate-100">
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