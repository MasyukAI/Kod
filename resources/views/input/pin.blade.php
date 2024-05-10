@props([
    'class' => 'text-2xl hover:text-4xl w-12 h-12 uppercase text-center text-white rounded-full border border-solid
    border-[#5f6368] bg-[#202124] hover:border-[#303134] hover:bg-[#303134] hover:outline-none focus:outline-none'
])

<div x-data="{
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
            input.classList.add('filled');
            this.focusNextInput(input, input.dataset.focusInputPrev, input.dataset.focusInputNext);
        }
    }"
>
    <template x-watch="inputValues" x-if="inputValues.every(value => value !== '') && inputValues.length === 6">
        <div x-init="$wire.handlePin(inputValues)"></div>
    </template>
    <form>
        <div class="grid grid-cols-6 gap-x-1">
            <input type="number" pattern="\d*" min="0" maxlength="1" data-focus-input-init data-focus-input-next="code-2" id="code-1"
                   class="{{ $class }}" x-model="inputValues[0]" x-bind:class="{ 'filled': inputValues[0] }"
                   required x-on:input="maskInput($event, 0)" x-ref="code1" x-on:change="maskInput($event, 0)"
                   autofocus
                   autocomplete="off"
                   autocorrect="off"
                   spellcheck="false"
                   aria-autocomplete="both"
                   aria-expanded="false"
                   aria-haspopup="false"
            >
            <input type="number" pattern="\d*" min="0" maxlength="1" data-focus-input-init data-focus-input-prev="code-1" data-focus-input-next="code-3" id="code-2"
                   class="{{ $class }}" x-model="inputValues[1]" x-bind:class="{ 'filled': inputValues[1] }"
                   required x-on:input="maskInput($event, 1)" x-ref="code2">
            <input type="number" pattern="\d*" min="0" maxlength="1" data-focus-input-init data-focus-input-prev="code-2" data-focus-input-next="code-4" id="code-3"
                   class="{{ $class }}" x-model="inputValues[2]" x-bind:class="{ 'filled': inputValues[2] }"
                   required x-on:input="maskInput($event, 2)" x-ref="code3">
            <input type="number" pattern="\d*" min="0" maxlength="1" data-focus-input-init data-focus-input-prev="code-3" data-focus-input-next="code-5" id="code-4"
                   class="{{ $class }}" x-model="inputValues[3]" x-bind:class="{ 'filled': inputValues[3] }"
                   required x-on:input="maskInput($event, 3)" x-ref="code4">
            <input type="number" pattern="\d*" min="0" maxlength="1" data-focus-input-init data-focus-input-prev="code-4" data-focus-input-next="code-6" id="code-5"
                   class="{{ $class }}" x-model="inputValues[4]" x-bind:class="{ 'filled': inputValues[4] }"
                   required x-on:input="maskInput($event, 4)" x-ref="code5">
            <input type="number" pattern="\d*" min="0" maxlength="1" data-focus-input-init data-focus-input-prev="code-5" id="code-6"
                   class="{{ $class }}" x-model="inputValues[5]" x-bind:class="{ 'filled': inputValues[5] }"
                   required x-on:input="maskInput($event, 5)" x-ref="code6">
        </div>
        <div class="mt-2.5 text-sm text-gray-500 dark:text-gray-400">Please enter the PIN</div>
        <span x-text="inputValues[0]"></span>
        <span x-text="inputValues[1]"></span>
        <span x-text="inputValues[2]"></span>
        <span x-text="inputValues[3]"></span>
        <span x-text="inputValues[4]"></span>
        <span x-text="inputValues[5]"></span>
    </form>
</div>
