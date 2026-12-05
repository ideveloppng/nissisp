<x-app-layout>
    <style>
        #chatContainer { display: flex; flex-direction: column; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .bg-grid-pattern { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px; }
    </style>

    <x-slot name="header">
        <div class="flex justify-between items-center py-3">
            <div class="flex items-center gap-4">
                <div class="bg-[#A4261E] p-2.5 rounded-[3px] shadow-lg text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h2 class="font-oswald font-semibold text-3xl text-[#0E1512] uppercase tracking-wide">Command Chat</h2>
            </div>
            <a href="{{ route('dashboard') }}" class="bg-white border border-[#C9CEC4] text-slate-700 px-5 py-2.5 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide hover:bg-slate-50 hover:text-black transition-all flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Exit
            </a>
        </div>
    </x-slot>

    <div class="h-[calc(100vh-95px-64px)] lg:h-[calc(100vh-95px)] bg-white border-t border-slate-200 flex flex-col overflow-hidden relative p-4 md:p-6">

        <div class="flex-1 w-full max-w-[90rem] mx-auto bg-white rounded-[3px] shadow-2xl border border-slate-200 flex flex-col overflow-hidden relative z-10">
            <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 shrink-0">
                <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // NIS INTERNAL</span>
            </div>
            <div class="flex-1 flex overflow-hidden">

            <div class="hidden md:flex w-80 lg:w-96 border-r-2 border-slate-100 bg-slate-50 flex-col shrink-0">
                <div class="p-6 border-b-2 border-slate-100 bg-white flex justify-between items-center">
                    <h3 class="font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Command Staff</h3>
                    <span class="bg-slate-200 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $users->count() }}</span>
                </div>

                <div class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-2">
                    <a href="{{ route('chat.group') }}" class="flex items-center gap-4 p-4 rounded-[3px] border-2 border-transparent bg-white border-slate-300 shadow-md transition-all group mb-4">
                        <div class="w-12 h-12 rounded-full bg-[#0E1512] flex items-center justify-center text-white font-semibold text-lg shadow-lg">HQ</div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-base font-semibold text-slate-900 truncate">Command Group Chat</h4>
                            <span class="text-[9px] bg-black text-white px-2 py-0.5 rounded shadow-sm font-semibold tracking-wider mt-1 inline-block">ALL PEERS</span>
                        </div>
                    </a>

                    @foreach($users as $user)
                    <a href="{{ route('chat.show', $user->id) }}" class="flex items-center gap-4 p-4 rounded-[3px] border-2 transition-all border-transparent hover:bg-white hover:border-slate-200 hover:shadow-sm group">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center font-semibold text-lg bg-white border-2 border-slate-200 text-slate-600 group-hover:border-nis-green group-hover:text-nis-green transition-colors">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-baseline mb-1">
                                <h4 class="text-base font-semibold truncate text-slate-700">{{ $user->name }}</h4>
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

            <div class="flex-1 flex flex-col bg-slate-50 w-full relative">
                
                <div class="bg-white border-b-2 border-slate-100 px-8 py-5 flex justify-between items-center shrink-0 z-10 shadow-sm">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('chat.index') }}" class="md:hidden p-2 -ml-2 text-slate-500 hover:text-slate-900"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></a>
                        <div>
                            <h2 class="font-oswald font-semibold text-slate-900 text-xl uppercase tracking-wide leading-none mb-1.5">Command Group Chat</h2>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-nis-green animate-pulse"></span>
                                <span class="text-[10px] uppercase font-semibold text-slate-400 tracking-widest">Encrypted Network</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right hidden sm:block bg-red-50 border border-red-100 px-4 py-2 rounded-xl">
                        <p class="text-[9px] font-bold uppercase tracking-widest text-slate-500 mb-0.5">Security Protocol</p>
                        <p class="font-semibold text-red-600 font-mono text-xs tracking-wider flex items-center gap-2">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            10 MIN AUTO-WIPE
                        </p>
                    </div>
                </div>

                <div id="chatContainer" class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar bg-slate-50 bg-grid-pattern relative">
                    <div class="absolute inset-0 bg-slate-50 opacity-80 pointer-events-none"></div>
                </div>

                <div class="bg-white p-6 border-t-2 border-slate-100 shrink-0 shadow-sm z-20">
                    <form id="chatForm" class="flex gap-3 max-w-5xl mx-auto">
                        @csrf
                        <input type="text" id="msgInput" name="message" placeholder="Message everyone in Command HQ..." class="flex-grow bg-slate-50 border-2 border-slate-200 rounded-[3px] text-base font-medium px-6 py-4 transition-all focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10" autocomplete="off" autofocus>
                        <button type="submit" class="bg-[#0E1512] text-white px-10 rounded-[3px] font-semibold text-sm uppercase hover:bg-black hover:shadow-xl hover:-translate-y-0.5 transition-all tracking-widest flex items-center gap-2">
                            Send <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                    </form>
                </div>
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

            fetch("{{ route('chat.group.send') }}", {
                method: "POST", headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" }, body: formData
            });
        });

        function pollMessages() {
            fetch("{{ route('chat.group.poll') }}?t=" + new Date().getTime(), { cache: 'no-store' })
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
            const bubble = isMe ? 'bg-[#A4261E] text-white rounded-[3px] shadow-md' : 'bg-[#0E1512] text-white rounded-[3px] shadow-md';
            
            // Name label for group chat
            const nameLabel = isMe ? '' : `<span class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-1.5 ml-3 flex items-center gap-2">${msg.sender_name} <span class="bg-slate-200 text-slate-700 px-1.5 py-0.5 rounded border border-slate-300">${msg.sender_role}</span></span>`;

            let timerHtml = '';
            if (msg.is_expiring) {
                const secondsLeft = msg.expires_in > 0 ? msg.expires_in : 0;
                const mins = Math.floor(secondsLeft / 60);
                const secs = secondsLeft % 60;
                const fmt = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
                
                let badgeColor = secondsLeft < 60 ? 'text-red-600 bg-red-50 border-red-200 animate-pulse shadow-sm' : 'text-slate-500 bg-white border-slate-200 shadow-sm';

                timerHtml = `
                    <div class="mt-2">
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-mono font-bold px-2.5 py-1 rounded-lg border ${badgeColor} transition-colors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            ${fmt}
                        </span>
                    </div>
                `;
            }

            const html = `
                <div class="relative z-10 flex flex-col ${align} mb-6 w-full">
                    <div class="max-w-[80%] min-w-[20%] flex flex-col ${align}">
                        ${nameLabel}
                        <div class="${bubble} px-6 py-4 text-base font-medium">
                            ${msg.content}
                        </div>
                        <div class="flex items-center gap-3 px-2 mt-1.5 w-full justify-between">
                            <span class="text-[10px] text-slate-400 font-bold tracking-widest">${msg.time}</span>
                            ${timerHtml}
                        </div>
                    </div>
                </div>
            `;
            
            if (optimistic) { chatContainer.insertAdjacentHTML('afterbegin', html); } 
            else { chatContainer.insertAdjacentHTML('beforeend', html); }
        }

        function scrollToBottom() { chatContainer.scrollTop = chatContainer.scrollHeight; }
        setInterval(pollMessages, 2000); 
        pollMessages();
    </script>
</x-app-layout>