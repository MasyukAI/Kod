@props([
    'class' => 'h-12 w-12 select-none rounded-full border border-solid border-[#5f6368] bg-[#202124] text-center text-2xl uppercase focus:outline-none',
])

<div x-data="inputPinData">
    <template x-if="$wire.inputType === 'pin'">
        <div
            x-init="
                (inputPins = []), setTimeout(() => ($refs.code1.readonly = false), 100)
                setTimeout(() => $refs.code1.focus(), 200)
            "
        ></div>
    </template>
    {{-- <template x-watch="inputPins" x-if="inputPins.length === 6"> --}}
    {{-- <div x-init="$wire.handlePin(inputPins)"></div> --}}
    {{-- </template> --}}
    <form>
        <div
            @class([
                'grid',
                'grid-cols-6',
                'gap-x-1.5',
            ])
        >
            <input
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //'valid-pin' => $this->validCode,
                ])
                :class="{ 'filled': inputPins[0] }"
                type="number"
                pattern="\d*"
                id="pin-1"
                x-model="inputPins[0]"
                x-ref="code1"
                @input="handleInput($event, 0)"
                @touchstart="handleEvent($event)"
                @click="handleEvent($event)"
                data-focus-input-init
                data-focus-input-next="pin-2"
                min="0"
                maxlength="1"
                required
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
            />
            <input
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //'valid-pin' => $this->validCode,
                ])
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="pin-1"
                data-focus-input-next="pin-3"
                id="pin-2"
                x-model="inputPins[1]"
                x-bind:class="{ 'filled': inputPins[1] }"
                required
                @input="handleInput($event, 1)"
                @touchstart="handleEvent($event)"
                @click="handleEvent($event)"
                @keydown="handleKeydown($event,1)"
                x-ref="code2"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                readonly
            />
            <input
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //'valid-pin' => $this->validCode,
                ])
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="pin-2"
                data-focus-input-next="pin-4"
                id="pin-3"
                x-model="inputPins[2]"
                x-bind:class="{ 'filled': inputPins[2] }"
                required
                @input="handleInput($event, 2)"
                @touchstart="handleEvent($event)"
                @click="handleEvent($event)"
                @keydown="handleKeydown($event,2)"
                x-ref="code3"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                readonly
            />
            <input
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //'valid-pin' => $this->validCode,
                ])
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="pin-3"
                data-focus-input-next="pin-5"
                id="pin-4"
                x-model="inputPins[3]"
                x-bind:class="{ 'filled': inputPins[3] }"
                required
                @input="handleInput($event, 3)"
                @touchstart="handleEvent($event)"
                @click="handleEvent($event)"
                @keydown="handleKeydown($event,3)"
                x-ref="code4"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                readonly
            />
            <input
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //'valid-pin' => $this->validCode,
                ])
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="pin-4"
                data-focus-input-next="pin-6"
                id="pin-5"
                x-model="inputPins[4]"
                x-bind:class="{ 'filled': inputPins[4] }"
                required
                @input="handleInput($event, 4)"
                @touchstart="handleEvent($event)"
                @click="handleEvent($event)"
                @keydown="handleKeydown($event,4)"
                x-ref="code5"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                readonly
            />
            <input
                @class([
                    $class,
                    'invalid-pin-input' => $this->invalidPin,
                    //'valid-pin' => $this->validCode,
                ])
                type="number"
                pattern="\d*"
                min="0"
                maxlength="1"
                data-focus-input-init
                data-focus-input-prev="pin-5"
                id="pin-6"
                x-model="inputPins[5]"
                x-bind:class="{ 'filled': inputPins[5] }"
                required
                @input="handleInput($event, 5)"
                @touchstart="handleEvent($event)"
                @click="handleEvent($event)"
                @keydown="handleKeydown($event,5)"
                x-ref="code6"
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                readonly
            />
        </div>
        <div class="mt-2.5 select-none text-sm text-gray-500 dark:text-gray-400">Please enter the PIN</div>
    </form>
</div>
