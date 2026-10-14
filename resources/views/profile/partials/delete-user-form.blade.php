<section class="space-y-6">
    <!-- Header  -->
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Hapus Akun') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Setelah akun Anda dihapus, semua sumber daya ataupun akses ke halaman ini akan dihapus secara permanen.') }}
        </p>
    </header>

    <!-- Status Penghapusan Akun  -->
    @if (($unreturnedBookingsCount ?? 0) > 0)
        <div class="p-4 rounded-xl border border-amber-200 bg-amber-50 text-amber-900">
            <div class="flex items-start gap-3">
                <x-lucide-alert-triangle class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
                <div class="text-sm">
                    <p class="font-bold">Penghapusan Akun Ditangguhkan</p>
                    <p class="mt-1 text-amber-800">
                        Anda saat ini memiliki <strong>{{ $unreturnedBookingsCount }}</strong> permohonan atau peminjaman aset yang masih aktif/belum dikembalikan. Harap selesaikan peminjaman dan kembalikan semua aset terlebih dahulu sebelum dapat menghapus akun Anda.
                    </p>
                </div>
            </div>
        </div>

        <div>
            <button type="button" disabled
                class="inline-flex items-center px-4 py-2 bg-slate-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest cursor-not-allowed opacity-60">
                {{ __('Hapus Akun (Terkunci)') }}
            </button>
            <p class="mt-1.5 text-xs text-slate-500">
                Tombol hapus akun terkunci sampai semua aset pinjaman berstatus dikembalikan.
            </p>
        </div>
    @else
        @if ($errors->userDeletion->has('userDeletion'))
            <div class="p-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 text-sm">
                {{ $errors->userDeletion->first('userDeletion') }}
            </div>
        @endif
        <x-danger-button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >{{ __('Hapus Akun') }}</x-danger-button>
        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                @csrf
                @method('delete')
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Apakah kamu yakin untuk menghapus akunmu?') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Setelah akun dihapus, semua sumber daya dan data yang terkait dengan akun tersebut akan dihapus secara permanen. Silakan masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun.') }}
                </p>
                @if ($errors->userDeletion->has('userDeletion'))
                    <div class="mt-4 p-3 rounded-lg border border-rose-200 bg-rose-50 text-rose-800 text-xs font-medium">
                        {{ $errors->userDeletion->first('userDeletion') }}
                    </div>
                @endif
                <div class="mt-6">
                    <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        class="mt-1 block w-3/4"
                        placeholder="{{ __('Password') }}"
                    />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                </div>
                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Batal') }}
                    </x-secondary-button>
                    <x-danger-button class="ms-3">
                        {{ __('Hapus Akun') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>
    @endif
</section>
