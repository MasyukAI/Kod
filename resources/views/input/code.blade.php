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
                    //                    'invalid-code' => $this->invalidCode,
                    //                    'valid-code' => $this->validCode,
                    //                    'mb-3',
                    //                    'w-[75%]',
                    //                    'rounded-full',
                    //                    'border-b',
                    //                    'border-t',
                    'w-full',
                    //                    'border',
                    //                    'border-solid',
                    //                    'border-[#5f6368]',
                    'bg-[#202124]',
                    //                    'px-7',
                    'py-3',
                    //                    'max-w-full',
                    //                    'border-none',
                    'text-center',
                    'box-border',
                    'text-2xl',
                    'font-bold',
                    'outline-none',
                    'placeholder:text-center',
                    'placeholder:text-2xl',
                    'placeholder:lowercase',
                    'placeholder:text-[#9ca3af]',
                    'placeholder-shown:text-left',
                    //                    'hover:border-[#303134]',
                    //                    'hover:bg-[#303134]',
                    'hover:outline-none',
                    //                    'sm:w-full',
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
