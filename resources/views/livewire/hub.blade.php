<div class="flex min-h-screen flex-col hub-container"
    @if($hubZone && $hubZone->styles)
        style="{{ $this->generateCssFromStyles($hubZone->styles) }}"
    @endif
>
    <!-- Main Content -->
    <div class="flex-grow overflow-y-auto scrollable-content">
        <!-- Your existing content -->
        <div class="mt-5 flex justify-center pb-0"> <!-- Added pb-16 for footer space -->
            <div class="relative z-10 w-11/12 pb-0 md:w-4/5 lg:w-3/5 xl:w-6/12 2xl:w-5/12">
                @php
                    $lightLogoUrl = $lightLogoUrl ?: Storage::url('ui/logo.png');
                    $darkLogoUrl = $darkLogoUrl ?: Storage::url('ui/logo-dark.png');
                @endphp

                <img
                    @class([
                        'm-auto my-10',
                        // Avatar styling with better fit
                        'h-28 w-28 rounded-full border border-gray-400 dark:border-black object-contain bg-white dark:bg-gray-900 transition-all duration-200' => $hubZone?->is_avatar,
                        // Default logo styling
                        'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]' => !$hubZone?->is_avatar,
                    ])
                    :src="$store.theme.dark ? '{{ $darkLogoUrl }}' : '{{ $lightLogoUrl }}'"
                    alt="Kod"
                    aria-label="Kod"
                />

                <h1 class="mb-5 mt-3 text-center text-2xl font-extrabold">
                    <a href="{{ config('app.url') . '/' . $inputKod }}" target="_blank">
                        <span class="kod-value-style inline-flex items-center">
                            <x-gmdi-chevron-left-r class="h-8 w-8 dark:text-[#00FF00] text-black" />
                            <span class="align-middle">{{ $inputKod }}</span>
                            <x-gmdi-chevron-right-r class="h-8 w-8 dark:text-[#00FF00] text-black" />
                        </span>
                    </a>
                </h1>

                <!-- Header -->
                @if($hubZone && $hubZone->show_header && $hubZone->header)
                    <div class="hub-header p-1.5 prose dark:prose-invert dark:text-white text-black">
                        {!! tiptap_converter()->asHTML($hubZone->header) !!}
                    </div>
                @endif

                <div class="subs-list p-1.5 overflow-hidden">
                    @if (isset($hubs[0]['sub']))
                        @foreach ($hubs as $sub)
                            <x-hub.hub-link :sub="$sub" :inputKod="$inputKod" wire:key="{{ $sub->sub }}" />
                        @endforeach
                    @endif
                </div>

                <!-- Footer -->
                @if($hubZone && $hubZone->show_footer && $hubZone->footer)
                    <div class="hub-footer p-1.5 prose dark:prose-invert dark:text-white text-black">
                        {!! tiptap_converter()->asHTML($hubZone->footer) !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
