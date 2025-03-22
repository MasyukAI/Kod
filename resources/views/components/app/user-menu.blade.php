@props(['user'])

<div x-data="{ open: false }" class="relative">
    @php
        $avatar = $user->getAvatar();
        $ui = Str::startsWith($avatar, 'https://ui-avatars.com');
    @endphp

    <button
        @click="open = !open"
        type="button"
        class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-600 shadow-lg
               ring-2 ring-transparent hover:ring-teal-300 focus:ring-lime-300 transition-all duration-200
               focus:outline-none transform hover:scale-105 active:scale-95"
    >
        @if ($avatar)
            <span x-cloak class="{{ $ui ? 'p-0.5' : '' }} relative overflow-hidden rounded-full bg-gradient-to-br from-teal-300 to-lime-300">
                <img
                    class="h-full w-full rounded-full transition-all duration-200 ease-in-out transform hover:scale-105"
                    src="{{ $avatar }}"

                    alt="{{ $user->name }}"
                />
            </span>
        @endif
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.away="open = false"
        class="absolute right-0 mt-2 w-48 overflow-hidden rounded-lg bg-white shadow-xl ring-1 ring-black ring-opacity-5"
    >
        <div id="menu" class="bg-gradient-to-br from-teal-300 to-lime-300 p-1 space-y-1">
            <a
                href="https://{{ config('filament.app_domain') }}"
                class="flex items-center space-x-2 px-3 py-1 text-sm text-gray-700 no-underline transition duration-150 ease-in-out hover:bg-white/20 rounded-md hover:bg-gradient-to-br hover:from-teal-400 hover:to-lime-400"
            >
                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                App
            </a>
            <form method="POST" action="https://{{ config('filament.app_domain') }}/logout">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center justify-start space-x-2 px-3 py-1 text-left text-sm text-gray-700 no-underline transition duration-150 ease-in-out hover:bg-white/20 rounded-md hover:bg-gradient-to-br hover:from-teal-400 hover:to-lime-400"
                >
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Log out
                </button>
            </form>
        </div>
    </div>
</div>
