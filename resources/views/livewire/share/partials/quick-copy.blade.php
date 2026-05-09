<div class="bg-linear-to-r from-blue-500 to-indigo-500 p-1 rounded-2xl shadow-xl mb-6">
    <x-filament::card class="bg-white dark:bg-gray-800 border-0 h-full">
        <h3 class="text-xl font-bold bg-linear-to-r from-blue-500 to-indigo-500 bg-clip-text text-transparent mb-6">
            1) Quick Copy &amp; Share Links
        </h3>

        <div class="space-y-6">
            {{-- KOD ANGLE BRACKETS --}}
            @php
                $recordBracket = '< ' . $record->kod . ' >';
            @endphp
            <div>
                <label class="block text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2"
                    >Kod in Angle Brackets</label
                >
                <div class="flex items-center space-x-3">
                    <div class="relative grow">
                        <input
                            type="text"
                            class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg shadow-sm focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-500/20 dark:focus:ring-blue-400/20 font-mono text-gray-800 dark:text-gray-200"
                            readonly
                            value="{{ $recordBracket }}"
                        />
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <span
                                class="text-sm text-blue-500 dark:text-blue-400 font-medium"
                                x-show="isCopied('kodBracket')"
                                >Copied!</span
                            >
                        </div>
                    </div>
                    <x-filament::button
                        color="primary"
                        class="shadow-lg hover:shadow-xl transition-shadow duration-200"
                        x-on:click="copyToClipboard('{{ $recordBracket }}', 'kodBracket')"
                    >
                        Copy
                    </x-filament::button>
                </div>
            </div>

            {{-- KOD LINK --}}
            @php
                $recordUrl = "https://kod.to/$record->kod";
            @endphp
            <div>
                <label class="block text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">Kod Link</label>
                <div class="flex items-center space-x-3">
                    <div class="relative grow group">
                        <input
                            type="text"
                            class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg shadow-sm focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-500/20 dark:focus:ring-blue-400/20 font-mono text-gray-800 dark:text-gray-200"
                            readonly
                            value="{{ $recordUrl }}"
                        />
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <span
                                class="text-sm text-blue-500 dark:text-blue-400 font-medium"
                                x-show="isCopied('kodLink')"
                                >Copied!</span
                            >
                        </div>
                    </div>
                    <x-filament::button
                        color="primary"
                        class="shadow-lg hover:shadow-xl transition-shadow duration-200"
                        x-on:click="copyToClipboard('{{ $recordUrl }}', 'kodLink')"
                    >
                        Copy
                    </x-filament::button>
                </div>
            </div>

            @if (!$record->parent_id)
                {{-- HUB ANGLE BRACKETS --}}
                @php
                    $hubBracket = '< @' . $record->kod . ' >';
                @endphp
                <div>
                    <label class="block text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">Hub</label>
                    <div class="flex items-center space-x-3">
                        <div class="relative grow">
                            <input
                                type="text"
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg shadow-sm focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-500/20 dark:focus:ring-blue-400/20 font-mono text-gray-800 dark:text-gray-200"
                                readonly
                                value="{{ $hubBracket }}"
                            />
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <span
                                    class="text-sm text-blue-500 dark:text-blue-400 font-medium"
                                    x-show="isCopied('hubBracket')"
                                    >Copied!</span
                                >
                            </div>
                        </div>
                        <x-filament::button
                            color="primary"
                            class="shadow-lg hover:shadow-xl transition-shadow duration-200"
                            x-on:click="copyToClipboard('{{ $hubBracket }}', 'hubBracket')"
                        >
                            Copy
                        </x-filament::button>
                    </div>
                </div>
                {{-- HUB LINK --}}
                @php
                    $hubUrl = 'https://kod.to/@' . $record->kod;
                @endphp
                <div>
                    <label class="block text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">Hub Link</label>
                    <div class="flex items-center space-x-3">
                        <div class="relative grow">
                            <input
                                type="text"
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg shadow-sm focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-500/20 dark:focus:ring-blue-400/20 font-mono text-gray-800 dark:text-gray-200"
                                readonly
                                value="{{ $hubUrl }}"
                            />
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <span
                                    class="text-sm text-blue-500 dark:text-blue-400 font-medium"
                                    x-show="isCopied('hubLink')"
                                    >Copied!</span
                                >
                            </div>
                        </div>
                        <x-filament::button
                            color="primary"
                            class="shadow-lg hover:shadow-xl transition-shadow duration-200"
                            x-on:click="copyToClipboard('{{ $hubUrl }}', 'hubLink')"
                        >
                            Copy
                        </x-filament::button>
                    </div>
                </div>
            @endif

            {{-- SUB KODS --}}
            @if ($record->relationLoaded('subs') && $record->subs->count() > 0)
                <div>
                    <label class="block text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2"
                        >Sub Kod Links</label
                    >
                    <p class="text-base text-gray-600 dark:text-gray-400 mb-3">These are your Sub Kods (e.g. <code class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded font-mono">{{ $record->kod }}/location</code>).</p>
                    <div class="space-y-3">
                        @foreach ($record->subs as $sub)
                            @php
                                $subUrl = "https://kod.to/$record->kod/$sub->kod";
                                $subId = "subLink$loop->index";
                            @endphp
                            <div class="flex items-center space-x-3">
                                <div class="relative grow">
                                    <input
                                        type="text"
                                        class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg shadow-sm focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-500/20 dark:focus:ring-blue-400/20 font-mono text-gray-800 dark:text-gray-200"
                                        readonly
                                        value="{{ $subUrl }}"
                                    />
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <span
                                            class="text-sm text-blue-500 dark:text-blue-400 font-medium"
                                            x-show="isCopied('{{ $subId }}')"
                                            >Copied!</span
                                        >
                                    </div>
                                </div>
                                <x-filament::button
                                    color="primary"
                                    class="shadow-lg hover:shadow-xl transition-shadow duration-200"
                                    x-on:click="copyToClipboard('{{ $subUrl }}', '{{ $subId }}')"
                                >
                                    Copy
                                </x-filament::button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </x-filament::card>
</div>
