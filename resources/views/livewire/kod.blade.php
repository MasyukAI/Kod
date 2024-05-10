<div
    class="self-start text-center"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden'"
>
    <div x-show="$wire.inputType === 'code'">
        @include('input.code')
    </div>
    <div x-show="$wire.inputType === 'pin'"
         x-cloak
         x-transition:enter="transition ease-out duration-1000"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-data="{inputValues: []}"
    >
        <template x-if="$wire.inputType === 'pin'">
            <div x-init="inputValues = [], setTimeout(() => document.getElementById('code-1').focus(), 100)"></div>
        </template>
        @include('input.pin')
    </div>

    <x-filament::modal displayClasses="displayClasses" id="message-dialog">
        {{ $message }}
    </x-filament::modal>
</div>
