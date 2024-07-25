@props([
    'class' => 'off-bg-[#202124] h-12 w-12 select-none rounded-full border border-solid border-[#5f6368] bg-black text-center text-2xl outline-none',
    'index',
])

<div>
    <input
        @class([
            $class,
        ])
        :class="{ 'filled': passcode[{{ $index }}], 'valid-pin': validPasscode, 'invalid-pin': invalidPasscode }"
        type="number"
        pattern="\d*"
        id="pin{{ $index + 1 }}"
        x-model="passcode[{{ $index }}]"
        x-ref="pin{{ $index + 1 }}"
        @input="handleInputPasscode($event, {{ $index }})"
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
