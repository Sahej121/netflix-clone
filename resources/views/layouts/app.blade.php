<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name') === 'Laravel' ? 'Netflix Clone' : config('app.name', 'Netflix Clone') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#08090d] text-white selection:bg-red-600 selection:text-white">
        <div class="page-shell">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="border-b border-white/10 bg-black/40 shadow-xl shadow-black/20 backdrop-blur">
                    <div class="content-wrap py-6">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="border-t border-white/10 bg-black/50">
                <div class="content-wrap py-8">
                    <div class="flex flex-col items-center justify-between gap-3 text-sm text-gray-400 sm:flex-row">
                        <p>&copy; 2026 Netflix Clone</p>
                        <p>Built with Laravel and Tailwind CSS</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
