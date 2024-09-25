<div
    x-data="kod"
    class="self-start"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden'; $nextTick(() => closeModal())"
>
    <div class="mt-10 grid h-[60px] w-dvw grid-cols-3" x-show="$wire.inputType === 'kod'" x-cloak>
        <div
            class="ml-1 mr-2 justify-self-end"
            x-cloak
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="scale-100 opacity-0"
            x-transition:enter-end="scale-100 opacity-100"
            x-transition:leave="transition duration-300 ease-in"
            x-transition:leave-start="scale-100 opacity-100"
            x-transition:leave-end="scale-100 opacity-0"
        >
            @if ($this->validKod)
                <img
                    @click="$dispatch('clear')"
                    style="cursor: pointer"
                    class="h-full w-10 sm:w-11 md:w-12"
                    src="{{ asset('storage/images/less-than-green.svg') }}"
                    alt="less-than-green"
                />
            @elseif ($this->invalidKod)
                <img
                    @click="$dispatch('clear')"
                    style="cursor: pointer"
                    class="h-full w-10 sm:w-11 md:w-12"
                    src="{{ asset('storage/images/less-than-red.svg') }}"
                    alt="less-than-red"
                />
            @else
                <img
                    @click="$dispatch('clear')"
                    style="cursor: pointer"
                    class="h-full w-10 sm:w-11 md:w-12"
                    src="{{ asset('storage/images/less-than.svg') }}"
                    alt="less-than"
                />
            @endif
        </div>
        @include('input.kod')
        <div
            class="ml-2 mr-1 justify-self-start"
            x-cloak
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="scale-100 opacity-0"
            x-transition:enter-end="scale-100 opacity-100"
            x-transition:leave="transition duration-300 ease-in"
            x-transition:leave-start="scale-100 opacity-100"
            x-transition:leave-end="scale-100 opacity-0"
        >
            @if ($this->validKod)
                <img
                    @click="$wire.call('search')"
                    style="cursor: pointer"
                    class="h-full w-10 sm:w-11 md:w-12"
                    src="{{ asset('storage/images/more-than-green.svg') }}"
                    alt="more-than-green"
                />
            @elseif ($this->invalidKod)
                <img
                    @click="$wire.call('search')"
                    style="cursor: pointer"
                    class="h-full w-10 sm:w-11 md:w-12"
                    src="{{ asset('storage/images/more-than-red.svg') }}"
                    alt="more-than-red"
                />
            @else
                <img
                    @click="$wire.call('search')"
                    style="cursor: pointer"
                    class="h-full w-10 sm:w-11 md:w-12"
                    src="{{ asset('storage/images/more-than.svg') }}"
                    alt="more-than"
                />
            @endif
        </div>
    </div>

    <div
        class="mt-10 h-[60px]"
        x-show="$wire.inputType === 'passcode'"
        x-cloak
        x-transition:enter="transition duration-1000 ease-out"
        x-transition:enter-start="scale-50 transform opacity-0"
        x-transition:enter-end="scale-100 transform opacity-100"
    >
        @include('input.passcode')
    </div>

    <div
        class="mt-10 h-[60px]"
        x-show="$wire.inputType === 'password'"
        x-cloak
        x-transition:enter="transition duration-1000 ease-out"
        x-transition:enter-start="scale-50 transform opacity-0"
        x-transition:enter-end="scale-100 transform opacity-100"
    >
        @include('input.password')
    </div>

    <div class="mt-6">
        <div
            class="h-0 select-none text-center text-sm text-[#CCCCCC]"
            x-show="$wire.actionHint"
            x-cloak
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="scale-50 opacity-0"
            x-transition:enter-end="scale-100 opacity-100"
            x-transition:leave="transition duration-300 ease-in"
            x-transition:leave-start="scale-100 opacity-100"
            x-transition:leave-end="scale-50 opacity-0"
        >
            @php
                $action = $kod?->action; // Store the result of $kod->action()
                $type = $action?->type; // Store the result of $action->type
                $protocol = $type->protocol ?? null; // Store the protocol value
            @endphp

            @if ($protocol === 'http://' || $protocol === 'https://')
                Go to {{ $hostName }}
            @elseif ($protocol === 'filament-message')
                Display a message
            @else
                {{ $type->action ?? '' }}
                <!-- Display action if it's set -->
            @endif
        </div>
    </div>

    <x-filament::modal displayClasses="displayClasses" id="message-dialog">
        {!! $this->getMessage() !!}
    </x-filament::modal>
</div>
