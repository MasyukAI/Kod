@props([
    'class' => 'h-12 w-12 rounded-full border border-solid border-[#5f6368] bg-[#202124] text-center text-2xl uppercase text-transparent focus:outline-none',
])

<div
    x-data="{
        inputValues: [],
        focusNextInput: function (el, prevId, nextId) {
            if (el.value.length === 0) {
                if (prevId) {
                    document.getElementById(prevId).focus()
                }
            } else {
                if (nextId) {
                    document.getElementById(nextId).focus()
                }
            }
        },
        maskInput: function (event, index) {
            const input = event.target
            this.focusNextInput(
                input,
                input.dataset.focusInputPrev,
                input.dataset.focusInputNext,
            )
        },
    }"
    x-transition:enter="transition duration-1000 ease-out"
    x-transition:enter-start="scale-95 transform opacity-0"
    x-transition:enter-end="scale-100 transform opacity-100"
>
    <template x-if="$wire.inputType === 'pin'">
        <div
            x-init="
                (inputValues = []),
                    setTimeout(() => document.getElementById('code-1').focus(), 100)
            "
        ></div>
    </template>
    <template x-watch="inputValues" x-if="inputValues.every((value) => value !== '') && inputValues.length === 6">
        <div x-init="$wire.handlePin(inputValues)"></div>
    </template>
    <form>
        <div
            x-data="{ pinValidity: $wire.pinValidity }"
            x-init="
                $watch('pinValidity', (value) => {
                    if (pinValidity === false) {
                        setTimeout(() => {
                            pinValidity = true
                        }, 3000)
                    }
                })
            "
            :class="[
                'grid',
                'grid-cols-6',
                'gap-x-1.5',
{{-- pinValidity ? 'invalid-pin' : '' --}}
            ]"
        >
            <input
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-next="code-2"
                id="code-1"
                x-model="inputValues[0]"
                x-bind:class="{ 'filled': inputValues[0] }"
                required
                x-on:input="maskInput($event, 0)"
                x-ref="code1"
                autofocus
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //'valid-pin' => $this->validCode,
                ])
            />
            <input
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="code-1"
                data-focus-input-next="code-3"
                id="code-2"
                x-model="inputValues[1]"
                x-bind:class="{ 'filled': inputValues[1] }"
                required
                x-on:input="maskInput($event, 1)"
                x-ref="code2"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //                     'valid-pin' => $this->validCode,
                ])
                @click="document.getElementById('code-1').focus()"
            />
            <input
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="code-2"
                data-focus-input-next="code-4"
                id="code-3"
                x-model="inputValues[2]"
                x-bind:class="{ 'filled': inputValues[2] }"
                required
                x-on:input="maskInput($event, 2)"
                x-ref="code3"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //                     'valid-pin' => $this->validCode,
                ])
            />
            <input
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="code-3"
                data-focus-input-next="code-5"
                id="code-4"
                x-model="inputValues[3]"
                x-bind:class="{ 'filled': inputValues[3] }"
                required
                x-on:input="maskInput($event, 3)"
                x-ref="code4"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //                     'valid-pin' => $this->validCode,
                ])
            />
            <input
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="code-4"
                data-focus-input-next="code-6"
                id="code-5"
                x-model="inputValues[4]"
                x-bind:class="{ 'filled': inputValues[4] }"
                required
                x-on:input="maskInput($event, 4)"
                x-ref="code5"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //                     'valid-pin' => $this->validCode,
                ])
            />
            <input
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="code-5"
                id="code-6"
                x-model="inputValues[5]"
                x-bind:class="{ 'filled': inputValues[5] }"
                required
                x-on:input="maskInput($event, 5)"
                x-ref="code6"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //                     'valid-pin' => $this->validCode,
                ])
            />
        </div>
        <div class="mt-2.5 text-sm text-gray-500 dark:text-gray-400">Please enter the PIN</div>
    </form>
</div>
