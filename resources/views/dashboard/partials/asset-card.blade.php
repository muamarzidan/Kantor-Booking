@php
    $isAvailableNow = $asset->status !== \App\Enums\AssetStatus::MAINTENANCE && $asset->activeBooking === null;
    $upcomingBooking = $asset->upcomingBookings->first();
    $activeBooking = $asset->activeBooking;
    $bookedRanges = $asset->blockingBookings->map(function ($b) {
        return [
            'start' => $b->start_date->toIso8601String(),
            'end' => $b->end_date->toIso8601String(),
            'label' => $b->start_date->format('d M H:i') . ' - ' . $b->end_date->format('d M H:i'),
        ];
    })->values();
@endphp

<div class="relative flex flex-col justify-between overflow-hidden transition-all duration-200 border border-slate-200 bg-white group rounded-2xl shadow-2xs">
    <div>
        {{-- Status Badge --}}
        <div class="absolute z-10 top-2 left-3 text-[11px] font-bold">
            @if ($asset->status->value === 'maintenance')
                <span class="inline-flex items-center gap-1 px-1 py-0.5 text-amber-800 bg-amber-50 border border-amber-200 rounded-lg shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span>Perbaikan</span>
                </span>
            @elseif(! $isAvailableNow)
                <span class="inline-flex items-center gap-1 px-1 py-0.5 text-rose-800 bg-rose-50 border border-rose-200 rounded-lg shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    <span>Sedang Dipinjam</span>
                </span>
            @elseif($upcomingBooking)
                <span class="inline-flex items-center gap-1 px-1 py-0.5 text-brand-800 bg-brand-50 border border-brand-200 rounded-lg shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                    <span>Ada Jadwal</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-1 py-0.5 text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-md shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Tersedia</span>
                </span>
            @endif
        </div>  
        {{-- Image --}}
        <div class="relative overflow-hidden bg-slate-100 aspect-video">
            <img src="{{ $asset->image_url }}" alt="{{ $asset->name }}"
                class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105">
            <div class="absolute top-2 right-3">
                <span class="px-2.5 py-0.5 text-[10px] font-bold text-brand bg-white border border-slate-200 rounded-md shadow-2xs font-mono">
                    {{ $asset->type->getLabel() }}
                </span>
            </div>
        </div>
        <!-- Info Schedule -->
        <div class="p-4">
            <h4 class="mb-2 text-sm font-bold text-slate-900 leading-snug">{{ $asset->name }}</h4>
            @if (! $isAvailableNow && $activeBooking)
                <div class="p-2 mb-2 border border-rose-100 rounded-lg bg-rose-50/70">
                    <p class="text-[11px] text-rose-700">
                        <span class="font-bold">Tersedia kembali:</span><br>
                        {{ $activeBooking->end_date->format('d M Y, H:i') }}
                    </p>
                </div>
            @elseif($upcomingBooking)
                <div class="p-2 mb-2 border border-brand-100 rounded-lg bg-brand-50/60">
                    <p class="text-[11px] text-brand-800">
                        <span class="font-bold">Jadwal berikutnya:</span><br>
                        {{ $upcomingBooking->start_date->format('d M Y, H:i') }}
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- Action Button -->
    <div class="p-4 pt-0">
        @if ($asset->status->value === 'maintenance')
            <button type="button" disabled
                class="flex items-center justify-center w-full gap-2 px-4 py-2 text-xs font-semibold text-slate-400 bg-slate-100 border border-slate-200 rounded-lg cursor-not-allowed select-none">
                <x-lucide-wrench class="w-3.5 h-3.5 text-slate-400" />
                Sedang Diservis
            </button>
        @else
            <button
                @click="
                    selectedAssetId = {{ $asset->id }};
                    selectedAssetName = @js($asset->name);
                    selectedAssetImage = @js($asset->image_url);
                    selectedAssetBookings = @js($bookedRanges);
                    startDate = '';
                    endDate = '';
                    startTime = '08:00';
                    endTime = '17:00';
                    showModal = true;
                "
                class="flex items-center justify-center w-full gap-2 px-4 py-2 text-xs font-semibold text-white transition rounded-lg bg-brand hover:bg-brand-800 shadow-2xs cursor-pointer">
                <x-lucide-plus class="w-4 h-4" />
                Pinjam Sekarang
            </button>
        @endif
    </div>
</div>
