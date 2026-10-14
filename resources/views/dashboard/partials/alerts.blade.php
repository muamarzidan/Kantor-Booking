@if (session('success'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2"
        class="relative p-4 mt-4 text-sm text-green-800 border-l-4 border-green-500 rounded-lg bg-green-50 shadow-2xs"
        role="alert">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <x-lucide-check-circle-2 class="w-5 h-5 text-green-600 shrink-0" />
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button @click="show = false"
                class="text-green-600 transition hover:text-green-800 focus:outline-none cursor-pointer">
                <x-lucide-x class="w-4 h-4" />
            </button>
        </div>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2"
        class="relative p-4 mt-4 text-sm text-red-800 border-l-4 border-red-500 rounded-lg bg-red-50 shadow-2xs"
        role="alert">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <x-lucide-alert-circle class="w-5 h-5 text-red-600 shrink-0" />
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button @click="show = false"
                class="text-red-600 transition hover:text-red-800 focus:outline-none cursor-pointer">
                <x-lucide-x class="w-4 h-4" />
            </button>
        </div>
    </div>
@endif

@if ($errors->any())
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 7000)" x-show="show"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2"
        class="p-4 mt-4 text-sm text-red-800 border-l-4 border-red-500 rounded-lg bg-red-50 shadow-2xs" role="alert">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <x-lucide-alert-circle class="w-5 h-5 mt-0.5 text-red-600 shrink-0" />
                <ul class="pl-5 space-y-1 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button @click="show = false"
                class="text-red-600 transition hover:text-red-800 focus:outline-none cursor-pointer">
                <x-lucide-x class="w-4 h-4" />
            </button>
        </div>
    </div>
@endif