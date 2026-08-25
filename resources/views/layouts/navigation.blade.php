<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-[100] shadow-sm h-20">
    <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 h-full">
        <div class="flex justify-between items-center h-full relative">
            
            <!-- LEFT SIDE: Logo & Branding -->
            <div class="flex items-center gap-4 shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="bg-white p-1.5 rounded-xl shadow-sm border border-slate-200 group-hover:shadow-md group-hover:-translate-y-0.5 group-hover:border-nis-green/30 transition-all duration-300">
                        <img src="{{ asset('images/nis-logo.png') }}" alt="NIS Logo" class="h-8 w-auto object-contain" onerror="this.style.display='none'">
                    </div>
                    <div class="flex flex-col">
                        <span class="font-black text-xl text-slate-900 leading-none tracking-tight">NIS PORTAL</span>
                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1">Secure Command</span>
                    </div>
                </a>
            </div>

            <!-- CENTER SIDE: Action Buttons -->
            <div class="hidden lg:flex absolute left-1/2 transform -translate-x-1/2 items-center gap-3 whitespace-nowrap">
                
                <a href="{{ route('repository') }}" class="bg-slate-800 text-white px-6 py-2.5 rounded-full text-xs font-bold uppercase hover:bg-black hover:shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"></path></svg> Repository
                </a>

                @if(in_array(auth()->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache']))
                    <a href="{{ route('chat.index') }}" class="bg-red-600 text-white px-6 py-2.5 rounded-full text-xs font-bold uppercase hover:bg-red-700 hover:shadow-lg hover:shadow-red-600/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 relative">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        Secure Chat
                    </a>
                @endif

                @if(auth()->user()->role === 'super_admin')
                    <div class="flex bg-white rounded-full border border-slate-200 p-1 shadow-sm ml-2">
                        <a href="{{ route('super.admins') }}" class="text-slate-600 hover:text-black hover:bg-slate-100 px-5 py-2 rounded-full text-[10px] font-bold uppercase transition">Admins</a>
                        <a href="{{ route('super.members') }}" class="text-slate-600 hover:text-black hover:bg-slate-100 px-5 py-2 rounded-full text-[10px] font-bold uppercase transition">Members</a>
                        <a href="{{ route('super.groups') }}" class="text-slate-600 hover:text-black hover:bg-slate-100 px-5 py-2 rounded-full text-[10px] font-bold uppercase transition">Groups</a>
                    </div>
                @endif

            </div>

            <!-- RIGHT SIDE: Notifications & User Pill -->
            <div class="hidden lg:flex items-center shrink-0 gap-6">
                
                @php
                    $unreadCount = auth()->user()->unreadNotifications->count();
                @endphp

                <!-- NOTIFICATION BELL -->
                <a href="{{ route('notifications.index') }}" class="relative p-2 text-slate-400 hover:text-nis-green transition-colors" title="Notification Center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    
                    @if($unreadCount > 0)
                        <span class="absolute top-1.5 right-1.5 flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-600 border-2 border-white"></span>
                        </span>
                    @endif
                </a>

                <!-- VERTICAL DIVIDER -->
                <div class="h-8 w-px bg-slate-200"></div>

                <!-- USER PILL -->
                <div class="relative" x-data="{ dropdownOpen: false }" @click.outside="dropdownOpen = false">
                    
                    <button @click="dropdownOpen = !dropdownOpen" class="flex items-center gap-3 bg-slate-50 hover:bg-slate-100 border border-slate-200 p-1.5 pr-4 rounded-full transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-nis-green/20">
                        <div class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center text-white font-black text-sm shadow-inner">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="text-sm font-black text-slate-800 leading-none truncate max-w-[150px]">
                                @if(auth()->user()->role === 'cg') CG @else {{ explode(' ', auth()->user()->name)[0] }} @endif
                            </span>
                            <span class="text-[9px] font-bold text-nis-green uppercase tracking-widest mt-1.5">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 ml-1 transition-transform duration-300" :class="dropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="dropdownOpen" 
                         x-transition:enter="transition ease-out duration-200" 
                         x-transition:enter-start="opacity-0 scale-95 translate-y-4" 
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                         x-transition:leave="transition ease-in duration-150" 
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                         x-transition:leave-end="opacity-0 scale-95 translate-y-4" 
                         class="absolute right-0 mt-3 w-72 bg-white rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-slate-100 overflow-hidden" 
                         style="display: none;">
                        
                        <div class="px-6 py-5 bg-slate-50 border-b border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Authenticated As</p>
                            <p class="text-sm font-black text-slate-900 truncate">{{ auth()->user()->email }}</p>
                            <p class="text-xs text-slate-500 font-mono mt-1 font-bold">{{ auth()->user()->service_number }}</p>
                        </div>

                        <div class="p-3 space-y-1">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-4 px-4 py-3.5 text-sm font-bold text-slate-700 hover:bg-slate-50 hover:text-nis-green rounded-2xl transition-colors">
                                <div class="bg-white p-1.5 rounded-lg shadow-sm border border-slate-200">
                                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                Account Security
                            </a>
                            
                            <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-slate-100 pt-2">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-4 px-4 py-3.5 text-sm font-bold text-red-600 hover:bg-red-50 hover:text-red-700 rounded-2xl transition-colors">
                                    <div class="bg-white p-1.5 rounded-lg shadow-sm border border-red-100">
                                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    </div>
                                    Secure Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hamburger & Mobile Bell (Mobile Only) -->
            <div class="-mr-2 flex items-center gap-2 lg:hidden">
                
                <a href="{{ route('notifications.index') }}" class="relative p-2 text-slate-400 hover:text-slate-700 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    @if($unreadCount > 0)
                        <span class="absolute top-1.5 right-1.5 flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-600 border-2 border-white"></span>
                        </span>
                    @endif
                </a>

                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none focus:bg-slate-100 focus:text-slate-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden bg-white border-b border-slate-200 shadow-xl absolute w-full z-50">
        
        <div class="px-4 pt-4 pb-3 space-y-2">
            <a href="{{ route('repository') }}" class="block px-4 py-3 text-sm font-bold text-slate-800 bg-slate-50 rounded-xl">Repository</a>
            
            @if(in_array(auth()->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache']))
                <a href="{{ route('chat.index') }}" class="block px-4 py-3 text-sm font-bold text-red-600 bg-red-50 rounded-xl">Secure Chat</a>
            @endif
            
            @if(auth()->user()->role === 'super_admin')
                <a href="{{ route('super.admins') }}" class="block px-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 rounded-xl">Admins</a>
                <a href="{{ route('super.members') }}" class="block px-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 rounded-xl">Members</a>
                <a href="{{ route('super.groups') }}" class="block px-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 rounded-xl">Groups</a>
            @endif
        </div>

        <div class="pt-4 pb-2 border-t border-slate-200 bg-slate-50">
            <div class="px-6 mb-4">
                <div class="font-black text-base text-slate-800">{{ auth()->user()->name }}</div>
                <div class="font-bold text-xs text-slate-500 mt-0.5">{{ auth()->user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1 px-2">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm font-bold text-slate-700 hover:bg-slate-200 rounded-xl transition-colors">
                    Account Security
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 text-sm font-bold text-red-600 hover:bg-red-100 rounded-xl transition-colors">
                        Secure Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- CRITICAL: Script to auto-refresh the page once if the notification bell needs to update via polling -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // If a toast alert triggers, we wait 4 seconds and then hard refresh the page.
        // This instantly updates the unread badge on the Bell Icon across all pages.
        const originalFetch = window.fetch;
        window.fetch = async (...args) => {
            const response = await originalFetch(...args);
            if (args[0].includes('check-updates')) {
                response.clone().json().then(data => {
                    if (data.new_docs > 0 || data.new_messages > window.previousMsgCount) {
                        setTimeout(() => { window.location.reload(); }, 4000); // Reloads page to update the bell
                    }
                }).catch(err => {});
            }
            return response;
        };
    });
</script>