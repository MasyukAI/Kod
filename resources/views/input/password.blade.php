<div>
    <template x-if="$wire.inputType === 'password'">
        <div
            x-init="
                $nextTick(() => {
                    inputPassword = ''
                    $refs.inputPassword.focus()
                    $wire.getDisplayMessage()
                })
            "
        ></div>
    </template>
    <form wire:submit="search">
        <label for="inputPassword">
            <input
                @class([
                    'invalid-code' => $this->invalidCode,
                    'valid-code' => $this->validCode,
                    'mb-3',
                    'w-[90%]',
                    'rounded-full',
                    'border',
                    'border-solid',
                    'bg-[#5f6368]',
                    'border-[#202124]',
                    'px-7',
                    'py-3',
                    'text-center',
                    'text-lg',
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
                    'sm:text-xl',
                    'sm:placeholder:text-xl',
                    'md:text-2xl',
                    'md:placeholder:text-2xl',
                ])
                :class="{ 'not-focus': notFocus }"
                :disabled="displayClasses === 'inline-block'"
                type="password"
                wire:model.live="inputPassword"
                x-model="inputPassword"
                x-ref="inputPassword"
                id="inputPassword"
                name="inputPassword"
                @blur="notFocus = true"
                @focus="notFocus = false"
                @input="inputPassword = inputPassword.trim()"
                autocomplete="off"
                autocorrect="off"
                autofocus
                spellcheck="false"
                placeholder="enter password"
                maxlength="17"
                enterkeyhint="go"
                aria-label="K0D"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
                style="-webkit-text-security: square"
            />
        </label>
        <div class="h-0 select-none text-sm text-orange-700">
            @error('inputPassword')
                {{ $message }}
            @enderror
        </div>
    </form>
</div>
