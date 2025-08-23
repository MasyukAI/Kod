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
    <body class="grid h-dvh items-center justify-center overflow-hidden bg-gradient-to-br from-green-300 via-kod-bg to-emerald-400 text-black subpixel-antialiased dark:bg-gradient-to-br dark:from-emerald-900 dark:via-kod-bg-dark dark:to-green-900 dark:text-white">
        {{-- Matrix Background Animation --}}
        <div x-data="matrixAnimation" class="matrix-background fixed inset-0 pointer-events-none">
            <canvas x-ref="matrix" class="w-full h-full opacity-75 mix-blend-multiply dark:mix-blend-screen"></canvas>
        </div>
        {{ $slot }}
        @livewireScriptConfig
        @filamentScripts
    </body>
</html>
