@props([
    'class' => 'h-12 w-12 select-none rounded-full border border-solid border-[#5f6368] bg-[#202124] text-center text-2xl uppercase focus:outline-none',
    'index' => 0,
])

<div>
    <template x-if="$wire.inputType === 'passcode'">
        {{-- <div x-init="(passcode = []), nextTick(() => document.getElementById('pin-1').focus())"></div> --}}
        <div x-init="
            (passcode = []),
                $nextTick(() => {
                    document.getElementById('pin-1').focus()
                })
        "></div>
    </template>
    <form>
        <div
            @class([
                'grid',
                'grid-cols-6',
                'gap-x-1.5',
                'invalid-passcode' => $this->invalidPasscode,
            ])
        >
            <x-passcode index="0" autofocus />
            <x-passcode index="1" readonly />
            <x-passcode index="2" readonly />
            <x-passcode index="3" readonly />
            <x-passcode index="4" readonly />
            <x-passcode index="5" readonly />
        </div>
        <div class="h-0 select-none text-sm text-orange-700">
            @error('inputCode')
                {{ $message }}
            @enderror
        </div>
        <div class="mt-2.5 select-none text-sm text-gray-500 dark:text-gray-400">Enter the passcode</div>
    </form>
</div>
