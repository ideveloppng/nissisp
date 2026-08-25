<x-app-layout>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .bg-grid-pattern { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px; }
    </style>

    <!-- MAIN WRAPPER -->
    <div class="bg-slate-50 h-[calc(100vh-80px)] flex flex-col overflow-hidden relative">
        <div class="absolute inset-0 bg-grid-pattern opacity-40 pointer-events-none"></div>

        <main class="w-full max-w-[65rem] mx-auto sm:px-6 lg:px-8 pt-10 pb-12 overflow-y-auto custom-scrollbar relative z-10 flex-grow">

            <!-- HERO SECTION & CLEAR BUTTON -->
            <div class="mb-8 fade-in-up flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <div class="flex items-center gap-4 mb-3">
                        <div class="bg-slate-800 p-2.5 rounded-xl shadow-lg text-white inline-flex">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">Notification Center</h1>
                    </div>
                </div>
                
                @if(auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.read_all') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center gap-2 bg-white border-2 border-slate-200 text-slate-700 px-6 py-3 rounded-full text-xs font-bold uppercase hover:bg-slate-50 hover:text-black hover:border-slate-300 transition-all shadow-sm shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> 
                        Mark all as read
                    </button>
                </form>
                @endif
            </div>

            @if(session('success')) 
                <div class="bg-green-50 border-l-8 border-nis-green p-6 shadow-lg rounded-[2rem] mb-10 flex items-center gap-4 fade-in-up">
                    <div class="bg-green-200 p-2.5 rounded-full"><svg class="w-7 h-7 text-green-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
                    <p class="text-lg text-green-900 font-bold">{{ session('success') }}</p>
                </div> 
            @endif

            <!-- NOTIFICATION LIST -->
            <div class="bg-white rounded-[2rem] shadow-2xl border border-slate-100 overflow-hidden fade-in-up">
                
                @if($notifications->isEmpty())
                    <div class="text-center py-24 px-6">
                        <div class="bg-slate-50 w-28 h-28 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border border-slate-200">
                            <svg class="h-14 w-14 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Inbox Empty</h3>
                        <p class="mt-3 text-base text-slate-500 font-medium">You have no new or historical intelligence alerts.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($notifications as $notification)
                            @php
                                $isUnread = is_null($notification->read_at);
                                // Determine icon based on whether it is a Chat message or a Document
                                $isChat = str_contains(strtolower($notification->data['title'] ?? ''), 'message');
                                $iconColor = $isChat ? 'text-red-600 bg-red-100 border-red-200' : 'text-nis-green bg-green-100 border-green-200';
                            @endphp

                            <a href="{{ route('notifications.read', $notification->id) }}" class="block p-6 transition-all hover:bg-slate-50 {{ $isUnread ? 'bg-blue-50/30' : 'bg-white' }}">
                                <div class="flex items-start gap-5">
                                    
                                    <!-- Icon -->
                                    <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center border shadow-sm {{ $iconColor }}">
                                        @if($isChat)
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        @else
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        @endif
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-4">
                                            <h4 class="text-base font-black truncate {{ $isUnread ? 'text-slate-900' : 'text-slate-600' }}">
                                                {{ $notification->data['title'] ?? 'System Alert' }}
                                            </h4>
                                            <span class="text-[10px] font-bold uppercase tracking-widest whitespace-nowrap {{ $isUnread ? 'text-blue-600' : 'text-slate-400' }}">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <p class="text-sm mt-1 {{ $isUnread ? 'text-slate-700 font-medium' : 'text-slate-500' }}">
                                            {{ $notification->data['message'] ?? 'You have a new update in the portal.' }}
                                        </p>
                                    </div>
                                    
                                    <!-- Unread Indicator Dot -->
                                    @if($isUnread)
                                        <div class="flex-shrink-0 flex items-center justify-center mt-2">
                                            <div class="w-3 h-3 bg-blue-600 rounded-full shadow-sm"></div>
                                        </div>
                                    @endif

                                </div>
                            </a>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if($notifications->hasPages())
                        <div class="p-6 bg-slate-50 border-t border-slate-100">
                            {{ $notifications->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </main>
    </div>
</x-app-layout>