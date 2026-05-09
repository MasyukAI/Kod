<div
    x-data="{
        previewMode: false,
        previewText: '',
        copyStates: {},
        async copyToClipboard(text, id) {
            try {
                await navigator.clipboard.writeText(text);
                // Update state to indicate text has been copied
                this.copyStates = { ...this.copyStates, [id]: true };

                // Reset the state after 1.5 seconds
                setTimeout(() => {
                    this.copyStates = { ...this.copyStates, [id]: false };
                }, 1500);
            } catch (error) {
                console.error('Failed to copy text:', error);
            }
        },
        isCopied(id) {
            return !!this.copyStates[id];
        },
    }"
>
    {{-- PAGE HEADER --}}
    @include ('livewire.share.partials.header')

    {{-- 1. QUICK COPY & SHARE LINKS --}}
    @include ('livewire.share.partials.quick-copy')

    {{-- 2. SOCIAL SHARING --}}
    @include ('livewire.share.partials.social-sharing')

    {{-- 3. QR CODES --}}
    @include ('livewire.share.partials.qr-codes')

    {{-- 4. EMBED SNIPPETS --}}
    @include ('livewire.share.partials.embed-snippets')

    {{-- 5. EMAIL SIGNATURE --}}
    @include ('livewire.share.partials.email-signature')

    {{-- 6. ANALYTICS --}}
    @include ('livewire.share.partials.analytics')

    {{-- 7. HELP & TIPS --}}
    @include ('livewire.share.partials.help-tips')
</div>
