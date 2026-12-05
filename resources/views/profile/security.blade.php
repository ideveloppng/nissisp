<x-app-layout>
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .fade-in-up {
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bg-grid-pattern {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 32px 32px;
        }
    </style>

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 py-3">
            <div class="flex items-center gap-4">
                <div class="bg-[#0E1512] p-2.5 rounded-[3px] shadow-lg text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                </div>
                <h2 class="font-oswald font-semibold text-3xl text-[#0E1512] uppercase tracking-wide">Security Profile</h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('dashboard') }}"
                    class="bg-white border border-[#C9CEC4] text-slate-700 px-6 py-3 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide hover:bg-slate-50 hover:text-black hover:border-slate-300 transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg> Back to Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <!-- MAIN WRAPPER -->
    <div class="bg-[#F3F4F1] min-h-[calc(100vh-95px)] flex flex-col relative overflow-hidden">
        <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 sm:px-6 lg:px-8 shrink-0 relative z-10">
            <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // NIS INTERNAL</span>
        </div>

        <main class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20 relative z-10 fade-in-up">

            <!-- HERO INTRO -->
            <div class="text-center mb-10">
                <h1 class="font-oswald text-4xl font-semibold text-[#0E1512] uppercase tracking-wide">Update Access Credentials</h1>
                <p class="text-base text-slate-500 mt-3 font-medium">Protect your command channel by updating your
                    cryptographic key regularly.</p>
            </div>

            @if (session('success'))
                <div
                    class="bg-green-50 border-l-8 border-nis-green p-6 shadow-lg rounded-[3px] mb-10 flex items-center gap-4 fade-in-up">
                    <div class="bg-green-200 p-2.5 rounded-full">
                        <svg class="w-7 h-7 text-green-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </div>
                    <p class="text-lg text-green-900 font-bold">{{ session('success') }}</p>
                </div>
            @endif

            <!-- MASSIVE CARD -->
            <div class="bg-white rounded-[3px] shadow-2xl border border-slate-100 overflow-hidden">

                <!-- Premium Header -->
                <div class="bg-[#0E1512] px-10 py-8 text-white relative">
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -mr-10 -mt-10">
                    </div>
                    <div class="relative z-10 flex items-center gap-4">
                        <div class="bg-white/10 p-3 rounded-[3px] backdrop-blur-md border border-white/10 shadow-inner">
                            <svg class="w-8 h-8 text-nis-greenlight" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-oswald font-semibold text-2xl uppercase tracking-wide text-white">Password Authentication</h3>
                            <p class="font-mono text-[10px] text-[#8E9C93] mt-1.5 font-medium uppercase tracking-widest">Protocol Level
                                4 Security</p>
                        </div>
                    </div>
                </div>

                <div class="p-10 md:p-12">
                    <form action="{{ route('profile.password.update') }}" method="POST"
                        class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        @csrf
                        @method('PUT')

                        <!-- Left Column: Inputs -->
                        <div class="space-y-6 md:pr-6 md:border-r-2 border-slate-100">
                            <!-- Current Password -->
                            <div class="space-y-3">
                                <label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Current
                                    Password</label>
                                <input type="password" name="current_password"
                                    class="block w-full h-16 px-6 bg-slate-50 border-2 border-slate-200 rounded-[3px] text-lg font-mono focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 transition-all shadow-inner"
                                    placeholder="••••••••" required>
                                @error('current_password')
                                    <p
                                        class="text-red-600 text-xs font-bold mt-2 bg-red-50 p-2 rounded-lg border border-red-100">
                                        {{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div class="space-y-3 pt-4 border-t-2 border-slate-50">
                                <label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">New
                                    Secure Password</label>
                                <input type="password" name="password"
                                    class="block w-full h-16 px-6 bg-slate-50 border-2 border-slate-200 rounded-[3px] text-lg font-mono focus:bg-white focus:ring-4 focus:ring-nis-green/10 focus:border-nis-green transition-all shadow-inner"
                                    placeholder="••••••••" required>
                                @error('password')
                                    <p
                                        class="text-red-600 text-xs font-bold mt-2 bg-red-50 p-2 rounded-lg border border-red-100">
                                        {{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="space-y-3">
                                <label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Verify
                                    New Password</label>
                                <input type="password" name="password_confirmation"
                                    class="block w-full h-16 px-6 bg-slate-50 border-2 border-slate-200 rounded-[3px] text-lg font-mono focus:bg-white focus:ring-4 focus:ring-nis-green/10 focus:border-nis-green transition-all shadow-inner"
                                    placeholder="••••••••" required>
                            </div>
                        </div>

                        <!-- Right Column: Requirements & Submit -->
                        <div class="flex flex-col justify-between">

                            <!-- Premium Requirements Badge -->
                            <div class="bg-[#FDF7EA] border-2 border-[#E4CFA4] p-8 rounded-[3px] shadow-sm">
                                <h4
                                    class="font-mono text-[10.5px] font-semibold text-[#B7791F] uppercase tracking-[.16em] mb-5 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-[#B7791F]" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                        </path>
                                    </svg>
                                    Security Policy
                                </h4>
                                <ul class="text-xs text-[#5E4A1E] space-y-4 font-medium">
                                    <li class="flex items-center gap-3"><span
                                            class="w-1.5 h-1.5 rounded-full bg-[#B7791F]"></span> Minimum 8 characters in
                                        length</li>
                                    <li class="flex items-center gap-3"><span
                                            class="w-1.5 h-1.5 rounded-full bg-[#B7791F]"></span> At least one Uppercase
                                        letter (A-Z)</li>
                                    <li class="flex items-center gap-3"><span
                                            class="w-1.5 h-1.5 rounded-full bg-[#B7791F]"></span> At least one Lowercase
                                        letter (a-z)</li>
                                    <li class="flex items-center gap-3"><span
                                            class="w-1.5 h-1.5 rounded-full bg-[#B7791F]"></span> At least one Numeric
                                        digit (0-9)</li>
                                    <li class="flex items-center gap-3"><span
                                            class="w-1.5 h-1.5 rounded-full bg-[#B7791F]"></span> At least one Symbol
                                        (@$!%*#?&)</li>
                                </ul>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-8 mt-auto">
                                <button type="submit"
                                    class="w-full h-16 bg-[#0E1512] hover:bg-black text-white font-semibold text-sm uppercase tracking-widest rounded-[3px] shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                                    Update Credentials
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </main>

        <footer
            class="bg-white/80 backdrop-blur-xl text-center border-t border-slate-200 py-4 w-full shrink-0 z-20 relative">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">&copy; {{ date('Y') }}
                Nigeria Immigration Service &bull; Restricted Access</p>
            <p class="text-[10px] text-red-500 mt-1 font-mono tracking-wide">Unauthorized access or distribution is a
                punishable offense under the Cybercrimes Act 2015.</p>
        </footer>
    </div>
</x-app-layout>
