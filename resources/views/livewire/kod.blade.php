<div
    x-data="inputData"
    class="self-start text-center"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden'"
>
    <div x-show="$wire.inputType === 'code'" x-cloak>
        @include('input.code')
    </div>
    <div
        x-show="$wire.inputType === 'passcode'"
        x-cloak
        x-transition:enter="transition duration-1000 ease-out"
        x-transition:enter-start="scale-95 transform opacity-0"
        x-transition:enter-end="scale-100 transform opacity-100"
    >
        @include('input.passcode')
    </div>

    <x-filament::modal displayClasses="displayClasses" id="message-dialog">
        {{ $code?->value }}
    </x-filament::modal>
</div>
