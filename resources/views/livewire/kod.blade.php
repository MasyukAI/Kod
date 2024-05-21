<div
    x-data="kodData"
    class="self-start text-center"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden';$nextTick(() => {$refs.inputCode.focus(),$wire.resetAll(),inputCode = ''})"
    x-init="
        $nextTick(() => {
            $wire.displayMessage()
        })
    "
>
    <div class="mt-10 grid grid-cols-3" x-show="$wire.inputType === 'code'" x-cloak>
        <div class="ml-3 justify-self-end">
            @if ($validHint)
                <img
                    class="h-full max-w-[45.58px] sm:max-w-[48.83px] md:max-w-[52.09px]"
                    src="{{ asset('images/less-than-green.svg') }}"
                    alt="less-than-green"
                />
            @elseif ($invalidHint)
                <img
                    class="h-full max-w-[45.58px] sm:max-w-[48.83px] md:max-w-[52.09px]"
                    src="{{ asset('images/less-than-red.svg') }}"
                    alt="less-than-red"
                />
            @else
                <img class="h-full max-w-[52.09px]" src="{{ asset('images/less-than.svg') }}" alt="less-than" />
            @endif
        </div>
        @include('input.code')
        <div class="mr-3 justify-self-start">
            @if ($validHint)
                <img
                    class="h-full max-w-[45.58px] sm:max-w-[48.83px] md:max-w-[52.09px]"
                    src="{{ asset('images/more-than-green.svg') }}"
                    alt="more-than-green"
                />
            @elseif ($invalidHint)
                <img
                    class="h-full max-w-[45.58px] sm:max-w-[48.83px] md:max-w-[52.09px]"
                    src="{{ asset('images/more-than-red.svg') }}"
                    alt="more-than-red"
                />
            @else
                <img class="h-full max-w-[52.09px]" src="{{ asset('images/more-than.svg') }}" alt="more-than" />
            @endif
        </div>
    </div>

    <div
        class="mt-7"
        x-show="$wire.inputType === 'passcode'"
        x-cloak
        x-transition:enter="transition duration-1000 ease-out"
        x-transition:enter-start="scale-95 transform opacity-0"
        x-transition:enter-end="scale-100 transform opacity-100"
    >
        @include('input.passcode')
    </div>

    <div
        class="mt-9"
        x-show="$wire.inputType === 'password'"
        x-cloak
        x-transition:enter="transition duration-1000 ease-out"
        x-transition:enter-start="scale-95 transform opacity-0"
        x-transition:enter-end="scale-100 transform opacity-100"
    >
        @include('input.password')
    </div>

    <div class="col-start-2 mt-3 h-0 select-none text-sm text-orange-700">
        @error('inputCode')
            {{ $message }}
        @enderror
    </div>

    <div
        class="col-start-2 h-0 select-none text-sm text-[#CCCCCC]"
        x-show="$wire.actionHint"
        x-cloak
        x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="scale-90 opacity-0"
        x-transition:enter-end="scale-100 opacity-100"
        x-transition:leave="transition duration-300 ease-in"
        x-transition:leave-start="scale-100 opacity-100"
        x-transition:leave-end="scale-90 opacity-50"
    >
        @if ($code?->type === 'url')
            Go to {{ $urlName }}
        @elseif ($code?->type === 'message')
            Display a message
        @endif
    </div>

    <x-filament::modal displayClasses="displayClasses" id="message-dialog">
        {{ $this->getMessage() }}
    </x-filament::modal>
</div>
