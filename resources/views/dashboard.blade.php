<x-app-layout>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>

    <!-- FLOATING NOTIFICATIONS -->
    <div id="newFileAlert" class="fixed top-24 right-6 max-w-sm w-full bg-white border-l-8 border-nis-green shadow-2xl rounded-[3px] overflow-hidden transform transition-all duration-500 translate-x-[120%] z-50">
        <div class="p-5 flex items-start gap-4">
            <div class="bg-green-100 p-3 rounded-full text-nis-green shrink-0 shadow-sm"><svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg></div>
            <div class="flex-1">
                <h4 class="font-semibold text-slate-900 text-base">New Intelligence</h4>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Classified documents distributed to your unit.</p>
                <div class="mt-4 flex gap-3">
                    <a href="{{ route('repository') }}" class="text-xs bg-nis-green text-white px-5 py-2 rounded-lg font-bold uppercase hover:bg-green-700 transition shadow-md">View Now</a>
                    <button onclick="dismissFileAlert()" class="text-xs text-slate-400 font-bold uppercase hover:text-slate-700 transition">Dismiss</button>
                </div>
            </div>
        </div>
    </div>

    <div id="newChatAlert" class="fixed top-24 right-6 max-w-sm w-full bg-white border-l-8 border-red-600 shadow-2xl rounded-[3px] overflow-hidden transform transition-all duration-500 translate-x-[120%] z-[60]">
        <div class="p-5 flex items-start gap-4">
            <div class="bg-red-100 p-3 rounded-full text-red-600 shrink-0 shadow-sm"><svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg></div>
            <div class="flex-1">
                <h4 class="font-semibold text-slate-900 text-base">Secure Message</h4>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Unread encrypted message in command channel.</p>
                <div class="mt-4 flex gap-3">
                    <a href="{{ route('chat.index') }}" class="text-xs bg-red-600 text-white px-5 py-2 rounded-lg font-bold uppercase hover:bg-red-700 transition shadow-md">Open Chat</a>
                    <button onclick="dismissChatAlert()" class="text-xs text-slate-400 font-bold uppercase hover:text-slate-700 transition">Dismiss</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN DASHBOARD PAGE -->
    <div class="bg-[#F3F4F1] h-[calc(100vh-80px-64px)] lg:h-[calc(100vh-80px)] flex flex-col relative overflow-hidden">
        <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 sm:px-6 lg:px-8 shrink-0 relative z-10">
            <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // NIS INTERNAL</span>
        </div>

        <main class="w-full max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-16 relative z-10 flex-grow overflow-y-auto custom-scrollbar">

            <div class="mb-10 fade-in-up">
                <div class="font-mono text-[10px] font-semibold tracking-[.2em] text-[#5F6B62] uppercase mb-2">Operational overview</div>
                <h1 class="font-oswald text-4xl md:text-5xl font-semibold text-[#0E1512] tracking-wide uppercase">
                    Welcome,
                    @if(auth()->user()->role === 'cg') CG @else {{ explode(' ', auth()->user()->name)[0] }} @endif
                </h1>
                <p class="text-base text-[#5F6B62] mt-3 max-w-3xl leading-relaxed font-medium">Secure Information Sharing Portal. Ensure you are in a secure, monitored environment before accessing or distributing classified intelligence materials.</p>
            </div>

            <!-- STAT CARDS -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10 fade-in-up">
                <a href="{{ route('repository') }}" class="bg-white border border-[#D8DCD4] border-t-[3px] border-t-[#0E1512] rounded-[3px] p-7 min-h-[168px] flex flex-col justify-between hover:shadow-lg transition-shadow">
                    <div class="w-11 h-11 rounded-[3px] bg-slate-100 flex items-center justify-center text-[#0E1512]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div>
                    <div>
                        <div class="font-mono text-[9.5px] font-semibold text-[#5F6B62] uppercase tracking-[.14em]">Accessible Documents</div>
                        <div class="font-oswald text-4xl font-semibold text-[#0E1512] mt-2">{{ $accessibleDocsCount }}</div>
                    </div>
                </a>

                <a href="{{ route('repository') }}" class="bg-white border border-[#D8DCD4] border-t-[3px] border-t-nis-green rounded-[3px] p-7 min-h-[168px] flex flex-col justify-between hover:shadow-lg transition-shadow">
                    <div class="w-11 h-11 rounded-[3px] bg-green-50 flex items-center justify-center text-nis-green"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                    <div>
                        <div class="font-mono text-[9.5px] font-semibold text-[#5F6B62] uppercase tracking-[.14em]">New This Week</div>
                        <div class="font-oswald text-4xl font-semibold text-[#0E1512] mt-2">{{ $newThisWeekCount }}</div>
                    </div>
                </a>

                <a href="{{ route('notifications.index') }}" class="bg-white border border-[#D8DCD4] border-t-[3px] border-t-[#B7791F] rounded-[3px] p-7 min-h-[168px] flex flex-col justify-between hover:shadow-lg transition-shadow">
                    <div class="w-11 h-11 rounded-[3px] bg-amber-50 flex items-center justify-center text-[#B7791F]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg></div>
                    <div>
                        <div class="font-mono text-[9.5px] font-semibold text-[#5F6B62] uppercase tracking-[.14em]">Unread Notifications</div>
                        <div class="font-oswald text-4xl font-semibold text-[#0E1512] mt-2">{{ $unreadNotifications }}</div>
                    </div>
                </a>

                @if(in_array(auth()->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache']))
                    <a href="{{ route('chat.index') }}" class="bg-white border border-[#D8DCD4] border-t-[3px] border-t-[#A4261E] rounded-[3px] p-7 min-h-[168px] flex flex-col justify-between hover:shadow-lg transition-shadow">
                        <div class="w-11 h-11 rounded-[3px] bg-red-50 flex items-center justify-center text-[#A4261E]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg></div>
                        <div>
                            <div class="font-mono text-[9.5px] font-semibold text-[#5F6B62] uppercase tracking-[.14em]">Unread Messages</div>
                            <div class="font-oswald text-4xl font-semibold text-[#0E1512] mt-2">{{ $unreadMessages }}</div>
                        </div>
                    </a>
                @else
                    <div class="hidden lg:block"></div>
                @endif
            </div>

            <!-- QUICK ACTIONS -->
            <div class="grid grid-cols-1 {{ $canDispatch ? 'md:grid-cols-2' : '' }} gap-6 fade-in-up">
                @if($canDispatch)
                <a href="{{ route('command.dispatch') }}" class="bg-nis-green rounded-[3px] shadow-2xl p-10 flex items-center justify-between gap-6 hover:bg-[#075C2E] hover:shadow-[0_10px_40px_rgba(10,122,61,0.35)] hover:-translate-y-1 transition-all duration-300 group">
                    <div>
                        <div class="font-mono text-[10px] font-semibold text-white/70 uppercase tracking-[.2em] mb-3">Distribute intelligence</div>
                        <h3 class="font-oswald font-semibold text-2xl text-white uppercase tracking-wide">Share Files</h3>
                        <p class="text-sm text-white/80 mt-2 font-medium">Upload and distribute documents to units or command peers.</p>
                    </div>
                    <svg class="w-8 h-8 text-white shrink-0 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                @endif

                <a href="{{ route('repository') }}" class="bg-white border border-[#D8DCD4] rounded-[3px] shadow-sm p-10 flex items-center justify-between gap-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                    <div>
                        <div class="font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.2em] mb-3">Central archive</div>
                        <h3 class="font-oswald font-semibold text-2xl text-[#0E1512] uppercase tracking-wide">Document Repository</h3>
                        <p class="text-sm text-slate-500 mt-2 font-medium">Browse classified documents authorized for your clearance level.</p>
                    </div>
                    <svg class="w-8 h-8 text-[#0E1512] shrink-0 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

        </main>
    </div>

    <script>
        let lastCheckTime = "{{ now()->toDateTimeString() }}";
        const fileAlert = document.getElementById('newFileAlert');
        const chatAlert = document.getElementById('newChatAlert');

        function dismissFileAlert() { fileAlert.classList.add('translate-x-[120%]'); }
        function dismissChatAlert() { chatAlert.classList.add('translate-x-[120%]'); }
        function playPing() { try { let audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3'); audio.volume = 0.5; audio.play(); } catch(e) {} }

        let previousMsgCount = 0;
        setInterval(() => {
            fetch(`{{ route('check.updates') }}?timestamp=${lastCheckTime}&t=${new Date().getTime()}`)
                .then(response => response.json())
                .then(data => {
                    let alertTriggered = false;
                    if (data.new_docs > 0) { fileAlert.classList.remove('translate-x-[120%]'); lastCheckTime = data.timestamp; alertTriggered = true; }
                    if (data.new_messages > 0 && data.new_messages > previousMsgCount) { chatAlert.classList.remove('translate-x-[120%]'); alertTriggered = true; }
                    previousMsgCount = data.new_messages;
                    if (alertTriggered) playPing();
                }).catch(e => {});
        }, 15000);
    </script>
</x-app-layout>
