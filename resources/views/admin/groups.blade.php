<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center py-2">
            <h2 class="font-bold text-xl text-gray-800 uppercase tracking-tight">Manage Groups</h2>
            <div class="flex gap-2">
                <a href="{{ route('dashboard') }}"
                    class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-xs font-bold uppercase hover:bg-gray-300 flex items-center gap-2">
                    Dashboard
                </a>
                <!-- FIXED ROUTE HERE -->
                <a href="{{ route('super.members') }}"
                    class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-xs font-bold uppercase hover:bg-gray-50 flex items-center gap-2">
                    Members
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- CREATE GROUP -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="font-bold text-gray-900 border-b pb-4 mb-4">Add New Rank Group</h3>
                <form action="{{ route('groups.store') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="text" name="name" placeholder="e.g. Command HQ, Special Ops"
                        class="w-full rounded-lg border-gray-300 text-sm" required>
                    <button
                        class="bg-nis-green text-white px-6 py-2 rounded-lg font-bold uppercase text-xs whitespace-nowrap flex items-center gap-2">Create
                        Group</button>
                </form>
            </div>

            <!-- LIST GROUPS -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="font-bold text-gray-900 mb-4">Active Groups</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($groups as $group)
                        <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg border border-gray-100">
                            <div>
                                <span class="font-bold text-gray-800">{{ $group->name }}</span>
                                <span class="text-xs text-gray-500 ml-2">({{ $group->users_count }} Members)</span>
                            </div>
                            <button onclick="openDeleteGroupModal('{{ $group->id }}', '{{ $group->name }}')"
                                class="text-gray-400 hover:text-red-600 font-bold px-2">&times;</button>
                        </div>
                    @endforeach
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
