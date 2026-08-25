<x-app-layout>
    <style>
        nav button div,
        nav div.font-medium {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Smooth fade-in animation for cards */
        .fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 py-3">
            <div class="flex items-center gap-3">
                <div class="bg-nis-green p-2 rounded-lg shadow-md text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h2 class="font-black text-2xl text-slate-900 uppercase tracking-tight">Command Center</h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('repository') }}"
                    class="bg-slate-800 text-white px-4 py-2 rounded-full text-xs font-bold uppercase hover:bg-black hover:shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z">
                        </path>
                    </svg> Repository
                </a>

                @if (in_array(auth()->user()->role, ['cg', 'dcg', 'pso', 'nsa']))
                    <a href="{{ route('chat.index') }}"
                        class="bg-red-600 text-white px-4 py-2 rounded-full text-xs font-bold uppercase hover:bg-red-700 hover:shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center gap-2 shadow-md relative">
                        <span class="absolute -top-1 -right-1 flex h-3 w-3">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span
                                class="relative inline-flex rounded-full h-3 w-3 bg-red-500 border border-white"></span>
                        </span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                            </path>
                        </svg>
                        Secure Chat
                    </a>
                @endif

                @if (auth()->user()->role === 'super_admin')
                    <div class="flex bg-white rounded-full border border-slate-200 p-1 shadow-sm">
                        <a href="{{ route('super.admins') }}"
                            class="text-slate-600 hover:text-black hover:bg-slate-100 px-4 py-1.5 rounded-full text-[10px] font-bold uppercase transition">Admins</a>
                        <a href="{{ route('super.members') }}"
                            class="text-slate-600 hover:text-black hover:bg-slate-100 px-4 py-1.5 rounded-full text-[10px] font-bold uppercase transition">Members</a>
                        <a href="{{ route('super.groups') }}"
                            class="text-slate-600 hover:text-black hover:bg-slate-100 px-4 py-1.5 rounded-full text-[10px] font-bold uppercase transition">Groups</a>
                    </div>
                @endif
            </div>

            <div class="text-right border-l-2 border-slate-200 pl-5 hidden md:block group relative">
                <a href="{{ route('profile.edit') }}" class="block hover:opacity-80 transition"
                    title="Security Settings">
                    <div class="flex flex-col">
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Service ID</span>
                        <span
                            class="text-base font-black text-slate-900 leading-none group-hover:text-nis-green transition">{{ auth()->user()->service_number }}</span>
                    </div>
                    <div class="flex flex-col mt-1">
                        <span
                            class="font-mono text-xs font-bold text-nis-green leading-none uppercase bg-green-50 px-2 py-1 rounded-md inline-block">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                    </div>
                </a>
            </div>
        </div>
    </x-slot>

    <!-- FLOATING NOTIFICATIONS -->
    <div id="newFileAlert"
        class="fixed top-28 right-6 max-w-sm w-full bg-white border-l-4 border-nis-green shadow-2xl rounded-xl overflow-hidden transform transition-all duration-500 translate-x-[120%] z-50">
        <div class="p-4 flex items-start gap-4">
            <div class="bg-green-100 p-2.5 rounded-full text-nis-green shrink-0 shadow-sm"><svg
                    class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                    </path>
                </svg></div>
            <div class="flex-1">
                <h4 class="font-black text-slate-900 text-sm">New Intelligence</h4>
                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">New classified documents have been distributed
                    to your unit.</p>
                <div class="mt-3 flex gap-3">
                    <a href="{{ route('repository') }}"
                        class="text-xs bg-nis-green text-white px-4 py-1.5 rounded-lg font-bold uppercase hover:bg-green-700 transition shadow-md">View
                        Now</a>
                    <button onclick="dismissFileAlert()"
                        class="text-xs text-slate-400 font-bold uppercase hover:text-slate-700 transition">Dismiss</button>
                </div>
            </div>
        </div>
    </div>

    <div id="newChatAlert"
        class="fixed top-28 right-6 max-w-sm w-full bg-white border-l-4 border-red-600 shadow-2xl rounded-xl overflow-hidden transform transition-all duration-500 translate-x-[120%] z-[60]">
        <div class="p-4 flex items-start gap-4">
            <div class="bg-red-100 p-2.5 rounded-full text-red-600 shrink-0 shadow-sm"><svg
                    class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                    </path>
                </svg></div>
            <div class="flex-1">
                <h4 class="font-black text-slate-900 text-sm">Secure Message Alert</h4>
                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">You have an unread encrypted message in the
                    command channel.</p>
                <div class="mt-3 flex gap-3">
                    <a href="{{ route('chat.index') }}"
                        class="text-xs bg-red-600 text-white px-4 py-1.5 rounded-lg font-bold uppercase hover:bg-red-700 transition shadow-md">Open
                        Chat</a>
                    <button onclick="dismissChatAlert()"
                        class="text-xs text-slate-400 font-bold uppercase hover:text-slate-700 transition">Dismiss</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN DASHBOARD WRAPPER -->
    <div class="bg-slate-50 h-[calc(100vh-85px)] flex flex-col overflow-hidden relative">

        <!-- Decorative Background Elements -->
        <div
            class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-slate-200/50 to-transparent pointer-events-none">
        </div>

        <main
            class="w-full max-w-7xl mx-auto sm:px-6 lg:px-8 pt-8 pb-10 overflow-y-auto custom-scrollbar relative z-10">

            <!-- HERO WELCOME SECTION -->
            <div class="mb-10 fade-in-up">
                <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">Welcome,
                    {{ explode(' ', auth()->user()->name)[0] }}</h1>
                <p class="text-sm text-slate-500 mt-2 max-w-2xl leading-relaxed">Secure Information Sharing Portal.
                    Ensure you are in a secure environment before accessing or distributing classified materials.</p>
            </div>

            <!-- SESSION ALERTS -->
            @if (session()->has('share_link'))
                <div
                    class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6 shadow-xl rounded-2xl mb-8 text-white fade-in-up">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="bg-white/20 p-2 rounded-full backdrop-blur-sm"><svg class="w-5 h-5 text-white"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                </path>
                            </svg></div>
                        <h3 class="text-lg font-black uppercase tracking-wider">Distribution Successful</h3>
                    </div>
                    <div
                        class="bg-slate-900/40 p-2 rounded-xl border border-white/10 mt-2 flex flex-col sm:flex-row gap-2 backdrop-blur-md">
                        <input type="text" id="shareLinkInput" value="{{ session('share_link') }}"
                            class="w-full h-12 bg-black/30 text-white font-mono text-sm border border-transparent rounded-lg px-4 focus:ring-2 focus:ring-blue-400"
                            readonly>
                        <button onclick="copyLink()"
                            class="bg-white text-blue-700 hover:bg-slate-100 font-black px-6 py-3 rounded-lg text-xs uppercase transition shadow-lg shrink-0">Copy
                            Secure Link</button>
                    </div>
                    <p id="copyMsg" class="text-xs text-blue-200 font-bold mt-3 hidden flex items-center gap-1"><svg
                            class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg> Link securely copied to clipboard.</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-600 p-4 shadow-md rounded-xl mb-8 fade-in-up">
                    <div class="flex items-center gap-2 mb-2"><svg class="w-5 h-5 text-red-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg><span class="font-bold text-red-800 text-sm uppercase">Upload Blocked</span></div>
                    <ul class="text-xs text-red-700 list-disc pl-6 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success') && !session()->has('share_link'))
                <div
                    class="bg-green-50 border border-green-200 p-4 shadow-sm rounded-xl mb-8 flex items-center gap-3 fade-in-up">
                    <div class="bg-green-200 p-1.5 rounded-full"><svg class="w-5 h-5 text-green-700" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg></div>
                    <p class="text-sm text-green-800 font-bold">{{ session('success') }}</p>
                </div>
            @endif

            <!-- ========================================== -->
            <!-- 1. ADMIN / SUPER ADMIN UPLOAD CARD         -->
            <!-- ========================================== -->
            @if (in_array(auth()->user()->role, ['admin', 'super_admin']))
                <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden fade-in-up">
                    <!-- Card Header -->
                    <div
                        class="bg-slate-900 px-8 py-6 text-white flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h3 class="font-black text-xl tracking-wide">Upload Intelligence Brief</h3>
                            <p class="text-xs text-slate-400 mt-1">Distribute general intelligence and reports to
                                designated units.</p>
                        </div>
                        <div class="bg-slate-800 p-3 rounded-xl hidden md:block">
                            <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <!-- Form Body -->
                    <div class="p-8">
                        <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data"
                            class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            @csrf

                            <div class="space-y-2">
                                <label
                                    class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Document
                                    Title</label>
                                <input type="text" name="title"
                                    class="block w-full h-14 px-4 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition-all shadow-sm"
                                    placeholder="e.g. Weekly Border Report" required>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Attach
                                    File</label>
                                <div
                                    class="relative w-full h-14 bg-slate-50 border border-slate-200 rounded-xl shadow-sm flex items-center px-2 focus-within:ring-2 focus-within:ring-slate-900 overflow-hidden">
                                    <input type="file" name="doc" accept=".pdf,.jpg,.png"
                                        class="block w-full text-sm text-slate-600 file:cursor-pointer file:mr-4 file:py-2 file:px-5 file:rounded-lg file:border-0 file:bg-slate-200 file:text-slate-800 file:font-bold file:uppercase file:text-[10px] file:tracking-wide hover:file:bg-slate-300 file:transition-colors"
                                        required>
                                </div>
                            </div>

                            <div class="md:col-span-2 pt-2 border-t border-slate-100">
                                <label
                                    class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Target
                                    Units / Groups</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @foreach ($groups as $group)
                                        <label class="cursor-pointer relative group">
                                            <input type="checkbox" name="groups[]" value="{{ $group->id }}"
                                                class="peer sr-only">
                                            <div
                                                class="w-full px-4 py-3 text-xs font-bold text-center rounded-xl border-2 border-slate-200 bg-white text-slate-600 transition-all shadow-sm peer-checked:bg-slate-900 peer-checked:text-white peer-checked:border-slate-900 peer-checked:shadow-md group-hover:border-slate-400 flex items-center justify-center gap-2">
                                                {{ $group->name }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="md:col-span-2 pt-6">
                                <button type="submit"
                                    class="w-full md:w-auto px-10 h-14 bg-slate-900 hover:bg-black text-white font-black text-sm uppercase tracking-widest rounded-2xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-200 flex items-center justify-center gap-2 mx-auto">
                                    Upload & Authenticate
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- 2. COMMAND STAFF UPLOAD (CG, DCG, PSO, NSA) -->
                <!-- ========================================== -->
            @elseif(in_array(auth()->user()->role, ['cg', 'dcg', 'pso', 'nsa']))
                <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden fade-in-up">
                    <!-- Premium Gradient Header -->
                    <div
                        class="bg-gradient-to-br from-slate-900 via-slate-800 to-nis-green px-8 py-8 text-white relative">
                        <div
                            class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -mr-10 -mt-10">
                        </div>
                        <div
                            class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <span
                                        class="px-2 py-1 bg-red-500/20 text-red-300 text-[10px] font-black uppercase tracking-widest rounded border border-red-500/30 backdrop-blur-sm">Top
                                        Secret</span>
                                </div>
                                <h3 class="font-black text-2xl tracking-wide">Command Dispatch</h3>
                                <p class="text-sm text-slate-300 mt-1 max-w-xl">Distribute classified intelligence
                                    directly to specific command peers or operational units.</p>
                            </div>
                            <div
                                class="bg-white/10 p-4 rounded-2xl backdrop-blur-md border border-white/10 hidden md:block shadow-inner">
                                <svg class="w-8 h-8 text-green-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Form Body -->
                    <div class="p-8 bg-white">
                        <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data"
                            class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            @csrf

                            <div class="space-y-2">
                                <label
                                    class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Operation
                                    / Brief Title</label>
                                <input type="text" name="title"
                                    class="block w-full h-14 px-4 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-nis-green focus:border-nis-green transition-all shadow-sm"
                                    required>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Attach
                                    Classified File</label>
                                <div
                                    class="relative w-full h-14 bg-slate-50 border border-slate-200 rounded-xl shadow-sm flex items-center px-2 focus-within:ring-2 focus-within:ring-nis-green overflow-hidden">
                                    <input type="file" name="doc" accept=".pdf,.jpg,.png"
                                        class="block w-full text-sm text-slate-600 file:cursor-pointer file:mr-4 file:py-2 file:px-5 file:rounded-lg file:border-0 file:bg-nis-green/10 file:text-nis-green file:font-bold file:uppercase file:text-[10px] file:tracking-wide hover:file:bg-nis-green/20 file:transition-colors"
                                        required>
                                </div>
                            </div>

                            <!-- 1. GROUPS SELECTOR -->
                            <div class="md:col-span-2 pt-4 border-t border-slate-100">
                                <label
                                    class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Target
                                    Units (Optional)</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @foreach ($groups as $group)
                                        <label class="cursor-pointer relative group">
                                            <input type="checkbox" name="groups[]" value="{{ $group->id }}"
                                                class="peer sr-only">
                                            <div
                                                class="w-full px-4 py-3 text-xs font-bold text-center rounded-xl border-2 border-slate-200 bg-white text-slate-600 transition-all shadow-sm peer-checked:bg-nis-green peer-checked:text-white peer-checked:border-nis-green peer-checked:shadow-md group-hover:border-green-300">
                                                {{ $group->name }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 2. COMMAND PEERS & PRINT OPTION -->
                            <div
                                class="md:col-span-2 bg-slate-50 p-6 rounded-2xl border border-slate-200 shadow-inner mt-2">

                                <div
                                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 border-b border-slate-200 pb-4">
                                    <div>
                                        <label
                                            class="block text-sm font-black text-slate-800 uppercase tracking-widest">Direct
                                            Command Peers</label>
                                        <p class="text-[10px] text-slate-500 uppercase tracking-wide mt-1">Select
                                            specific officers to receive this brief</p>
                                    </div>

                                    <!-- PRINT TOGGLE (Styled beautifully) -->
                                    <label
                                        class="inline-flex items-center gap-3 cursor-pointer bg-white px-4 py-2 rounded-xl shadow-sm border border-slate-200 hover:border-nis-green transition">
                                        <div class="relative">
                                            <input type="checkbox" name="is_printable" class="sr-only peer">
                                            <div
                                                class="w-10 h-5 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-nis-green rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-nis-green">
                                            </div>
                                        </div>
                                        <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Allow
                                            Printing</span>
                                    </label>
                                </div>

                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    <!-- ALL COMMAND CHIP -->
                                    <label class="cursor-pointer relative group">
                                        <input type="checkbox" name="command_recipients[]" value="all"
                                            class="peer sr-only">
                                        <div
                                            class="w-full px-4 py-3 text-xs font-black text-center rounded-xl border-2 border-slate-300 bg-white text-slate-800 transition-all shadow-sm peer-checked:bg-slate-900 peer-checked:text-white peer-checked:border-slate-900 peer-checked:shadow-md group-hover:border-slate-400">
                                            ALL COMMAND
                                        </div>
                                    </label>

                                    <!-- PEER CHIPS -->
                                    @foreach ($commandPeers as $peer)
                                        <label class="cursor-pointer relative group">
                                            <input type="checkbox" name="command_recipients[]"
                                                value="{{ $peer->id }}" class="peer sr-only">
                                            <div
                                                class="w-full px-4 py-3 text-xs font-bold text-center rounded-xl border-2 border-slate-200 bg-white text-slate-700 transition-all shadow-sm peer-checked:bg-nis-green peer-checked:text-white peer-checked:border-nis-green peer-checked:shadow-md group-hover:border-green-300 flex items-center justify-center gap-2">
                                                @if ($peer->role === 'cg')
                                                    <span
                                                        class="bg-red-100 text-red-700 text-[9px] px-1.5 py-0.5 rounded shadow-sm">CG</span>
                                                @endif
                                                @if ($peer->role === 'pso')
                                                    <span
                                                        class="bg-blue-100 text-blue-700 text-[9px] px-1.5 py-0.5 rounded shadow-sm">PSO</span>
                                                @endif
                                                @if ($peer->role === 'nsa')
                                                    <span
                                                        class="bg-purple-100 text-purple-700 text-[9px] px-1.5 py-0.5 rounded shadow-sm">NSA</span>
                                                @endif
                                                {{ $peer->name }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- SUBMIT -->
                            <div class="md:col-span-2 pt-6 flex justify-center">
                                <button type="submit"
                                    class="w-full md:w-auto px-12 h-14 bg-gradient-to-r from-nis-green to-teal-700 hover:from-green-700 hover:to-teal-800 text-white font-black text-sm uppercase tracking-widest rounded-2xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                    Authenticate & Distribute
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- 3. STANDARD MEMBER VIEW                    -->
                <!-- ========================================== -->
            @else
                <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-12 text-center fade-in-up mt-10">
                    <div
                        class="bg-slate-50 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border border-slate-100">
                        <svg class="w-12 h-12 text-nis-green" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Secure Perimeter Active</h2>
                    <p class="text-sm text-slate-500 mt-3 max-w-md mx-auto leading-relaxed">Your identity has been
                        verified. You may now access classified documents authorized for your clearance level.</p>
                    <a href="{{ route('repository') }}"
                        class="mt-8 inline-flex items-center gap-3 bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-black hover:-translate-y-1 transition-all shadow-lg hover:shadow-2xl">
                        Open Intelligence Repository
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>
            @endif

        </main>

        <!-- FOOTER -->
        <footer
            class="bg-white/80 backdrop-blur-md text-center border-t border-slate-200 py-4 w-full shrink-0 z-20 relative">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">&copy; {{ date('Y') }}
                Nigeria Immigration Service &bull; Restricted Access</p>
            <p class="text-[10px] text-red-500 mt-1 font-mono">Unauthorized access or distribution is a punishable
                offense under the Cybercrimes Act 2015.</p>
        </footer>

    </div>

    <script>
        function copyLink() {
            var c = document.getElementById("shareLinkInput");
            if (c) {
                c.select();
                navigator.clipboard.writeText(c.value);
                const msg = document.getElementById('copyMsg');
                msg.classList.remove('hidden');
                msg.classList.add('fade-in-up');
                setTimeout(() => {
                    msg.classList.add('hidden');
                    msg.classList.remove('fade-in-up');
                }, 4000);
            }
        }

        let lastCheckTime = "{{ now()->toDateTimeString() }}";
        const fileAlert = document.getElementById('newFileAlert');
        const chatAlert = document.getElementById('newChatAlert');

        function dismissFileAlert() {
            fileAlert.classList.add('translate-x-[120%]');
        }

        function dismissChatAlert() {
            chatAlert.classList.add('translate-x-[120%]');
        }

        function playPing() {
            try {
                let audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
                audio.volume = 0.5;
                audio.play();
            } catch (e) {}
        }

        let previousMsgCount = 0;
        setInterval(() => {
            fetch(`{{ route('check.updates') }}?timestamp=${lastCheckTime}`)
                .then(response => response.json())
                .then(data => {
                    let alertTriggered = false;
                    if (data.new_docs > 0) {
                        fileAlert.classList.remove('translate-x-[120%]');
                        lastCheckTime = data.timestamp;
                        alertTriggered = true;
                    }
                    if (data.new_messages > 0 && data.new_messages > previousMsgCount) {
                        chatAlert.classList.remove('translate-x-[120%]');
                        alertTriggered = true;
                    }
                    previousMsgCount = data.new_messages;
                    if (alertTriggered) playPing();
                })
                .catch(error => console.error('Polling error:', error));
        }, 15000);
    </script>
</x-app-layout>
