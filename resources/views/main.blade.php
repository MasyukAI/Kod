<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite('resources/css/app.css')
        <title>KOD</title>
        <style>
            body {
                background: #202124;
                color: #FFFFFF;
                font-weight:bold;
            }
            .container {
                text-align: center;
            }
            input {
                background: #202124;
                border: 1px solid #5f6368;
                text-align: left;
                max-width: 275px;
            }
            input:hover,
            input:focus {
                background: #303134;
                border: none;
            }
            input:focus-visible {
                outline: none;
            }
            input::placeholder {
                text-align: center;
            }
        </style>
    </head>
    <body class="flex items-center justify-center h-screen">
        <livewire:input code="{{ $code }}"/>
    </body>
</html>
