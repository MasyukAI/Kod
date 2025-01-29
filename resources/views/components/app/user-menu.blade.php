@props(['user'])

<div x-data="{ open: false }" class="relative">
    @php
        $avatar = $user->getAvatar() ?: $user->uiAvatar($user);
        $ui = Str::startsWith($avatar, 'https://ui-avatars.com');
    @endphp

    <button
        @click="open = !open"
        type="button"
        class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-200 text-gray-600 shadow-lg focus:outline-none"
    >
        @if ($avatar)
            <span x-cloak class="{{ $ui ? 'p-0.5' : '' }} relative overflow-hidden rounded-full bg-gradient-to-br from-teal-300 to-lime-300">
                <img
                    class="h-full w-full rounded-full transition-all duration-75 ease-in"
                    src="{{ $avatar }}"
                    alt="User Avatar"
                />
            </span>
        @endif
    </button>

    <div
        x-show="open"
        @click.away="open = false"
        class="absolute right-0 mt-2 w-36 overflow-hidden rounded-md bg-white shadow-lg transition-all duration-200 ease-in-out"
    >
        <div id="menu" class="bg-gradient-to-br from-teal-300 to-lime-300 p-1">
            <x-app.menu-link href="https://{{ config('filament.app_domain') }}">
                App
            </x-app.menu-link>
            <form method="POST" action="https://{{ config('filament.app_domain') }}/logout">
                @csrf
                <x-app.menu-button type="submit">
                    Log out
                </x-app.menu-button>
            </form>
        </div>
    </div>
</div>
