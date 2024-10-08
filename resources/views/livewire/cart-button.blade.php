<div class="relative" x-data="{ open: false }" @mouseover="open = true" @mouseleave="open = false">
    <button class="group flex items-center space-x-2 rounded px-4 py-2 font-bold text-white">
        <span class="inline-flex">
            @svg('heroicon-o-shopping-cart', 'group-hover:glow-cart h-6 w-6')
        </span>
    </button>

    <!-- Optionally, add a badge to show the number of items in the cart -->
    <div
        class="absolute right-0 mt-2 w-48 rounded-lg bg-white p-4 shadow-lg"
        x-show="open"
        @click.away="open = false"
    >
        @if ($cartCount > 0)
            <ul>
                @foreach (Cart::getContent() as $item)
                    <li class="flex justify-between py-1 text-sm">
                        <span>{{ $item->name }}</span>
                        <span>{{ $item->quantity }} x {{ $item->price }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-2 text-right">
                <strong>Total: {{ Cart::getTotal() }}</strong>
            </div>
        @else
            <p class="text-center text-gray-500">Your cart is empty.</p>
        @endif
    </div>
</div>
