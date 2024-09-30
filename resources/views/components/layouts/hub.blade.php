<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="application-name" content="<>" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta
            name="viewport"
            content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
        />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <link rel="icon" href="{{ asset('storage/images/favicon.ico') }}" type="image/x-icon" />
        <title>@ Hub</title>
        @livewireStyles
        @vite('resources/js/hub.js')
    </head>
    <body class="subpixel-antialiase no-scroll-chaining h-dvh items-center justify-center bg-black text-white">
        {{ $slot }}
        @livewireScriptConfig
    </body>
</html>
