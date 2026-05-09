<div class="text-center">
    <template x-if="$wire.inputType === 'password'">
        <div
            x-init="
                $nextTick(() => {
                    inputPassword = '';
                    setTimeout(() => {
                        $refs.inputPassword.focus();
                    }, 300);
                })
            "
        ></div>
    </template>
    <form @submit.prevent="handlePassword">
        <label for="inputPassword">
            <input
                @class ([
                    'w-80',
                    'sm:w-96',
                    'border',
                    'rounded-full',
                    'border-solid',
                    'dark:border-[#5f6368]',
                    'border-black',
                    'dark:bg-black',
                    'bg-white',
                    'px-7',
                    'py-3',
                    'text-center',
                    'text-md',
                    'font-bold',
                    'outline-none',
                    'placeholder:text-center',
                    'placeholder:text-md',
                    'placeholder:lowercase',
                    'placeholder:text-[#9ca3af]',
                    'placeholder-shown:text-left',
                    'sm:text-lg',
                    'sm:placeholder:text-lg'
                ])
                :class="{ 'not-focus': notFocus, 'invalid-kod': invalidPassword, 'valid-kod': validPassword }"
                :disabled="displayClasses === 'inline-block'"
                type="password"
                x-model="inputPassword"
                x-ref="inputPassword"
                id="inputPassword"
                name="inputPassword"
                @blur="notFocus = true"
                @focus="notFocus = false"
                autocomplete="off"
                autocorrect="off"
                autofocus
                spellcheck="false"
                placeholder="enter password"
                enterkeyhint="go"
                aria-required="true"
                aria-label="input password"
            />
        </label>
    </form>
</div>
