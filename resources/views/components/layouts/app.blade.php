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
        <div class="fixed right-0 top-0 m-4 md:mr-6 lg:mr-8">
            @auth
                <!-- Check if the user has an avatar (from OAuth) or use uiAvatar -->
                <div x-data="{ open: false }" class="relative">
                    @php
                        // Attempt to get the avatar from Socialite or use the uiAvatar function if none exists
                        $avatar =
                            auth()
                                ->user()
                                ->getAvatar() ?:
                            auth()
                                ->user()
                                ->uiAvatar(auth()->user());

                        if (Str::startsWith($avatar, 'https://ui-avatars.com')) {
                            $ui = true;
                        } else {
                            $ui = false;
                        }
                    @endphp

                    <button
                        @click="open = !open"
                        type="button"
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-200 text-gray-600 shadow-lg focus:outline-none"
                    >
                        @if ($avatar)
                            <!-- Show avatar if available, styled like the sign-in button -->
                            <span
                                class="{{ $ui ? 'p-0.5' : '' }} relative overflow-hidden rounded-full bg-gradient-to-br from-teal-300 to-lime-300"
                            >
                                <img
                                    class="h-full w-full rounded-full transition-all duration-75 ease-in"
                                    src="{{ $avatar }}"
                                    alt="User Avatar"
                                />
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown menu -->
                    <div
                        x-show="open"
                        @click.away="open = false"
                        class="absolute right-0 mt-2 w-36 overflow-hidden rounded-md bg-white shadow-lg transition-all duration-200 ease-in-out"
                    >
                        <div id="menu" class="bg-gradient-to-br from-teal-300 to-lime-300 p-1">
                            <a
                                href="https://{{ config('filament.app_domain') }}"
                                class="flex items-center px-3 py-1 text-sm text-gray-700 no-underline transition duration-150 ease-in-out hover:bg-gradient-to-br hover:from-teal-400 hover:to-lime-400"
                            >
                                App
                            </a>
                            <form method="POST" action="https://{{ config('filament.app_domain') }}/logout">
                                @csrf
                                <button
                                    type="submit"
                                    class="flex w-full items-center px-3 py-1 text-left text-sm text-gray-700 no-underline transition duration-150 ease-in-out hover:bg-gradient-to-br hover:from-teal-400 hover:to-lime-400"
                                >
                                    Log out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <!-- If user is not authenticated, show sign-in button -->
                <button
                    @click="window.location.href = 'https://{{ config('filament.app_domain') }}'"
                    id="signInButton"
                    type="button"
                    class="group relative mb-2 me-2 inline-flex items-center justify-center overflow-hidden rounded-lg bg-gradient-to-br from-teal-300 to-lime-300 p-0.5 text-[10px] font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-lime-200 group-hover:from-teal-300 group-hover:to-lime-300 lg:text-xs dark:text-white dark:hover:text-gray-900 dark:focus:ring-lime-800"
                >
                    <span
                        class="relative rounded-md bg-black px-2 py-1 text-white transition-all duration-75 ease-in hover:text-black group-hover:bg-opacity-0 lg:px-3 lg:py-1.5 dark:bg-black"
                    >
                        Sign In
                    </span>
                </button>
            @endauth
        </div>

        <div class="self-end">
            <img
                @click="$dispatch('clear')"
                class="m-auto w-28 cursor-pointer lg:w-32 xl:w-36"
                src="{{ asset('storage/images/logo.png') }}"
                alt="KOD"
                aria-label="KOD"
            />
        </div>
        {{ $slot }}
        <div class="sticky-bar w-full p-4 text-[10px] text-gray-300 lg:text-xs xl:text-sm">
            <div class="flex w-full flex-wrap justify-between">
                <!-- Left side -->
                <div class="left-side">
                    <a href="#" class="mx-2 hover:text-white">How Kod Works</a>
                    <a href="#" class="mx-2 hover:text-white">Directory</a>
                </div>

                <!-- Right side -->
                <div class="right-side">
                    <a href="#" class="mx-2 hover:text-white">About</a>
                    <a href="/policies/privacy" class="mx-2 hover:text-white">Privacy</a>
                    <a href="/policies/terms" class="mx-2 hover:text-white">Terms</a>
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
