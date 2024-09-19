<div class="passcode-container">
    <template x-if="$wire.inputType === 'passcode'">
        <div
            x-init="
                $nextTick(() => {
                    passcode = []
                    setTimeout(() => {
                        $refs.pin1.readOnly = false
                        $refs.pin1.focus()
                    }, 300)
                })
            "
        ></div>
    </template>
    <form>
        <div id="passcode" class="grid grid-cols-6 gap-x-1.5" :class="{ 'invalid-passcode': invalidPasscode }">
            <x-passcode index="0" autofocus />
            <x-passcode index="1" />
            <x-passcode index="2" />
            <x-passcode index="3" />
            <x-passcode index="4" />
            <x-passcode index="5" />
        </div>
        <div class="h-0 select-none text-sm text-orange-700">
            @error('inputKod')
                {{ $message }}
            @enderror
        </div>
        <div x-show="validPasscode" class="mt-2 select-none text-center text-sm text-gray-500 dark:text-gray-400">
            Redirecting ...
        </div>
        <div x-show="!validPasscode" class="mt-2 select-none text-center text-sm text-gray-500 dark:text-gray-400">
            Enter the passcode
        </div>
    </form>
</div>
