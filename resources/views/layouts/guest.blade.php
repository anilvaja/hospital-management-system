<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Hospital Management System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-slate-950 min-h-screen relative overflow-x-hidden selection:bg-emerald-500 selection:text-white">
        <!-- Medical Gradient Glow Background -->
        <div class="fixed inset-0 pointer-events-none z-0">
            <div class="absolute -top-40 -left-40 w-96 h-96 bg-emerald-600/20 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 -right-40 w-96 h-96 bg-teal-600/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 w-96 h-96 bg-cyan-600/15 rounded-full blur-3xl"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 relative z-10">
            <!-- Header Logo Section -->
            <div class="mb-6 text-center flex flex-col items-center">
                <a href="/" class="inline-flex items-center gap-3 group">
                    <div class="p-3.5 bg-gradient-to-br from-emerald-500 to-teal-700 text-white rounded-2xl shadow-xl shadow-emerald-500/25 ring-4 ring-emerald-500/20 group-hover:scale-105 transition-transform duration-300">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0016.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 002 8.5c0 2.3 1.5 4.05 3 5.5l7 7 7-7z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 7v6m-3-3h6"/>
                        </svg>
                    </div>
                </a>
                <h1 class="mt-4 text-2xl font-black text-white tracking-tight">Hospital Management System</h1>
                <p class="text-xs font-semibold text-emerald-400 mt-1 uppercase tracking-wider">Secure Clinical & Administration Portal</p>
            </div>

            <!-- Main Auth Card Container -->
            <div class="w-full sm:max-w-md bg-slate-900/90 backdrop-blur-xl border border-slate-800/80 shadow-2xl rounded-3xl p-8 relative overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-emerald-500 via-teal-400 to-cyan-500"></div>
                {{ $slot }}
            </div>

            <div class="mt-8 text-center text-slate-500 text-xs font-medium">
                &copy; {{ date('Y') }} Hospital Management System. All rights reserved.
            </div>
        </div>
    </body>
</html>
