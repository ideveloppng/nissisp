<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'NIS Secure Command') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Tailwind CSS Fallback (Ensures your custom designs render anywhere) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: { extend: { colors: { nis: { green: '#008753', red: '#E3001B' } } } }
            }
        </script>
    </head>
    
    <!-- BLOCK RIGHT CLICK VIA HTML ATTRIBUTE -->
    <body class="font-sans antialiased bg-slate-50" oncontextmenu="return false">
        <div class="min-h-screen">
            
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow-sm border-b border-slate-200 z-10 relative">
                    <div class="max-w-[85rem] mx-auto py-1 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
            
        </div>

        <!-- GLOBAL SECURITY SCRIPTS -->
        <script>
            // 1. Disable Right Click globally (Failsafe for the HTML attribute)
            document.addEventListener('contextmenu', event => event.preventDefault());

            // 2. Disable Developer Tools & Source Code Keyboard Shortcuts
            document.addEventListener('keydown', function(e) {
                // Block F12 (DevTools)
                if (e.key === 'F12' || e.keyCode === 123) {
                    e.preventDefault();
                    return false;
                }
                // Block Ctrl+Shift+I / Ctrl+Shift+J / Ctrl+Shift+C (Inspector & Console)
                if (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C' || e.keyCode === 73 || e.keyCode === 74 || e.keyCode === 67)) {
                    e.preventDefault();
                    return false;
                }
                // Block Ctrl+U (View Source Code)
                if (e.ctrlKey && (e.key === 'U' || e.keyCode === 85 || e.key === 'u')) {
                    e.preventDefault();
                    return false;
                }
            });
        </script>
    </body>
</html>