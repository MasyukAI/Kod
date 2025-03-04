<!DOCTYPE html>
<html lang="en" x-data>
    <head>
        <meta charset="UTF-8" />
        <meta name="application-name" content="< Kod >" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <link rel="icon" href="{{ Storage::url('images/ui/favicon.ico') }}" type="image/x-icon" />
        <title>< Kod ></title>
        <style>
            /* Matrix-inspired green accents */
            .accent-green {
                color: #00ff00;
            }

            .border-green {
                border-color: #00ff00;
            }

            .bg-gradient-green {
                background: linear-gradient(135deg, rgba(0, 255, 0, 0.2) 0%, rgba(0, 0, 0, 0) 100%);
            }

            .link-green:hover {
                color: #00ff00;
            }

            a.link-green {
                margin: 0 !important;
                text-decoration: none;
            }

            /* Custom scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
            }

            ::-webkit-scrollbar-thumb {
                background: #00ff00;
            }

            ::-webkit-scrollbar-track {
                background: #000;
            }

            /* Light mode custom scrollbar */
            .light-scrollbar::-webkit-scrollbar-thumb {
                background: #00ff00;
            }

            .light-scrollbar::-webkit-scrollbar-track {
                background: #f1f1f1;
            }

            /* Dark mode custom scrollbar */
            .dark-scrollbar::-webkit-scrollbar-thumb {
                background: #00ff00;
            }

            .dark-scrollbar::-webkit-scrollbar-track {
                background: #000;
            }
        </style>
        @livewireStyles
        @vite('resources/js/kod.js')
    </head>
    <body class="flex min-h-screen flex-col bg-gray-100 text-gray-800 dark:bg-black dark:text-gray-200">
        <!-- Navigation Bar -->
        <nav class="border-green w-full border-b bg-white shadow-sm dark:bg-black">
            <div class="container mx-auto flex items-center justify-between p-4">
                <a href="{{ config('app.url') }}" class="accent-green text-xl font-bold">
                    <img
                        alt="logo"
                        :src="$store.theme.dark ? '{{ Storage::url('images/ui/logo-dark.png') }}' : '{{ Storage::url('images/ui/logo.png') }}'"
                        style="height: 2.5rem"
                    />
                </a>
                <div class="flex items-center">
                    <a
                        href="{{ route('about') }}"
                        class="link-green mx-2 hover:text-green-600 dark:hover:text-green-400"
                    >
                        <span class="mx-2">About</span>
                    </a>
                    <a
                        href="{{ route('privacy') }}"
                        class="link-green mx-2 hover:text-green-600 dark:hover:text-green-400"
                    >
                        <span class="mx-2">Privacy</span>
                    </a>
                    <a
                        href="{{ route('terms') }}"
                        class="link-green mx-2 hover:text-green-600 dark:hover:text-green-400"
                    >
                        <span class="mx-2">Terms</span>
                    </a>
                    <span class="mx-2">|</span>
                    <a
                        href="{{ route('howkodworks') }}"
                        class="link-green mx-2 hover:text-green-600 dark:hover:text-green-400"
                    >
                        <span class="mx-2">How Kod Works</span>
                    </a>
                    <x-app.dark-mode-toggle />
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="container mx-auto flex-grow p-6">
            <div
                class="bg-gradient-green dark:bg-gradient-green rounded border border-green-200 bg-white p-6 shadow dark:border-green-700 dark:bg-gray-800"
            >
                <div class="text-lg leading-relaxed text-gray-700 dark:text-gray-300">
                    @yield('content')
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-green w-full border-t bg-white p-4 shadow-inner dark:bg-black">
            <div class="container mx-auto text-center text-gray-500 dark:text-gray-400">
                &copy; {{ date('Y') }}
                <a href="{{ config('app.url') }}" class="link-green hover:text-green-600 dark:hover:text-green-400">
                    {{ ucfirst(config('filament.domain')) }}
                </a>
                | All rights reserved.
            </div>
        </footer>
        @livewireScriptConfig
    </body>
</html>
