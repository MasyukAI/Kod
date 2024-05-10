<div x-data="{
        inputText: $wire.codeString,
        isFocused: true,
        displayClasses: 'hidden'
    }"
>
{{--    <form @submit.prevent="$wire.status && $wire.pin ? inputView = 'pin' : $wire.search()">--}}
    <form wire:submit="search">
        <label for="codeString">
            <input
                    :disabled="displayClasses === 'inline-block'"
                    @blur="isFocused = false"
                    @focus="isFocused = true"
                    @input="inputText = inputText.trim();"
                    :class="{ 'lost-focus': !isFocused }"
                    x-model="inputText"
                    @class([
                        'w-[90%]',
                        'mb-3',
                        'rounded-full',
                        'border',
                        'border-solid',
                        'border-[#5f6368]',
                        'bg-[#202124]',
                        'px-7',
                        'py-3',
                        'text-center',
                        'text-2xl',
                        'font-bold',
                        'outline-none',
                        'placeholder:text-center',
                        'placeholder:text-2xl',
                        'placeholder:lowercase',
                        'placeholder:text-[#9ca3af]',
                        'placeholder-shown:text-left',
                        'hover:border-[#303134]',
                        'hover:bg-[#303134]',
                        'hover:outline-none',
                        'sm:w-full',
                        'sm:text-3xl',
                        'sm:placeholder:text-3xl',
                        'md:text-4xl',
                        'md:placeholder:text-4xl',
                        'invalid-code' => $this->invalidCode,
                        'valid-code' => $this->validCode,
                    ])
                    autocomplete="off"
                    autocorrect="off"
                    autofocus
                    spellcheck="false"
                    placeholder="enter kod"
                    maxlength="17"
                    enterkeyhint="go"
                    aria-label="kod"
                    aria-autocomplete="both"
                    aria-expanded="false"
                    aria-haspopup="false"
                    type="search"
                    wire:model.live="codeString"
            />
        </label>
        <div class="h-0 select-none text-sm text-orange-700">
            @error('codeString')
            {{ $message }}
            @enderror
        </div>
        <div
            class="h-0 select-none text-sm text-[#CCCCCC]"
            x-show="$wire.status && !$wire.pin"
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="scale-90 opacity-0"
            x-transition:enter-end="scale-100 opacity-100"
            x-transition:leave="transition duration-300 ease-in"
            x-transition:leave-start="scale-100 opacity-100"
            x-transition:leave-end="scale-90 opacity-50"
        >
            @if ($type === 'url')
                Go to {{ $urlName }}
            @elseif ($type === 'message')
                Display a message
            @endif
        </div>
    </form>
</div>
