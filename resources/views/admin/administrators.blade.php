<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center py-2">
            <h2 class="font-oswald font-semibold text-xl text-[#0E1512] uppercase tracking-wide">Manage Administrators</h2>
            <a href="{{ route('dashboard') }}"
                class="bg-[#0E1512] text-white px-4 py-2 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide hover:bg-black transition">Dashboard</a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F3F4F1] relative flex flex-col">
        <div class="h-[26px] bg-nis-green flex items-center justify-center px-4 sm:px-6 lg:px-8 shrink-0">
            <span class="font-mono text-[9.5px] font-semibold tracking-[.28em] text-white">RESTRICTED // ADMINISTRATOR REGISTRY</span>
        </div>
        <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- MESSAGES -->
            @if (session('admin_created'))
                <div class="bg-green-50 border-l-4 border-nis-green p-4 rounded-[3px] shadow-sm">
                    <h3 class="font-semibold text-green-900">Admin Created! Passcode:</h3>
                    <div class="font-mono text-lg bg-white inline-block px-3 py-1 rounded-[3px] mt-2 select-all">
                        {{ session('admin_created')['passcode'] }}</div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- CREATE ADMIN -->
                <div class="lg:col-span-1 bg-white rounded-[3px] shadow-sm border border-[#D8DCD4] p-6 sticky top-6 h-fit">
                    <h3 class="font-oswald font-semibold text-[#0E1512] uppercase tracking-wide border-b border-slate-100 pb-4 mb-4">Add New Admin</h3>
                    <p class="text-xs text-slate-500 mb-4">Admins can Upload and View files, but cannot manage users.</p>
                    <form action="{{ route('super.create_admin') }}" method="POST" class="space-y-4">
                        @csrf
                        <div><label class="font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Name</label><input type="text"
                                name="name" class="w-full rounded-[3px] border-slate-200 text-sm" required></div>
                        <div><label class="font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Staff ID</label><input
                                type="text" name="service_number" class="w-full rounded-[3px] border-slate-200 text-sm"
                                required></div>
                        <div><label class="font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Phone</label><input type="text"
                                name="phone" class="w-full rounded-[3px] border-slate-200 text-sm" required></div>
                        <div><label class="font-mono text-[10px] font-semibold text-[#5F6B62] uppercase tracking-[.16em]">Email</label><input type="email"
                                name="email" class="w-full rounded-[3px] border-slate-200 text-sm" required></div>
                        <button
                            class="w-full bg-[#0E1512] text-white font-semibold py-3 rounded-[3px] font-mono text-[10.5px] uppercase tracking-wide hover:bg-black transition">Create
                            Admin</button>
                    </form>
                </div>

                <!-- LIST ADMINS -->
                <div class="lg:col-span-2">
                    <h3 class="font-oswald font-semibold text-[#0E1512] uppercase tracking-wide mb-4 text-lg">Active Administrators</h3>
                    <div class="bg-white rounded-[3px] shadow-sm border border-[#D8DCD4] overflow-hidden">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#0E1512]">
                                <tr>
                                    <th class="px-6 py-3 font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Staff ID</th>
                                    <th class="px-6 py-3 font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Name</th>
                                    <th class="px-6 py-3 text-right font-mono text-[9.5px] font-semibold text-[#9EAEA3] uppercase tracking-[.16em]">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($admins as $admin)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4 font-mono font-semibold text-slate-700">{{ $admin->service_number }}</td>
                                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $admin->name }}</td>
                                        <td class="px-6 py-4 text-right">
                                            <form id="delete-form-{{ $admin->id }}"
                                                action="{{ route('super.delete_user', $admin->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    onclick="openDeleteModal('delete-form-{{ $admin->id }}')"
                                                    class="text-red-600 hover:text-white font-mono text-[10px] border border-red-200 bg-white hover:bg-red-600 px-3 py-1.5 rounded-[3px] uppercase tracking-wide transition-all">
                                                    Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($admins->isEmpty())
                                    <tr>
                                        <td colspan="3" class="px-6 py-8 text-center text-slate-400 text-xs">No active
                                            administrators found.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>

        <!-- CUSTOM DELETE MODAL -->
        <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <!-- Background backdrop -->
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">

                <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true"
                    onclick="closeDeleteModal()"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal Panel -->
                <div
                    class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">Revoke Admin
                                    Access</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Are you sure you want to remove this administrator? This action is permanent and
                                        will revoke their access immediately.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                        <button type="button" onclick="confirmDelete()"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm uppercase tracking-wide">
                            Yes, Remove
                        </button>
                        <button type="button" onclick="closeDeleteModal()"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm uppercase tracking-wide">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT FOR MODAL -->
    <script>
        let formToDelete = null;

        function openDeleteModal(formId) {
            formToDelete = formId;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            formToDelete = null;
        }

        function confirmDelete() {
            if (formToDelete) {
                document.getElementById(formToDelete).submit();
            }
        }
    </script>
</x-app-layout>
