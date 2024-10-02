@props([
    'goToUrl',
])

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
    </head>
    <body>
        <script>
            function openProtocol() {
                // Store the current time
                const startTime = Date.now();

                // Change the window location to the protocol URL
                window.location.href = '{{ $goToUrl }}';

                // Set a timeout to check if the app opened
                const timeoutId = setTimeout(() => {
                    // Calculate the time taken for the redirect
                    const timeTaken = Date.now() - startTime;

                    // If the time taken is less than the timeout, it means the protocol was not supported
                    if (timeTaken < 5000) {
                        alert('The action for this KOD is not supportec on you device');
                        window.location.href = 'https://kod.to';
                    }
                }, 5000);
            }

            window.onload = function () {
                openProtocol();
            };
        </script>
    </body>
</html>
