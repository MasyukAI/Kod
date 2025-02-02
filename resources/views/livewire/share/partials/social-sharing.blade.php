<div class="bg-gradient-to-r from-purple-500 to-pink-500 p-1 rounded-2xl shadow-xl mb-6">
    <x-filament::card class="bg-white dark:bg-gray-800 border-0 h-full">
        <h3 class="text-xl font-bold bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent mb-4">
            2) Social Sharing
        </h3>
        <div class="space-y-6">
            <!-- Customize Share Text -->
            <div>
                <label for="customShareText" class="block text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">
                    Customize Share Text
                </label>
                <!-- Using wire:model.live.debounce.250ms ensures that the textarea's value is bound live -->
                <textarea
                    id="customShareText"
                    wire:model.live.debounce.250ms="customShareText"
                    class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-lg shadow-sm focus:border-purple-500 dark:focus:border-purple-400 focus:ring-2 focus:ring-purple-500/20 dark:focus:ring-purple-400/20 text-gray-800 dark:text-gray-200"
                    rows="2"
                ></textarea>
            </div>

            <!-- Social Share Buttons -->
            <div class="space-y-4">
                <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Share Kod</p>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($socialPlatforms as $platform => $config)
                        @php
                            $buttonClass = match($platform) {
                                'facebook'  => 'bg-[#1877F2] hover:bg-[#0C63D4]',
                                'twitter'   => 'bg-[#000000] hover:bg-[#141414]', // Updated for X (Twitter)
                                'linkedin'  => 'bg-[#0A66C2] hover:bg-[#084E95]',
                                'whatsapp'  => 'bg-[#25D366] hover:bg-[#1FAD53]',
                                'telegram'  => 'bg-[#26A5E4] hover:bg-[#1E8AC0]',
                                'reddit'    => 'bg-[#FF4500] hover:bg-[#E03D00]',
                                'email'     => 'bg-[#6B7280] hover:bg-[#4B5563]', // Updated gray colors
                                'pinterest' => 'bg-[#E60023] hover:bg-[#AD081B]', // Adjusted Pinterest colors
                                'tumblr'    => 'bg-[#35465C] hover:bg-[#2C3A4C]',
                                'threads'   => 'bg-[#101010] hover:bg-[#000000]', // Updated Threads colors
                                default     => 'bg-gray-500 hover:bg-gray-600'
                            };
                        @endphp
                        <a
                            href="{{ $this->getSharingUrl($platform) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            role="button"
                            aria-label="Share on {{ $config['name'] }}"
                            class="w-full flex items-center justify-center gap-3 px-4 py-2.5 rounded-lg {{ $buttonClass }} text-white font-medium shadow-sm hover:shadow-md active:shadow-sm transition-all duration-200 transform hover:-translate-y-0.5"
                            wire:click="trackShareClick('{{ $platform }}')"
                        >
                            <x-social-icon :platform="$platform" class="flex-shrink-0 w-5 h-5" />
                            <span class="text-sm">{{ $config['name'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </x-filament::card>
</div>
