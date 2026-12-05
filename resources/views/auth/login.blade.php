<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NIS Secure Portal - Login</title>
    <link rel="icon" type="image/png" href="{{ asset('images/nis-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nis: { green: '#0A7A3D', greenlight: '#0FA352', dark: '#0E1512', amber: '#B7791F', red: '#A4261E' }
                    },
                    fontFamily: {
                        oswald: ['Oswald', 'sans-serif'],
                        mono: ['"IBM Plex Mono"', 'monospace'],
                        sans: ['"IBM Plex Sans"', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>

<!-- Added oncontextmenu="return false;" to disable right-click -->
<body class="font-sans text-gray-900 antialiased bg-[#0E1512] flex min-h-screen" oncontextmenu="return false;">

    <!-- LEFT SIDE: BRANDING PANEL -->
    <div class="hidden lg:flex lg:w-1/2 flex-col justify-between p-12 xl:p-16 bg-cover bg-center relative" style="background-image: linear-gradient(rgba(14,21,18,.88),rgba(16,27,21,.92)), url('{{ asset('images/login-img.jpg') }}');">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/nis-logo.png') }}" alt="NIS Logo" class="h-16 w-16 object-contain shrink-0" onerror="this.style.display='none'">
            <div>
                <div class="font-oswald text-xl font-semibold text-white uppercase tracking-wide">Nigeria Immigration Service</div>
                <div class="font-mono text-[10px] font-medium text-nis-greenlight uppercase tracking-[.22em] mt-1.5">Secure Information Sharing Portal</div>
            </div>
        </div>

        <div>
            <h1 class="font-oswald text-4xl xl:text-5xl font-semibold text-white uppercase tracking-wide leading-tight max-w-lg">Authorised personnel only</h1>
            <p class="text-[15px] leading-relaxed text-[#9CAAA1] max-w-md mt-5">This system holds classified material. Access is granted by clearance level and is logged, including device, location and every document opened.</p>
        </div>

        <div class="border-t border-[#24312A] pt-5">
            <span class="font-mono text-[10px] font-medium tracking-[.12em] text-[#5D6B61] uppercase">Unauthorised access is an offence</span>
        </div>
    </div>

    <!-- RIGHT SIDE: LOGIN FORM -->
    <div class="w-full lg:w-1/2 flex flex-col items-center justify-center pt-6 sm:pt-0 px-4 relative bg-[#F3F4F1]">

        <!-- LOGO (mobile / no branding panel) -->
        <div class="mb-6 text-center lg:hidden">
            <img src="{{ asset('images/nis-logo.png') }}" alt="NIS Logo" class="h-20 mx-auto drop-shadow-md">
            <p class="font-mono text-[10px] text-[#5F6B62] font-semibold tracking-[.2em] uppercase mt-3">Secure Information Portal</p>
        </div>

        <!-- LOGIN FORM -->
        <div class="w-full sm:max-w-md mt-2 px-8 py-8 bg-white shadow-xl overflow-hidden border-t-[3px] border-nis-green relative">

            <div class="font-mono text-[10px] font-semibold tracking-[.2em] text-[#5F6B62] uppercase mb-1">Authentication</div>
            <h2 class="font-oswald text-2xl font-semibold text-[#0E1512] uppercase tracking-wide mb-6">Sign in</h2>

            @if (session('status'))
                <div class="mb-4 text-sm font-semibold text-nis-green bg-green-50 border border-green-200 rounded-[3px] px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Service ID -->
                <div>
                    <label class="block font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em] mb-2">Service Number /
                        Staff ID</label>
                    <input type="text" name="service_number"
                        class="block w-full h-12 border-2 border-slate-200 focus:border-nis-green focus:ring-4 focus:ring-nis-green/10 rounded-[3px] shadow-sm text-sm pl-4 bg-slate-50 focus:bg-white transition-all"
                        required autofocus>
                    @error('service_number')
                        <span class="text-red-600 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password with Eye Icon -->
                <div>
                    <label class="block font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em] mb-2">Secure Passcode</label>
                    <div class="relative">
                        <!-- Added id="password" and pr-10 to make room for the icon -->
                        <input type="password" id="password" name="password"
                            class="block w-full h-12 border-2 border-slate-200 focus:border-nis-green focus:ring-4 focus:ring-nis-green/10 rounded-[3px] shadow-sm text-sm pl-4 pr-10 bg-slate-50 focus:bg-white transition-all"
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
                        class="w-full bg-nis-green hover:bg-[#075C2E] text-white font-semibold py-3.5 px-6 rounded-[3px] shadow-md text-xs uppercase tracking-widest transition">
                        Sign In
                    </button>
                    <span class="font-mono text-[10px] text-slate-400 uppercase tracking-[.1em] text-center">Authorized Access Only</span>
                </div>
            </form>
        </div>

        <!-- FOOTER -->
        <div class="mt-8 text-center font-mono text-[10px] text-slate-400">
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
