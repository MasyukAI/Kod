<div class="relative">
    <button class="group flex items-center space-x-2 rounded px-4 py-2 font-bold text-white">
        <span class="inline-flex">
            @svg('heroicon-o-shopping-cart', 'group-hover:glow-cart h-6 w-6')
        </span>
    </button>

    <!-- Optionally, add a badge to show the number of items in the cart -->
    @if ($cartCount > 0)
        <span
            class="absolute right-0 top-0 inline-flex items-center justify-center rounded-full bg-red-600 px-2 py-1 text-xs font-bold leading-none text-red-100"
        >
            {{ $cartCount }}
        </span>
    @endif
</div>
