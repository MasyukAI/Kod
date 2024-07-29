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
        <link href="assets/css/style.css" rel="stylesheet" />
        <title>K0D</title>
        {{-- @vite('resources/js/app.js') --}}
    </head>
    <body class="">
        {{ $slot }}
        @livewireScriptConfig
    </body>
</html>
