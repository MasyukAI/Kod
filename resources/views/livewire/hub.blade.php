<div class="flex min-h-screen flex-col hub-container">
    <!-- Top Navigation Bar -->
    <div class="py-4 px-6 flex justify-end items-center">
        <div class="relative" x-data="{ open: false }">
            <!-- Menu Button -->
            <button
                @click="open = !open"
                title="Menu"
                class="inline-flex items-center rounded-md border dark:border-transparent border-slate-200 dark:bg-kod-bg bg-kod-bg-dark px-1.5 py-1 text-sm font-medium leading-4 dark:text-slate-800 text-white transition duration-150 ease-in-out dark:hover:text-black hover:text-slate-100 dark:hover:bg-kod-bg-light hover:bg-kod-bg-darker focus:outline-none transform hover:scale-105 shadow-md"
            >
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div
                x-show="open"
                @click.away="open = false"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="absolute right-0 mt-2 w-48 rounded-md shadow-xl py-2 bg-kod-bg-dark dark:bg-kod-bg ring-1 ring-black ring-opacity-5 focus:outline-none z-50 overflow-hidden"
                style="display: none"
            >
                <!-- Theme Switch -->
                <div class="px-2 py-1">
                    <div class="block w-full" x-data="themeSwitch()">
                        <div class="flex justify-between gap-1">
                            <div
                                @click="setTheme('light')"
                                class="relative inline-flex items-center justify-center rounded-md px-4 py-2 border dark:border-slate-800 border-slate-200 text-sm font-medium transition-all duration-150 cursor-pointer transform hover:scale-105"
                                :class="theme == 'light'
                                    ? 'bg-linear-to-br from-teal-300 to-lime-300 text-black'
                                    : 'dark:bg-kod-bg bg-kod-bg-dark dark:text-slate-800 text-white hover:bg-kod-bg-darker dark:hover:bg-kod-bg-light'"
                            >
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"></path>
                                </svg>
                            </div>

                            <div
                                @click="setTheme('dark')"
                                class="relative inline-flex items-center justify-center rounded-md px-4 py-2 border dark:border-slate-800 border-slate-200 text-sm font-medium transition-all duration-150 cursor-pointer transform hover:scale-105"
                                :class="theme == 'dark'
                                    ? 'bg-linear-to-br from-teal-300 to-lime-300 text-black'
                                    : 'dark:bg-kod-bg bg-kod-bg-dark dark:text-slate-800 text-white hover:bg-kod-bg-darker dark:hover:bg-kod-bg-light'"
                            >
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"></path>
                                </svg>
                            </div>

                            <div
                                @click="setTheme('system')"
                                class="relative inline-flex items-center justify-center rounded-md px-4 py-2 border dark:border-slate-800 border-slate-200 text-sm font-medium transition-all duration-150 cursor-pointer transform hover:scale-105"
                                :class="theme == 'system'
                                    ? 'bg-linear-to-br from-teal-300 to-lime-300 text-black'
                                    : 'dark:bg-kod-bg bg-kod-bg-dark dark:text-slate-800 text-white hover:bg-kod-bg-darker dark:hover:bg-kod-bg-light'"
                            >
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-b border-gray-200 dark:border-gray-700 my-1"></div>

                <!-- About Link -->
                <div class="overflow-hidden">
                    <a
                        href="https://about.{{  config('filament.domain') }}/howkodworks"
                        class="block w-full px-4 py-2 text-sm font-medium text-white dark:text-black hover:bg-kod-bg-darker dark:hover:bg-kod-bg-light transition-all duration-150 hover:pl-6 hover:font-semibold border-l-4 border-transparent hover:border-kod-dark dark:hover:border-kod"
                    >
                        How KOD Works
                    </a>
                </div>

                <!-- Sign In Link -->
                <div class="overflow-hidden">
                    <a
                        href="https://app.{{  config('filament.domain') }}/login"
                        class="block w-full px-4 py-2 text-sm font-medium text-white dark:text-black hover:bg-kod-bg-darker dark:hover:bg-kod-bg-light transition-all duration-150 hover:pl-6 hover:font-semibold border-l-4 border-transparent hover:border-kod-dark dark:hover:border-kod"
                    >
                        Sign In
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grow overflow-y-auto scrollable-content">
        <!-- Your existing content -->
        <div class="mt-2 flex justify-center pb-0">
            <!-- Added pb-16 for footer space -->
            <div class="relative z-10 w-11/12 pb-0 md:w-4/5 lg:w-3/5 xl:w-6/12 2xl:w-5/12 max-w-prose">
                <img
                    @class ([
                        'm-auto mt-10 mb-4 cursor-pointer',
                        'h-24 w-24 rounded-full border border-gray-400 dark:border-gray-100 object-contain bg-kod-bg dark:bg-kod-bg-dark transition-all duration-200' =>
                            $kod->hubZone?->is_avatar,
                        'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]' =>
                            !$kod->hubZone?->is_avatar &&
                            !str_contains($lightLogoUrl, 'logo-v2') &&
                            !str_contains($darkLogoUrl, 'logo-v2'),
                        'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[160px] object-contain
                                        filter drop-shadow-[2px_2px_4px_rgba(0,0,0,0.2)]
                                        dark:drop-shadow-[4px_4px_6px_rgba(255,255,255,0.2)]' =>
                            !$kod->hubZone?->is_avatar &&
                            (str_contains($lightLogoUrl, 'logo-v2') || str_contains($darkLogoUrl, 'logo-v2'))
                    ])
                    :src="$store.theme.dark ? '{{ $darkLogoUrl }}' : '{{ $lightLogoUrl }}'"
                    alt="Kod"
                    aria-label="Kod"
                    onclick="document.getElementById('logo-dialog').showModal()"
                />

                <h1 class="text-center text-2xl">
                    <div class="font-sans font-semibold">{{ $kod->name }}</div>
                    <a href="{{ config('app.url') . '/' . $inputKod }}" target="_blank">
                        <span class="kod-value-style inline-flex items-center">
                            <x-gmdi-chevron-left-r class="h-4 w-4 dark:text-kod-dark text-black" />
                            <span
                                class="align-middle text-sm font-normal text-slate-500 dark:text-slate-400"
                                >{{ strtolower($inputKod) }}</span
                            >
                            <x-gmdi-chevron-right-r class="h-4 w-4 dark:text-kod-dark text-black" />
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
                        @class (['w-auto h-auto block border-none ring-0'])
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
                                wire:key="hub-{{ $sub->id }}"
                                {{-- unique Livewire key --}}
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

@script
    <script>
        const inputKod = @json ($inputKod);
        const name = @json ($kod->name);
        document.title = name + ' ' + '< @' + inputKod + ' >';
    </script>
@endscript
