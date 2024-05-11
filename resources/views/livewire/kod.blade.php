<div
    class="self-start text-center"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden'"
>
    <div x-show="$wire.inputType === 'code'" x-cloak>
        @include('input.code')
    </div>
    <div x-show="$wire.inputType === 'pin'" x-cloak>
        @include('input.pin')
    </div>

    <x-filament::modal displayClasses="displayClasses" id="message-dialog">
        {{ $message }}
    </x-filament::modal>
</div>
