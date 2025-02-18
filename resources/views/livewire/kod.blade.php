<div
    x-data="kod"
    x-bind:dark="dark"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden'; $nextTick(() => closeModal()); alert('ghello');"
>
    {{-- Image Upload Button Component --}}
    <div class="fixed left-0 top-0 m-4 md:ml-6 lg:ml-8">
        @livewire('ocr')
    </div>

    {{-- User Menu Component --}}
    <div class="fixed right-0 top-0 m-4 md:mr-6 lg:mr-8">
        @auth
            <x-app.user-menu :user="auth()->user()" />
        @else
            <x-app.sign-in-button />
        @endauth
    </div>

    {{-- Logo Component --}}
    <div class="self-end">
        <x-app.logo />
    </div>

    {{-- Main Component --}}
    <div class="self-start">
        <div class="mt-10 grid h-[60px] w-dvw grid-cols-3" x-show="$wire.inputType === 'kod'" x-cloak>
            <x-app.main.left-angle-bracket />
                @include('input.kod')
            <x-app.main.right-angle-bracket />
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

        <x-app.main.modal />
    </div>

    {{-- Footer Component --}}
    <x-app.footer />
</div>
