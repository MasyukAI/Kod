<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data>
    <head>
        <meta charset="utf-8" />
        <meta name="application-name" content="< Kod >" />
        <meta
            name="viewport"
            content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
        />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <link rel="icon" href="{{ Storage::url('ui/favicon.ico') }}" type="image/x-icon" />
        <title>< KOD ></title>
        @livewireStyles
        @vite('resources/js/kod.js')
    </head>
    <body class="grid h-dvh items-center justify-center overflow-hidden bg-kod-bg text-black subpixel-antialiased dark:bg-kod-bg-dark dark:text-white">
        {{-- Matrix Background Animation --}}
        <div x-data="matrixAnimation" class="matrix-background">
            <canvas x-ref="matrix"></canvas>
        </div>

        {{ $slot }}
        @livewireScriptConfig
        @filamentScripts
    </body>
</html>
