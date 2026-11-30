<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-[#0b3d91] via-blue-600 to-sky-400 px-4 py-10 sm:px-6">
            <div class="pointer-events-none absolute -left-24 top-0 h-80 w-80 rounded-full bg-sky-300/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-20 h-96 w-96 rounded-full bg-blue-900/40 blur-3xl"></div>

            <div class="relative z-10 mb-6">
                <a href="/">
                    <x-application-logo class="h-16 w-16 fill-current text-white/90 drop-shadow-lg" />
                </a>
            </div>

            <div class="relative z-10 w-full max-w-md rounded-3xl border border-white/50 bg-white/70 px-6 py-8 shadow-[0_25px_60px_-25px_rgba(8,47,120,0.75)] backdrop-blur-xl sm:px-8">
                {{ $slot }}
            </div>

            <p class="relative z-10 mt-6 text-center text-xs font-medium uppercase tracking-[0.2em] text-white/70">
                {{ config('app.name', 'Laravel') }}
            </p>
        </div>
    </body>
</html>
