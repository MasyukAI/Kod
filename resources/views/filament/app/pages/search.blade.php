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
                                x-ref="searchKod"
                                class="searchKod"
                                @keydown="handleKeydown($event)"
                                @input="handleInput($event)"
                                @paste="handlePasteKod($event)"
                                placeholder="Type the Kod you are looking for..."
                                autocomplete="off"
                                autocapitalize="off"
                                autofocus="true"
                                maxlength="33"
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

                        <!-- Checkbox for checking Kod with Country Initial -->
                    </x-filament::input.wrapper>

                    @error('searchKod')
                        <div class="mt-2 rounded-md border border-red-300 bg-red-100 px-4 py-2 text-sm text-red-800">
                            {{ $message }}
                        </div>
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

                    @if (! $global)
                        <div
                            class="flex items-center justify-between rounded-lg border-2 border-green-300 bg-white p-6 shadow-lg transition duration-300 hover:border-green-500"
                        >
                            <div>
                                <span class="inline-flex items-center text-2xl font-bold text-black">
                                    <x-gmdi-chevron-left-r class="h-8 w-8" />
                                    <span class="align-middle">{{ $searchKod }}</span>
                                    <x-gmdi-chevron-right-r class="h-8 w-8" />
                                </span>
                                <p class="mb-4 text-sm text-green-600">
                                    Link : {{ config('app.url') . '/' . $searchKod }}
                                </p>
                                <p class="mb-4 text-sm text-green-600">
                                    Hub : {{ config('app.url') . '/@' . $searchKod }}
                                </p>
                                <p class="mb-4 text-lg font-bold text-green-700">$997 / year</p>
                                <p class="mb-4 text-lg font-bold text-green-700">Renews at $97 / year</p>
                                <p class="text-green-700">
                                    This Kod allows your brand to be recognized globally without any country-specific
                                    restrictions.
                                </p>
                            </div>
                            <livewire:cart.add-to-cart type="kod" name="{{ $searchKod }}" price="997" />
                        </div>
                    @endif

                    <!-- Product Card for Country Specific Kod -->
                    @if (! $country)
                        <div
                            class="flex items-center justify-between rounded-lg border-2 border-green-300 bg-white p-6 shadow-lg transition duration-300 hover:border-green-500"
                        >
                            <div>
                                <span class="inline-flex items-center text-2xl font-bold text-black">
                                    <x-gmdi-chevron-left-r class="h-8 w-8" />
                                    <span class="align-middle">
                                        {{ auth()->user()->country_code . '/' . $searchKod }}
                                    </span>
                                    <x-gmdi-chevron-right-r class="h-8 w-8" />
                                </span>
                                <p class="mb-4 text-sm text-green-600">
                                    Link :
                                    {{ config('app.url') . '/' . auth()->user()->country_code . '/' . $searchKod }}
                                </p>
                                <p class="mb-4 text-sm text-green-600">
                                    Hub :
                                    {{ config('app.url') . '/@' . auth()->user()->country_code . '/' . $searchKod }}
                                </p>
                                <p class="mb-4 text-lg font-bold text-green-700">$97 / year</p>
                                <p class="mb-4 text-lg font-bold text-green-700">Renews at $97 / year</p>
                                <p class="text-green-700">
                                    This Kod gives your brand identity within a specific country, perfect for localized
                                    markets.
                                </p>
                            </div>
                            <livewire:cart.add-to-cart
                                type="kod"
                                name="{{ auth()->user()->country_code . '/' . $searchKod }}"
                                price="97"
                            />
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @if (! $available && ! is_null($available))
            <div class="flex flex-col items-center space-y-8 p-4">
                <!-- Top section with message about Kod unavailability -->
                <div class="w-full max-w-4xl rounded-lg bg-red-100 p-6 shadow-lg">
                    <h2 class="text-2xl font-bold text-red-800">Kod Currently Unavailable</h2>
                    <p class="mt-4 text-red-700">
                        We're sorry, but the Kod you're looking for is currently unavailable for purchase. However, you
                        can explore other options to find the perfect Kod for your brand!
                    </p>
                </div>

                <!-- Bottom section with suggestion to search for other Kod -->
                <div class="w-full max-w-4xl space-y-6">
                    <div
                        class="flex items-center justify-between rounded-lg border-2 border-red-300 bg-white p-6 shadow-lg transition duration-300 hover:border-red-500"
                    >
                        <div>
                            <h3 class="text-xl font-semibold text-red-800">Search for Alternative Kod</h3>
                            <p class="mb-4 text-sm text-red-600">Consider looking for other Kod options:</p>
                            <ul class="ml-5 list-disc text-red-700">
                                <li>Explore Global Kod options.</li>
                                <li>Check Kod with Country Initials for localized identity.</li>
                                <li>Visit our Kod catalog for more choices.</li>
                            </ul>
                        </div>
                        <a
                            href="/search"
                            class="ml-6 rounded-lg bg-red-500 px-4 py-2 font-bold text-white transition duration-300 hover:bg-red-600"
                        >
                            Search Now
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
