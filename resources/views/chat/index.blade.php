<x-app-layout>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .bg-grid-pattern { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px; }
        .fade-in { animation: fadeIn 0.5s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>

    <!-- FULL SCREEN APP WRAPPER -->
    <div class="bg-[#F3F4F1] h-[calc(100vh-80px-64px)] lg:h-[calc(100vh-80px)] w-full overflow-hidden relative flex flex-col p-4 md:p-6">

        <!-- MAC-LIKE APP WINDOW -->
        <div class="flex-1 w-full max-w-[90rem] mx-auto bg-white rounded-[3px] shadow-2xl border border-slate-200 flex flex-col overflow-hidden relative z-10 fade-in">
            <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 shrink-0">
                <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // NIS INTERNAL</span>
            </div>
            <div class="flex-1 flex overflow-hidden">

            <!-- LEFT SIDEBAR -->
            <div class="w-full md:w-80 lg:w-96 border-r-2 border-slate-100 bg-slate-50 flex flex-col shrink-0">
                <div class="p-6 border-b-2 border-slate-100 bg-white flex justify-between items-center">
                    <h3 class="font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Active Personnel</h3>
                    <span class="bg-slate-200 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $users->count() }}</span>
                </div>

                <div class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-2">

                    <!-- GROUP CHAT LINK -->
                    <a href="{{ route('chat.group') }}" class="flex items-center gap-4 p-4 rounded-[3px] border-2 border-transparent hover:bg-white hover:border-slate-200 hover:shadow-sm transition-all group mb-4 bg-slate-100">
                        <div class="w-12 h-12 rounded-[3px] bg-[#0E1512] flex items-center justify-center text-white font-oswald font-semibold text-lg shadow-sm">HQ</div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-base font-semibold text-slate-900 truncate">Command Group Chat</h4>
                            <span class="font-mono text-[9px] bg-black text-white px-2 py-0.5 rounded shadow-sm font-semibold tracking-wider mt-1 inline-block">ALL PEERS</span>
                        </div>
                    </a>

                    @if($users->isEmpty())
                        <div class="text-center p-6 text-xs font-bold text-slate-400 uppercase tracking-widest mt-6">No active contacts available</div>
                    @endif

                    <!-- INDIVIDUAL PEERS -->
                    @foreach($users as $user)
                    <a href="{{ route('chat.show', $user->id) }}" class="flex items-center gap-4 p-4 rounded-[3px] border-2 transition-all group {{ isset($receiver) && $user->id === $receiver->id ? 'bg-white border-slate-300 shadow-md' : 'border-transparent hover:bg-white hover:border-slate-200 hover:shadow-sm' }}">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center font-semibold text-lg transition-colors {{ isset($receiver) && $user->id === $receiver->id ? 'bg-[#0E1512] text-white shadow-lg' : 'bg-white border-2 border-slate-200 text-slate-600 group-hover:border-nis-green group-hover:text-nis-green group-hover:bg-green-50' }}">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-baseline mb-1">
                                <h4 class="text-base font-semibold truncate {{ isset($receiver) && $user->id === $receiver->id ? 'text-slate-900' : 'text-slate-700' }}">{{ $user->name }}</h4>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($user->role === 'cg') <span class="text-[9px] bg-red-100 text-red-700 px-2 py-0.5 rounded shadow-sm font-semibold border border-red-200 tracking-wider">CG</span> @endif
                                @if($user->role === 'dcg') <span class="text-[9px] bg-green-100 text-green-800 px-2 py-0.5 rounded shadow-sm font-semibold border border-green-200 tracking-wider">DCG</span> @endif
                                @if($user->role === 'pso') <span class="text-[9px] bg-blue-100 text-blue-800 px-2 py-0.5 rounded shadow-sm font-semibold border border-blue-200 tracking-wider">PSO</span> @endif
                                @if($user->role === 'nsa') <span class="text-[9px] bg-purple-100 text-purple-800 px-2 py-0.5 rounded shadow-sm font-semibold border border-purple-200 tracking-wider">NSA</span> @endif
                                @if($user->role === 'hmi') <span class="text-[9px] bg-orange-100 text-orange-800 px-2 py-0.5 rounded shadow-sm font-semibold border border-orange-200 tracking-wider">HMI</span> @endif
                                @if($user->role === 'sa_cgis') <span class="text-[9px] bg-cyan-100 text-cyan-800 px-2 py-0.5 rounded shadow-sm font-semibold border border-cyan-200 tracking-wider">SA-CGIS</span> @endif
                                @if($user->role === 'foreign_attache') <span class="text-[9px] bg-pink-100 text-pink-800 px-2 py-0.5 rounded shadow-sm font-semibold border border-pink-200 tracking-wider">FA</span> @endif
                                @if($user->role === 'comptroller') <span class="text-[9px] bg-slate-200 text-slate-800 px-2 py-0.5 rounded shadow-sm font-semibold border border-slate-300 tracking-wider">COMP</span> @endif
                                <span class="text-[10px] text-slate-400 truncate font-mono">{{ $user->service_number }}</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT PANE: EMPTY STATE -->
            <div class="hidden md:flex flex-1 flex-col bg-white relative">
                
                <!-- BROADCAST PANEL (CG ONLY) -->
                @if(auth()->user()->role === 'cg')
                    <div class="bg-[#0E1512] p-8 shadow-md z-20 border-b border-slate-700 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-red-500 opacity-10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                        <div class="flex flex-col gap-4 max-w-4xl mx-auto relative z-10">
                            <div class="flex justify-between items-center text-slate-400">
                                <h3 class="font-mono text-[10.5px] font-semibold uppercase tracking-[.16em] flex items-center gap-3 text-white">
                                    <span class="w-2.5 h-2.5 bg-red-500 rounded-full animate-ping absolute"></span>
                                    <span class="w-2.5 h-2.5 bg-red-500 rounded-full relative"></span>
                                    Global Command Broadcast
                                </h3>
                                <span class="text-xs font-bold bg-white/10 px-3 py-1 rounded-full border border-white/10 text-white">ALL PEERS</span>
                            </div>
                            
                            <form action="{{ route('chat.broadcast') }}" method="POST" class="flex gap-0 shadow-2xl rounded-[3px] overflow-hidden border border-slate-700 focus-within:border-red-500 transition-colors">
                                @csrf
                                <input type="text" name="message" placeholder="Type classified directive..." class="w-full text-base font-medium border-0 bg-slate-800/80 text-white placeholder-slate-400 h-16 px-6 focus:ring-0" required autocomplete="off">
                                <button type="submit" class="bg-red-600 text-white px-10 text-sm font-semibold uppercase hover:bg-red-700 h-16 transition tracking-widest flex items-center gap-2">
                                    Broadcast <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                </button>
                            </form>
                            @if(session('success'))
                                <div class="text-xs text-green-400 font-mono font-bold mt-2 flex items-center gap-2 bg-green-500/10 inline-block px-3 py-1 rounded border border-green-500/20 w-fit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> {{ session('success') }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- EMPTY STATE CENTER -->
                <div class="flex-1 flex flex-col items-center justify-center text-center p-12 bg-slate-50/50">
                    <div class="bg-white p-8 rounded-[3px] shadow-lg border border-slate-100 mb-8 relative">
                        <div class="absolute -inset-4 bg-gradient-to-r from-red-500/20 to-nis-green/20 rounded-[2.5rem] blur-xl opacity-50 z-0"></div>
                        <svg class="w-20 h-20 text-slate-300 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <h3 class="font-oswald text-3xl font-semibold text-slate-800 uppercase tracking-wide">Secure Environment</h3>
                    @if(auth()->user()->role === 'comptroller')
                        <p class="text-base font-medium text-slate-500 mt-4 max-w-md leading-relaxed">Select an officer from the sidebar to respond to their directive.</p>
                    @else
                        <p class="text-base font-medium text-slate-500 mt-4 max-w-md leading-relaxed">Select a specific commanding officer or enter the Group Room from the sidebar to establish an encrypted session.</p>
                    @endif
                    <div class="mt-8 flex items-center gap-3 text-xs text-red-600 font-mono font-bold border-2 border-red-200 bg-red-50 px-6 py-2.5 rounded-full shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        PROTOCOL: AUTO-DELETE IN 10 MINUTES
                    </div>
                </div>

            </div>
            </div>
        </div>
    </div>
</x-app-layout>