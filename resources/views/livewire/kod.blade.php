<div
    x-data="kod"
    x-bind:dark="dark"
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
                    dusk="less-than-green"
                    @click="$dispatch('clear')"
                    class="h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                    :src="$store.theme.dark ? '{{ Storage::url('images/ui/less-than-green-dark.svg') }}' : '{{ Storage::url('images/ui/less-than-green.svg') }}'"
                    alt="less-than-green"
                />
            @elseif ($this->invalidKod)
                <img
                    dusk="less-than-red"
                    @click="$dispatch('clear')"
                    class="h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                    :src="$store.theme.dark ? '{{ Storage::url('images/ui/less-than-red-dark.svg') }}' : '{{ Storage::url('images/ui/less-than-red.svg') }}'"
                    alt="less-than-red"
                />
            @else
                <img
                    dusk="less-than"
                    @click="$dispatch('clear')"
                    class="h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                    :src="$store.theme.dark ? '{{ Storage::url('images/ui/less-than-dark.svg') }}' : '{{ Storage::url('images/ui/less-than.svg') }}'"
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
                    dusk="more-than-green"
                    @click="$wire.call('search')"
                    class="h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                    :src="$store.theme.dark ? '{{ Storage::url('images/ui/more-than-green-dark.svg') }}' : '{{ Storage::url('images/ui/more-than-green.svg') }}'"
                    alt="more-than-green"
                />
            @elseif ($this->invalidKod)
                <img
                    dusk="more-than-red"
                    @click="$wire.call('search')"
                    class="h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                    :src="$store.theme.dark ? '{{ Storage::url('images/ui/more-than-red-dark.svg') }}' : '{{ Storage::url('images/ui/more-than-red.svg') }}'"
                    alt="more-than-red"
                />
            @else
                <img
                    dusk="more-than"
                    @click="$wire.call('search')"
                    class="h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                    :src="$store.theme.dark ? '{{ Storage::url('images/ui/more-than-dark.svg?v=2225222') }}' : '{{ Storage::url('images/ui/more-than.svg') }}'"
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
            class="h-0 select-none text-center text-sm text-neutral-700 dark:text-gray-300"
            x-show="$wire.hint"
            x-cloak
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="scale-50 opacity-0"
            x-transition:enter-end="scale-100 opacity-100"
            x-transition:leave="transition duration-300 ease-in"
            x-transition:leave-start="scale-100 opacity-100"
            x-transition:leave-end="scale-50 opacity-0"
        >
            {{ $hint }}
        </div>
    </div>

    <x-filament::modal
        width="max-w-[90vw] sm:max-w-md md:max-w-prose"
        displayClasses="displayClasses"
        id="message-dialog"
        :extraModalWindowAttributeBag="(new \Illuminate\View\ComponentAttributeBag)->merge([
            'x-bind:class' => '{\'dark-mode\': $store.theme.dark, \'light-mode\': !$store.theme.dark}'
        ])"
    >
        <x-slot name="heading">
            {{ $this->getMessage(true) }}
        </x-slot>
        {!! $this->getMessage() !!}
    </x-filament::modal>

    <x-filament::modal
        width="max-w-[90vw] sm:max-w-md md:max-w-prose"
        displayClasses="displayClasses"
        id="action-unsupported"
        :extraModalWindowAttributeBag="(new \Illuminate\View\ComponentAttributeBag)->merge([
            'x-bind:class' => '{\'dark-mode\': $store.theme.dark, \'light-mode\': !$store.theme.dark}'
        ])"
    >
        {!! $this->getMessageActionUnsupported() !!}
    </x-filament::modal>
</div>
