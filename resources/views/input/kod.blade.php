<div>
    <template x-if="$wire.inputType === 'kod'">
        <div
            x-init="
                $nextTick(() => {
                    $refs.inputKod.focus()
                })
            "
        ></div>
    </template>
    <form wire:submit="search">
        <label for="inputKod">
            <input
                @class([
                    'lowercase',
                    'w-full',
                    'bg-black',
                    //                                        'bg-[#202124]',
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
                wire:model.live="inputKod"
                x-model="inputKod"
                x-ref="inputKod"
                id="inputKod"
                size="17"
                name="inputKod"
                @blur="notFocus = true"
                @focus="notFocus = false"
                @input="inputKod = inputKod.trim()"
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
