<div
    x-data="kod"
    class="self-start"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden';$nextTick(() => closeModal())"
>
    <div class="mt-10 grid h-[60px] w-dvw grid-cols-3" x-show="$wire.inputType === 'kod'" x-cloak>
        <div
            class="ml-1 mr-2 justify-self-end"
            x-cloak
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="scale-90 opacity-0"
            x-transition:enter-end="scale-100 opacity-100"
            x-transition:leave="transition duration-300 ease-in"
            x-transition:leave-start="scale-100 opacity-100"
            x-transition:leave-end="scale-90 opacity-50"
        >
            @if ($this->validKod)
                <img
                    class="h-full min-w-10 max-w-10 sm:min-w-11 sm:max-w-11 md:min-w-12 md:max-w-12"
                    src="{{ asset('images/less-than-green.svg') }}"
                    alt="less-than-green"
                />
            @elseif ($this->invalidKod)
                <img
                    class="h-full min-w-10 max-w-10 sm:min-w-11 sm:max-w-11 md:min-w-12 md:max-w-12"
                    src="{{ asset('images/less-than-red.svg') }}"
                    alt="less-than-red"
                />
            @else
                <img
                    class="h-full min-w-10 max-w-10 sm:min-w-11 sm:max-w-11 md:min-w-12 md:max-w-12"
                    src="{{ asset('images/less-than.svg') }}"
                    alt="less-than"
                />
            @endif
        </div>
        @include('input.kod')
        <div
            class="ml-2 mr-1 justify-self-start"
            x-cloak
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="scale-90 opacity-0"
            x-transition:enter-end="scale-100 opacity-100"
            x-transition:leave="transition duration-300 ease-in"
            x-transition:leave-start="scale-100 opacity-100"
            x-transition:leave-end="scale-90 opacity-50"
        >
            @if ($this->validKod)
                <img
                    @click="$wire.call('search')"
                    style="cursor: pointer"
                    class="h-full min-w-10 max-w-10 sm:min-w-11 sm:max-w-11 md:min-w-12 md:max-w-12"
                    src="{{ asset('images/more-than-green.svg') }}"
                    alt="more-than-green"
                />
            @elseif ($this->invalidKod)
                <img
                    @click="$wire.call('search')"
                    style="cursor: pointer"
                    class="h-full min-w-10 max-w-10 sm:min-w-11 sm:max-w-11 md:min-w-12 md:max-w-12"
                    src="{{ asset('images/more-than-red.svg') }}"
                    alt="more-than-red"
                />
            @else
                <img
                    @click="$wire.call('search')"
                    style="cursor: pointer"
                    class="h-full min-w-10 max-w-10 sm:min-w-11 sm:max-w-11 md:min-w-12 md:max-w-12"
                    src="{{ asset('images/more-than.svg') }}"
                    alt="more-than"
                />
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

    {{-- <div class="col-start-2 mt-3 h-0 select-none text-center text-sm text-orange-700" x-cloak> --}}
    {{-- @error('inputKod') --}}
    {{-- {{ $message }} --}}
    {{-- @enderror --}}
    {{-- </div> --}}

    <div
        class="col-start-2 h-0 select-none text-center text-sm text-[#CCCCCC]"
        x-show="$wire.actionHint"
        x-cloak
        x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="scale-50 opacity-0"
        x-transition:enter-end="scale-100 opacity-100"
        x-transition:leave="transition duration-300 ease-in"
        x-transition:leave-start="scale-100 opacity-100"
        x-transition:leave-end="scale-50 opacity-0"
    >
        @if ($kod?->action()?->type->protocol === 'http://' || $kod?->action()?->type->protocol === 'https://')
            Go to {{ $hostName }}
        @elseif ($kod?->action()?->type->protocol === 'filament-message')
            Display a message
        @else
            {{ $kod?->action()?->type->action }}
        @endif
    </div>

    <x-filament::modal displayClasses="displayClasses" id="message-dialog">
        {!! $this->getMessage() !!}
    </x-filament::modal>
</div>
