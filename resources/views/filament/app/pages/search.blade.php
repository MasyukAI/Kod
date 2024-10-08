<x-filament-panels::page>
    <div class="container mx-auto" x-data="searchKod">
        <div class="mb-6 block text-center font-inter text-4xl font-bold text-white">
            Secure your digital
            <span class="font-bold text-[#70db70]">Kod</span>
            name
        </div>
        <div class="mb-6 flex justify-center">
            <!-- Search Input -->
            <div class="w-full max-w-2xl">
                <form wire:submit.prevent="search">
                    <x-filament::input.wrapper :valid="! $errors->has('searchKod')">
                        <div class="relative">
                            <!-- Search Input using Filament input component -->
                            <x-filament::input
                                type="text"
                                wire:model="searchKod"
                                x-model="searchKod"
                                class="searchKod"
                                placeholder="Type the Kod you are looking for..."
                                autocomplete="off"
                                autocapitalize="off"
                                autofocus="true"
                            />

                            <!-- Search Button with Integrated Style -->
                            <button
                                type="submit"
                                wire:click="search"
                                :disabled="!searchKod.trim()"
                                class="group absolute inset-y-0 right-0 flex h-14 items-center justify-center rounded-r-lg bg-gradient-to-br from-teal-300 to-lime-300 text-black"
                            >
                                <span class="relative px-5 font-bold">Search</span>
                            </button>
                        </div>
                    </x-filament::input.wrapper>

                    @error('searchKod')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </form>
            </div>
        </div>

        <!-- Search Results Section -->
        @if ($available)
            <div class="flex flex-col items-center space-y-8 p-4">
                <!-- Top section with benefits or features -->
                <div class="w-full max-w-4xl rounded-lg bg-green-100 p-6 shadow-lg">
                    <h2 class="text-2xl font-bold text-green-800">What You Get with Your Kod</h2>
                    <ul class="mt-4 space-y-2 text-green-700">
                        <li class="flex items-center">
                            <svg class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            Unique brand identity with your Kod.
                        </li>
                        <li class="flex items-center">
                            <svg class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            Visibility in the global marketplace.
                        </li>
                        <li class="flex items-center">
                            <svg class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            Protection and security for your brand.
                        </li>
                        <li class="flex items-center">
                            <svg class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            Easy to manage and update.
                        </li>
                    </ul>
                </div>

                <!-- Bottom section with Kod options in two rows -->
                <div class="w-full max-w-4xl space-y-6">
                    <!-- Product Card for Global Kod -->
                    <div
                        class="flex items-center justify-between rounded-lg border-2 border-green-300 bg-white p-6 shadow-lg transition duration-300 hover:border-green-500"
                    >
                        <div>
                            <h3 class="text-xl font-semibold text-green-800">Global Kod</h3>
                            <p class="mb-4 text-sm text-green-600">e.g., &lt;adidas&gt;</p>
                            <p class="mb-4 text-lg font-bold text-green-700">$299</p>
                            <p class="text-green-700">
                                This Kod allows your brand to be recognized globally without any country-specific
                                restrictions.
                            </p>
                        </div>
                        <button
                            class="ml-6 rounded-lg bg-green-500 px-4 py-2 font-bold text-white transition duration-300 hover:bg-green-600"
                        >
                            Add to Cart
                        </button>
                    </div>

                    <!-- Product Card for Country Specific Kod -->
                    <div
                        class="flex items-center justify-between rounded-lg border-2 border-green-300 bg-white p-6 shadow-lg transition duration-300 hover:border-green-500"
                    >
                        <div>
                            <h3 class="text-xl font-semibold text-green-800">Kod with Country Initials</h3>
                            <p class="mb-4 text-sm text-green-600">e.g., &lt;my/adidas&gt;</p>
                            <p class="mb-4 text-lg font-bold text-green-700">$199</p>
                            <p class="text-green-700">
                                This Kod gives your brand identity within a specific country, perfect for localized
                                markets.
                            </p>
                        </div>
                        <button
                            class="ml-6 rounded-lg bg-green-500 px-4 py-2 font-bold text-white transition duration-300 hover:bg-green-600"
                        >
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
