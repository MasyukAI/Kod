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
        @vite('resources/js/kod.js')
    </head>
    <body>
        <script>
            window.onload = function () {
                window.location.href = 'facetime:norhoneyza@gmail.com';
            };
        </script>
    </body>
</html>
