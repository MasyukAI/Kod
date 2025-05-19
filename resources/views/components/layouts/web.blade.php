<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title></title>
        <style></style>
        @livewireStyles
        @vite('resources/js/web.js')
    </head>
    <body>
        {!! $slot !!}
        @livewireScriptConfig
    </body>
</html>