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
        <link rel="icon" href="{{ asset('images/favgreen.ico') }}" type="image/x-icon" />
        <title>Kod <></title>
        @livewireStyles
        @vite('resources/js/deep.js')
    </head>
    <body class="subpixel-antialiase grid h-dvh items-center justify-center overflow-hidden bg-black text-white">
        <div
            class="flex min-h-screen flex-col items-center justify-center bg-black p-6 text-center"
            x-data="{ countdown: 15 }"
            x-init="setInterval(() => countdown--, 1000)"
        >
            <div class="max-w-lg rounded-lg bg-gray-900 p-8 shadow-lg">
                <h1 class="mb-6 text-3xl font-bold text-white">You're almost there!</h1>
                <p class="mb-6 text-lg text-gray-300">
                    Your device might ask for permission to open an app or let action happen. Please allow the action to
                    continue!
                </p>
                <p class="mb-8 text-lg text-gray-300">If nothing happens, your device might not support this action.</p>
                <p class="mb-4 text-lg text-gray-300">We’ll redirect you back to the Kod homepage in</p>
                <div class="text-5xl font-extrabold text-red-500" x-text="countdown"></div>
                <p class="mt-6 text-gray-300">
                    Or
                    <a href="#" class="text-blue-400 hover:text-blue-600">click here</a>
                    to go there now.
                </p>
            </div>
        </div>

        <script>
            // Redirect after 15 seconds if no prompt is shown
            setTimeout(function () {
                window.location.href = 'https://kod.to';
            }, 15000);
        </script>

        <script>
            function openProtocol() {
                window.location.href = '{{ $goToUrl }}';
            }

            window.onload = function () {
                openProtocol();
            };
        </script>
        @livewireScriptConfig
    </body>
</html>
