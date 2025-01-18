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
    <body class="grid h-dvh items-center justify-center overflow-hidden bg-white text-black subpixel-antialiased dark:bg-black dark:text-white">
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

        {{ $slot }}

        {{-- Footer Component --}}
        <x-app.footer />

        @livewireScriptConfig
    </body>
</html>
