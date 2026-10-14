<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Main Content -->
    <form method="POST" action="{{ route('login') }}" x-data="{ isSubmitting: false }" @submit="isSubmitting = true">
        @csrf
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full focus:border-brand focus:ring-brand" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <!-- Password -->
        <div class="mt-4" x-data="{ showPassword: false }">
            <x-input-label for="password" :value="__('Password')" />

            <div class="relative mt-1">
                <x-text-input id="password"
                    class="block w-full pr-10 focus:border-brand focus:ring-brand"
                    type="password"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    name="password"
                    required
                    autocomplete="current-password" />

                <button type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-brand focus:outline-none cursor-pointer"
                    :title="showPassword ? 'Sembunyikan password' : 'Lihat password'"
                    tabindex="-1">
                    <x-lucide-eye x-show="!showPassword" class="w-5 h-5" />
                    <x-lucide-eye-off x-show="showPassword" class="w-5 h-5" style="display: none;" />
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-brand shadow-sm focus:ring-brand" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400 select-none">Ingat Saya</span>
            </label>
        </div>
        <!-- Action Button -->
        <div class="flex items-center justify-end mt-6">
            <button type="submit" 
                    :disabled="isSubmitting"
                    class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-brand hover:bg-slate-800 text-white font-medium text-sm rounded-lg shadow-sm transition disabled:opacity-75 disabled:cursor-not-allowed">
                <template x-if="isSubmitting">
                    <span class="inline-flex items-center">
                        <x-lucide-loader-2 class="w-4 h-4 animate-spin me-2" />
                        <span>Memproses Masuk...</span>
                    </span>
                </template>
                <template x-if="!isSubmitting">
                    <span class="inline-flex items-center">
                        <x-lucide-log-in class="w-4 h-4 me-2" />
                        <span>Masuk</span>
                    </span>
                </template>
            </button>
        </div>
    </form>
</x-guest-layout>
