<x-app-layout>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .bg-grid-pattern { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px; }
        input[type="checkbox"]:checked + .custom-checked-dark { background-color: #0f172a !important; border-color: #0f172a !important; color: #ffffff !important; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important; }
        input[type="checkbox"]:checked + .custom-checked-green, .alpine-active-dropdown { background-color: #008753 !important; border-color: #008753 !important; color: #ffffff !important; box-shadow: 0 10px 15px -3px rgba(0, 135, 83, 0.2) !important; }
        input[type="checkbox"]:checked + .custom-checked-green span[class*="bg-"], .alpine-active-dropdown span[class*="bg-"] { background-color: rgba(255, 255, 255, 0.2) !important; color: white !important; border-color: transparent !important; }
        input[type="checkbox"]:checked + .custom-toggle-bg { background-color: #008753 !important; }
    </style>

    <!-- FLOATING NOTIFICATIONS -->
    <div id="newFileAlert" class="fixed top-24 right-6 max-w-sm w-full bg-white border-l-8 border-nis-green shadow-2xl rounded-2xl overflow-hidden transform transition-all duration-500 translate-x-[120%] z-50">
        <div class="p-5 flex items-start gap-4">
            <div class="bg-green-100 p-3 rounded-full text-nis-green shrink-0 shadow-sm"><svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg></div>
            <div class="flex-1">
                <h4 class="font-black text-slate-900 text-base">New Intelligence</h4>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Classified documents distributed to your unit.</p>
                <div class="mt-4 flex gap-3">
                    <a href="{{ route('repository') }}" class="text-xs bg-nis-green text-white px-5 py-2 rounded-lg font-bold uppercase hover:bg-green-700 transition shadow-md">View Now</a>
                    <button onclick="dismissFileAlert()" class="text-xs text-slate-400 font-bold uppercase hover:text-slate-700 transition">Dismiss</button>
                </div>
            </div>
        </div>
    </div>

    <div id="newChatAlert" class="fixed top-24 right-6 max-w-sm w-full bg-white border-l-8 border-red-600 shadow-2xl rounded-2xl overflow-hidden transform transition-all duration-500 translate-x-[120%] z-[60]">
        <div class="p-5 flex items-start gap-4">
            <div class="bg-red-100 p-3 rounded-full text-red-600 shrink-0 shadow-sm"><svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg></div>
            <div class="flex-1">
                <h4 class="font-black text-slate-900 text-base">Secure Message</h4>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Unread encrypted message in command channel.</p>
                <div class="mt-4 flex gap-3">
                    <a href="{{ route('chat.index') }}" class="text-xs bg-red-600 text-white px-5 py-2 rounded-lg font-bold uppercase hover:bg-red-700 transition shadow-md">Open Chat</a>
                    <button onclick="dismissChatAlert()" class="text-xs text-slate-400 font-bold uppercase hover:text-slate-700 transition">Dismiss</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN DASHBOARD PAGE -->
    <div class="bg-slate-50 h-[calc(100vh-80px)] flex flex-col relative overflow-hidden">
        <div class="absolute inset-0 bg-grid-pattern opacity-40 pointer-events-none"></div>

        <main class="w-full max-w-[85rem] mx-auto sm:px-6 lg:px-8 pt-10 pb-16 relative z-10 flex-grow overflow-y-auto custom-scrollbar">

            <div class="mb-12 fade-in-up">
                <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">
                    Welcome, 
                    @if(auth()->user()->role === 'cg') CG @else {{ explode(' ', auth()->user()->name)[0] }} @endif
                </h1>
                <p class="text-base text-slate-600 mt-3 max-w-3xl leading-relaxed font-medium">Secure Information Sharing Portal. Ensure you are in a secure, monitored environment before accessing or distributing classified intelligence materials.</p>
            </div>

            @if(session()->has('share_link'))
                <div class="bg-gradient-to-r from-blue-700 to-indigo-800 p-8 shadow-2xl shadow-blue-900/20 rounded-[2rem] mb-10 text-white fade-in-up border border-blue-600">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="bg-white/20 p-3 rounded-2xl backdrop-blur-sm"><svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg></div>
                        <h3 class="text-2xl font-black uppercase tracking-widest text-blue-50">Distribution Successful</h3>
                    </div>
                    <div class="bg-slate-900/50 p-3 rounded-2xl border border-white/10 mt-4 flex flex-col sm:flex-row gap-3 backdrop-blur-md">
                        <input type="text" id="shareLinkInput" value="{{ session('share_link') }}" class="w-full h-16 bg-black/40 text-white font-mono text-base border border-transparent rounded-xl px-5 focus:ring-2 focus:ring-blue-400 focus:outline-none" readonly>
                        <button onclick="copyLink()" class="bg-white text-blue-800 hover:bg-slate-100 font-black px-8 py-3 rounded-xl text-sm uppercase tracking-widest transition-all shadow-xl hover:shadow-2xl hover:-translate-y-0.5 shrink-0">Copy Secure Link</button>
                    </div>
                    <p id="copyMsg" class="text-sm text-blue-200 font-bold mt-4 hidden flex items-center gap-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Link securely copied to clipboard.</p>
                </div>
            @endif

            @if ($errors->any()) 
                <div class="bg-red-50 border-l-8 border-red-600 p-6 shadow-lg rounded-[2rem] mb-10 fade-in-up">
                    <div class="flex items-center gap-3 mb-3"><svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><span class="font-black text-red-900 text-lg uppercase tracking-wide">Upload Blocked</span></div>
                    <ul class="text-sm text-red-700 list-disc pl-8 space-y-2 font-medium">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div> 
            @endif
            
            @if (session('success') && !session()->has('share_link')) 
                <div class="bg-green-50 border-l-8 border-nis-green p-6 shadow-lg rounded-[2rem] mb-10 flex items-center gap-4 fade-in-up">
                    <div class="bg-green-200 p-2.5 rounded-full"><svg class="w-7 h-7 text-green-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
                    <p class="text-lg text-green-900 font-bold">{{ session('success') }}</p>
                </div> 
            @endif

            <!-- 1. ADMIN / SUPER ADMIN UPLOAD -->
            @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
            <div class="bg-white rounded-[2rem] shadow-2xl border border-slate-100 overflow-hidden fade-in-up">
                <div class="bg-slate-900 px-10 py-10 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div><h3 class="font-black text-3xl tracking-tight">Upload Intelligence Brief</h3><p class="text-sm text-slate-400 mt-2 font-medium">Distribute general intelligence and reports to designated operational units.</p></div>
                </div>

                <div class="p-10 md:p-12">
                    <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                        @csrf
                        <div class="space-y-3"><label class="block text-sm font-black text-slate-800 uppercase tracking-widest">Document Title</label><input type="text" name="title" class="block w-full h-16 px-6 bg-slate-50 border-2 border-slate-200 rounded-2xl text-base font-medium focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 transition-all shadow-sm" required></div>
                        <div class="space-y-3"><label class="block text-sm font-black text-slate-800 uppercase tracking-widest">Attach File</label><div class="relative w-full h-16 bg-slate-50 border-2 border-dashed border-slate-300 rounded-2xl flex items-center px-2 hover:border-slate-900 hover:bg-slate-100 transition-all focus-within:ring-4 focus-within:ring-slate-900/10 overflow-hidden group"><input type="file" name="doc" accept=".pdf,.jpg,.png" class="block w-full text-base font-medium text-slate-600 file:cursor-pointer file:mr-5 file:py-3 file:px-6 file:rounded-xl file:border-0 file:bg-slate-900 file:text-white file:font-black file:uppercase file:text-xs file:tracking-widest hover:file:bg-black file:transition-colors" required></div></div>
                        <div class="lg:col-span-2 space-y-3 pt-4"><label class="block text-sm font-black text-slate-800 uppercase tracking-widest">Operational Message (Optional)</label><textarea name="description" rows="3" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 rounded-2xl text-base font-medium focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 shadow-sm transition-all"></textarea></div>
                        
                        <div class="lg:col-span-2 pt-6 border-t-2 border-slate-100">
                            <label class="block text-sm font-black text-slate-800 uppercase tracking-widest mb-6">Target Units / Groups</label>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @foreach($groups as $group)
                                    @if(trim($group->name) !== '')
                                        <label class="cursor-pointer relative group">
                                            <input type="checkbox" name="groups[]" value="{{ $group->id }}" class="peer sr-only">
                                            <div class="custom-checked-dark w-full px-6 py-5 text-sm font-bold text-center rounded-2xl border-2 border-slate-200 bg-white text-slate-600 transition-all shadow-sm hover:border-slate-400 hover:bg-slate-50">{{ $group->name }}</div>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="lg:col-span-2 pt-10"><button type="submit" class="w-full md:w-auto px-16 h-16 bg-slate-900 hover:bg-black text-white font-black text-base uppercase tracking-widest rounded-full shadow-2xl hover:shadow-[0_10px_40px_rgba(0,0,0,0.3)] hover:-translate-y-1 transition-all duration-300 mx-auto block">Upload & Authenticate</button></div>
                    </form>
                </div>
            </div>

            <!-- 2. COMMAND STAFF UPLOAD (CG, DCG, PSO, NSA, HMI, SA-CGIS, FA) -->
            @elseif(in_array(auth()->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache']))
            <div class="bg-white rounded-[2rem] shadow-2xl border border-slate-100 overflow-hidden fade-in-up">
                
                <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-nis-green px-10 py-12 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full blur-3xl -mr-20 -mt-20"></div>
                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div>
                            <div class="flex items-center gap-3 mb-4"><span class="px-3 py-1.5 bg-red-500/20 text-red-200 text-xs font-black uppercase tracking-widest rounded-lg border border-red-500/30 backdrop-blur-sm shadow-inner">Top Secret Clearance</span></div>
                            <h3 class="font-black text-3xl md:text-4xl tracking-tight">Command Dispatch</h3>
                        </div>
                    </div>
                </div>
                
                <div class="p-10 md:p-12 bg-white">
                    <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                        @csrf
                        
                        <div class="space-y-3"><label class="block text-sm font-black text-slate-800 uppercase tracking-widest">Operation / Brief Title</label><input type="text" name="title" class="block w-full h-16 px-6 bg-slate-50 border-2 border-slate-200 rounded-2xl text-base font-medium focus:bg-white focus:ring-4 focus:ring-nis-green/20 focus:border-nis-green transition-all shadow-sm" required></div>
                        <div class="space-y-3"><label class="block text-sm font-black text-slate-800 uppercase tracking-widest">Attach Classified File</label><div class="relative w-full h-16 bg-slate-50 border-2 border-dashed border-slate-300 rounded-2xl flex items-center px-2 hover:border-nis-green hover:bg-green-50/50 transition-all focus-within:ring-4 focus-within:ring-nis-green/20 overflow-hidden group"><input type="file" name="doc" accept=".pdf,.jpg,.png" class="block w-full text-base font-medium text-slate-600 file:cursor-pointer file:mr-5 file:py-3 file:px-6 file:rounded-xl file:border-0 file:bg-nis-green/10 file:text-nis-green file:font-black file:uppercase file:text-xs file:tracking-widest hover:file:bg-nis-green hover:file:text-white file:transition-all" required></div></div>
                        <div class="lg:col-span-2 space-y-3 pt-4"><label class="block text-sm font-black text-slate-800 uppercase tracking-widest">Operational Message (Optional)</label><textarea name="description" rows="3" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 rounded-2xl text-base font-medium focus:bg-white focus:ring-4 focus:ring-nis-green/20 focus:border-nis-green shadow-sm transition-all"></textarea></div>
                        
                        <!-- 1. GROUPS SELECTOR -->
                        @if($groups->count() > 0)
                        <div class="lg:col-span-2 pt-6 border-t-2 border-slate-100">
                            <label class="block text-sm font-black text-slate-800 uppercase tracking-widest mb-6">Target Units <span class="text-slate-400 font-medium">(Optional)</span></label>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @foreach($groups as $group)
                                    @if(trim($group->name) !== '')
                                        <label class="cursor-pointer relative group">
                                            <input type="checkbox" name="groups[]" value="{{ $group->id }}" class="peer sr-only">
                                            <div class="custom-checked-dark w-full px-6 py-5 text-sm font-bold text-center rounded-2xl border-2 border-slate-200 bg-white text-slate-600 transition-all shadow-sm">{{ $group->name }}</div>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- 2. COMMAND PEERS & PRINT OPTION -->
                        <div class="lg:col-span-2 bg-slate-50/80 p-8 md:p-10 rounded-[2rem] border-2 border-slate-200 shadow-inner mt-4">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 border-b-2 border-slate-200 pb-6">
                                <label class="block text-lg font-black text-slate-900 uppercase tracking-widest">Direct Command Peers</label>
                                <label class="inline-flex items-center gap-4 cursor-pointer bg-white px-6 py-4 rounded-2xl shadow-md border-2 border-slate-200 hover:border-nis-green transition-all group">
                                    <div class="relative"><input type="checkbox" name="is_printable" class="sr-only peer custom-toggle"><div class="custom-toggle-bg w-14 h-7 bg-slate-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-nis-green/30 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all"></div></div>
                                    <span class="text-sm font-black text-slate-800 uppercase tracking-widest group-hover:text-nis-green transition-colors">Allow Printing</span>
                                </label>
                            </div>

                            @php
                                $groupedPeers = isset($commandPeers) ? $commandPeers->groupBy('role') : collect();
                                $roleBadges =[
                                    'cg' => 'bg-red-100 text-red-700 border-red-200', 'dcg' => 'bg-green-100 text-green-800 border-green-200',
                                    'pso' => 'bg-blue-100 text-blue-700 border-blue-200', 'nsa' => 'bg-purple-100 text-purple-700 border-purple-200',
                                    'hmi' => 'bg-orange-100 text-orange-800 border-orange-200', 'sa_cgis' => 'bg-cyan-100 text-cyan-800 border-cyan-200',
                                    'foreign_attache' => 'bg-pink-100 text-pink-800 border-pink-200', 'comptroller' => 'bg-slate-200 text-slate-800 border-slate-300',
                                ];
                                // Logic for checking if DCG V&R
                                $userIsDcgVr = auth()->user()->role === 'dcg' && (stripos(auth()->user()->name, 'V&R') !== false || stripos(auth()->user()->name, 'V & R') !== false);
                            @endphp

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                
                                <!-- ALL COMMAND CONDITIONAL LOGIC -->
                                <label class="cursor-pointer relative group">
                                    <input type="checkbox" name="command_recipients[]" value="all" class="peer sr-only">
                                    <div class="custom-checked-dark w-full px-6 py-5 text-sm font-black text-center rounded-2xl border-2 border-slate-300 bg-white text-slate-800 shadow-md hover:border-slate-400 hover:bg-slate-50 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        @if(in_array(auth()->user()->role,['nsa', 'hmi'])) CG & PSO 
                                        @elseif(auth()->user()->role === 'sa_cgis') CG, PSO & FA
                                        @elseif(auth()->user()->role === 'foreign_attache') SA-CGIS & DCG V&R
                                        @elseif($userIsDcgVr) CG, PSO & FA
                                        @elseif(auth()->user()->role === 'dcg') CG & PSO
                                        @else ALL COMMAND @endif
                                    </div>
                                </label>
                                
                                @foreach($groupedPeers as $role => $peers)
                                    @php $badgeClass = $roleBadges[$role] ?? 'bg-slate-100 text-slate-700 border-slate-200'; @endphp
                                    
                                    @if($peers->count() == 1)
                                        @php $peer = $peers->first(); @endphp
                                        <label class="cursor-pointer relative group">
                                            <input type="checkbox" name="command_recipients[]" value="{{ $peer->id }}" class="peer sr-only">
                                            <div class="custom-checked-green w-full px-6 py-5 text-sm font-bold text-center rounded-2xl border-2 border-slate-200 bg-white text-slate-700 transition-all shadow-sm hover:border-green-300 flex items-center justify-center gap-2">
                                                <span class="text-[9px] px-1.5 py-0.5 rounded shadow-sm font-black border {{ $badgeClass }}">{{ $role === 'comptroller' ? 'COMP' : ($role === 'foreign_attache' ? 'FA' : strtoupper(str_replace('_', '-', $role))) }}</span>
                                                {{ $peer->name }}
                                            </div>
                                        </label>
                                    @else
                                        <!-- Alpine Dropdown for Multiple Officers -->
                                        <div x-data="{ open: false, selected:[] }" class="relative">
                                            <button type="button" @click="open = !open" @click.outside="open = false" :class="selected.length > 0 ? 'alpine-active-dropdown' : 'border-slate-200 bg-white hover:border-green-300 hover:bg-green-50/30'" class="w-full px-6 py-5 text-sm font-bold rounded-2xl border-2 text-slate-700 transition-all shadow-sm flex items-center justify-between gap-2 focus:outline-none">
                                                <div class="flex items-center gap-2 truncate">
                                                    <span class="text-[8px] px-1.5 py-0.5 rounded shadow-sm font-black border transition-colors" :class="selected.length > 0 ? 'bg-white/20 text-white border-transparent' : '{{ $badgeClass }}'">{{ $role === 'comptroller' ? 'COMPTROLLERS' : ($role === 'foreign_attache' ? 'FOREIGN ATTACHES' : strtoupper(str_replace('_', '-', $role)) . 'S') }}</span>
                                                    <span class="truncate transition-colors" :class="selected.length > 0 ? 'text-white' : ''" x-text="selected.length > 0 ? selected.length + ' Selected' : 'Select Officers'"></span>
                                                </div>
                                                <svg class="w-4 h-4 transition-transform duration-200 shrink-0" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </button>
                                            <div x-show="open" style="display: none;" x-transition class="absolute z-20 w-full mt-2 bg-white border border-slate-200 rounded-2xl shadow-2xl max-h-60 overflow-y-auto custom-scrollbar left-0">
                                                <div class="p-2 space-y-1">
                                                    @foreach($peers as $peer)
                                                        <label class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl cursor-pointer transition-colors group border border-transparent hover:border-slate-100">
                                                            <input type="checkbox" name="command_recipients[]" value="{{ $peer->id }}" x-model="selected" class="w-5 h-5 text-nis-green border-slate-300 rounded focus:ring-nis-green transition-colors shadow-sm">
                                                            <span class="text-xs font-bold text-slate-700 group-hover:text-slate-900 truncate">{{ $peer->name }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="lg:col-span-2 pt-10 flex justify-center"><button type="submit" class="w-full md:w-auto px-16 h-16 bg-gradient-to-r from-nis-green to-teal-700 hover:from-green-700 hover:to-teal-800 text-white font-black text-base uppercase tracking-widest rounded-full shadow-[0_10px_30px_rgba(0,135,83,0.4)] hover:shadow-[0_15px_40px_rgba(0,135,83,0.6)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-4"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg> Authenticate & Distribute</button></div>
                    </form>
                </div>
            </div>

            <!-- 3. STANDARD MEMBER VIEW -->
            @else
                <div class="bg-white rounded-[2rem] shadow-2xl border border-slate-100 p-16 text-center fade-in-up mt-12 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-nis-green to-teal-600"></div>
                    <div class="bg-slate-50 w-32 h-32 rounded-full flex items-center justify-center mx-auto mb-8 shadow-inner border border-slate-200">
                        <svg class="w-16 h-16 text-nis-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h2 class="text-4xl font-black text-slate-800 tracking-tight">Secure Perimeter Active</h2>
                    <p class="text-base text-slate-500 mt-4 max-w-lg mx-auto leading-relaxed">Your identity has been verified. You may now access classified documents authorized for your clearance level.</p>
                    <a href="{{ route('repository') }}" class="mt-10 inline-flex items-center gap-3 bg-slate-900 text-white px-10 py-5 rounded-full font-black text-sm uppercase tracking-widest hover:bg-black hover:-translate-y-1 transition-all shadow-xl hover:shadow-2xl">
                        Open Intelligence Repository <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            @endif

        </main>
    </div>
    
    <script>
        function copyLink() {
            var c = document.getElementById("shareLinkInput");
            if(c){
                c.select(); navigator.clipboard.writeText(c.value);
                const msg = document.getElementById('copyMsg');
                msg.classList.remove('hidden'); msg.classList.add('fade-in-up');
                setTimeout(()=> { msg.classList.add('hidden'); msg.classList.remove('fade-in-up'); }, 4000);
            }
        }
        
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