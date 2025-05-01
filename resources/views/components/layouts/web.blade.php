<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title></title>
        <style></style>
        <style>
            .kod-micro-footer {
                position: fixed;
                bottom: 0;
                right: 0;
                padding: 4px 8px;
                font-size: 10px;
                opacity: 0.7;
                transition: opacity 0.2s;
                z-index: 10;
                border-top-left-radius: 4px;
                color: inherit;
            }
            
            .kod-micro-footer:hover {
                opacity: 1;
            }
            
            .kod-micro-footer a {
                text-decoration: none;
                color: inherit;
            }
            
            @media (prefers-color-scheme: dark) {
                .kod-micro-footer {
                    background-color: rgba(0, 0, 0, 0.3);
                }
            }
            
            @media (prefers-color-scheme: light) {
                .kod-micro-footer {
                    background-color: rgba(255, 255, 255, 0.3);
                }
            }
        </style>
        <script src="https://cdn.tailwindcss.com"></script>
        @livewireStyles
    </head>
    <body>
        {{ $slot }}
        @livewireScriptConfig
    </body>
</html>