<x-filament-panels::page>
    <div class="container mx-auto mt-5" x-data="searchKod">
        <div class="mb-10 block text-center font-inter text-4xl font-bold text-white">
            Secure your digital
            <span class="font-bold text-[#70db70]">Kod</span>
            name
        </div>
        <div class="flex justify-center">
            <!-- Search Input -->
            <div class="w-full max-w-2xl">
                <x-filament::input.wrapper :valid="! $errors->has('searchKod')">
                    <div class="relative">
                        <!-- Search Input using Filament input component -->
                        <x-filament::input
                            type="text"
                            wire:model.debounce.500ms="searchKod"
                            class="searchKod"
                            placeholder="Type the Kod you are looking for..."
                            autocomplete="off"
                            autocapitalize="off"
                            autofocus="true"
                        />

                        <!-- Search Button with Integrated Style -->
                        <button
                            wire:click="search"
                            class="group absolute inset-y-0 right-0 flex h-14 items-center justify-center rounded-r-lg bg-gradient-to-br from-teal-300 to-lime-300 text-black"
                        >
                            <span class="relative px-5 font-bold">Search</span>
                        </button>
                    </div>
                </x-filament::input.wrapper>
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
