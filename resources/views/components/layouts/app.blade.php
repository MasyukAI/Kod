<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="application-name" content="Kod" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta
            name="viewport"
            content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
        />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
        <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/focus@3.x.x/dist/cdn.min.js"></script>

        <title>Kod</title>
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    </head>
    <body class="grid h-dvh overflow-hidden items-center justify-center bg-[#202124] text-white subpixel-antialiased">
        <div class="self-end">
            <img
                aria-label="KOD"
                src="{{ asset('images/logo-dark.svg') }}"
                alt="KOD"
                class="m-auto mb-5 max-w-40 sm:max-w-44 md:max-w-48 lg:max-w-52"
            />
        </div>
        {{ $slot }}
        @vite('resources/js/app.js')
    </body>
</html>
