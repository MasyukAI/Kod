<div class="bg-linear-to-r from-rose-500 to-orange-500 p-1 rounded-2xl shadow-xl mb-6">
    <x-filament::card class="bg-white dark:bg-gray-800 border-0 h-full">
        <h3 class="text-xl font-bold bg-linear-to-r from-rose-500 to-orange-500 bg-clip-text text-transparent mb-4">
            4) Embed Snippets
        </h3>
        <p class="text-lg text-gray-700 dark:text-gray-300 mb-6">Copy these snippets to embed your Kod link on various platforms.</p>

        <div class="space-y-6">
            @foreach (['html', 'markdown', 'bbcode', 'plain'] as $format)
                @php
                    $snippetId = "snippet_$format";
                @endphp
                <div
                    class="bg-gray-50 dark:bg-gray-900 p-4 rounded-xl border-2 border-gray-100 dark:border-gray-700 shadow-lg"
                >
                    <label class="block text-lg font-semibold text-gray-800 dark:text-gray-200 mb-3">
                        {{ ucfirst($format) }}
                        @if ($format === 'plain')
                            <span class="text-gray-500 dark:text-gray-400">(Text Only)</span>
                        @endif
                    </label>
                    <div class="relative">
                        <textarea
                            class="w-full px-4 py-3 bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-600 rounded-lg shadow-sm focus:border-orange-500 dark:focus:border-orange-400 focus:ring-2 focus:ring-orange-500/20 dark:focus:ring-orange-400/20 font-mono text-gray-800 dark:text-gray-200"
                            rows="{{ $format === 'html' ? 3 : 2 }}"
                            readonly
                            >{{ $this->getPreviewText($format) }}</textarea
                        >
                        <div class="absolute top-2 right-2 flex items-center space-x-2">
                            <span
                                class="text-sm text-orange-500 dark:text-orange-400 font-medium mr-2"
                                x-show="isCopied('{{ $snippetId }}')"
                            >
                                Copied!
                            </span>
                            <x-filament::button
                                color="primary"
                                size="sm"
                                class="shadow-lg hover:shadow-xl transition-shadow duration-200"
                                x-on:click="copyToClipboard($event.target.closest('.relative').querySelector('textarea').value, '{{ $snippetId }}')"
                            >
                                Copy
                            </x-filament::button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-filament::card>
</div>
