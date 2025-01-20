<div x-data="{
    previewMode: false,
    previewText: '',
    copied: false,
    async copyToClipboard(text) {
        await navigator.clipboard.writeText(text);
        this.copied = true;
        setTimeout(() => this.copied = false, 1500);
    }
}">
    {{-- PAGE HEADER --}}
    <x-filament::card>
        <div class="space-y-1">
            <h2 class="text-xl font-bold">Share Your Kod: {{ $record->name }}</h2>
            <p class="text-sm text-gray-600">
                Below are all the tools to share <code>{{ $record->kod }}</code>, its Hub, and any Sub(s).
            </p>
        </div>
    </x-filament::card>

    {{-- 1. QUICK COPY & SHARE LINKS (Kod, Hub, Subs) --}}
    <x-filament::card class="mt-4">
        <div class="flex items-center justify-between">
            <h3 class="text-md font-semibold">1) Quick Copy &amp; Share Links</h3>
            <x-filament::button 
                color="secondary" 
                size="sm"
                x-on:click="previewMode = !previewMode"
                icon="{{ $record->is_active ? 'heroicon-o-eye' : 'heroicon-o-eye-off' }}"
            >
                {{ $record->is_active ? 'Preview' : 'Kod Inactive' }}
            </x-filament::button>
        </div>

        <div class="mt-2 space-y-4">
            {{-- Preview Mode --}}
            <div x-show="previewMode" x-cloak class="bg-gray-50 rounded-lg p-4 mb-4">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Live Preview</h4>
                <div class="bg-white p-4 rounded border">
                    <iframe 
                        x-ref="preview"
                        :src="'{{ url('/') }}/{{ $record->kod }}'"
                        class="w-full h-64 border-0"
                        title="Kod Preview"
                    ></iframe>
                </div>
            </div>

            {{-- KOD LINK --}}
            @php
                $recordUrl = "https://kod.to/{$record->kod}";
                $recordBracket = "< " . $record->kod . " >";
            @endphp
            <div>
                <label class="block text-sm font-medium text-gray-700">Kod Link</label>
                <div class="flex items-center space-x-2 mt-1">
                    <div class="relative flex-grow">
                        <input
                            x-ref="kodLink"
                            type="text"
                            class="w-full px-2 py-1 border rounded pr-24"
                            readonly
                            value="{{ $recordUrl }}"
                        />
                        <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                            <span class="text-xs text-gray-500" x-show="copied">Copied!</span>
                        </div>
                    </div>
                    <x-filament::button
                        color="secondary"
                        outlined
                        x-on:click="copyToClipboard($refs.kodLink.value)"
                    >
                        Copy
                    </x-filament::button>
                </div>
            </div>

            {{-- KOD ANGLE BRACKETS --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Kod in Angle Brackets</label>
                <div class="flex items-center space-x-2 mt-1">
                    <div class="relative flex-grow">
                        <input
                            x-ref="kodBracket"
                            type="text"
                            class="w-full px-2 py-1 border rounded pr-24"
                            readonly
                            value="{{ $recordBracket }}"
                        />
                    </div>
                    <x-filament::button
                        color="secondary"
                        outlined
                        x-on:click="copyToClipboard($refs.kodBracket.value)"
                    >
                        Copy
                    </x-filament::button>
                </div>
            </div>

            {{-- HUB LINK --}}
            @php
                $hubUrl = "https://kod.to/@" . $record->kod;
                $hubBracket = "< @" . $record->kod . " >";
            @endphp
            <div>
                <label class="block text-sm font-medium text-gray-700">Hub Link</label>
                <div class="flex items-center space-x-2 mt-1">
                    <div class="relative flex-grow">
                        <input
                            x-ref="hubLink"
                            type="text"
                            class="w-full px-2 py-1 border rounded pr-24"
                            readonly
                            value="{{ $hubUrl }}"
                        />
                    </div>
                    <x-filament::button
                        color="secondary"
                        outlined
                        x-on:click="copyToClipboard($refs.hubLink.value)"
                    >
                        Copy
                    </x-filament::button>
                </div>
            </div>

            {{-- SUB KODS --}}
            @if ($record->relationLoaded('subs') && $record->subs->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-gray-700">Sub Kod Links</label>
                    <p class="text-sm text-gray-500 mb-2">
                        These are your Sub Kods (e.g. <code>{{ $record->kod }}/location</code>).
                    </p>
                    <div class="space-y-2">
                        @foreach($record->subs as $sub)
                            <div class="flex items-center space-x-2">
                                <div class="relative flex-grow">
                                    <input
                                        type="text"
                                        class="w-full px-2 py-1 border rounded pr-24"
                                        readonly
                                        value="https://kod.to/{{ $record->kod }}/{{ $sub->kod }}"
                                    />
                                </div>
                                <x-filament::button
                                    color="secondary"
                                    outlined
                                    x-on:click="copyToClipboard($event.target.previousElementSibling.querySelector('input').value)"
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

    {{-- 2. SOCIAL SHARING --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">2) Social Sharing</h3>
        <div class="mt-4">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Customize Share Text</label>
                <textarea
                    wire:model.defer="customShareText"
                    class="w-full mt-1 text-sm border rounded p-2"
                    rows="2"
                >{{ $customShareText }}</textarea>
            </div>

            {{-- Share Kod --}}
            <div class="space-y-4">
                <p class="font-medium">Share Kod</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                    @foreach($socialPlatforms as $platform => $config)
                        <a
                            href="{{ $this->getSharingUrl($platform) }}"
                            target="_blank"
                            class="inline-block"
                            wire:click="trackShareClick('{{ $platform }}')"
                        >
                            <x-filament::button
                                color="{{ $config['color'] }}"
                                class="w-full justify-center"
                            >
                                <span class="mr-2">
                                    <x-dynamic-component 
                                        :component="'heroicon-o-' . $config['icon']"
                                        class="w-4 h-4"
                                    />
                                </span>
                                {{ $config['name'] }}
                            </x-filament::button>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </x-filament::card>

    {{-- 3. QR CODES --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">3) QR Codes</h3>
        <p class="text-sm text-gray-600 mt-1">Scan to quickly access your Kod or Hub.</p>

        <div class="mt-4 grid md:grid-cols-2 gap-6">
            {{-- Kod QR --}}
            <div>
                <p class="font-medium mb-2">Kod QR</p>
                <div class="bg-white p-4 rounded-lg border mb-2 flex justify-center">
                    <div class="inline-block">{!! $kodQr !!}</div>
                </div>
                <x-filament::button
                    color="secondary"
                    outlined
                    class="w-full justify-center"
                    x-data
                    x-on:click="window.open('{{ route('qr.download', ['type' => 'kod', 'slug' => $record->kod]) }}', '_blank')"
                >
                    <span class="mr-2">
                        <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                    </span>
                    Download Kod QR
                </x-filament::button>
            </div>

            {{-- Hub QR --}}
            <div>
                <p class="font-medium mb-2">Hub QR</p>
                <div class="bg-white p-4 rounded-lg border mb-2 flex justify-center">
                    <div class="inline-block">{!! $hubQr !!}</div>
                </div>
                <x-filament::button
                    color="secondary"
                    outlined
                    class="w-full justify-center"
                    x-data
                    x-on:click="window.open('{{ route('qr.download', ['type' => 'hub', 'slug' => $record->kod]) }}', '_blank')"
                >
                    <span class="mr-2">
                        <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                    </span>
                    Download Hub QR
                </x-filament::button>
            </div>
        </div>
    </x-filament::card>

    {{-- 4. EMBED SNIPPETS --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">4) Embed Snippets</h3>
        <p class="text-sm text-gray-600 mt-1">
            Copy these snippets to embed your Kod link on various platforms.
        </p>

        <div class="mt-4 space-y-4">
            @foreach(['html', 'markdown', 'bbcode', 'plain'] as $format)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ ucfirst($format) }}
                        @if($format === 'plain')
                            <span class="text-gray-500">(Text Only)</span>
                        @endif
                    </label>
                    <div class="relative">
                        <textarea
                            class="w-full text-sm border rounded p-2"
                            rows="{{ $format === 'html' ? 3 : 2 }}"
                            readonly
                        >{{ $this->getPreviewText($format) }}</textarea>
                        <div class="absolute top-2 right-2">
                            <x-filament::button
                                color="secondary"
                                size="sm"
                                outlined
                                x-on:click="copyToClipboard($event.target.closest('div').previousElementSibling.value)"
                            >
                                Copy
                            </x-filament::button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-filament::card>

    {{-- 5. EMAIL SIGNATURE --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">5) Email Signature</h3>
        <p class="text-sm text-gray-600 mt-1">
            Personalize and embed your Kod link in your email signature.
        </p>

        <div class="mt-4 space-y-4">
            <div class="bg-white border rounded-lg p-4">
                <div class="prose prose-sm max-w-none">
                    {!! $this->getPreviewText('html') !!}
                    <p class="text-sm text-gray-600 mt-2">
                        Best regards,<br>
                        [Your Name]<br>
                        {{ $record->name }}
                    </p>
                </div>
            </div>

            <div>
                <textarea
                    x-ref="signatureHtml"
                    class="w-full text-sm border rounded p-2"
                    rows="6"
                    readonly
                >{{ $emailSignature }}</textarea>

                <div class="mt-2">
                    <x-filament::button
                        color="secondary"
                        outlined
                        x-on:click="copyToClipboard($refs.signatureHtml.value)"
                    >
                        Copy HTML Signature
                    </x-filament::button>
                </div>
            </div>
        </div>
    </x-filament::card>

    {{-- 6. ANALYTICS --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">6) Share Analytics</h3>
        <p class="text-sm text-gray-600 mt-1">
            Track the performance of your shared links.
        </p>

        <div class="mt-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($shareClicks as $platform => $count)
                    <div class="bg-gray-50 rounded-lg p-4">
                    outlined
                    class="mt-1"
                    x-data="{ copiedHtml: false }"
                    x-on:click.prevent="
                        navigator.clipboard.writeText($refs.htmlSnippet.value);
                        copiedHtml = true;
                        setTimeout(() => copiedHtml = false, 1500);
                    "
                >
                    <span x-show="!copiedHtml">Copy HTML</span>
                    <span x-show="copiedHtml">Copied!</span>
                </x-filament::button>
            </div>

            <!-- Markdown Snippet -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Markdown</label>
                <textarea
                    x-ref="mdSnippet"
                    class="w-full text-sm border rounded p-2"
                    rows="2"
                    readonly
                >{{ $mdSnippet }}</textarea>

                <x-filament::button
                    color="secondary"
                    outlined
                    class="mt-1"
                    x-data="{ copiedMd: false }"
                    x-on:click.prevent="
                        navigator.clipboard.writeText($refs.mdSnippet.value);
                        copiedMd = true;
                        setTimeout(() => copiedMd = false, 1500);
                    "
                >
                    <span x-show="!copiedMd">Copy Markdown</span>
                    <span x-show="copiedMd">Copied!</span>
                </x-filament::button>
            </div>

            <!-- BBCode Snippet -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BBCode</label>
                <textarea
                    x-ref="bbSnippet"
                    class="w-full text-sm border rounded p-2"
                    rows="2"
                    readonly
                >{{ $bbSnippet }}</textarea>

                <x-filament::button
                    color="secondary"
                    outlined
                    class="mt-1"
                    x-data="{ copiedBb: false }"
                    x-on:click.prevent="
                        navigator.clipboard.writeText($refs.bbSnippet.value);
                        copiedBb = true;
                        setTimeout(() => copiedBb = false, 1500);
                    "
                >
                    <span x-show="!copiedBb">Copy BBCode</span>
                    <span x-show="copiedBb">Copied!</span>
                </x-filament::button>
            </div>
        </div>
    </x-filament::card>

    {{-- 5. EMAIL SIGNATURE --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">5) Email Signature</h3>
        <p class="text-sm text-gray-600 mt-1">Embed your Kod link in your email signature.</p>
        @php
            $emailSignature = <<<HTML
            <div>
                <p>Best Regards,<br>
                Your Name<br>
                <a href="{$recordUrl}" target="_blank">{$record->name}</a>
                </p>
            </div>
            HTML;
        @endphp
        <div class="mt-4">
            <textarea
                x-ref="signatureSnippet"
                class="w-full text-sm border rounded p-2"
                rows="5"
                readonly
            >{{ $emailSignature }}</textarea>

            <x-filament::button
                color="secondary"
                outlined
                class="mt-2"
                x-data="{ copiedSig: false }"
                x-on:click.prevent="
                    navigator.clipboard.writeText($refs.signatureSnippet.value);
                    copiedSig = true;
                    setTimeout(() => copiedSig = false, 1500);
                "
            >
                <span x-show="!copiedSig">Copy Signature</span>
                <span x-show="copiedSig">Copied!</span>
            </x-filament::button>
        </div>
    </x-filament::card>

    {{-- 6. ANALYTICS --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">6) Share Analytics</h3>
        <p class="text-sm text-gray-600 mt-1">
            Track the performance of your shared links.
        </p>

        <div class="mt-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($shareClicks as $platform => $count)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="font-medium">{{ ucfirst($platform) }}</p>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-2xl font-bold">{{ $count }}</span>
                            <x-dynamic-component
                                :component="'heroicon-o-' . ($socialPlatforms[$platform]['icon'] ?? 'share')"
                                class="w-6 h-6 text-gray-400"
                            />
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Total Shares</p>
                    </div>
                @endforeach

                @if(empty($shareClicks))
                    <div class="col-span-3 text-center py-6 bg-gray-50 rounded-lg">
                        <x-heroicon-o-chart-bar class="w-12 h-12 mx-auto text-gray-400" />
                        <p class="mt-2 text-gray-600">No sharing activity yet</p>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex justify-between items-center">
                <x-filament::button
                    color="primary"
                    icon="heroicon-o-chart-bar"
                    href="{{ route('filament.resources.kods.analytics', ['record' => $record]) }}"
                >
                    View Detailed Analytics
                </x-filament::button>

                <div class="text-sm text-gray-500">
                    Last updated: {{ now()->format('M d, Y H:i') }}
                </div>
            </div>
        </div>
    </x-filament::card>

    {{-- 7. HELP & TIPS --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">7) Help & Tips</h3>
        <div class="mt-2 space-y-3">
            <div class="flex items-start space-x-3">
                <x-heroicon-o-light-bulb class="w-5 h-5 text-primary-500 flex-shrink-0 mt-0.5" />
                <p class="text-sm text-gray-600">
                    Share your Kod using angle brackets (e.g. <code>< {{ $record->kod }} ></code>) to make it instantly recognizable.
                </p>
            </div>
            <div class="flex items-start space-x-3">
                <x-heroicon-o-globe-alt class="w-5 h-5 text-primary-500 flex-shrink-0 mt-0.5" />
                <p class="text-sm text-gray-600">
                    Your Hub (<code>< @{{ $record->kod }} ></code>) showcases all your Sub Kods in one place.
                </p>
            </div>
            <div class="flex items-start space-x-3">
                <x-heroicon-o-qr-code class="w-5 h-5 text-primary-500 flex-shrink-0 mt-0.5" />
                <p class="text-sm text-gray-600">
                    Use QR codes for easy offline-to-online sharing at events or in print materials.
                </p>
            </div>
        </div>
    </x-filament::card>
</div>
