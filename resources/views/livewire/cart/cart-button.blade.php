<div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
    <x-filament::icon-button
        icon="heroicon-o-shopping-cart"
        label="Mark notifications as read"
        class="text-green-400 hover:text-green-500"
    >
        <x-slot name="badge">
            @if ($itemCount > 0)
                <span class="rounded-full bg-green-600 px-2 py-0.5 text-green-100">
                    {{ $itemCount }}
                </span>
            @endif
        </x-slot>
    </x-filament::icon-button>

    <!-- Dropdown menu -->
    <div
        x-show="open"
        class="absolute right-0 mt-2 w-72 rounded-lg border border-green-600 bg-gray-900 text-green-400 shadow-2xl"
        x-cloak
    >
        <div class="p-4">
            @if ($itemCount > 0)
                {{-- <ul class="divide-y divide-green-700"> --}}
                {{-- @foreach ($cartItems as $item) --}}
                {{-- <li class="flex justify-between items-center py-2"> --}}
                {{-- <span class="text-green-300">{{ $item->name }}</span> --}}
                {{-- <span class="text-green-500">{{ $item->quantity }} x ${{ number_format($item->price, 2) }}</span> --}}
                {{-- </li> --}}
                {{-- @endforeach --}}
                {{-- </ul> --}}
                <div class="mt-4 flex justify-center">
                    <button
                        class="rounded bg-green-700 px-4 py-2 text-green-100 transition-all duration-200 ease-in-out hover:bg-green-600"
                        @click="window.location.href = '/cart'"
                    >
                        View Cart
                    </button>
                </div>
            @else
                <p class="text-center text-green-500">Your cart is empty</p>
            @endif
        </div>
    </div>
</div>
