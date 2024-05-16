@props([
    'class' => 'h-12 w-12 select-none rounded-full border border-solid border-[#5f6368] bg-[#202124] text-center text-2xl outline-none',
    'index',
])

<div>
    <input
        @class([
            $class,
            'invalid-pin' => $this->invalidPasscode,
        ])
        :class="{ 'filled': passcode[{{ $index }}], 'valid-pin': validPasscode}"
        type="number"
        pattern="\d*"
        id="pin{{ $index + 1 }}"
        x-model="passcode[{{ $index }}]"
        x-ref="pin{{ $index + 1 }}"
        @input="handleInput($event, {{ $index }})"
        @touchstart="handleEvent($event)"
        @click="handleEvent($event)"
        @keydown="handleKeydown($event,{{ $index }})"
        data-focus-input-init
        data-focus-input-prev="pin{{ $index }}"
        data-focus-input-next="pin{{ $index + 2 }}"
        min="0"
        maxlength="1"
        required
        autocomplete="off"
        autocorrect="off"
        spellcheck="false"
        aria-autocomplete="both"
        aria-expanded="false"
        aria-haspopup="false"
        readonly
        {{ $attributes }}
    />
</div>
