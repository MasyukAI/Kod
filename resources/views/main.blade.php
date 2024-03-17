<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <title>MyKod</title>
    </head>
    <body class="flex items-center justify-center h-screen">
        <livewire:input code="{{ $code }}"/>
    </body>
</html>
