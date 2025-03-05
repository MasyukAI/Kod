<x-filament-panels::page>
    <div class="container mx-auto" x-data="searchKod">
        <div class="mb-6 block text-center font-inter text-4xl font-bold text-white">
            Secure your digital
            <span class="font-bold text-[#70db70]">Kod</span>
            name
        </div>
        <div class="mb-6 flex justify-center">
            <!-- Search Input -->
            <div id="search" class="w-full max-w-2xl">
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

                <!-- Bottom section with Kod options -->
                <div id="addToCart" class="w-full max-w-4xl">
                    <div class="{{ $country ? '' : 'gap-x-4' }} flex flex-row items-center justify-center">
                        <!-- Product Card for Global Kod -->
                        @if (! $global)
                            <div
                                class="flex w-full max-w-xl flex-col items-center rounded-lg border-2 border-green-300 bg-white p-6 shadow-lg transition duration-300 hover:border-green-500 md:w-1/2"
                            >
                                <div>
                                    <div class="mb-3 text-center">
                                        <span class="inline-flex items-center text-2xl font-bold text-black">
                                            <x-gmdi-chevron-left-r class="h-8 w-8" />
                                            <span class="align-middle">{{ $searchKod }}</span>
                                            <x-gmdi-chevron-right-r class="h-8 w-8" />
                                        </span>
                                    </div>
                                    <p class="mb-4 text-sm text-green-600">
                                        Link : {{ config('app.url') . '/' . $searchKod }}
                                    </p>
                                    <p class="mb-4 text-sm text-green-600">
                                        Hub : {{ config('app.url') . '/@' . $searchKod }}
                                    </p>
                                    <p class="text-md mb-4 font-bold text-green-700">
                                        Start your global presence for just $997
                                    </p>
                                    <p class="text-md mb-4 font-bold text-green-700">Renews at $97 / year</p>
                                    <p class="text-green-700">
                                        This Kod allows your brand to be recognized globally without any
                                        country-specific perceptions.
                                    </p>
                                </div>
                                <x-filament::button
                                    wire:click="addToCart(1, '{{ $searchKod }}', 997)"
                                    :disabled="$isKodInCart"
                                    icon="heroicon-o-shopping-cart"
                                    class="mt-5 rounded-lg px-4 py-2 font-bold text-white transition duration-300"
                                >
                                    {{ $isKodInCart ? 'Item in Cart' : 'Add to Cart' }}
                                </x-filament::button>
                            </div>
                        @endif

                        <!-- Product Card for Country Specific Kod -->
                        @if (! $country)
                            <div
                                class="flex w-full max-w-xl flex-col items-center rounded-lg border-2 border-green-300 bg-white p-6 shadow-lg transition duration-300 hover:border-green-500 md:w-1/2"
                            >
                                <div>
                                    <div class="mb-3 text-center">
                                        <span class="inline-flex items-center text-2xl font-bold text-black">
                                            <x-gmdi-chevron-left-r class="h-8 w-8" />
                                            <span class="align-middle">
                                                {{ auth()->user()?->country?->iso2 . '/' . $searchKod }}
                                            </span>
                                            <x-gmdi-chevron-right-r class="h-8 w-8" />
                                        </span>
                                    </div>
                                    <p class="mb-4 text-sm text-green-600">
                                        Link :
                                        {{ config('app.url') . '/' . auth()->user()?->country?->iso2 . '/' . $searchKod }}
                                    </p>
                                    <p class="mb-4 text-sm text-green-600">
                                        Hub :
                                        {{ config('app.url') . '/@' . auth()->user()?->country?->iso2 . '/' . $searchKod }}
                                    </p>
                                    <p class="text-md mb-4 font-bold text-green-700">
                                        Establish your presence in {{ auth()->user()?->country?->name }} for just $97
                                    </p>
                                    <p class="text-md mb-4 font-bold text-green-700">Renews at $97 / year</p>
                                    <p class="text-green-700">
                                        This Kod gives your brand identity within a specific country, perfect for
                                        localized markets.
                                    </p>
                                </div>
                                <x-filament::button
                                    wire:click="addToCart(2, '{{ auth()->user()?->country?->iso2 . '/' . $searchKod }}', 97)"
                                    :disabled="$isKodCountryInCart"
                                    icon="heroicon-o-shopping-cart"
                                    class="mt-5 rounded-lg px-4 py-2 font-bold text-white transition duration-300"
                                >
                                    {{ $isKodCountryInCart ? 'Item in Cart' : 'Add to Cart' }}
                                </x-filament::button>
                            </div>
                        @endif
                    </div>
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

        <div
            class="mx-auto w-full max-w-4xl rounded-lg bg-gradient-to-br from-green-100 to-green-50 p-8 shadow-xl transition-shadow hover:shadow-2xl"
        >
            <h2 class="text-center text-3xl font-extrabold text-black">Unlock the Power of Your Kod</h2>
            <p class="mt-2 text-center text-lg text-green-700">
                Claim your unique digital identity and ensure no one else can own it. Missing out means losing your
                place in the digital space.
            </p>
            <ul class="mt-6 space-y-4 text-green-700">
                <li class="flex items-start">
                    <svg class="mr-3 h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <div>
                        <p class="font-semibold text-black">Exclusive Ownership</p>
                        <p class="text-sm">
                            Be the sole owner of a Kod—your unique, digital badge. Act now, or let someone else define
                            their identity before you.
                        </p>
                    </div>
                </li>
                <li class="flex items-start">
                    <svg class="mr-3 h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <div>
                        <p class="font-semibold text-black">Unmatched Branding Potential</p>
                        <p class="text-sm">
                            Secure a Kod that represents you perfectly. Don’t let competitors shape their narrative
                            before you shape yours.
                        </p>
                    </div>
                </li>
                <li class="flex items-start">
                    <svg class="mr-3 h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <div>
                        <p class="font-semibold text-black">Real-Time Adaptability</p>
                        <p class="text-sm">
                            Adjust your Kod instantly as your strategy evolves. Stay ahead of the game while keeping
                            your brand intact.
                        </p>
                    </div>
                </li>
                <li class="flex items-start">
                    <svg class="mr-3 h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <div>
                        <p class="font-semibold text-black">Targeted Access</p>
                        <p class="text-sm">
                            Reach the right audience with passcodes & passwords. Without a Kod, you risk losing that
                            precision.
                        </p>
                    </div>
                </li>
                <li class="flex items-start">
                    <svg class="mr-3 h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <div>
                        <p class="font-semibold text-black">Comprehensive Analytics</p>
                        <p class="text-sm">
                            Track user behavior and interactions, making smarter, data-driven decisions. Without
                            analytics, you’re blind to growth opportunities.
                        </p>
                    </div>
                </li>
                <li class="flex items-start">
                    <svg class="mr-3 h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <div>
                        <p class="font-semibold text-black">Seamless User Experience</p>
                        <p class="text-sm">
                            Ensure a smooth journey for your audience with direct, easy-to-remember kod. No confusion,
                            just smooth access.
                        </p>
                    </div>
                </li>
                <li class="flex items-start">
                    <svg class="mr-3 h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <div>
                        <p class="font-semibold text-black">Ongoing Evolution</p>
                        <p class="text-sm">
                            Kod is continuously updated with new features and possibilities. Don’t miss the wave of
                            digital transformation.
                        </p>
                    </div>
                </li>
            </ul>
            <div class="mt-8 text-center">
                <a href="{{ $available ? '#addToCart' : '#search' }}">
                    <button
                        type="button"
                        class="mb-2 me-2 rounded-lg bg-gradient-to-r from-lime-200 via-lime-400 to-lime-500 px-5 py-2.5 text-center text-3xl font-extrabold text-gray-900 hover:bg-gradient-to-br focus:outline-none focus:ring-lime-300 dark:focus:ring-lime-800"
                    >
                        Get Your Kod Today !
                    </button>
                </a>
                <p class="mt-3 text-base font-bold text-green-900">
                    Don’t wait—every moment you delay is a chance for someone else to claim it.
                </p>
            </div>
        </div>
    </div>
</x-filament-panels::page>
