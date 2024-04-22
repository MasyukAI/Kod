<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
        <title>Kod</title>
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>

        @filamentStyles()
        @vite('resources/css/app.css')
    </head>
    <body class="flex h-full items-center justify-center overflow-hidden bg-[#202124] text-white antialiased">
        <div class="text-center">
            <div class="mb-5">
                <img
                    aria-label="KOD"
                    src="{{ asset('images/logo-dark.svg') }}"
                    alt="KOD"
                    class="m-auto max-w-40 sm:max-w-44 md:max-w-48 lg:max-w-52"
                />
            </div>
            {{ $slot }}
        </div>
        @filamentScripts()
        @vite('resources/js/app.js')
    </body>
</html>
