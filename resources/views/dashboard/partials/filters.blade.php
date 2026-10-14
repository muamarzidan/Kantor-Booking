<div class="px-6 py-4 border-b border-slate-200 bg-white">
    <form method="GET" x-ref="filterForm" id="liveFilterForm" @submit="isFiltering = true"
        x-data="{
            showDateRange: '{{ request('availability') }}' === 'available_range',
            submitForm() {
                $dispatch('start-filtering');
                this.$refs.filterForm.submit();
            }
        }"
        class="space-y-3.5">
        <!-- Filters -->
        <div class="flex flex-col justify-between w-full gap-3 lg:flex-row lg:items-center">
            {{-- Search --}}
            <div class="relative w-full lg:max-w-xs">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari aset..."
                    @keydown.enter.prevent="submitForm()"
                    class="w-full pl-3.5 pr-10 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand focus:border-brand transition shadow-2xs placeholder:text-slate-400">
                <button type="button" @click="submitForm()"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-brand transition cursor-pointer"
                    title="Cari aset">
                    <x-lucide-search class="w-4 h-4" />
                </button>
            </div>
            {{-- Dropdown Filters --}}
            <div class="flex flex-wrap items-center gap-2.5 lg:justify-end">
                {{-- Filter Asset Type --}}
                <div x-data="{
                        open: false,
                        value: '{{ request('asset_type') }}',
                        label: '{{ collect($assetTypes)->firstWhere('value', request('asset_type'))?->getLabel() ?? 'Semua Tipe' }}'
                    }"
                    class="relative">
                    <input type="hidden" name="asset_type" x-model="value">
                    <button type="button" @click="open = !open"
                        class="flex items-center justify-between min-w-[130px] px-3 py-2 text-xs font-medium border border-slate-300 rounded-lg bg-white hover:bg-slate-50 transition shadow-2xs text-slate-700 cursor-pointer">
                        <span x-text="label"></span>
                        <x-lucide-chevron-down class="w-3.5 h-3.5 ml-2 text-slate-400 transition-transform duration-200"
                            ::class="open ? 'rotate-180' : ''" />
                    </button>

                    <div x-show="open" x-transition @click.outside="open = false"
                        class="absolute left-0 z-50 w-44 mt-1 overflow-hidden bg-white border border-slate-200 rounded-xl shadow-lg text-xs"
                        style="display: none;">
                        <button type="button" @click="value=''; label='Semua Tipe'; open=false; submitForm();"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Semua Tipe
                        </button>
                        @foreach ($assetTypes as $type)
                            <button type="button"
                                @click="value='{{ $type->value }}'; label='{{ $type->getLabel() }}'; open=false; submitForm();"
                                class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                                {{ $type->getLabel() }}
                            </button>
                        @endforeach
                    </div>
                </div>
                {{-- Filter Asset Availability --}}
                <div x-data="{
                        open: false,
                        value: '{{ request('availability', 'all') }}',
                        label: @js(match(request('availability', 'all')) {
                            'available_now' => 'Tersedia Sekarang',
                            'available_range' => 'Rentang Tanggal',
                            'borrowed' => 'Sedang Dipinjam',
                            'maintenance' => 'Dalam Perbaikan',
                            default => 'Semua Status'
                        })
                    }"
                    class="relative">
                    <input type="hidden" name="availability" x-model="value">
                    <button type="button" @click="open = !open"
                        class="flex items-center justify-between min-w-[150px] px-3 py-2 text-xs font-medium bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-2xs text-slate-700 cursor-pointer">
                        <span x-text="label"></span>
                        <x-lucide-chevron-down class="w-3.5 h-3.5 ml-2 text-slate-400 transition-transform duration-200"
                            ::class="open ? 'rotate-180' : ''" />
                    </button>

                    <div x-show="open" x-transition @click.outside="open = false"
                        class="absolute left-0 z-50 w-52 mt-1 overflow-hidden bg-white border border-slate-200 rounded-xl shadow-lg text-xs"
                        style="display: none;">
                        <button type="button" @click="value='all'; label='Semua Status'; showDateRange=false; open=false; submitForm();"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Semua Status
                        </button>
                        <button type="button" @click="value='available_now'; label='Tersedia Sekarang'; showDateRange=false; open=false; submitForm();"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Tersedia Sekarang
                        </button>
                        <button type="button" @click="value='available_range'; label='Rentang Tanggal'; showDateRange=true; open=false;"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Tersedia di Rentang Tanggal
                        </button>
                        <button type="button" @click="value='borrowed'; label='Sedang Dipinjam'; showDateRange=false; open=false; submitForm();"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Sedang Dipinjam
                        </button>
                        <button type="button" @click="value='maintenance'; label='Dalam Perbaikan'; showDateRange=false; open=false; submitForm();"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Dalam Perbaikan
                        </button>
                    </div>
                </div>
                {{-- Filter Sort By --}}
                <div x-data="{
                        open: false,
                        value: '{{ request('sort_by', 'latest') }}',
                        label: @js(match(request('sort_by', 'latest')) {
                            'oldest' => 'Terlama',
                            'name_asc' => 'Nama A-Z',
                            'name_desc' => 'Nama Z-A',
                            default => 'Terbaru'
                        })
                    }"
                    class="relative">
                    <input type="hidden" name="sort_by" x-model="value">
                    <button type="button" @click="open = !open"
                        class="flex items-center justify-between min-w-[110px] px-3 py-2 text-xs font-medium bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-2xs text-slate-700 cursor-pointer">
                        <span x-text="label"></span>
                        <x-lucide-chevron-down class="w-3.5 h-3.5 ml-2 text-slate-400 transition-transform duration-200"
                            ::class="open ? 'rotate-180' : ''" />
                    </button>

                    <div x-show="open" x-transition @click.outside="open = false"
                        class="absolute right-0 z-50 w-40 mt-1 overflow-hidden bg-white border border-slate-200 rounded-xl shadow-lg text-xs"
                        style="display: none;">
                        <button type="button" @click="value='latest'; label='Terbaru'; open=false; submitForm();"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Terbaru
                        </button>
                        <button type="button" @click="value='oldest'; label='Terlama'; open=false; submitForm();"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Terlama
                        </button>
                        <button type="button" @click="value='name_asc'; label='Nama A-Z'; open=false; submitForm();"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Nama A-Z
                        </button>
                        <button type="button" @click="value='name_desc'; label='Nama Z-A'; open=false; submitForm();"
                            class="w-full px-3.5 py-2 text-left hover:bg-brand-50 hover:text-brand transition cursor-pointer">
                            Nama Z-A
                        </button>
                    </div>
                </div>
                {{-- Action Button - Reset --}}
                @if (request()->hasAny(['search', 'asset_type', 'availability', 'sort_by', 'available_from', 'available_to']))
                    <a href="{{ route('dashboard') }}"
                        class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-rose-600 transition border border-rose-200 rounded-lg hover:bg-rose-50 shadow-2xs">
                        <x-lucide-rotate-ccw class="w-3.5 h-3.5" />
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Date Range Filter --}}
        <div x-show="showDateRange" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="flex flex-wrap items-center gap-3 p-3 border border-brand-200 rounded-xl bg-brand-50/50">
            <div class="flex items-center gap-2">
                <label class="text-xs font-bold text-slate-700 whitespace-nowrap">Dari Tanggal:</label>
                <input type="date" name="available_from" value="{{ request('available_from') }}"
                    @change="submitForm()"
                    class="px-2.5 py-1.5 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand focus:border-brand bg-white shadow-2xs">
            </div>
            <div class="flex items-center gap-2">
                <label class="text-xs font-bold text-slate-700 whitespace-nowrap">Sampai Tanggal:</label>
                <input type="date" name="available_to" value="{{ request('available_to') }}"
                    @change="submitForm()"
                    class="px-2.5 py-1.5 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand focus:border-brand bg-white shadow-2xs">
            </div>
        </div>
    </form>
</div>
