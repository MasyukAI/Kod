<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data>
    <head>
        <meta charset="utf-8" />
        <meta name="application-name" content="< Kod >" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta
            name="viewport"
            content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
        />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <link rel="icon" href="{{ Storage::url('images/ui/favicon.ico') }}" type="image/x-icon" />
        <title>< Kod ></title>
        @livewireStyles
        @vite('resources/js/kod.js')
    </head>
    <body
        class="grid h-dvh items-center justify-center overflow-hidden bg-white text-black subpixel-antialiased dark:bg-black dark:text-white"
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
                        class="relative rounded-md bg-white px-2 py-1 text-black transition-all duration-75 ease-in group-hover:bg-opacity-0 lg:px-3 lg:py-1.5 dark:bg-black dark:text-white dark:hover:text-black"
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
                :src="$store.theme.dark ? '{{ Storage::url('images/ui/logo-dark.png') }}' : '{{ Storage::url('images/ui/logo.png') }}'"
                alt="Kod"
                aria-label="Kod"
            />
        </div>
        {{ $slot }}
        <div class="sticky-bar w-full p-4 text-[10px] text-neutral-700 lg:text-xs xl:text-sm dark:text-gray-300">
            <div class="flex w-full flex-wrap justify-between">
                <!-- Left side -->
                <div class="left-side">
                    <a
                        href="https://{{ config('filament.directory_domain') }}"
                        class="mx-2 hover:text-black dark:hover:text-white"
                    >
                        Directory
                    </a>
                    <a href="{{ route('howkodworks') }}" class="mx-2 hover:text-black dark:hover:text-white">
                        How Kod Works
                    </a>
                </div>

                <div class="right-side">
                    <a href="{{ route('about') }}" class="hover:text-b lackdark:hover:text-white mx-2">About</a>
                    <a href="{{ route('privacy') }}" class="mx-2 hover:text-black dark:hover:text-white">Privacy</a>
                    <a href="{{ route('terms') }}" class="mx-2 hover:text-black dark:hover:text-white">Terms</a>
                    <button
                        dusk="darkModeToggle"
                        type="button"
                        class="mx-2 hover:text-neutral-700 dark:hover:text-gray-300"
                        @click="$store.theme.toggle()"
                        aria-label="Toggle Dark Mode"
                    >
                        <x-heroicon-o-sun
                            class="h-3 w-3 sm:h-3 sm:w-3 md:h-4 md:w-4 md:lg:h-4 lg:w-4 xl:h-5 xl:w-5"
                            x-show="$store.theme.dark"
                        />
                        <x-heroicon-o-moon
                            class="h-3 w-3 sm:h-3 sm:w-3 md:h-4 md:w-4 lg:h-4 lg:w-4 xl:h-5 xl:w-5"
                            x-show="!$store.theme.dark"
                        />
                    </button>
                </div>
            </div>
        </div>

        @livewireScriptConfig
    </body>
</html>
