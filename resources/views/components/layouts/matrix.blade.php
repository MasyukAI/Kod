<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <title>{{ $pageTitle ?? 'Kod.to' }}</title>
        <!-- Include Tailwind CSS CDN for utility classes -->
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
        <!-- Custom Styles -->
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
        </style>
    </head>
    <body class="flex min-h-screen flex-col bg-black text-gray-200">
        <!-- Navigation Bar -->
        <nav class="border-green w-full border-b bg-black p-4">
            <div class="container mx-auto flex items-center justify-between">
                <a href="/" class="accent-green text-xl font-bold">
                    <img alt="logo" src="{{ asset('storage/images/logo.png') }}" style="height: 2.5rem" />
                </a>
                <div>
                    <a href="/about" class="link-green mx-2 hover:text-green-400">About</a>
                    <a href="/how-kod-works" class="link-green mx-2 hover:text-green-400">How Kod Works</a>
                    <a href="/privacy" class="link-green mx-2 hover:text-green-400">Privacy</a>
                    <a href="/terms" class="link-green mx-2 hover:text-green-400">Terms</a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="container mx-auto flex-grow p-6">
            <div class="bg-gradient-green rounded bg-gray-800 p-6 shadow">
                <div class="text-lg leading-relaxed text-gray-300">
                    @yield('content')
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-green w-full border-t bg-black p-4">
            <div class="container mx-auto text-center text-gray-500">
                &copy; {{ date('Y') }}
                <a href="https://kod.to" class="link-green hover:text-green-400">Kod.to</a>
                | All rights reserved.
            </div>
        </footer>
    </body>
</html>
