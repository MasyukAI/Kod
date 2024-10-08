<x-filament-panels::page>
    <div class="container mx-auto py-8">
        <div class="flex justify-center">
            <!-- Search Input -->
            <div class="w-full max-w-2xl">
                <div class="relative text-black">
                    <!-- Search Input with Gradient Outline -->
                    <input
                        type="text"
                        wire:model.debounce.500ms="search"
                        class="h-14 w-full rounded-lg border bg-white p-0.5 shadow transition-all duration-75 ease-in focus:outline-none focus:ring-4 focus:ring-lime-200 dark:bg-gray-900"
                        placeholder="Type the Kod you are looking for..."
                        style="
                            /*border: 2px solid transparent;*/
                            background-image: linear-gradient(white, white), linear-gradient(to right, #5eead4, #bef264);
                            background-origin: border-box;
                            background-clip: content-box, border-box;
                        "
                    />

                    <!-- Search Button with Gradient Style -->
                    <button
                        wire:click="search"
                        class="absolute inset-y-0 right-0 flex items-center rounded-lg bg-gradient-to-r from-teal-200 to-lime-200 px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gradient-to-l hover:from-teal-200 hover:to-lime-200 focus:outline-none focus:ring-4 focus:ring-lime-200"
                    >
                        Search
                    </button>
                </div>
            </div>
        </div>

        <!-- Search Results Section -->
        @if (! empty($searchKod))
            <div class="mt-8">
                @if ($available)
                    <h2 class="mb-4 text-lg font-semibold">Search Results for "{{ $searchKod }}"</h2>

                    <div class="grid grid-cols-1 gap-4">
                        <div class="rounded-lg border p-4 shadow transition-all hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                <!-- Kod Name -->
                                <div>
                                    <span class="text-xl font-bold">{{ $searchKod }}</span>
                                    @if ($available)
                                        <span class="ml-2 text-green-600">(Available)</span>
                                    @else
                                        <span class="ml-2 text-red-600">(Taken)</span>
                                    @endif
                                </div>

                                <!-- Price and Purchase Button -->
                                <div class="text-right">
                                    @if ($available)
                                        <span class="block text-sm font-semibold text-gray-600">
                                            Price: ${{ 'RM100' }}
                                        </span>
                                        <button
                                            wire:click="purchase('{{ $searchKod }}')"
                                            class="mt-2 rounded-lg bg-green-500 px-4 py-2 font-semibold text-white hover:bg-green-600"
                                        >
                                            Buy Now
                                        </button>
                                    @else
                                        <span class="block text-sm italic text-gray-500">Kod is already taken</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="mt-4 text-gray-600">No Kods found for "{{ $searchKod }}". Try another search.</p>
                @endif
            </div>
        @endif
    </div>
</x-filament-panels::page>
