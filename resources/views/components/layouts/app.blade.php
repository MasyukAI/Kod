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
        @vite('resources/js/app.js')
        <script
            defer
            src="{{ config('tracking.imam_url') }}"
            data-website-id="41909376-53e1-4b75-94b4-883420b48968"
        ></script>
        <!-- Matomo -->
        <script>
            var _paq = (window._paq = window._paq || []);
            _paq.push(['setDocumentTitle', document.domain + '/' + document.title]);
            _paq.push(['setCookieDomain', '*.kod.to']);
            _paq.push(['setDomains', ['*.kod.to']]);
            _paq.push(['trackPageView']);
            _paq.push(['enableLinkTracking']);
            (function () {
                var u = '{{ config('tracking.atom_url') }}/';
                _paq.push(['setTrackerUrl', u + 'matomo.php']);
                _paq.push(['setSiteId', '1']);
                var d = document,
                    g = d.createElement('script'),
                    s = d.getElementsByTagName('script')[0];
                g.async = true;
                g.src = u + 'matomo.js';
                s.parentNode.insertBefore(g, s);
            })();
        </script>
        <noscript>
            <p>
                <img
                    referrerpolicy="no-referrer-when-downgrade"
                    src="{{ config('tracking.atom_url') }}/matomo.php?idsite=1&amp;rec=1"
                    style="border: 0"
                    alt=""
                />
            </p>
        </noscript>
    </head>
    <body
        class="[#202124] grid h-dvh items-center justify-center overflow-hidden bg-black text-white subpixel-antialiased"
    >
        <div class="self-end">
            <img
                class="m-auto max-w-28 sm:max-w-32 md:max-w-36"
                src="{{ asset('images/main-green-logo.png') }}"
                alt="<>"
                aria-label="<>"
            />
        </div>
        {{ $slot }}
        @livewireScriptConfig
    </body>
</html>
