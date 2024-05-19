<div
    x-data="kodData"
    class="self-start text-center"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden';$nextTick(() => {$refs.inputCode.focus(),$wire.resetAll(),inputCode = ''})"
    x-init="
        $nextTick(() => {
            $wire.displayMessage()
        })
    "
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
    <div
        x-show="$wire.inputType === 'password'"
        x-cloak
        x-transition:enter="transition duration-1000 ease-out"
        x-transition:enter-start="scale-95 transform opacity-0"
        x-transition:enter-end="scale-100 transform opacity-100"
    >
        @include('input.password')
    </div>

    <x-filament::modal displayClasses="displayClasses" id="message-dialog">
        {{ $this->getMessage() }}
    </x-filament::modal>
</div>
