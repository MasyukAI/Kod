<div>
    <template x-if="$wire.inputType === 'code'">
        <div
            x-init="
                $nextTick(() => {
                    inputCode = ''
                    $refs.inputCode.focus()
                    if ($wire.type === 'message' && ! $wire.is_secure) {
                        $dispatch('open-modal', { id: 'message-dialog' })
                    }
                })
            "
        ></div>
    </template>
    <form wire:submit="search">
        <label for="inputCode">
            <input
                @class([
                    'invalid-code' => $this->invalidCode,
                    'valid-code' => $this->validCode,
                    'mb-3',
                    'w-[90%]',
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
                ])
                :class="{ 'not-focus': notFocus }"
                :disabled="displayClasses === 'inline-block'"
                type="search"
                wire:model.live="inputCode"
                x-model="inputCode"
                x-ref="inputCode"
                id="inputCode"
                name="inputCode"
                @blur="notFocus = true"
                @focus="notFocus = false"
                @input="inputCode = inputCode.trim();updateUrl()"
                autocomplete="off"
                autocorrect="off"
                autofocus
                spellcheck="false"
                placeholder="enter kod"
                maxlength="17"
                enterkeyhint="go"
                aria-label="K0D"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
            />
        </label>
        <div class="h-0 select-none text-sm text-orange-700">
            @error('inputCode')
                {{ $message }}
            @enderror
        </div>
        <div
            class="h-0 select-none text-sm text-[#CCCCCC]"
            x-show="$wire.is_active && !$wire.is_secure"
            x-cloak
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
