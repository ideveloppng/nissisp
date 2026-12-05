<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'NIS Secure Command') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/nis-logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Tailwind CSS Fallback (Ensures your custom designs render anywhere) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: { extend: { colors: { nis: { green: '#0A7A3D', greenlight: '#0FA352', dark: '#0E1512', amber: '#B7791F', red: '#A4261E' } }, fontFamily: { oswald: ['Oswald', 'sans-serif'], mono: ['"IBM Plex Mono"', 'monospace'], sans: ['"IBM Plex Sans"', 'system-ui', 'sans-serif'] } } }
            }
        </script>
    </head>

    <!-- BLOCK RIGHT CLICK VIA HTML ATTRIBUTE -->
    <body class="font-sans antialiased bg-[#F3F4F1]" oncontextmenu="return false">
        <div class="min-h-screen">

            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow-sm border-b border-slate-200 z-10 relative">
                    <div class="max-w-[90rem] mx-auto py-1 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>

        </div>

        <!-- IDLE SESSION TIMEOUT: auto-logout after 10 minutes of no activity -->
        <form id="idle-logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
            @csrf
        </form>
        <script>
            (function () {
                var IDLE_LIMIT_MS = 10 * 60 * 1000; // 10 minutes
                var STORAGE_KEY = 'nis_last_activity';
                var CHECK_INTERVAL_MS = 15 * 1000;

                function recordActivity() {
                    var now = Date.now().toString();
                    try { localStorage.setItem(STORAGE_KEY, now); } catch (e) {}
                }

                function getLastActivity() {
                    try {
                        var stored = parseInt(localStorage.getItem(STORAGE_KEY), 10);
                        if (!isNaN(stored)) return stored;
                    } catch (e) {}
                    return Date.now();
                }

                recordActivity();

                ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function (evt) {
                    document.addEventListener(evt, recordActivity, { passive: true });
                });

                setInterval(function () {
                    if (Date.now() - getLastActivity() >= IDLE_LIMIT_MS) {
                        document.getElementById('idle-logout-form').submit();
                    }
                }, CHECK_INTERVAL_MS);
            })();
        </script>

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