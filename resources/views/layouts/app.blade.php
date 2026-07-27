<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $hospitalSetting->hospital_name ?? config('app.name', 'Bharda Hospital HMS') }}</title>

        <!-- Google Fonts: Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --primary-color: {{ $hospitalSetting->primary_color ?? '#10b981' }};
                --secondary-color: {{ $hospitalSetting->secondary_color ?? '#0f172a' }};
                --accent-color: {{ $hospitalSetting->accent_color ?? '#0d9488' }};
            }
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900 min-h-full">
        <!-- Root Layout Container with Alpine State -->
        <div x-data="{ sidebarOpen: true }" class="min-h-screen bg-slate-50/50 bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:24px_24px] flex flex-col">
            
            <!-- Top Navigation Header Bar -->
            @include('layouts.navigation')

            <!-- Main Flex Container: Sidebar + Content Pane Side-by-Side -->
            <div class="flex-1 flex min-w-0 relative">
                
                <!-- Left Sidebar Navigation -->
                @include('layouts.sidebar')

                <!-- Right Content Pane (Flex-1 expands to take 100% of remaining space beside sidebar) -->
                <div class="flex-1 min-w-0 flex flex-col bg-slate-50/50">
                    
                    <!-- Sticky Sub-Header for Page Titles -->
                    @isset($header)
                        <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-16 z-20 shadow-xs">
                            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <!-- Main Content Area -->
                    <main class="flex-1 p-4 sm:p-6 lg:p-8 pb-24">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
