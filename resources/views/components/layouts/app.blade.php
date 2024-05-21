<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="application-name" content="K0D" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta
            name="viewport"
            content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
        />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon" />
        <title>K0D</title>
        @vite('resources/js/app.js')
    </head>
    <body
        class="grid h-dvh w-dvw max-w-fit items-center justify-center overflow-hidden bg-[#202124] text-white subpixel-antialiased"
    >
        <div class="self-end">
            <img
                class="m-auto max-w-40 sm:max-w-44 md:max-w-48"
                src="{{ asset('images/logo.svg') }}"
                alt="K0D"
                aria-label="K0D"
            />
        </div>
        {{ $slot }}
        @livewireScriptConfig
    </body>
</html>
