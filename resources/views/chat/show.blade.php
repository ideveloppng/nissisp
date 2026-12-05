<x-app-layout>
    <style>
        #chatContainer { display: flex; flex-direction: column; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .bg-grid-pattern { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px; }
    </style>

    <div class="h-[calc(100vh-80px-64px)] lg:h-[calc(100vh-80px)] bg-white border-t border-slate-200 flex flex-col overflow-hidden">
        <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 shrink-0">
            <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // NIS INTERNAL</span>
        </div>
        <div class="flex-1 flex overflow-hidden">

        <!-- LEFT SIDEBAR -->
        <div class="hidden md:flex w-80 lg:w-96 border-r-2 border-slate-100 bg-slate-50 flex-col shrink-0">
            <div class="p-6 border-b-2 border-slate-100 bg-white flex justify-between items-center">
                <h3 class="font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Command Staff</h3>
                <span class="bg-slate-200 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $users->count() }}</span>
            </div>

            <div class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-2">
                <a href="{{ route('chat.group') }}" class="flex items-center gap-4 p-4 rounded-[3px] border-2 border-transparent hover:bg-white hover:border-slate-200 hover:shadow-sm transition-all group mb-4 bg-slate-100">
                    <div class="w-12 h-12 rounded-full bg-[#0E1512] flex items-center justify-center text-white font-semibold text-lg shadow-sm">HQ</div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-base font-semibold text-slate-900 truncate">Command Group Chat</h4>
                        <span class="text-[9px] bg-black text-white px-2 py-0.5 rounded shadow-sm font-semibold tracking-wider mt-1 inline-block">ALL PEERS</span>
                    </div>
                </a>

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
                            @if($user->role === 'comptroller') <span class="text-[9px] bg-slate-200 text-slate-800 px-2 py-0.5 rounded shadow-sm font-semibold border border-slate-300 tracking-wider">CTRL</span> @endif
                            <span class="text-[10px] text-slate-400 truncate font-mono">{{ $user->service_number }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        <!-- RIGHT PANE: ACTIVE CHAT -->
        <div class="flex-1 flex flex-col bg-slate-50 w-full relative">
            
            @if(auth()->user()->role === 'cg')
                <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-3 shrink-0 z-20 shadow-md">
                    <form action="{{ route('chat.broadcast') }}" method="POST" class="flex gap-0 max-w-5xl mx-auto shadow-inner rounded-xl overflow-hidden border border-slate-700">
                        @csrf
                        <div class="flex items-center bg-[#0E1512] px-4 text-white text-[10px] font-semibold uppercase tracking-widest border-r border-slate-700">Broadcast</div>
                        <input type="text" name="message" placeholder="Send directive to ALL..." class="w-full text-sm font-medium border-0 bg-slate-800 text-white placeholder-slate-400 h-10 px-4 focus:ring-0" required autocomplete="off">
                        <button type="submit" class="bg-red-600 text-white px-6 text-xs font-semibold uppercase hover:bg-red-700 h-10 transition tracking-widest">Send</button>
                    </form>
                    @if(session('success')) <div class="text-[10px] text-green-400 text-center mt-1.5 font-mono font-bold">{{ session('success') }}</div> @endif
                </div>
            @endif

            <div class="bg-white border-b-2 border-slate-100 px-8 py-5 flex justify-between items-center shrink-0 z-10 shadow-sm">
                <div class="flex items-center gap-4">
                    <a href="{{ route('chat.index') }}" class="md:hidden p-2 -ml-2 text-slate-500 hover:text-slate-900"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></a>
                    <div>
                        <h2 class="font-oswald font-semibold text-slate-900 text-xl uppercase tracking-wide leading-none mb-1.5">{{ $receiver->name }}</h2>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-nis-green animate-pulse"></span>
                            <span class="text-[10px] uppercase font-semibold text-slate-400 tracking-widest">Encrypted Direct Connection</span>
                        </div>
                    </div>
                </div>
                <div class="text-right hidden sm:block bg-red-50 border border-red-100 px-4 py-2 rounded-xl">
                    <p class="text-[9px] font-bold uppercase tracking-widest text-slate-500 mb-0.5">Security Protocol</p>
                    <p class="font-semibold text-red-600 font-mono text-xs tracking-wider flex items-center gap-2"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 10 MIN AUTO-WIPE</p>
                </div>
            </div>

            <!-- CHAT INPUT AT THE BOTTOM -->
            <div id="chatContainer" class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar bg-slate-50 bg-grid-pattern relative">
                <div class="absolute inset-0 bg-slate-50 opacity-80 pointer-events-none"></div>
            </div>

            <div class="bg-white p-6 border-t-2 border-slate-100 shrink-0 shadow-sm z-20">
                <form id="chatForm" class="flex gap-3 max-w-5xl mx-auto">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $receiver->id }}">
                    <input type="text" id="msgInput" name="message" placeholder="Type classified message here..." class="flex-grow bg-slate-50 border-2 border-slate-200 rounded-[3px] text-base font-medium focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 px-6 py-4 transition-all shadow-inner" autocomplete="off" autofocus>
                    <button type="submit" class="bg-[#0E1512] text-white px-10 rounded-[3px] font-semibold text-sm uppercase hover:bg-black hover:shadow-xl hover:-translate-y-0.5 transition-all tracking-widest flex items-center gap-2">
                        Send <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>

        </div>
        </div>
    </div>

    <script>
        const chatContainer = document.getElementById('chatContainer');
        const chatForm = document.getElementById('chatForm');
        const msgInput = document.getElementById('msgInput');

        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const msg = msgInput.value;
            if(!msg) return;

            const formData = new FormData(chatForm);
            appendMessage({ content: msg, is_me: true, time: '...', is_expiring: false }, false);
            msgInput.value = '';
            scrollToBottom();

            fetch("{{ route('chat.send') }}", {
                method: "POST", headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" }, body: formData
            }).then(response => {
                if(!response.ok) alert("Unauthorized to initiate chat with this peer.");
            });
        });

        function pollMessages() {
            fetch("{{ route('chat.poll', $receiver->id) }}?t=" + new Date().getTime(), { cache: 'no-store' })
                .then(res => res.json()).then(data => {
                chatContainer.innerHTML = ''; 
                chatContainer.innerHTML += '<div class="absolute inset-0 bg-slate-50 opacity-80 pointer-events-none"></div>';
                
                if(data.length === 0) {
                    chatContainer.innerHTML += '<div class="relative z-10 text-center text-slate-400 text-xs font-bold uppercase tracking-widest mt-10">No active messages. History wiped.</div>';
                } else {
                    data.reverse().forEach(msg => appendMessage(msg));
                }
            });
        }

        function appendMessage(msg, optimistic = false) {
            const isMe = msg.is_me;
            const align = isMe ? 'items-end' : 'items-start';
            const bubble = isMe ? 'bg-[#0E1512] text-white rounded-[3px] shadow-[0_8px_20px_rgba(15,23,42,0.15)]' : 'bg-white border border-slate-200 text-slate-800 rounded-[3px] shadow-md';
            
            let timerHtml = '';
            if (msg.is_expiring) {
                const secondsLeft = msg.expires_in > 0 ? msg.expires_in : 0;
                const mins = Math.floor(secondsLeft / 60);
                const secs = secondsLeft % 60;
                const fmt = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
                
                let badgeColor = secondsLeft < 60 ? 'text-red-600 bg-red-50 border-red-200 animate-pulse shadow-sm' : 'text-slate-500 bg-white border-slate-200 shadow-sm';

                timerHtml = `<div class="mt-2"><span class="inline-flex items-center gap-1.5 text-[10px] font-mono font-bold px-2.5 py-1 rounded-lg border ${badgeColor} transition-colors"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>${fmt}</span></div>`;
            }

            const html = `
                <div class="relative z-10 flex flex-col ${align} mb-6 w-full">
                    <div class="max-w-[80%] min-w-[20%] flex flex-col ${align}">
                        <div class="${bubble} px-6 py-4 text-base leading-relaxed font-medium">${msg.content}</div>
                        <div class="flex items-center gap-3 px-2 mt-1.5 w-full justify-between"><span class="text-[10px] text-slate-400 font-bold tracking-widest">${msg.time}</span>${timerHtml}</div>
                    </div>
                </div>
            `;
            
            if (optimistic) { chatContainer.insertAdjacentHTML('afterbegin', html); } else { chatContainer.insertAdjacentHTML('beforeend', html); }
        }

        function scrollToBottom() { chatContainer.scrollTop = chatContainer.scrollHeight; }
        setInterval(pollMessages, 2000); 
        pollMessages();
    </script>
</x-app-layout>