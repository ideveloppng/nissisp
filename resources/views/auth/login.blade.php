<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NIS Secure Portal - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nis: {
                            green: '#008753',
                            red: '#E3001B'
                        }
                    }
                }
            }
        }
    </script>
</head>

<!-- Added oncontextmenu="return false;" to disable right-click -->
<body class="font-sans text-gray-900 antialiased bg-gray-50 flex min-h-screen" oncontextmenu="return false;">

    <!-- LEFT SIDE: BIG IMAGE PANEL IN A ROUNDED BOX -->
    <div class="hidden lg:block lg:w-1/2 p-6"> <!-- p-6 creates the margin space on all sides -->
        <!-- Image Container with rounded corners and shadow -->
        <div class="relative w-full h-full bg-cover bg-center rounded-3xl shadow-xl overflow-hidden"
            style="background-image: url('{{ asset('images/login-img.jpg') }}');">

            <!-- Top Left Logo overlay -->
            <div class="absolute top-8 left-8 z-10">
                <img src="{{ asset('images/nis-logo.png') }}" alt="NIS Logo" class="h-10">
            </div>
        </div>
    </div>

    <!-- RIGHT SIDE: ORIGINAL LOGIN FORM -->
    <div class="w-full lg:w-1/2 flex flex-col items-center justify-center pt-6 sm:pt-0 px-4 relative">

        <!-- ORIGINAL LOGO -->
        <div class="mb-6 text-center">
            <img src="{{ asset('images/nis-logo.png') }}" alt="NIS Logo" class="h-14 mx-auto drop-shadow-md">
            <p class="text-sm text-gray-500 font-bold tracking-widest uppercase mt-2">Secure Information Portal</p>
        </div>


        <!-- ORIGINAL LOGIN FORM -->
        <div
            class="w-full sm:max-w-md mt-2 px-8 py-8 bg-white shadow-xl overflow-hidden sm:rounded-lg border-t-4 border-nis-green relative">
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Service ID -->
                <div>
                    <label class="block font-bold text-xs text-gray-700 uppercase tracking-widest mb-2">Service Number /
                        Staff ID</label>
                    <input type="text" name="service_number"
                        class="block w-full h-11 border-gray-300 focus:border-nis-green focus:ring-nis-green rounded-lg shadow-sm text-sm pl-4"
                        required autofocus>
                    @error('service_number')
                        <span class="text-red-600 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password with Eye Icon -->
                <div>
                    <label class="block font-bold text-xs text-gray-700 uppercase tracking-widest mb-2">Secure Passcode</label>
                    <div class="relative">
                        <!-- Added id="password" and pr-10 to make room for the icon -->
                        <input type="password" id="password" name="password"
                            class="block w-full h-11 border-gray-300 focus:border-nis-green focus:ring-nis-green rounded-lg shadow-sm text-sm pl-4 pr-10"
                            required autocomplete="current-password">
                        
                        <!-- Eye Toggle Button -->
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            
                            <!-- Eye Open (Hide Password) -->
                            <svg id="eye-open" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            
                            <!-- Eye Closed (Show Password) -->
                            <svg id="eye-closed" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-red-600 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Login Button & Access Text -->
                <div class="mt-6 flex flex-col space-y-4">
                    <button type="submit"
                        class="w-full bg-nis-green hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-md text-xs uppercase tracking-widest transition">
                        Login
                    </button>
                    <span class="text-xs text-gray-400 text-center">Authorized Access Only</span>
                </div>
            </form>
        </div>

        <!-- ORIGINAL FOOTER -->
        <div class="mt-8 text-center text-[10px] text-gray-400">
            <p>&copy; {{ date('Y') }} Nigeria Immigration Service. Restricted Access.</p>
            <p>Unauthorized access is a punishable offense.</p>
        </div>
    </div>

    <!-- Password Toggle Script -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            } else {
                passwordInput.type = 'password';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            }
        }
    </script>
</body>

</html>