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
        <style>
            :root {
                --primary-color: #00ff4c;
                --primary-glow: rgba(0, 255, 76, 0.4);
                --background-color: #000000;
                --text-color: #ffffff;
                --hover-color: #00cc3d;
                --secondary-bg: #111111;
                --accent-color: #9d00ff;
                --gradient-start: #001510;
                --gradient-end: #00080a;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Arial', sans-serif;
            }

            body {
                background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
                color: var(--text-color);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                overflow-x: hidden;
                position: relative;
            }

            body::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: radial-gradient(ellipse at 50% 50%, rgba(0, 255, 76, 0.05), transparent 80% 60%);
                pointer-events: none;
                z-index: 0;
            }
        </style>

        <title>< Kod ></title>
        @livewireStyles
        @vite('resources/js/kod.js')
    </head>
    <body class="grid h-dvh items-center justify-center overflow-hidden bg-white text-black subpixel-antialiased dark:bg-black dark:text-white">
        {{ $slot }}
        @livewireScriptConfig
    </body>
</html>
