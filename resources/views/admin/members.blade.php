<x-app-layout>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .bg-grid-pattern { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px; }
    </style>

    <div class="bg-[#F3F4F1] h-[calc(100vh-80px-64px)] lg:h-[calc(100vh-80px)] w-full overflow-hidden relative flex flex-col">
        <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 sm:px-6 lg:px-8 shrink-0 relative z-10">
            <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // PERSONNEL REGISTRY</span>
        </div>

        <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 flex-1 min-h-0 py-8 relative z-10 w-full">

            <div class="mb-8 flex justify-between items-end">
                <div>
                    <div class="font-mono text-[10px] font-semibold tracking-[.2em] text-[#5F6B62] uppercase mb-2">Access control</div>
                    <h2 class="font-oswald font-semibold text-3xl text-[#0E1512] uppercase tracking-wide">Admins &amp; Members</h2>
                    <p class="text-sm text-slate-500 mt-2 font-medium">Manage personnel access and unit assignments across the secure network.</p>
                </div>
                <a href="{{ route('dashboard') }}" class="bg-white border border-[#C9CEC4] text-slate-700 px-5 py-2.5 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide hover:bg-slate-50 hover:text-black hover:border-slate-300 transition-all shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Back to Dashboard
                </a>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 h-[calc(100%-6rem)]">
                
                <!-- LEFT COLUMN: ALERTS & FORM -->
                <div class="xl:col-span-1 h-full overflow-y-auto pr-2 pb-10 custom-scrollbar">
                    
                    @if ($errors->any()) <div class="bg-red-50 border-l-8 border-red-600 p-5 rounded-[3px] mb-6 shadow-sm"><ul class="text-xs text-red-700 list-disc pl-5 font-medium">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul></div> @endif
                    @if(session('user_created')) 
                        <div class="bg-blue-50 border-l-8 border-blue-600 p-6 rounded-[3px] shadow-md mb-6">
                            <h3 class="font-semibold text-blue-900 text-lg uppercase tracking-tight">Personnel Created</h3>
                            <p class="text-xs text-blue-700 mt-1 font-medium">Assigned Clearance: <span class="font-semibold bg-blue-100 px-2 py-0.5 rounded">{{ session('user_created')['role'] }}</span></p>
                            <div class="mt-4 bg-white p-4 rounded-[3px] border border-blue-100 shadow-inner">
                                <span class="text-[10px] text-slate-400 uppercase font-bold tracking-widest block mb-1">One-Time Passcode</span>
                                <div class="font-mono text-lg font-semibold text-slate-800 select-all">{{ session('user_created')['passcode'] }}</div>
                            </div>
                        </div> 
                    @endif

                    <div class="bg-white rounded-[3px] shadow-xl border border-slate-100 p-8">
                        <h3 class="font-oswald font-semibold text-xl text-slate-900 border-b-2 border-slate-100 pb-4 mb-6 uppercase tracking-wide">Register Officer</h3>
                        
                        <form action="{{ route('super.create_member') }}" method="POST" class="space-y-5">
                            @csrf
                            <div>
                                <label class="block font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em] mb-1.5">Full Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="w-full h-12 bg-slate-50 rounded-[3px] border-2 border-slate-200 text-sm font-medium focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 transition-all shadow-sm" required>
                                @error('name')
                                    <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em] mb-1.5">Service ID</label>
                                <input type="text" name="service_number" value="{{ old('service_number') }}" placeholder="NIS/12345" class="w-full h-12 bg-slate-50 rounded-[3px] border-2 border-slate-200 text-sm font-medium focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 transition-all shadow-sm" required>
                                <span class="text-slate-400 text-[10px] mt-1 block">Format: NIS/XXXXX (5 digits). Not enforced for CG/DCG units.</span>
                                @error('service_number')
                                    <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em] mb-1.5">Email Address</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="w-full h-12 bg-slate-50 rounded-[3px] border-2 border-slate-200 text-sm font-medium focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 transition-all shadow-sm" required>
                                @error('email')
                                    <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em] mb-1.5">Assign Unit</label>
                                <select name="group_id" class="w-full h-12 bg-slate-50 rounded-[3px] border-2 border-slate-200 text-sm font-medium focus:bg-white focus:ring-4 focus:ring-slate-900/10 focus:border-slate-900 transition-all shadow-sm cursor-pointer" required>
                                    <option value="" disabled selected>-- Select Deployment --</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="pt-4">
                                <button type="submit" class="w-full bg-[#0E1512] hover:bg-black text-white font-semibold py-4 rounded-[3px] text-xs uppercase tracking-widest transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">Register & Authenticate</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- RIGHT COLUMN: DIRECTORY LIST -->
                <div class="xl:col-span-2 h-full overflow-y-auto pb-20 custom-scrollbar pl-2">
                    
                    <div class="space-y-8">
                        @foreach($groups as $group)
                        <div class="bg-white rounded-[3px] shadow-xl border border-slate-100 overflow-hidden">
                            <div class="bg-[#0E1512] px-8 py-5 flex justify-between items-center">
                                <h4 class="font-oswald font-semibold text-white text-base uppercase tracking-wide">{{ $group->name }} Unit</h4>
                                <span class="bg-white/20 text-white border border-white/20 text-xs font-bold px-3 py-1 rounded-lg backdrop-blur-sm shadow-inner">{{ $group->users->count() }} Officers</span>
                            </div>
                            
                            @if($group->users->isEmpty())
                                <div class="p-10 text-center text-sm font-bold text-slate-400 uppercase tracking-widest">No personnel assigned to this unit.</div>
                            @else
                                <table class="w-full text-left">
                                    <thead class="bg-[#0E1512]">
                                        <tr>
                                            <th class="px-8 py-3 font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Service ID</th>
                                            <th class="px-8 py-3 font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Officer Details</th>
                                            <th class="px-8 py-3 font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Clearance</th>
                                            <th class="px-8 py-3 text-right font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach($group->users as $user)
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="px-8 py-5 font-mono font-bold text-sm text-slate-600">{{ $user->service_number }}</td>
                                            <td class="px-8 py-5">
                                                <div class="font-semibold text-sm text-slate-900">{{ $user->name }}</div>
                                                <div class="text-xs font-medium text-slate-500 mt-1">{{ $user->email }}</div>
                                            </td>
                                            <td class="px-8 py-5">
                                                @if($user->role === 'cg') <span class="bg-red-100 text-red-700 text-[10px] font-semibold px-2.5 py-1 rounded-lg border border-red-200 uppercase tracking-widest shadow-sm">CG</span>
                                                @elseif($user->role === 'dcg') <span class="bg-green-100 text-green-800 text-[10px] font-semibold px-2.5 py-1 rounded-lg border border-green-200 uppercase tracking-widest shadow-sm">DCG</span>
                                                @elseif($user->role === 'pso') <span class="bg-blue-100 text-blue-800 text-[10px] font-semibold px-2.5 py-1 rounded-lg border border-blue-200 uppercase tracking-widest shadow-sm">PSO</span>
                                                @elseif($user->role === 'nsa') <span class="bg-purple-100 text-purple-800 text-[10px] font-semibold px-2.5 py-1 rounded-lg border border-purple-200 uppercase tracking-widest shadow-sm">NSA</span>
                                                @elseif($user->role === 'hmi') <span class="bg-orange-100 text-orange-800 text-[10px] font-semibold px-2.5 py-1 rounded-lg border border-orange-200 uppercase tracking-widest shadow-sm">HMI</span>
                                                @elseif($user->role === 'sa_cgis') <span class="bg-cyan-100 text-cyan-800 text-[10px] font-semibold px-2.5 py-1 rounded-lg border border-cyan-200 uppercase tracking-widest shadow-sm">SA-CGIS</span>
                                                @elseif($user->role === 'foreign_attache') <span class="bg-pink-100 text-pink-800 text-[10px] font-semibold px-2.5 py-1 rounded-lg border border-pink-200 uppercase tracking-widest shadow-sm">FA</span>
                                                @elseif($user->role === 'comptroller') <span class="bg-slate-200 text-slate-800 text-[10px] font-semibold px-2.5 py-1 rounded-lg border border-slate-300 uppercase tracking-widest shadow-sm">COMPTROLLER</span>
                                                @else <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Member</span>
                                                @endif
                                            </td>
                                            <td class="px-8 py-5 text-right">
                                                <button onclick="openDeleteModal('delete-form-{{ $user->id }}')" class="text-red-600 hover:text-white font-semibold text-[10px] border-2 border-red-200 bg-white px-4 py-2 rounded-lg hover:bg-red-600 transition-all uppercase tracking-widest shadow-sm">Purge</button>
                                                <form id="delete-form-{{ $user->id }}" action="{{ route('super.delete_member', $user->id) }}" method="POST" class="hidden">
                                                    @csrf @method('DELETE')
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- GLOBAL DELETE MODAL -->
        <div id="deleteModal" class="fixed inset-0 z-[100] hidden overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <div class="fixed inset-0 bg-[#0E1512]/80 backdrop-blur-sm transition-opacity" onclick="closeDeleteModal()"></div>
                <div class="relative inline-block bg-white rounded-[3px] text-left overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.5)] transform transition-all sm:align-middle sm:max-w-lg w-full border border-slate-200">
                    <div class="bg-white px-8 pt-10 pb-8 sm:p-10">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-[3px] bg-red-100 sm:mx-0 shadow-inner border border-red-200">
                                <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div class="mt-4 text-center sm:mt-0 sm:ml-6 sm:text-left">
                                <h3 class="text-2xl font-semibold text-slate-900 uppercase tracking-tight">Purge Officer</h3>
                                <div class="mt-3">
                                    <p class="text-sm text-slate-500 leading-relaxed font-medium">Are you sure you want to permanently remove this user? They will lose all access to the secure network immediately.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-8 py-6 flex flex-col sm:flex-row-reverse gap-3 border-t border-slate-100">
                        <button type="button" onclick="confirmDelete()" class="w-full sm:w-auto inline-flex justify-center items-center rounded-[3px] shadow-lg px-8 py-3 bg-red-600 text-sm font-semibold text-white hover:bg-red-700 hover:shadow-red-600/30 hover:-translate-y-0.5 transition-all uppercase tracking-widest">Yes, Purge</button>
                        <button type="button" onclick="closeDeleteModal()" class="w-full sm:w-auto inline-flex justify-center items-center rounded-[3px] shadow-sm border-2 border-slate-200 px-8 py-3 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-all uppercase tracking-widest">Cancel</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        let formToDelete = null;
        function openDeleteModal(formId) { formToDelete = formId; document.getElementById('deleteModal').classList.remove('hidden'); }
        function closeDeleteModal() { document.getElementById('deleteModal').classList.add('hidden'); formToDelete = null; }
        function confirmDelete() { if (formToDelete) { document.getElementById(formToDelete).submit(); } }
    </script>
</x-app-layout>