<div id="my-bookings" class="mb-12 overflow-hidden bg-white shadow sm:rounded-lg">
    <div class="px-6 py-5 border-b border-gray-200">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Riwayat Pengajuan Saya</h3>
                @if ($unreadCount > 0)
                    <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">
                        <span class="flex w-2 h-2 bg-yellow-600 rounded-full"></span>
                        {{ $unreadCount }} Baru
                    </span>
                @endif
            </div>

            <!-- Status Filter -->
            <form method="GET" action="#my-bookings">
                <div x-data="{
                        open: false,
                        value: '{{ request('status') }}',
                        label: @js(
                            request('status')
                                ? ($bookingStatuses->firstWhere('value', request('status'))?->getLabel() ?? 'Semua Status')
                                : 'Semua Status'
                        )
                    }"
                    class="relative">
                    <input type="hidden" name="status" x-model="value">

                    <button type="button" @click="open = !open"
                        class="flex items-center justify-between min-w-[180px] px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                        <span x-text="label"></span>
                        <x-lucide-chevron-down class="w-4 h-4 transition-transform duration-200"
                            x-bind:class="open ? 'rotate-180' : ''" />
                    </button>

                    <div x-show="open" x-transition @click.outside="open = false"
                        class="absolute left-0 z-50 w-full mt-1 overflow-hidden bg-white border border-gray-200 rounded-lg shadow-lg">
                        <button type="button"
                            @click="value = ''; label = 'Semua Status'; open = false; $nextTick(() => $el.closest('form').submit());"
                            class="w-full px-4 py-2 text-left hover:bg-gray-100">
                            Semua Status
                        </button>

                        @foreach ($bookingStatuses as $status)
                            <button type="button"
                                @click="value = '{{ $status->value }}'; label = '{{ $status->getLabel() }}'; open = false; $nextTick(() => $el.closest('form').submit());"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                {{ $status->getLabel() }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                        Status
                    </th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                        Barang / Ruangan
                    </th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                        Jadwal
                    </th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                        Catatan Admin
                    </th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($myBookings as $booking)
                    <tr class="transition hover:bg-gray-50 {{ $booking->isUnread() ? 'bg-yellow-50' : '' }}">
                        {{-- Status Badge --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                @php
                                    $badgeColor = match ($booking->status->value) {
                                        'approved' => 'bg-green-100 text-green-800 border-green-200',
                                        'overdue' => 'bg-red-100 text-red-800 border-red-200',
                                        'rejected' => 'bg-red-100 text-red-800 border-red-200',
                                        'returned' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'cancelled' => 'bg-gray-100 text-gray-700 border-gray-200',
                                        default => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium border rounded-full {{ $badgeColor }}">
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
                                    @elseif($booking->status->value === 'overdue')
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    @elseif($booking->status->value === 'cancelled')
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    @elseif($booking->status->value === 'pending')
                                        <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                    @endif
                                    {{ $booking->status->getLabel() }}
                                </span>
                                @if ($booking->isUnread())
                                    <span class="flex w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></span>
                                @endif
                            </div>
                        </td>
                        {{-- Asset Info --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if ($booking->asset)
                                    <img src="{{ $booking->asset->image_url }}" alt="{{ $booking->asset->name }}"
                                        class="object-cover w-10 h-10 rounded-lg">
                                @endif
                                <div>
                                    <div class="font-medium text-gray-900">
                                        {{ $booking->asset->name ?? 'Aset tidak tersedia' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $booking->asset?->type?->getLabel() ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        {{-- Date Schedule --}}
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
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
                        {{-- Admin Note --}}
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if ($booking->admin_note)
                                <div class="max-w-xs">
                                    <p class="font-medium text-gray-900">{{ Str::limit($booking->admin_note, 50) }}</p>
                                </div>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        {{-- Actions --}}
                        <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                {{-- Export PDF (Approved) --}}
                                @if ($booking->status->value === 'approved')
                                    <a href="{{ route('booking.export-pdf', $booking) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-white transition bg-red-600 rounded-lg hover:bg-red-700"
                                        title="Download PDF">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        PDF
                                    </a>
                                @endif

                                {{-- Mark as Viewed (Unread) --}}
                                @if ($booking->isUnread())
                                    <form action="{{ route('booking.mark-viewed', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-indigo-600 transition border border-indigo-200 rounded-lg hover:bg-indigo-50"
                                            title="Tandai Dibaca">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                            Tandai
                                        </button>
                                    </form>
                                @endif

                                {{-- Cancel Booking (Pending Only) --}}
                                @if ($booking->status->value === 'pending')
                                    <form action="{{ route('booking.cancel', $booking) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan peminjaman ini?');">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-red-600 transition border border-red-200 rounded-lg hover:bg-red-50"
                                            title="Batalkan Pengajuan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Batalkan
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <p class="mt-4 text-lg font-medium text-gray-600">Belum ada riwayat peminjaman</p>
                            <p class="mt-1 text-sm text-gray-500">Mulai ajukan peminjaman dari katalog di atas</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($myBookings->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $myBookings->onEachSide(1)->fragment('my-bookings')->links() }}
        </div>
    @endif
</div>
