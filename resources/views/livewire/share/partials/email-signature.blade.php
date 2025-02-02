<div class="bg-gradient-to-r from-orange-500 to-amber-500 p-1 rounded-2xl shadow-xl mb-6">
    <x-filament::card class="bg-white dark:bg-gray-800 border-0 h-full">
        <h3 class="text-xl font-bold bg-gradient-to-r from-orange-500 to-amber-500 bg-clip-text text-transparent mb-4">
            5) Email Signature
        </h3>
        <p class="text-lg text-gray-700 dark:text-gray-300 mb-6">
            Personalize and embed your Kod link in your email signature.
        </p>

        <div class="space-y-6">
            <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-xl border-2 border-gray-100 dark:border-gray-700 shadow-lg">
                <div class="prose prose-lg max-w-none dark:prose-invert">
                    {!! $this->getPreviewText('html') !!}
                    <p class="text-gray-600 dark:text-gray-400 mt-4">
                        Best regards,<br>
                        [Your Name]<br>
                        {{ $record->name }}
                    </p>
                </div>
            </div>

            <div>
                <div class="relative">
                    <textarea
                        x-ref="signatureHtml"
                        class="w-full px-4 py-3 bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-600 rounded-lg shadow-sm focus:border-amber-500 dark:focus:border-amber-400 focus:ring-2 focus:ring-amber-500/20 dark:focus:ring-amber-400/20 font-mono text-gray-800 dark:text-gray-200"
                        rows="6"
                        readonly
                    >{{ $this->getPreviewText('html') }}</textarea>
                </div>

                <div class="mt-4 flex items-center space-x-3">
                    <span 
                        class="text-sm text-amber-500 dark:text-amber-400 font-medium" 
                        x-show="isCopied('signature')"
                    >
                        Copied!
                    </span>
                    <x-filament::button
                        color="primary"
                        class="shadow-lg hover:shadow-xl transition-shadow duration-200"
                        x-on:click="copyToClipboard($refs.signatureHtml.value, 'signature')"
                    >
                        <span class="mr-2">
                            <x-heroicon-o-clipboard class="w-5 h-5" />
                        </span>
                        Copy HTML Signature
                    </x-filament::button>
                </div>
            </div>
        </div>
    </x-filament::card>
</div>