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
    <body class="grid h-dvh items-center justify-center overflow-hidden bg-black text-white subpixel-antialiased">
        <div class="self-end" x-data>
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
        @livewireScriptConfig
    </body>
</html>
