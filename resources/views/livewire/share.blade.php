<div>
    {{-- PAGE HEADER --}}
    <x-filament::card>
        <div class="space-y-1">
            <h2 class="text-xl font-bold">
                Share Your Kod: {{ $record->name }}
            </h2>
            <p class="text-sm text-gray-600">
                Below are all the tools to share <code>{{ $record->kod }}</code>, its Hub, and any Sub(s).
            </p>
        </div>
    </x-filament::card>

    {{-- 1. QUICK COPY & SHARE LINKS (Kod, Hub, Subs) --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">1) Quick Copy &amp; Share Links</h3>
        <div class="mt-2 space-y-4">
            {{-- KOD LINK --}}
            @php
                $recordUrl = "https://kod.to/{$record->kod}";
                $recordBracket = "< " . $record->kod . " >";
            @endphp
            <div>
                <label class="block text-sm font-medium text-gray-700">Kod Link</label>
                <div class="flex items-center space-x-2 mt-1">
                    <input
                        x-ref="kodLink"
                        type="text"
                        class="w-full px-2 py-1 border rounded"
                        readonly
                        value="{{ $recordUrl }}"
                    />
                    <x-filament::button
                        color="secondary"
                        outlined
                        x-data="{ copied: false }"
                        x-on:click.prevent="
                            navigator.clipboard.writeText($refs.kodLink.value);
                            copied = true;
                            setTimeout(() => copied = false, 1500);
                        "
                    >
                        <span x-show="!copied">Copy</span>
                        <span x-show="copied">Copied!</span>
                    </x-filament::button>
                </div>
            </div>

            {{-- KOD ANGLE BRACKETS --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Kod in Angle Brackets</label>
                <div class="flex items-center space-x-2 mt-1">
                    <input
                        x-ref="kodBracket"
                        type="text"
                        class="w-full px-2 py-1 border rounded"
                        readonly
                        value="{{ $recordBracket }}"
                    />
                    <x-filament::button
                        color="secondary"
                        outlined
                        x-data="{ copiedBracket: false }"
                        x-on:click.prevent="
                            navigator.clipboard.writeText($refs.kodBracket.value);
                            copiedBracket = true;
                            setTimeout(() => copiedBracket = false, 1500);
                        "
                    >
                        <span x-show="!copiedBracket">Copy</span>
                        <span x-show="copiedBracket">Copied!</span>
                    </x-filament::button>
                </div>
            </div>

            {{-- HUB LINK --}}
            @php
                // Hub is always "https://kod.to/@{slug}"
                $hubUrl = "https://kod.to/@" . $record->kod;
                $hubBracket = "< @" . $record->kod . " >";
            @endphp
            <div>
                <label class="block text-sm font-medium text-gray-700">Hub Link</label>
                <div class="flex items-center space-x-2 mt-1">
                    <input
                        x-ref="hubLink"
                        type="text"
                        class="w-full px-2 py-1 border rounded"
                        readonly
                        value="{{ $hubUrl }}"
                    />
                    <x-filament::button
                        color="secondary"
                        outlined
                        x-data="{ copiedHub: false }"
                        x-on:click.prevent="
                            navigator.clipboard.writeText($refs.hubLink.value);
                            copiedHub = true;
                            setTimeout(() => copiedHub = false, 1500);
                        "
                    >
                        <span x-show="!copiedHub">Copy</span>
                        <span x-show="copiedHub">Copied!</span>
                    </x-filament::button>
                </div>
            </div>

            {{-- HUB ANGLE BRACKETS --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Hub in Angle Brackets</label>
                <div class="flex items-center space-x-2 mt-1">
                    <input
                        x-ref="hubBracket"
                        type="text"
                        class="w-full px-2 py-1 border rounded"
                        readonly
                        value="{{ $hubBracket }}"
                    />
                    <x-filament::button
                        color="secondary"
                        outlined
                        x-data="{ copiedHubBracket: false }"
                        x-on:click.prevent="
                            navigator.clipboard.writeText($refs.hubBracket.value);
                            copiedHubBracket = true;
                            setTimeout(() => copiedHubBracket = false, 1500);
                        "
                    >
                        <span x-show="!copiedHubBracket">Copy</span>
                        <span x-show="copiedHubBracket">Copied!</span>
                    </x-filament::button>
                </div>
            </div>

            {{-- (OPTIONAL) SUB KODS (IF APPLICABLE) --}}
            @if ($record->relationLoaded('subs') || method_exists($record, 'subs'))
                @if($record->subs->count() > 0)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sub Kod Links</label>
                        <p class="text-sm text-gray-500 mb-2">
                            These are your Sub Kods (e.g. <code>{{ $record->kod }}/location</code>).
                        </p>
                        <div class="space-y-2">
                            @foreach($record->subs as $sub)
                                @php
                                    $subUrl = "https://kod.to/{$record->kod}/{$sub->kod}";
                                @endphp
                                <div class="flex items-center space-x-2">
                                    <input
                                        x-ref="subLink{{ $sub->id }}"
                                        type="text"
                                        class="w-full px-2 py-1 border rounded"
                                        readonly
                                        value="{{ $subUrl }}"
                                    />
                                    <x-filament::button
                                        color="secondary"
                                        outlined
                                        x-data="{ copiedSub: false }"
                                        x-on:click.prevent="
                                            navigator.clipboard.writeText($refs.subLink{{ $sub->id }}.value);
                                            copiedSub = true;
                                            setTimeout(() => copiedSub = false, 1500);
                                        "
                                    >
                                        <span x-show="!copiedSub">Copy</span>
                                        <span x-show="copiedSub">Copied!</span>
                                    </x-filament::button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </x-filament::card>

    {{-- 2. SOCIAL SHARING (KOD & HUB) --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">2) Social Sharing</h3>
        <p class="text-sm text-gray-600 mt-1">
            Quickly share your Kod or Hub link on various platforms.
        </p>

        @php
            $shareTextKod = urlencode('Check out my Kod: ' . $recordUrl);
            $shareTextHub = urlencode('Visit my Hub: ' . $hubUrl);
        @endphp

        <div class="mt-4 space-y-6">
            {{-- Share Kod --}}
            <div>
                <p class="font-medium mb-2">Share Kod</p>
                <div class="flex flex-wrap gap-2">
                    <a
                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($recordUrl) }}"
                        target="_blank"
                    >
                        <x-filament::button color="primary">Facebook</x-filament::button>
                    </a>
                    <a
                        href="https://twitter.com/intent/tweet?text={{ $shareTextKod }}"
                        target="_blank"
                    >
                        <x-filament::button color="success">Twitter (X)</x-filament::button>
                    </a>
                    <a
                        href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($recordUrl) }}"
                        target="_blank"
                    >
                        <x-filament::button color="secondary">LinkedIn</x-filament::button>
                    </a>
                    <a
                        href="https://api.whatsapp.com/send?text={{ $shareTextKod }}"
                        target="_blank"
                    >
                        <x-filament::button color="warning">WhatsApp</x-filament::button>
                    </a>
                </div>
            </div>

            {{-- Share Hub --}}
            <div>
                <p class="font-medium mb-2">Share Hub</p>
                <div class="flex flex-wrap gap-2">
                    <a
                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($hubUrl) }}"
                        target="_blank"
                    >
                        <x-filament::button color="primary">Facebook</x-filament::button>
                    </a>
                    <a
                        href="https://twitter.com/intent/tweet?text={{ $shareTextHub }}"
                        target="_blank"
                    >
                        <x-filament::button color="success">Twitter (X)</x-filament::button>
                    </a>
                    <a
                        href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($hubUrl) }}"
                        target="_blank"
                    >
                        <x-filament::button color="secondary">LinkedIn</x-filament::button>
                    </a>
                    <a
                        href="https://api.whatsapp.com/send?text={{ $shareTextHub }}"
                        target="_blank"
                    >
                        <x-filament::button color="warning">WhatsApp</x-filament::button>
                    </a>
                </div>
            </div>
        </div>
    </x-filament::card>

    {{-- 3. QR CODES (for Kod, Hub, etc.) --}}
{{--    <x-filament::card class="mt-4">--}}
{{--        <h3 class="text-md font-semibold">3) QR Code Generator</h3>--}}
{{--        <p class="text-sm text-gray-600 mt-1">Get a scannable QR code for your Kod or Hub.</p>--}}

{{--        <div class="mt-4 space-y-6">--}}
{{--            --}}{{-- QR for Kod --}}
{{--            <div>--}}
{{--                <p class="font-medium mb-2">Kod QR</p>--}}
{{--                @php--}}
{{--                    // Example code for showing a placeholder or an actual QR code using a package--}}
{{--                    // If using SimpleSoftwareIO\QrCode:--}}
{{--                    // $recordQr = QrCode::size(200)->generate($recordUrl);--}}
{{--                    $recordQr = '<svg width="200" height="200"><rect width="200" height="200" fill="#ddd"/></svg>';--}}
{{--                @endphp--}}
{{--                <div class="mb-2" style="display: inline-block;">--}}
{{--                    {!! $recordQr !!}--}}
{{--                </div>--}}
{{--                <div>--}}
{{--                    <x-filament::button--}}
{{--                        color="secondary"--}}
{{--                        outlined--}}
{{--                        x-data--}}
{{--                        x-on:click.prevent="--}}
{{--                            window.open('{{ route('qr-download', ['slug' => $record->kod]) }}', '_blank');--}}
{{--                        "--}}
{{--                    >--}}
{{--                        Download Kod QR--}}
{{--                    </x-filament::button>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            --}}{{-- QR for Hub --}}
{{--            <div>--}}
{{--                <p class="font-medium mb-2">Hub QR</p>--}}
{{--                @php--}}
{{--                    // $hubQr = QrCode::size(200)->generate($hubUrl);--}}
{{--                    $hubQr = '<svg width="200" height="200"><rect width="200" height="200" fill="#ccc"/></svg>';--}}
{{--                @endphp--}}
{{--                <div class="mb-2" style="display: inline-block;">--}}
{{--                    {!! $hubQr !!}--}}
{{--                </div>--}}
{{--                --}}{{-- If you want a separate download route for the hub, you can handle it similarly. --}}
{{--                <div>--}}
{{--                    <x-filament::button--}}
{{--                        color="secondary"--}}
{{--                        outlined--}}
{{--                        x-data--}}
{{--                        x-on:click.prevent="--}}
{{--                            // If you have a separate route for hub QR:--}}
{{--                            // window.open('{{ route('qr-download-hub', ['slug' => $record->kod]) }}', '_blank');--}}
{{--                            alert('You might need a separate route to download the Hub QR.');--}}
{{--                        "--}}
{{--                    >--}}
{{--                        Download Hub QR--}}
{{--                    </x-filament::button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </x-filament::card>--}}

    {{-- 4. EMBED SNIPPETS (HTML, Markdown, BBCode) --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">4) Embed Snippets</h3>
        <p class="text-sm text-gray-600 mt-1">
            Copy these snippets to embed your Kod link on various platforms.
        </p>

        @php
            $htmlSnippet = '<a href="'. $recordUrl .'" target="_blank">Visit '. $record->name .'</a>';
            $mdSnippet   = '[Visit '. $record->name .']('. $recordUrl .')';
            $bbSnippet   = '[url='. $recordUrl .']Visit '. $record->name .'[/url]';
        @endphp

        <div class="mt-4 space-y-4">
            <!-- HTML Snippet -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">HTML</label>
                <textarea
                    x-ref="htmlSnippet"
                    class="w-full text-sm border rounded p-2"
                    rows="3"
                    readonly
                >{{ $htmlSnippet }}</textarea>

                <x-filament::button
                    color="secondary"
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

    {{-- 6. ANALYTICS LINK (OPTIONAL) --}}
    <x-filament::card class="mt-4">
        <h3 class="text-md font-semibold">Analytics</h3>
        <p class="text-sm text-gray-600 mt-1">
            Track visits, IPs, and device info for <strong>{{ $record->name }}</strong>.
        </p>
        <div class="mt-2">
            <!-- Insert link or button to your analytics page -->
            <x-filament::button
                color="primary"
{{--                href="{{ route('filament.pages.analytics', ['kodSlug' => $record->kod]) }}"--}}
            >
                View Analytics
            </x-filament::button>
        </div>
    </x-filament::card>
</div>
