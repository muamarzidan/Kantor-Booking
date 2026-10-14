<div id="my-bookings" class="mt-8 overflow-hidden bg-white border border-slate-200 shadow-sm rounded-2xl">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-slate-200">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h3 class="text-base font-bold text-slate-900">Riwayat Pengajuan Saya</h3>
            <!-- Status Filter -->
            <form method="GET" action="#my-bookings">
                <select id="booking-status-filter" name="status" onchange="this.form.submit()"
                    class="cursor-pointer px-3 py-1.5 text-xs font-semibold bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-2xs text-slate-700 focus:ring-2 focus:ring-brand focus:border-brand">
                    <option value="">Semua Status</option>
                    @foreach ($bookingStatuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                            {{ $status->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-xs">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 font-bold tracking-wider text-left text-slate-600 uppercase">
                        Status
                    </th>
                    <th scope="col" class="px-6 py-3 font-bold tracking-wider text-left text-slate-600 uppercase">
                        Barang / Ruangan
                    </th>
                    <th scope="col" class="px-6 py-3 font-bold tracking-wider text-left text-slate-600 uppercase">
                        Jadwal Peminjaman
                    </th>
                    <th scope="col" class="px-6 py-3 font-bold tracking-wider text-left text-slate-600 uppercase">
                        Catatan Admin
                    </th>
                    <th scope="col" class="px-6 py-3 font-bold tracking-wider text-right text-slate-600 uppercase">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @forelse ($myBookings as $booking)
                    <tr class="transition hover:bg-slate-50/70 {{ $booking->isUnread() ? 'bg-brand-50/30' : '' }}">
                        {{-- Status Badge --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                @php
                                    $badgeColor = match ($booking->status->value) {
                                        'approved' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'overdue' => 'bg-rose-50 text-rose-800 border-rose-200',
                                        'rejected' => 'bg-rose-50 text-rose-800 border-rose-200',
                                        'returned' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'cancelled' => 'bg-slate-100 text-slate-700 border-slate-200',
                                        default => 'bg-amber-50 text-amber-800 border-amber-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 font-semibold border rounded-lg {{ $badgeColor }}">
                                    @if ($booking->status->value === 'approved' || $booking->status->value === 'returned')
                                        <x-lucide-check-circle-2 class="w-3.5 h-3.5 text-emerald-600" />
                                    @elseif($booking->status->value === 'rejected' || $booking->status->value === 'overdue')
                                        <x-lucide-alert-circle class="w-3.5 h-3.5 text-rose-600" />
                                    @elseif($booking->status->value === 'cancelled')
                                        <x-lucide-x-circle class="w-3.5 h-3.5 text-slate-500" />
                                    @elseif($booking->status->value === 'pending')
                                        <x-lucide-clock class="w-3.5 h-3.5 text-amber-600" />
                                    @endif
                                    {{ $booking->status->getLabel() }}
                                </span>
                            </div>
                        </td>
                        {{-- Asset Info --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if ($booking->asset)
                                    <img src="{{ $booking->asset->image_url }}" alt="{{ $booking->asset->name }}"
                                        class="object-cover w-9 h-9 rounded-lg border border-slate-200">
                                @endif
                                <div>
                                    <div class="font-bold text-slate-900">
                                        {{ $booking->asset->name ?? 'Aset tidak tersedia' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ $booking->asset?->type?->getLabel() ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        {{-- Date Schedule --}}
                        <td class="px-6 py-4 text-slate-700">
                            <div class="flex items-center gap-1.5 font-medium">
                                <span>{{ $booking->start_date->format('d M Y, H:i') }}</span>
                                <span class="text-slate-400">&rarr;</span>
                                <span>{{ $booking->end_date->format('d M Y, H:i') }}</span>
                            </div>
                        </td>
                        {{-- Admin Note --}}
                        <td class="px-6 py-4 text-slate-600">
                            @if ($booking->admin_note)
                                <div class="max-w-xs space-y-1">
                                    <p class="font-medium text-slate-800 leading-snug">
                                        {{ Str::limit($booking->admin_note, 45) }}
                                    </p>
                                    @if (strlen($booking->admin_note) > 45)
                                        <button type="button"
                                            @click="noteDetail = @js([
                                                'asset_name' => $booking->asset?->name ?? 'Aset dihapus',
                                                'status' => $booking->status->getLabel(),
                                                'status_color' => $booking->status->value,
                                                'note' => $booking->admin_note,
                                                'date' => $booking->start_date->format('d M Y, H:i') . ' – ' . $booking->end_date->format('d M Y, H:i'),
                                            ]); showNoteModal = true"
                                            class="inline-flex items-center gap-1 text-[11px] font-bold text-brand hover:text-brand-800 hover:underline cursor-pointer">
                                            <span>Lihat Selengkapnya</span>
                                            <x-lucide-chevron-right class="w-3 h-3" />
                                        </button>
                                    @endif
                                </div>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        {{-- Actions --}}
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                {{-- Export PDF (Approved or Returned) --}}
                                @if (in_array($booking->status->value, ['approved', 'returned'], true))
                                    <a href="{{ route('booking.export-pdf', $booking) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-white transition bg-brand hover:bg-brand-800 rounded-lg shadow-2xs"
                                        title="Download Bukti Peminjaman (PDF)">
                                        <x-lucide-file-down class="w-3.5 h-3.5" />
                                        <span>PDF</span>
                                    </a>
                                @endif
                                {{-- Mark as Viewed (Unread) --}}
                                @if ($booking->isUnread())
                                    <form action="{{ route('booking.mark-viewed', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-brand transition border border-brand-200 rounded-lg hover:bg-brand-50 cursor-pointer"
                                            title="Tandai Dibaca">
                                            <x-lucide-check class="w-3.5 h-3.5" />
                                            <span>Tandai</span>
                                        </button>
                                    </form>
                                @endif
                                {{-- Cancel Booking (Pending Only) --}}
                                @if ($booking->status->value === 'pending')
                                    <button type="button"
                                        @click="
                                            cancelFormAction = @js(route('booking.cancel', $booking));
                                            cancelAssetName = @js($booking->asset?->name ?? 'Aset');
                                            cancelBookingDate = @js($booking->start_date->format('d M Y, H:i') . ' – ' . $booking->end_date->format('d M Y, H:i'));
                                            showCancelModal = true;
                                        "
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition border border-rose-200 rounded-lg hover:bg-rose-50 cursor-pointer"
                                        title="Batalkan Pengajuan">
                                        <x-lucide-x class="w-3.5 h-3.5" />
                                        <span>Batalkan</span>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <x-lucide-clipboard-list class="w-10 h-10 mx-auto text-slate-300" />
                            <p class="mt-3 text-sm font-bold text-slate-700">Belum ada riwayat peminjaman</p>
                            <p class="mt-1 text-xs text-slate-500">Mulai ajukan peminjaman dari katalog aset di atas</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if ($myBookings->hasPages())
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
            {{ $myBookings->onEachSide(1)->fragment('my-bookings')->links() }}
        </div>
    @endif
</div>
