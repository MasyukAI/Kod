<x-filament::button
    wire:click="addToCart"
    {{-- disabled="{{ $this->isItemInCart() }}" --}}
    icon="heroicon-o-shopping-cart"
    class="mt-5 rounded-lg px-4 py-2 font-bold text-white transition duration-300"
>
    {{ $this->isItemInCart() ? 'Item in Cart' : 'Add to Cart' }}
</x-filament::button>
