<x-app-layout>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        input[type="checkbox"]:checked + .custom-checked-dark { background-color: #0f172a !important; border-color: #0f172a !important; color: #ffffff !important; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important; }
        input[type="checkbox"]:checked + .custom-checked-green, .alpine-active-dropdown { background-color: #008753 !important; border-color: #008753 !important; color: #ffffff !important; box-shadow: 0 10px 15px -3px rgba(0, 135, 83, 0.2) !important; }
        input[type="checkbox"]:checked + .custom-checked-green span[class*="bg-"], .alpine-active-dropdown span[class*="bg-"] { background-color: rgba(255, 255, 255, 0.2) !important; color: white !important; border-color: transparent !important; }
        input[type="checkbox"]:checked + .custom-toggle-bg { background-color: #008753 !important; }
    </style>

    <div class="bg-[#F3F4F1] h-[calc(100vh-80px-64px)] lg:h-[calc(100vh-80px)] flex flex-col relative overflow-hidden">
        <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 sm:px-6 lg:px-8 shrink-0 relative z-10">
            <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // NIS INTERNAL</span>
        </div>

        <main class="w-full max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-16 relative z-10 flex-grow overflow-y-auto custom-scrollbar">

            <div class="mb-10 fade-in-up">
                <div class="font-mono text-[10px] font-semibold tracking-[.2em] text-[#5F6B62] uppercase mb-2">Distribute intelligence</div>
                <h1 class="font-oswald text-4xl md:text-5xl font-semibold text-[#0E1512] tracking-wide uppercase">Command Dispatch</h1>
                <p class="text-base text-[#5F6B62] mt-3 max-w-3xl leading-relaxed font-medium">Upload and distribute documents to designated units and command peers.</p>
            </div>

            @if(session()->has('share_link'))
                <div class="bg-gradient-to-r from-blue-700 to-indigo-800 p-8 shadow-2xl shadow-blue-900/20 rounded-[3px] mb-10 text-white fade-in-up border border-blue-600">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="bg-white/20 p-3 rounded-[3px] backdrop-blur-sm"><svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg></div>
                        <h3 class="text-2xl font-semibold uppercase tracking-widest text-blue-50">Distribution Successful</h3>
                    </div>
                    <div class="bg-[#0E1512]/50 p-3 rounded-[3px] border border-white/10 mt-4 flex flex-col sm:flex-row gap-3 backdrop-blur-md">
                        <input type="text" id="shareLinkInput" value="{{ session('share_link') }}" class="w-full h-16 bg-black/40 text-white font-mono text-base border border-transparent rounded-[3px] px-5 focus:ring-2 focus:ring-blue-400 focus:outline-none" readonly>
                        <button onclick="copyLink()" class="bg-white text-blue-800 hover:bg-slate-100 font-semibold px-8 py-3 rounded-[3px] text-sm uppercase tracking-widest transition-all shadow-xl hover:shadow-2xl hover:-translate-y-0.5 shrink-0">Copy Secure Link</button>
                    </div>
                    <p id="copyMsg" class="text-sm text-blue-200 font-bold mt-4 hidden flex items-center gap-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Link securely copied to clipboard.</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border-l-8 border-red-600 p-6 shadow-lg rounded-[3px] mb-10 fade-in-up">
                    <div class="flex items-center gap-3 mb-3"><svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><span class="font-semibold text-red-900 text-lg uppercase tracking-wide">Upload Blocked</span></div>
                    <ul class="text-sm text-red-700 list-disc pl-8 space-y-2 font-medium">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            @if (session('success') && !session()->has('share_link'))
                <div class="bg-green-50 border-l-8 border-nis-green p-6 shadow-lg rounded-[3px] mb-10 flex items-center gap-4 fade-in-up">
                    <div class="bg-green-200 p-2.5 rounded-full"><svg class="w-7 h-7 text-green-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
                    <p class="text-lg text-green-900 font-bold">{{ session('success') }}</p>
                </div>
            @endif

            <!-- 1. ADMIN / SUPER ADMIN UPLOAD -->
            @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
            <div class="bg-white rounded-[3px] shadow-2xl border border-slate-100 overflow-hidden fade-in-up">
                <div class="bg-[#0E1512] px-10 py-10 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div><h3 class="font-oswald font-semibold text-3xl uppercase tracking-wide">Upload Intelligence Brief</h3><p class="text-sm text-slate-400 mt-2 font-medium">Distribute general intelligence and reports to designated operational units.</p></div>
                </div>

                <div class="p-10 md:p-12">
                    <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                        @csrf
                        <div class="space-y-3"><label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Document Title</label><input type="text" name="title" class="block w-full h-16 px-6 bg-slate-50 border-2 border-slate-200 rounded-[3px] text-base font-medium focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 transition-all shadow-sm" required></div>
                        <div class="space-y-3"><label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Attach Files <span class="text-slate-400 font-medium normal-case">(multiple allowed)</span></label><div class="relative w-full h-16 bg-slate-50 border-2 border-dashed border-slate-300 rounded-[3px] flex items-center px-2 hover:border-slate-900 hover:bg-slate-100 transition-all focus-within:ring-4 focus-within:ring-slate-900/10 overflow-hidden group"><input type="file" name="doc[]" multiple accept=".pdf,.jpg,.png" class="block w-full text-base font-medium text-slate-600 file:cursor-pointer file:mr-5 file:py-3 file:px-6 file:rounded-[3px] file:border-0 file:bg-[#0E1512] file:text-white file:font-semibold file:uppercase file:text-xs file:tracking-widest hover:file:bg-black file:transition-colors" required></div></div>
                        <div class="lg:col-span-2 space-y-3 pt-4"><label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Operational Message (Optional)</label><textarea name="description" rows="3" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 rounded-[3px] text-base font-medium focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 shadow-sm transition-all"></textarea></div>

                        <div class="lg:col-span-2 pt-6 border-t-2 border-slate-100">
                            <label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em] mb-6">Target Units / Groups</label>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @foreach($groups as $group)
                                    @if(trim($group->name) !== '')
                                        <label class="cursor-pointer relative group">
                                            <input type="checkbox" name="groups[]" value="{{ $group->id }}" class="peer sr-only">
                                            <div class="custom-checked-dark w-full px-6 py-5 text-sm font-bold text-center rounded-[3px] border-2 border-slate-200 bg-white text-slate-600 transition-all shadow-sm hover:border-slate-400 hover:bg-slate-50">{{ $group->name }}</div>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="lg:col-span-2 pt-10"><button type="submit" class="w-full md:w-auto px-16 h-16 bg-[#0E1512] hover:bg-black text-white font-semibold text-base uppercase tracking-widest rounded-[3px] shadow-2xl hover:shadow-[0_10px_40px_rgba(0,0,0,0.3)] hover:-translate-y-1 transition-all duration-300 mx-auto block">Upload & Authenticate</button></div>
                    </form>
                </div>
            </div>

            <!-- 2. COMMAND STAFF UPLOAD (CG, DCG, PSO, NSA, HMI, SA-CGIS, FA) -->
            @elseif(in_array(auth()->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache']))
            <div class="bg-white rounded-[3px] shadow-2xl border border-slate-100 overflow-hidden fade-in-up">

                <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-nis-green px-10 py-12 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full blur-3xl -mr-20 -mt-20"></div>
                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div>
                            <div class="flex items-center gap-3 mb-4"><span class="px-3 py-1.5 bg-red-500/20 text-red-200 text-xs font-semibold uppercase tracking-widest rounded-lg border border-red-500/30 backdrop-blur-sm shadow-inner">Top Secret Clearance</span></div>
                            <h3 class="font-oswald font-semibold text-3xl md:text-4xl uppercase tracking-wide">Command Dispatch</h3>
                        </div>
                    </div>
                </div>

                <div class="p-10 md:p-12 bg-white">
                    <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                        @csrf

                        <div class="space-y-3"><label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Operation / Brief Title</label><input type="text" name="title" class="block w-full h-16 px-6 bg-slate-50 border-2 border-slate-200 rounded-[3px] text-base font-medium focus:bg-white focus:ring-4 focus:ring-nis-green/20 focus:border-nis-green transition-all shadow-sm" required></div>
                        <div class="space-y-3"><label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Attach Classified Files <span class="text-slate-400 font-medium normal-case">(multiple allowed)</span></label><div class="relative w-full h-16 bg-slate-50 border-2 border-dashed border-slate-300 rounded-[3px] flex items-center px-2 hover:border-nis-green hover:bg-green-50/50 transition-all focus-within:ring-4 focus-within:ring-nis-green/20 overflow-hidden group"><input type="file" name="doc[]" multiple accept=".pdf,.jpg,.png" class="block w-full text-base font-medium text-slate-600 file:cursor-pointer file:mr-5 file:py-3 file:px-6 file:rounded-[3px] file:border-0 file:bg-nis-green/10 file:text-nis-green file:font-semibold file:uppercase file:text-xs file:tracking-widest hover:file:bg-nis-green hover:file:text-white file:transition-all" required></div></div>
                        <div class="lg:col-span-2 space-y-3 pt-4"><label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Operational Message (Optional)</label><textarea name="description" rows="3" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 rounded-[3px] text-base font-medium focus:bg-white focus:ring-4 focus:ring-nis-green/20 focus:border-nis-green shadow-sm transition-all"></textarea></div>

                        <!-- 1. GROUPS SELECTOR -->
                        @if($groups->count() > 0)
                        <div class="lg:col-span-2 pt-6 border-t-2 border-slate-100">
                            <label class="block font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em] mb-6">Target Units <span class="text-slate-400 font-medium">(Optional)</span></label>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @foreach($groups as $group)
                                    @if(trim($group->name) !== '')
                                        <label class="cursor-pointer relative group">
                                            <input type="checkbox" name="groups[]" value="{{ $group->id }}" class="peer sr-only">
                                            <div class="custom-checked-dark w-full px-6 py-5 text-sm font-bold text-center rounded-[3px] border-2 border-slate-200 bg-white text-slate-600 transition-all shadow-sm">{{ $group->name }}</div>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- 2. COMMAND PEERS & PRINT OPTION -->
                        <div class="lg:col-span-2 bg-slate-50/80 p-8 md:p-10 rounded-[3px] border-2 border-slate-200 shadow-inner mt-4">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 border-b-2 border-slate-200 pb-6">
                                <label class="block text-lg font-semibold text-slate-900 uppercase tracking-widest">Direct Command Peers</label>
                                <label class="inline-flex items-center gap-4 cursor-pointer bg-white px-6 py-4 rounded-[3px] shadow-md border-2 border-slate-200 hover:border-nis-green transition-all group">
                                    <div class="relative"><input type="checkbox" name="is_printable" class="sr-only peer custom-toggle"><div class="custom-toggle-bg w-14 h-7 bg-slate-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-nis-green/30 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all"></div></div>
                                    <span class="font-mono text-[10.5px] font-semibold text-[#5F6B62] uppercase tracking-[.16em] group-hover:text-nis-green transition-colors">Allow Printing</span>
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
                                    <div class="custom-checked-dark w-full px-6 py-5 text-sm font-semibold text-center rounded-[3px] border-2 border-slate-300 bg-white text-slate-800 shadow-md hover:border-slate-400 hover:bg-slate-50 flex items-center justify-center gap-2">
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
                                            <div class="custom-checked-green w-full px-6 py-5 text-sm font-bold text-center rounded-[3px] border-2 border-slate-200 bg-white text-slate-700 transition-all shadow-sm hover:border-green-300 flex items-center justify-center gap-2">
                                                <span class="text-[9px] px-1.5 py-0.5 rounded shadow-sm font-semibold border {{ $badgeClass }}">{{ $role === 'comptroller' ? 'COMP' : ($role === 'foreign_attache' ? 'FA' : strtoupper(str_replace('_', '-', $role))) }}</span>
                                                {{ $peer->name }}
                                            </div>
                                        </label>
                                    @else
                                        <!-- Alpine Dropdown for Multiple Officers -->
                                        <div x-data="{ open: false, selected:[] }" class="relative">
                                            <button type="button" @click="open = !open" @click.outside="open = false" :class="selected.length > 0 ? 'alpine-active-dropdown' : 'border-slate-200 bg-white hover:border-green-300 hover:bg-green-50/30'" class="w-full px-6 py-5 text-sm font-bold rounded-[3px] border-2 text-slate-700 transition-all shadow-sm flex items-center justify-between gap-2 focus:outline-none">
                                                <div class="flex items-center gap-2 truncate">
                                                    <span class="text-[8px] px-1.5 py-0.5 rounded shadow-sm font-semibold border transition-colors" :class="selected.length > 0 ? 'bg-white/20 text-white border-transparent' : '{{ $badgeClass }}'">{{ $role === 'comptroller' ? 'COMPTROLLERS' : ($role === 'foreign_attache' ? 'FOREIGN ATTACHES' : strtoupper(str_replace('_', '-', $role)) . 'S') }}</span>
                                                    <span class="truncate transition-colors" :class="selected.length > 0 ? 'text-white' : ''" x-text="selected.length > 0 ? selected.length + ' Selected' : 'Select Officers'"></span>
                                                </div>
                                                <svg class="w-4 h-4 transition-transform duration-200 shrink-0" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </button>
                                            <div x-show="open" style="display: none;" x-transition class="absolute z-20 w-full mt-2 bg-white border border-slate-200 rounded-[3px] shadow-2xl max-h-60 overflow-y-auto custom-scrollbar left-0">
                                                <div class="p-2 space-y-1">
                                                    @foreach($peers as $peer)
                                                        <label class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-[3px] cursor-pointer transition-colors group border border-transparent hover:border-slate-100">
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

                        <div class="lg:col-span-2 pt-10 flex justify-center"><button type="submit" class="w-full md:w-auto px-16 h-16 bg-nis-green hover:bg-[#075C2E] text-white font-semibold text-base uppercase tracking-widest rounded-[3px] shadow-[0_10px_30px_rgba(10,122,61,0.35)] hover:shadow-[0_15px_40px_rgba(10,122,61,0.5)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-4"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg> Authenticate & Distribute</button></div>
                    </form>
                </div>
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
    </script>
</x-app-layout>
