<div
    class="self-start text-center"
    x-data="{
        inputText: $wire.codeString,
        isFocused: true,
        displayClasses: 'hidden',
        focusNextInput: function(el, prevId, nextId) {
            if (el.value.length === 0) {
                if (prevId) {
                    document.getElementById(prevId).focus();
                }
            } else {
                if (nextId) {
                    document.getElementById(nextId).focus();
                }
            }
        },
        maskInput: function(event, index) {
            const input = event.target;
            this.focusNextInput(input, input.dataset.focusInputPrev, input.dataset.focusInputNext);
        }
    }"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden'"
>
    @include('input.' . $inputType)

    <x-filament::modal displayClasses="displayClasses" id="message-dialog">
        {{ $message }}
    </x-filament::modal>
</div>
