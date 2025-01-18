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
            <x-app.passcode index="0" autofocus />
            <x-app.passcode index="1" />
            <x-app.passcode index="2" />
            <x-app.passcode index="3" />
            <x-app.passcode index="4" />
            <x-app.passcode index="5" />
        </div>
        <div x-show="validPasscode" class="mt-1 select-none text-center text-sm text-gray-500">
            Redirecting ...
        </div>
        <div x-show="!validPasscode" class="mt-1 select-none text-center text-sm text-gray-500">
            Enter Passcode
        </div>
    </form>
</div>
