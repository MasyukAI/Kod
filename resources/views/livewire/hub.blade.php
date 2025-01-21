<div class="flex min-h-screen flex-col">
    <!-- Main Content -->
    <div class="flex-grow">
        <!-- Your existing content -->
        <div class="mt-5 flex justify-center">
            <div class="relative z-10 w-11/12 pb-10 md:w-2/5">
                @php
                    $lightLogoUrl = $lightLogoUrl ?: Storage::url('images/ui/logo.png');
                    $darkLogoUrl = $darkLogoUrl ?: Storage::url('images/ui/logo.png');
                @endphp

                <div 
                    x-data="{ loaded: false }"
                    x-cloak 
                    class="relative m-auto"
                >
                    <!-- Light theme logo -->
                    <img
                        class="m-auto max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px] transition-opacity duration-300"
                        :class="{ 
                            'opacity-0 absolute': $store.theme.dark,
                            'opacity-100': !$store.theme.dark && loaded
                        }"
                        src="{{ $lightLogoUrl }}"
                        alt="Kod"
                        aria-label="Kod"
                        @load="loaded = true"
                    />

                    <!-- Dark theme logo -->
                    <img
                        class="m-auto max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px] transition-opacity duration-300"
                        :class="{
                            'opacity-0 absolute': !$store.theme.dark,
                            'opacity-100': $store.theme.dark && loaded
                        }"
                        src="{{ $darkLogoUrl }}"
                        alt="Kod"
                        aria-label="Kod"
                        @load="loaded = true"
                    />

                    <!-- Loading placeholder -->
                    <div 
                        class="m-auto max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px] animate-pulse bg-gray-200 dark:bg-gray-700"
                        :class="{ 'hidden': loaded }"
                    ></div>
                </div>

                <h1 class="mb-5 mt-3 text-center text-2xl font-extrabold">
                    <a href="{{ config('app.url') . '/' . $inputKod }}" target="_blank">
                        <span class="kod-value-style inline-flex items-center">
                            <x-gmdi-chevron-left-r class="h-8 w-8 dark:text-[#00FF00] text-black" />
                            <span class="align-middle">{{ $inputKod }}</span>
                            <x-gmdi-chevron-right-r class="h-8 w-8 dark:text-[#00FF00] text-black" />
                        </span>
                    </a>
                </h1>

                @if (isset($hubs[0]['sub']))
                    @foreach ($hubs as $sub)
                        <x-hub.hub-link :sub="$sub" :inputKod="$inputKod" wire:key="{{ $sub->sub }}" />
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
