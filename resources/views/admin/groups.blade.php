<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center py-2">
            <h2 class="font-oswald font-semibold text-xl text-[#0E1512] uppercase tracking-wide">Manage Groups</h2>
            <div class="flex gap-2">
                <a href="{{ route('dashboard') }}"
                    class="bg-slate-100 text-slate-700 px-4 py-2 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide hover:bg-slate-200 flex items-center gap-2">
                    Dashboard
                </a>
                <a href="{{ route('super.members') }}"
                    class="bg-white border border-[#C9CEC4] text-slate-700 px-4 py-2 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide hover:bg-slate-50 flex items-center gap-2">
                    Members
                </a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F4F1] flex flex-col">
        <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 sm:px-6 lg:px-8 shrink-0">
            <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // GROUP REGISTRY</span>
        </div>
        <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- CREATE GROUP -->
            <div class="bg-white rounded-[3px] shadow-sm border border-[#D8DCD4] p-6">
                <h3 class="font-oswald font-semibold text-[#0E1512] uppercase tracking-wide border-b border-slate-100 pb-4 mb-4">Add New Rank Group</h3>
                <form action="{{ route('groups.store') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="text" name="name" placeholder="e.g. Command HQ, Special Ops"
                        class="w-full rounded-[3px] border-slate-200 text-sm" required>
                    <button
                        class="bg-nis-green hover:bg-[#075C2E] text-white px-6 py-2 rounded-[3px] font-mono font-semibold uppercase text-[10.5px] tracking-wide whitespace-nowrap flex items-center gap-2 transition-colors">Create
                        Group</button>
                </form>
            </div>

            <!-- LIST GROUPS -->
            <div class="bg-white rounded-[3px] shadow-sm border border-[#D8DCD4] p-6">
                <h3 class="font-oswald font-semibold text-[#0E1512] uppercase tracking-wide mb-4">Active Groups</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($groups as $group)
                        <div class="flex items-center justify-between bg-slate-50 p-4 rounded-[3px] border border-slate-100">
                            <div>
                                <span class="font-semibold text-slate-800">{{ $group->name }}</span>
                                <span class="font-mono text-[10.5px] text-slate-500 ml-2">({{ $group->users_count }} Members)</span>
                            </div>
                            <button onclick="openDeleteGroupModal('{{ $group->id }}', '{{ $group->name }}')"
                                class="text-slate-400 hover:text-red-600 font-bold px-2">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- DELETE MODAL SCRIPT -->
    <div id="delModal" class="fixed inset-0 z-50 hidden bg-gray-900/90 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 w-full max-w-sm">
            <h3 class="font-bold text-lg text-red-600">Delete Group?</h3>
            <p class="text-sm text-gray-600 mt-2">Delete <span id="delName" class="font-bold"></span>? This cannot be
                undone.</p>
            <div class="mt-6 flex justify-end gap-2">
                <button onclick="document.getElementById('delModal').classList.add('hidden')"
                    class="px-4 py-2 bg-gray-200 rounded text-sm font-bold">Cancel</button>
                <form id="delForm" method="POST" action="">
                    @csrf @method('DELETE')
                    <button class="px-4 py-2 bg-red-600 text-white rounded text-sm font-bold">Delete</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        function openDeleteGroupModal(id, name) {
            document.getElementById('delName').innerText = name;
            document.getElementById('delForm').action = "/super/groups/" + id; // Updated route format if needed
            document.getElementById('delModal').classList.remove('hidden');
        }
    </script>
</x-app-layout>
