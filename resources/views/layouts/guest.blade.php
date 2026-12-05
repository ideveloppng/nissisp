<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>NIS Secure Portal</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/nis-logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">

        <!-- NIS Logo & Header -->
        <div class="text-center mb-6">
            <img src="{{ asset('images/nis-logo.png') }}" alt="NIS Logo" class="h-24 mx-auto drop-shadow-md">
            <p class="text-sm text-gray-500 font-semibold tracking-widest uppercase">
                Secure Information Portal
            </p>
        </div>

        <div
            class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-lg overflow-hidden sm:rounded-lg border-t-4 border-nis-green">
            {{ $slot }}
        </div>

        <div class="mt-8 text-center text-xs text-gray-400">
            <p>&copy; {{ date('Y') }} Nigeria Immigration Service. Restricted Access.</p>
            <p>Unauthorized access is a punishable offense under the Cybercrimes Act 2015.</p>
        </div>
    </div>
</body>

</html>
