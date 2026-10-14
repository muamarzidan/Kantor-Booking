@php
    $currentUser = Auth::user();
    $navUnreadCount = $currentUser ? \App\Models\Booking::query()->whereBelongsTo($currentUser)->unread()->count() : 0;
    $unreadBookings = $currentUser && $navUnreadCount > 0
        ? \App\Models\Booking::query()
            ->whereBelongsTo($currentUser)
            ->unread()
            ->with(['asset' => fn ($q) => $q->withTrashed()->select('id', 'name', 'image')])
            ->latest('updated_at')
            ->take(5)
            ->get()
        : collect();

    $canAccessAdmin = $currentUser && (
        $currentUser->hasAnyRole(['Super Admin', 'Admin']) ||
        $currentUser->canAccessPanel(app(\Filament\Panel::class))
    );
@endphp

<div x-data="{ open: false, showNotifDropdown: false, showLogoutModal: false }" class="sticky top-0 z-40">
    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200">
        <!-- Main Content -->
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 relative">
            <div class="flex justify-between h-16">
                <!-- Brand & Navigation -->
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <div class="flex items-baseline gap-1">
                            <span class="text-lg font-bold tracking-tight text-brand">Kantor<span class="text-primary">log</span></span>
                            <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider font-mono-code">App</span>
                        </div>
                    </a>
                    <div class="hidden space-x-6 sm:-my-px sm:flex">
                        <a href="{{ route('dashboard') }}#my-bookings"
                            class="inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-500 hover:text-brand border-b-2 border-transparent hover:border-brand-300 transition">
                            {{ __('Pinjaman Saya') }}
                        </a>
                    </div>
                </div>
                <!-- Notification & Profile (Desktop) -->
                <div class="hidden sm:flex sm:items-center sm:gap-3">
                    <button type="button" @click="showNotifDropdown = !showNotifDropdown"
                        class="relative p-2 text-slate-500 rounded-lg hover:text-brand hover:bg-slate-100 transition focus:outline-none cursor-pointer"
                        title="Notifikasi Status Pinjaman">
                        <x-lucide-bell class="w-5 h-5" />
                        @if ($navUnreadCount > 0)
                            <span class="absolute top-1 right-1 flex h-4 min-w-4 px-1 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white shadow-xs">
                                {{ $navUnreadCount }}
                            </span>
                        @endif
                    </button>
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 px-3 py-2 text-sm font-semibold text-slate-700 transition bg-white border border-slate-200 rounded-lg hover:bg-slate-50 focus:outline-none shadow-2xs cursor-pointer">
                                <div>{{ Auth::user()->name }}</div>
                                <x-lucide-chevron-down class="w-4 h-4 text-slate-400" />
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profil Akun') }}
                            </x-dropdown-link>
                            <!-- Authentication with Modal Confirmation Trigger -->
                            <button type="button" @click="showLogoutModal = true"
                                class="w-full text-left px-4 py-2 text-sm leading-5 text-red-600 hover:bg-red-50 focus:outline-none transition duration-150 ease-in-out cursor-pointer">
                                {{ __('Keluar (Logout)') }}
                            </button>
                        </x-slot>
                    </x-dropdown>
                </div>
                <!-- Notification & Hamburger (Mobile) -->
                <div class="flex items-center gap-2 sm:hidden">
                    <button type="button" @click="showNotifDropdown = !showNotifDropdown" class="relative p-2 text-slate-500 rounded-lg hover:bg-slate-100 focus:outline-none cursor-pointer" title="Notifikasi Status Pinjaman">
                        <x-lucide-bell class="w-5 h-5" />
                        @if ($navUnreadCount > 0)
                            <span class="absolute top-1 right-1 flex h-4 min-w-4 px-1 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white">
                                {{ $navUnreadCount }}
                            </span>
                        @endif
                    </button>
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 text-slate-500 rounded-lg hover:bg-slate-100 focus:outline-none cursor-pointer">
                        <x-lucide-menu x-show="!open" class="w-6 h-6" />
                        <x-lucide-x x-show="open" class="w-6 h-6" style="display: none;" />
                    </button>
                </div>
            </div>

            <!-- Unified Responsive Notification Dropdown (Mobile & Desktop) -->
            <div x-show="showNotifDropdown" @click.outside="showNotifDropdown = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                class="fixed inset-x-3 sm:inset-x-auto sm:absolute sm:right-6 lg:right-8 top-16 z-50 w-auto sm:w-96 mt-1 bg-white border border-slate-200 rounded-xl shadow-xl overflow-hidden"
                style="display: none;">
                <!-- Header -->
                <div class="p-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-slate-900">Notifikasi</span>
                        @if ($navUnreadCount > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-brand-100 text-brand-600">
                                {{ $navUnreadCount }} Baru
                            </span>
                        @endif
                    </div>
                    @if ($navUnreadCount > 0)
                        <form action="{{ route('bookings.mark-all-viewed') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="text-xs font-semibold text-brand hover:text-brand-800 hover:underline cursor-pointer">
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif
                </div>
                <!-- List -->
                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                    @forelse ($unreadBookings as $ub)
                        <div class="p-3.5 hover:bg-slate-50 transition">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-xs font-bold text-slate-900 line-clamp-1">
                                    {{ $ub->asset->name ?? 'Aset' }}
                                </p>
                                @if ($ub->status->value === 'approved')
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-emerald-100 text-emerald-800">
                                        Disetujui
                                    </span>
                                @elseif ($ub->status->value === 'rejected')
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-rose-100 text-rose-800">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-slate-100 text-slate-700">
                                        {{ $ub->status->getLabel() }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 font-mono-code">
                                {{ $ub->start_date->format('d M') }} - {{ $ub->end_date->format('d M Y') }}
                            </p>
                            @if ($ub->admin_note)
                                <p class="text-xs text-slate-700 mt-1.5 p-2 rounded bg-slate-100 border border-slate-200/60 leading-snug">
                                    <span class="font-semibold text-slate-900">Catatan:</span> {{ Str::limit($ub->admin_note, 70) }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <div class="p-6 text-center text-slate-400 text-xs">
                            <x-lucide-bell-off class="w-8 h-8 mx-auto mb-2 text-slate-300" />
                            Tidak ada notifikasi baru saat ini.
                        </div>
                    @endforelse
                </div>
                <!-- Footer -->
                <div class="p-2.5 border-t border-slate-100 bg-slate-50 text-center">
                    <a href="{{ route('dashboard') }}#my-bookings" @click="showNotifDropdown = false"
                        class="text-xs font-semibold text-brand hover:text-brand-800 hover:underline">
                        Lihat Semua Pinjaman Saya &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Responsive Navigation Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden border-b sm:hidden border-slate-200 bg-slate-50">
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('dashboard') . '#my-bookings'">
                    {{ __('Pinjaman Saya') }}
                </x-responsive-nav-link>
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-3 border-t border-slate-200">
                <div class="px-4">
                    <div class="text-base font-semibold text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="text-xs font-medium text-slate-500">{{ Auth::user()->email }}</div>
                </div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profil Akun') }}
                    </x-responsive-nav-link>
                    <button type="button" @click="showLogoutModal = true; open = false;"
                        class="w-full text-left pl-3 pr-4 py-2 border-l-4 border-transparent text-sm font-medium text-red-600 hover:bg-red-50 transition cursor-pointer">
                        {{ __('Keluar (Log Out)') }}
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Modal - Logout Confirmation  -->
    <div x-show="showLogoutModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
        style="background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);">

        <div x-show="showLogoutModal"
            @click.away="showLogoutModal = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-95"
            class="w-full max-w-md bg-white border border-slate-200 shadow-2xl rounded-2xl overflow-hidden">

            <div class="p-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 leading-snug">
                        Konfirmasi Keluar (Logout)
                    </h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Apakah Anda yakin ingin keluar dari website ini? Anda harus memasukkan email dan password lagi untuk masuk kembali.
                    </p>
                </div>
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
                <button type="button" @click="showLogoutModal = false"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-2xs cursor-pointer">
                    Batal
                </button>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-brand rounded-lg hover:bg-brand-800 transition shadow-xs cursor-pointer">
                        <x-lucide-log-out class="w-3.5 h-3.5" />
                        <span>Ya, Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
