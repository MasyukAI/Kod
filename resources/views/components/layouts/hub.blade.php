<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data>
    <head>
        <meta charset="utf-8" />
        <meta name="application-name" content="<>" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta
            name="viewport"
            content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
        />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <link rel="icon" href="{{ Storage::url('images/ui/favicon.ico') }}" type="image/x-icon" />
        
        {{-- Preload fonts and styles --}}
        <link rel="preload" href="https://rsms.me/inter/inter.css" as="style" crossorigin />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" crossorigin />
        
        <title>@ Hub</title>
        @livewireStyles
        @vite('resources/js/hub.js')
    </head>
    <body class="grid h-dvh items-center overflow-hidden bg-white text-black subpixel-antialiased dark:bg-black dark:text-white">

        {{ $slot }}

        <x-hub.footer />
    </body>
</html>
