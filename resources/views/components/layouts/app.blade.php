<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="application-name" content="< Kod >" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta
            name="viewport"
            content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
        />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <link rel="icon" href="{{ asset('storage/images/favicon.ico') }}" type="image/x-icon" />
        <title>< Kod ></title>
        {{-- <script --}}
        {{-- defer --}}
        {{-- src="{{ config('tracking.imam_src') }}" --}}
        {{-- data-website-id="{{ config('tracking.imam_website_id') }}" --}}
        {{-- ></script> --}}
        {{-- <script> --}}
        {{-- var _mtm = (window._mtm = window._mtm || []); --}}
        {{-- _mtm.push({ 'mtm.startTime': new Date().getTime(), event: 'mtm.Start' }); --}}
        {{-- (function () { --}}
        {{-- var d = document, --}}
        {{-- g = d.createElement('script'), --}}
        {{-- s = d.getElementsByTagName('script')[0]; --}}
        {{-- g.async = true; --}}
        {{-- g.src = '{{ config('tracking.atom_src') }}'; --}}
        {{-- s.parentNode.insertBefore(g, s); --}}
        {{-- })(); --}}
        {{-- </script> --}}
        @livewireStyles
        @vite('resources/js/kod.js')
    </head>
    <body
        class="grid h-dvh items-center justify-center overflow-hidden bg-black text-white subpixel-antialiased"
        x-data
    >
        <div class="fixed right-0 top-0 m-4">
            <div class="fixed right-0 top-0 m-4">
                @auth
                    <!-- Check if the user has an avatar (from OAuth) or use initials -->
                    <div x-data="{ open: false }" class="relative">
                        <button
                            @click="open = !open"
                            type="button"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-200 text-gray-600 shadow-lg focus:outline-none"
                        >
                            @if (auth()->user()->getAvatar())
                                <!-- Show avatar if available -->
                                <img
                                    class="h-full w-full rounded-full"
                                    src="{{ auth()->user()->getAvatar() }}"
                                    alt="User Avatar"
                                />
                            @else
                                <!-- Show initials if no avatar -->
                                <span class="text-lg font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            @endif
                        </button>

                        <!-- Dropdown menu (optional) -->
                        <div
                            x-show="open"
                            @click.away="open = false"
                            class="absolute right-0 mt-2 w-48 rounded-md bg-white py-2 shadow-lg"
                        >
                            <a
                                href="https://{{ config('filament.app_domain') }}/profile"
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-100"
                            >
                                Profile
                            </a>
                            <form method="POST" action="https://{{ config('filament.app_domain') }}/logout">
                                @csrf
                                <button
                                    type="submit"
                                    class="block w-full px-4 py-2 text-left text-gray-700 hover:bg-gray-100"
                                >
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- If user is not authenticated, show sign-in button -->
                    <button
                        @click="window.location.href = 'https://{{ config('filament.app_domain') }}'"
                        id="signInButton"
                        type="button"
                        class="group relative mb-1 me-1 inline-flex items-center justify-center overflow-hidden rounded-lg bg-gradient-to-br from-teal-300 to-lime-300 p-0.5 text-xs font-medium text-gray-900 focus:outline-none focus:ring-4 focus:ring-lime-200 group-hover:from-teal-300 group-hover:to-lime-300 dark:text-white dark:hover:text-gray-900 dark:focus:ring-lime-800"
                    >
                        <span
                            class="relative rounded-md bg-white px-4 py-2 transition-all duration-75 ease-in group-hover:bg-opacity-0 dark:bg-gray-900"
                        >
                            Sign In
                        </span>
                    </button>
                @endauth
            </div>
        </div>

        <div class="self-end">
            <img
                @click="$dispatch('clear')"
                class="m-auto w-28 cursor-pointer sm:w-32 md:w-36"
                src="{{ asset('storage/images/logo.png') }}"
                alt="Kod application logo"
                aria-label="Go to Kod application homepage"
            />
        </div>
        {{ $slot }}
        <div class="sticky-bar w-full p-4 text-sm text-gray-300">
            <div class="flex w-full flex-wrap justify-between">
                <!-- Left side -->
                <div class="left-side">
                    <a href="#" class="mx-2 hover:text-white">About</a>
                    <a href="#" class="mx-2 hover:text-white">How Kod Works</a>
                </div>

                <!-- Right side -->
                <div class="right-side">
                    <a href="#" class="mx-2 hover:text-white">Privacy</a>
                    <a href="#" class="mx-2 hover:text-white">Terms</a>
                </div>
            </div>
        </div>

        <!-- JavaScript for Button Transformation -->
        {{-- <script> --}}
        {{-- document.getElementById('signInButton').addEventListener('click', function () { --}}
        {{-- // Simulate successful sign-in --}}
        {{-- const userInitials = 'SF'; // Replace with dynamic initials from the signed-in user --}}

        {{-- // Change button to circular shape with initials --}}
        {{-- this.innerHTML = userInitials; --}}
        {{-- this.classList.remove('px-5', 'py-2.5', 'text-sm'); // Remove padding and small text size --}}
        {{-- this.classList.add('h-10', 'w-10', 'rounded-full', 'text-lg', 'flex', 'items-center', 'justify-center'); --}}
        {{-- }); --}}
        {{-- </script> --}}

        @livewireScriptConfig
    </body>
</html>
