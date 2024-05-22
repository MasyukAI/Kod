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
    <form wire:submit="handlePassword">
        <label for="inputPassword">
            <input
                @class([
                    'w-[90%]',
                    'mb-3',
                    'border',
                    'rounded-full',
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
                :class="{ 'not-focus': notFocus, 'invalid-code': invalidPassword, 'valid-code': validPassword }"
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
                size="26"
                spellcheck="false"
                placeholder="enter password"
                enterkeyhint="go"
                aria-label="K0D"
                aria-autocomplete="both"
                aria-expanded="false"
                aria-haspopup="false"
            />
        </label>
        <div class="h-0 select-none text-sm text-orange-700">
            @error('inputPassword')
                {{ $message }}
            @enderror
        </div>
    </form>
</div>
