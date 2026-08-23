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
                    <div x-data="{
                            open: false,
                            value: '{{ request('asset_type') }}',
                            label: '{{ collect($assetTypes)->firstWhere('value', request('asset_type'))?->getLabel() ?? 'Semua Tipe' }}'
                        }"
                        class="relative">
                        <input type="hidden" name="asset_type" x-model="value">
                        <button type="button" @click="open = !open"
                            class="flex items-center justify-between min-w-[130px] px-4 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                            <span x-text="label"></span>
                            <x-lucide-chevron-down class="w-4 h-4 transition-transform duration-200"
                                x-bind:class="open ? 'rotate-180' : ''" />
                        </button>

                        <div x-show="open" x-transition @click.outside="open = false"
                            class="absolute left-0 z-50 w-full mt-1 overflow-hidden bg-white border border-gray-200 rounded-lg shadow-lg">
                            <button type="button" @click="value=''; label='Semua Tipe'; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                Semua Tipe
                            </button>
                            @foreach ($assetTypes as $type)
                                <button type="button"
                                    @click="value='{{ $type->value }}'; label='{{ $type->getLabel() }}'; open=false;"
                                    class="w-full px-4 py-2 text-left hover:bg-gray-100">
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
                                'available_range' => 'Tersedia di Rentang Tanggal',
                                'borrowed' => 'Sedang Dipinjam',
                                'maintenance' => 'Dalam Perbaikan',
                                default => 'Semua Status'
                            })
                        }"
                        class="relative">
                        <input type="hidden" name="availability" x-model="value">
                        <button type="button" @click="open = !open"
                            class="flex items-center justify-between min-w-[180px] px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                            <span x-text="label"></span>
                            <x-lucide-chevron-down class="w-4 h-4 transition-transform duration-200"
                                x-bind:class="open ? 'rotate-180' : ''" />
                        </button>

                        <div x-show="open" x-transition @click.outside="open = false"
                            class="absolute left-0 z-50 w-full mt-1 overflow-hidden bg-white border border-gray-200 rounded-lg shadow-lg">
                            <button type="button" @click="value='all'; label='Semua Status'; showDateRange=false; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                Semua Status
                            </button>
                            <button type="button" @click="value='available_now'; label='Tersedia Sekarang'; showDateRange=false; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                Tersedia Sekarang
                            </button>
                            <button type="button" @click="value='available_range'; label='Tersedia di Rentang Tanggal'; showDateRange=true; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                Tersedia di Rentang Tanggal
                            </button>
                            <button type="button" @click="value='borrowed'; label='Sedang Dipinjam'; showDateRange=false; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                Sedang Dipinjam
                            </button>
                            <button type="button" @click="value='maintenance'; label='Dalam Perbaikan'; showDateRange=false; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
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
                            class="flex items-center justify-between min-w-[110px] px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg">
                            <span x-text="label"></span>
                            <x-lucide-chevron-down class="w-4 h-4 transition-transform duration-200"
                                x-bind:class="open ? 'rotate-180' : ''" />
                        </button>

                        <div x-show="open" x-transition @click.outside="open = false"
                            class="absolute left-0 z-50 w-full mt-1 overflow-hidden bg-white border border-gray-200 rounded-lg shadow-lg">
                            <button type="button" @click="value='latest'; label='Terbaru'; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                Terbaru
                            </button>
                            <button type="button" @click="value='oldest'; label='Terlama'; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                Terlama
                            </button>
                            <button type="button" @click="value='name_asc'; label='Nama A-Z'; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                Nama A-Z
                            </button>
                            <button type="button" @click="value='name_desc'; label='Nama Z-A'; open=false;"
                                class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                Nama Z-A
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Apply / Reset Filter Buttons --}}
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

        {{-- Collapsible Date Range Filter --}}
        <div x-show="showDateRange" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="flex flex-wrap gap-2 p-4 border border-indigo-200 rounded-lg bg-indigo-50">
            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-700 whitespace-nowrap">Dari Tanggal:</label>
                <input type="date" name="available_from" value="{{ request('available_from') }}"
                    class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-700 whitespace-nowrap">Sampai Tanggal:</label>
                <input type="date" name="available_to" value="{{ request('available_to') }}"
                    class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
        </div>
    </form>
</div>
