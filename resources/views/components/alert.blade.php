@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mb-6 flex items-center justify-between p-4 bg-emerald-50/90 border border-emerald-200 text-emerald-800 rounded-2xl shadow-xs">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-check text-base"></i>
            </div>
            <span class="text-xs sm:text-sm font-bold">{{ session('success') }}</span>
        </div>
        <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 p-1.5 transition">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mb-6 flex items-center justify-between p-4 bg-rose-50/90 border border-rose-200 text-rose-800 rounded-2xl shadow-xs">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-exclamation text-base"></i>
            </div>
            <span class="text-xs sm:text-sm font-bold">{{ session('error') }}</span>
        </div>
        <button @click="show = false" class="text-rose-500 hover:text-rose-700 p-1.5 transition">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if ($errors->any())
    <div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mb-6 p-4 bg-rose-50/90 border border-rose-200 text-rose-800 rounded-2xl shadow-xs">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center space-x-2 font-bold text-xs sm:text-sm">
                <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                <span>Please correct the errors below:</span>
            </div>
            <button @click="show = false" class="text-rose-500 hover:text-rose-700 p-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <ul class="list-disc list-inside text-xs space-y-1 ml-2 text-rose-700 font-medium">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
