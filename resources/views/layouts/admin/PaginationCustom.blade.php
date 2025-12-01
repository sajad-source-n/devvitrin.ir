@if ($products->hasPages())
    <div class="flex justify-center space-x-2 mt-6">
        {{-- قبلی --}}
        @if ($products->onFirstPage())
            <span class="p-2 rounded-xl bg-white/10 text-gray-500">
                <x-lucide-chevron-left class="w-5 h-5" />
            </span>
        @else
            <button wire:click="previousPage" class="p-2 rounded-xl bg-white/20 hover:bg-white/30">
                <x-lucide-chevron-left class="w-5 h-5" />
            </button>
        @endif

        {{-- بعدی --}}
        @if ($products->hasMorePages())
            <button wire:click="nextPage" class="p-2 rounded-xl bg-white/20 hover:bg-white/30">
                <x-lucide-chevron-right class="w-5 h-5" />
            </button>
        @else
            <span class="p-2 rounded-xl bg-white/10 text-gray-500">
                <x-lucide-chevron-right class="w-5 h-5" />
            </span>
        @endif
    </div>
@endif
