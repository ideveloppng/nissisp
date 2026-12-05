<x-app-layout>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .bg-grid-pattern { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px; }
        input[type="checkbox"]:checked + .custom-checked-dark { background-color: #0f172a !important; border-color: #0f172a !important; color: #ffffff !important; }
        input[type="checkbox"]:checked + .custom-checked-green, .alpine-active-dropdown { background-color: #008753 !important; border-color: #008753 !important; color: #ffffff !important; }
        input[type="checkbox"]:checked + .custom-checked-green span[class*="bg-"], .alpine-active-dropdown span[class*="bg-"] { background-color: rgba(255, 255, 255, 0.2) !important; color: white !important; border-color: transparent !important; }
    </style>

    <x-slot name="header">
        <div class="flex justify-between items-center py-2">
            <h2 class="font-oswald font-semibold text-xl text-[#0E1512] uppercase tracking-wide">Intelligence Repository</h2>
        </div>
    </x-slot>

    <!-- MAIN WRAPPER -->
    <div class="bg-[#F3F4F1] h-[calc(100vh-80px-64px)] lg:h-[calc(100vh-80px)] flex flex-col overflow-hidden relative">
        <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 sm:px-6 lg:px-8 shrink-0 relative z-10">
            <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // NIS INTERNAL</span>
        </div>

        <main class="w-full max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-12 overflow-y-auto custom-scrollbar relative z-10 flex-grow">

            @if(session('success')) <div class="bg-green-50 border-l-4 border-nis-green p-4 rounded-[3px] mb-6"><p class="text-sm text-green-700 font-semibold">{{ session('success') }}</p></div> @endif
            @if($errors->any()) <div class="bg-red-50 border-l-4 border-red-600 p-4 rounded-[3px] mb-6"><ul class="text-sm text-red-700 list-disc pl-5">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul></div> @endif

            <div class="mb-6">
                <div class="font-mono text-[10px] font-semibold tracking-[.2em] text-[#5F6B62] uppercase mb-2">Central archive · {{ $documents->count() }} records</div>
                <h1 class="font-oswald text-3xl font-semibold text-[#0E1512] uppercase tracking-wide">Document Repository</h1>
            </div>

            <div class="bg-white border border-[#D8DCD4] rounded-[3px] overflow-hidden">
                @if($documents->isEmpty())
                    <div class="text-center py-20 px-6">
                        <h3 class="font-oswald text-xl font-semibold text-slate-800 uppercase tracking-wide">Repository Empty</h3>
                        <p class="mt-2 text-sm text-slate-500">There are no classified documents available.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-[#0E1512]">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Document Details</th>
                                    <th scope="col" class="px-6 py-3 text-left font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Timestamp</th>
                                    <th scope="col" class="px-6 py-3 text-left font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Viewers</th>
                                    <th scope="col" class="px-6 py-3 text-right font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-[#EDEFE9]">
                                @foreach($documents as $doc)
                                <tr class="hover:bg-[#F7F9F5] transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-slate-900">{{ $doc->title }}</div>
                                        <div class="font-mono text-[10.5px] text-[#7A867D] mt-1 font-medium">SYS-ID: {{ strtoupper(substr(md5($doc->id), 0, 10)) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-slate-800">{{ $doc->created_at->timezone('Africa/Lagos')->format('M d, Y') }}</div>
                                        <div class="font-mono text-[10.5px] font-medium text-[#7A867D] mt-1 uppercase">{{ $doc->created_at->timezone('Africa/Lagos')->format('H:i') }} HRS</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <button onclick="openLogModal('log-modal-{{ $doc->id }}')" class="px-3 py-1.5 bg-white text-[#0A7A3D] font-mono text-[10.5px] font-semibold uppercase tracking-wide rounded-[2px] border border-[#B5DCC4] hover:bg-[#EAF5EE] transition">{{ $doc->views->count() }} Audits</button>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('secure.view', $doc->id) }}" class="bg-[#0E1512] text-white px-4 py-2 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide hover:bg-black transition">Access</a>
                                            @if(in_array(auth()->user()->role,['admin', 'super_admin', 'cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache']))
                                                <button type="button" onclick="openShareModal('{{ $doc->id }}', '{{ addslashes($doc->title) }}')" class="bg-white border border-nis-green text-nis-green px-4 py-2 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide hover:bg-green-50 transition">Forward</button>
                                            @endif
                                            @if(auth()->user()->role === 'super_admin')
                                                <button type="button" onclick="openDeleteModal('delete-form-{{ $doc->id }}')" class="bg-white border border-red-200 text-red-600 px-4 py-2 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide hover:bg-red-50 transition">Purge</button>
                                                <form id="delete-form-{{ $doc->id }}" action="{{ route('document.delete', $doc->id) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <!-- AUDIT LOG MODAL -->
                                <div id="log-modal-{{ $doc->id }}" class="fixed inset-0 z-[150] hidden overflow-y-auto">
                                    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
                                        <div class="fixed inset-0 bg-[#0E1512]/60 backdrop-blur-sm" onclick="closeLogModal('log-modal-{{ $doc->id }}')"></div>
                                        <div class="relative bg-white rounded-[3px] text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-xl w-full border border-slate-200">
                                            <div class="bg-[#0E1512] px-6 py-4 flex justify-between items-center text-white">
                                                <h3 class="text-lg font-semibold uppercase tracking-wider">Access Audit Log</h3>
                                                <button onclick="closeLogModal('log-modal-{{ $doc->id }}')" class="hover:text-red-500 font-bold">X</button>
                                            </div>
                                            <div class="p-0 overflow-y-auto max-h-64 custom-scrollbar bg-slate-50">
                                                @if($doc->views->isEmpty()) <div class="p-10 text-center text-sm font-bold text-slate-400 uppercase tracking-widest">No access records found.</div>
                                                @else
                                                    <table class="min-w-full divide-y divide-slate-200">
                                                        <tbody class="bg-white divide-y divide-slate-100">
                                                            @foreach($doc->views as $view)
                                                            <tr>
                                                                <td class="px-6 py-4"><p class="text-sm font-semibold text-slate-900">{{ $view->user->name }}</p><p class="text-[10px] text-slate-500 font-mono mt-1 bg-slate-100 inline-block px-2 py-0.5 rounded font-bold">{{ $view->user->service_number }}</p></td>
                                                                <td class="px-6 py-4 text-right"><p class="text-sm font-bold text-slate-800">{{ $view->viewed_at->timezone('Africa/Lagos')->format('M d, Y') }}</p><p class="text-xs font-semibold text-blue-600 mt-1 tracking-widest">{{ $view->viewed_at->timezone('Africa/Lagos')->format('H:i:s') }}</p></td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </main>
    </div>

    <!-- GLOBAL SHARE/FORWARD MODAL -->
    @if(in_array(auth()->user()->role,['admin', 'super_admin', 'cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache']))
    <div id="shareModal" class="fixed inset-0 z-[100] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="fixed inset-0 bg-[#0E1512]/80 backdrop-blur-sm" onclick="closeShareModal()"></div>
            <div class="relative bg-white rounded-[3px] text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-3xl w-full border border-slate-200">
                <div class="bg-[#0E1512] px-8 py-6 flex justify-between items-center text-white">
                    <div>
                        <h3 class="text-xl font-semibold uppercase tracking-tight">Forward Document</h3>
                        <p class="text-xs text-green-400 mt-1 font-mono tracking-wide" id="shareModalDocTitle"></p>
                    </div>
                    <button onclick="closeShareModal()" class="hover:text-red-500 font-bold text-lg">X</button>
                </div>

                <div class="p-8 bg-white">
                    <form id="shareForm" action="" method="POST" class="space-y-6">
                        @csrf
                        
                        @if($groups->count() > 0)
                        <div>
                            <label class="block text-sm font-semibold text-slate-800 uppercase tracking-widest mb-3">Forward to Units <span class="text-slate-400">(Optional)</span></label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                @foreach($groups as $group)
                                    @if(trim($group->name) !== '')
                                        <label class="cursor-pointer relative group"><input type="checkbox" name="groups[]" value="{{ $group->id }}" class="peer sr-only"><div class="custom-checked-dark w-full px-4 py-3 text-xs font-bold text-center rounded-[3px] border border-slate-300 bg-white text-slate-600 transition-all shadow-sm">{{ $group->name }}</div></label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if(in_array(auth()->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache']))
                        <div class="bg-slate-50 p-6 rounded-[3px] border border-slate-200">
                            <label class="block text-sm font-semibold text-slate-900 uppercase tracking-widest mb-4">Direct Command Peers</label>

                            @php
                                $groupedPeers = isset($commandPeers) ? $commandPeers->groupBy('role') : collect();
                                $roleBadges =['cg' => 'bg-red-100 text-red-700 border-red-200', 'dcg' => 'bg-green-100 text-green-800 border-green-200', 'pso' => 'bg-blue-100 text-blue-700 border-blue-200', 'nsa' => 'bg-purple-100 text-purple-700 border-purple-200', 'hmi' => 'bg-orange-100 text-orange-800 border-orange-200', 'sa_cgis' => 'bg-cyan-100 text-cyan-800 border-cyan-200', 'foreign_attache' => 'bg-pink-100 text-pink-800 border-pink-200', 'comptroller' => 'bg-slate-200 text-slate-800 border-slate-300'];
                            @endphp

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <label class="cursor-pointer relative group">
                                    <input type="checkbox" name="command_recipients[]" value="all" class="peer sr-only">
                                    <div class="custom-checked-dark w-full px-4 py-3 text-xs font-semibold text-center rounded-[3px] border border-slate-300 bg-white text-slate-800 transition-all shadow-sm">
                                        @if(in_array(auth()->user()->role,['nsa', 'hmi'])) CG & PSO @elseif(auth()->user()->role === 'sa_cgis') CG, PSO & FA @elseif(auth()->user()->role === 'foreign_attache') SA-CGIS, DCG V&R @elseif(auth()->user()->role === 'dcg') CG, PSO & FA @else ALL COMMAND @endif
                                    </div>
                                </label>
                                
                                @foreach($groupedPeers as $role => $peers)
                                    @php $badgeClass = $roleBadges[$role] ?? 'bg-slate-100 text-slate-700 border-slate-200'; @endphp
                                    @if($peers->count() == 1)
                                        @php $peer = $peers->first(); @endphp
                                        <label class="cursor-pointer relative group">
                                            <input type="checkbox" name="command_recipients[]" value="{{ $peer->id }}" class="peer sr-only">
                                            <div class="custom-checked-green w-full px-4 py-3 text-xs font-bold text-center rounded-[3px] border border-slate-200 bg-white text-slate-700 transition-all shadow-sm flex items-center justify-center gap-2">
                                                <span class="text-[8px] px-1.5 py-0.5 rounded font-semibold border {{ $badgeClass }}">{{ $role === 'comptroller' ? 'COMP' : ($role === 'foreign_attache' ? 'FA' : strtoupper(str_replace('_', '-', $role))) }}</span>
                                                {{ $peer->name }}
                                            </div>
                                        </label>
                                    @else
                                        <div x-data="{ open: false, selected:[] }" class="relative">
                                            <button type="button" @click="open = !open" @click.outside="open = false" :class="selected.length > 0 ? 'alpine-active-dropdown' : 'border-slate-200 bg-white'" class="w-full px-4 py-3 text-xs font-bold rounded-[3px] border text-slate-700 transition-all shadow-sm flex items-center justify-between gap-2 focus:outline-none">
                                                <div class="flex items-center gap-2 truncate"><span class="text-[8px] px-1.5 py-0.5 rounded font-semibold border transition-colors" :class="selected.length > 0 ? 'bg-white/20 text-white border-transparent' : '{{ $badgeClass }}'">{{ $role === 'comptroller' ? 'COMPTROLLERS' : ($role === 'foreign_attache' ? 'FOREIGN ATTACHES' : strtoupper(str_replace('_', '-', $role)) . 'S') }}</span><span class="truncate" :class="selected.length > 0 ? 'text-white' : ''" x-text="selected.length > 0 ? selected.length + ' Selected' : 'Select Officers'"></span></div>
                                            </button>
                                            <div x-show="open" style="display: none;" class="absolute z-20 w-full mt-1 bg-white border border-slate-200 rounded-[3px] shadow-xl max-h-48 overflow-y-auto custom-scrollbar left-0"><div class="p-2 space-y-1">@foreach($peers as $peer)<label class="flex items-center gap-2 p-2 hover:bg-slate-50 rounded cursor-pointer transition-colors group"><input type="checkbox" name="command_recipients[]" value="{{ $peer->id }}" x-model="selected" class="w-4 h-4 text-nis-green border-slate-300 rounded focus:ring-nis-green"><span class="text-xs font-bold text-slate-700 truncate">{{ $peer->name }}</span></label>@endforeach</div></div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
                            <button type="button" onclick="closeShareModal()" class="px-6 py-3 bg-slate-100 text-slate-700 font-semibold text-xs uppercase rounded-lg hover:bg-slate-200">Cancel</button>
                            <button type="submit" class="px-8 py-3 bg-[#0E1512] text-white font-semibold text-xs uppercase rounded-lg hover:bg-black shadow-md">Forward Document</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div id="deleteModal" class="fixed inset-0 z-[100] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="fixed inset-0 bg-[#0E1512]/80 backdrop-blur-sm" onclick="closeDeleteModal()"></div>
            <div class="relative bg-white rounded-[3px] text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-md w-full">
                <div class="p-6 text-center">
                    <h3 class="text-xl font-semibold text-slate-900 uppercase">Purge Document</h3>
                    <p class="text-sm text-slate-500 mt-2">Are you sure you want to permanently delete this document? This cannot be undone.</p>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex gap-3 justify-center">
                    <button type="button" onclick="confirmDelete()" class="px-6 py-2 bg-red-600 text-white font-bold text-sm uppercase rounded hover:bg-red-700">Yes, Purge</button>
                    <button type="button" onclick="closeDeleteModal()" class="px-6 py-2 bg-white text-slate-700 font-bold text-sm uppercase border border-slate-300 rounded hover:bg-slate-50">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let formToDelete = null;
        function openDeleteModal(formId) { formToDelete = formId; document.getElementById('deleteModal').classList.remove('hidden'); }
        function closeDeleteModal() { document.getElementById('deleteModal').classList.add('hidden'); formToDelete = null; }
        function confirmDelete() { if (formToDelete) { document.getElementById(formToDelete).submit(); } }
        function openLogModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeLogModal(id) { document.getElementById(id).classList.add('hidden'); }
        function openShareModal(docId, docTitle) {
            document.getElementById('shareForm').action = `/document/${docId}/share`; 
            document.getElementById('shareModalDocTitle').innerText = docTitle;
            document.getElementById('shareModal').classList.remove('hidden');
        }
        function closeShareModal() { document.getElementById('shareModal').classList.add('hidden'); }
    </script>
</x-app-layout>