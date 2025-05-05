<div class="flex min-h-screen flex-col hub-container">
    <!-- Main Content -->
    <div class="flex-grow overflow-y-auto scrollable-content">
        <!-- Your existing content -->
        <div class="mt-5 flex justify-center pb-0"> <!-- Added pb-16 for footer space -->
            <div class="relative z-10 w-11/12 pb-0 md:w-4/5 lg:w-3/5 xl:w-6/12 2xl:w-5/12 max-w-prose">
                <img
                    @class([
                        'm-auto mt-10 mb-4 cursor-pointer',
                        'h-28 w-28 rounded-full border border-gray-400 dark:border-gray-100 object-contain bg-white dark:bg-black transition-all duration-200' => $kod->hubZone?->is_avatar,
                        'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]' => !$kod->hubZone?->is_avatar,
                    ])
                    :src="$store.theme.dark ? '{{ $darkLogoUrl }}' : '{{ $lightLogoUrl }}'"
                    alt="Kod"
                    aria-label="Kod" 
                    onclick="document.getElementById('logo-dialog').showModal()"
                />

                <h1 class="text-center text-2xl font-extrabold">
                    <a href="{{ config('app.url') . '/' . $inputKod }}" target="_blank">
                        <span class="kod-value-style inline-flex items-center">
                            <x-gmdi-chevron-left-r class="h-8 w-8 dark:text-[#00FF00] text-black" />
                                <span class="align-middle root-kod">{{ strtolower($inputKod) }}</span>
                            <x-gmdi-chevron-right-r class="h-8 w-8 dark:text-[#00FF00] text-black" />
                        </span>
                    </a>
                </h1>

                <!-- Native HTML dialog element for the logo modal with solid background -->
                <dialog 
                    id="logo-dialog"
                    class="backdrop:bg-black backdrop:opacity-90 p-0 dark:bg-black bg-white border-none ring-0 outline-none"
                    onclick="this.close()"
                >
                    <img
                        :src="$store.theme.dark ? '{{ $darkLogoUrl }}' : '{{ $lightLogoUrl }}'"
                        class="w-auto h-auto block border-none ring-0"
                        alt="Kod Logo"
                    />
                </dialog>

                <div class="text-center text-sm dark:text-white text-black">{!! $kod->desc !!}</div>

                {{-- Make sure $kod is present before you touch its relations --}}
                @if ($kod)
                    {{-- Header --}}
                    @if ($kod->hubZone && $kod->hubZone->show_header && $kod->hubZone->header)
                        <div class="mt-10 hub-header p-1.5 prose dark:prose-invert">
                            {!! tiptap_converter()->asHTML($kod->hubZone->header) !!}
                        </div>
                    @endif

                    {{-- Sub‑links --}}
                    <div class="mt-6 subs-list p-1.5 overflow-hidden">
                        @foreach ($kod->hub as $sub)
                            <x-hub.hub-link
                                :sub="$sub"
                                :inputKod="$inputKod"
                                wire:key="hub-{{ $sub->id }}"  {{-- unique Livewire key --}}
                            />
                        @endforeach
                    </div>

                    {{-- Footer --}}
                    @if ($kod->hubZone && $kod->hubZone->show_footer && $kod->hubZone->footer)
                        <div class="hub-footer p-1.5 prose dark:prose-invert">
                            {!! tiptap_converter()->asHTML($kod->hubZone->footer) !!}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
