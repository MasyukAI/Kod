<div>
    <template x-if="$wire.inputType === 'code'">
        <div
            x-init="
                $nextTick(() => {
                    $refs.inputCode.focus()
                })
            "
        ></div>
    </template>
    <form wire:submit="search">
        <label for="inputCode">
            <input
                @class([
                    'lowercase',
                    'w-full',
                    'bg-[#202124]',
                    'py-3',
                    'border-none',
                    'text-center',
                    'text-2xl',
                    'font-bold',
                    'outline-none',
                    'placeholder:text-center',
                    'placeholder:text-2xl',
                    'placeholder:lowercase',
                    'placeholder:text-[#9ca3af]',
                    'placeholder-shown:text-left',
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
                size="17"
                name="inputCode"
                @blur="notFocus = true"
                @focus="notFocus = false"
                @input="inputCode = inputCode.trim()"
                autocomplete="off"
                autocorrect="off"
                autofocus
                spellcheck="false"
                placeholder="enter kod"
                enterkeyhint="go"
                aria-label="K0D"
                aria-autocomplete="both"
                aria-expanded="false"
                autofill="off"
                aria-haspopup="false"
            />
        </label>
    </form>
</div>
