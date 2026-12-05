<nav class="bg-white border-b border-slate-200 sticky top-0 z-[100] shadow-sm h-20">
    <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 h-full">
        <div class="flex justify-between items-center h-full relative">

            <!-- LEFT SIDE: Logo & Branding -->
            <div class="flex items-center gap-4 shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/nis-logo.png') }}" alt="NIS Logo" class="h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105" onerror="this.style.display='none'">
                    <div class="flex flex-col">
                        <span class="font-oswald text-xl text-slate-900 leading-none tracking-wide uppercase">NIS Portal</span>
                        <span class="font-mono text-[9px] font-semibold text-nis-green uppercase tracking-widest mt-1">Secure Command</span>
                    </div>
                </a>
            </div>

            <!-- MOBILE IDENTITY & LOGOUT -->
            <div class="flex items-center gap-2 lg:hidden">
                <div class="w-9 h-9 rounded-[2px] bg-[#0E1512] flex items-center justify-center text-white font-oswald text-sm shrink-0">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex flex-col leading-none mr-1">
                    <span class="font-sans text-[13px] font-semibold text-slate-800 truncate max-w-[100px]">
                        @if(auth()->user()->role === 'cg') CG @else {{ explode(' ', auth()->user()->name)[0] }} @endif
                    </span>
                    <span class="font-mono text-[8px] font-semibold text-nis-green uppercase tracking-wide mt-1">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2 text-slate-400 hover:text-red-600 transition-colors" title="Secure Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>

            <!-- CENTER SIDE: Action Buttons -->
            <div class="hidden lg:flex absolute left-1/2 transform -translate-x-1/2 items-center gap-3 whitespace-nowrap">

                <a href="{{ route('dashboard') }}" class="px-6 py-2.5 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide transition-all {{ request()->routeIs('dashboard') ? 'bg-[#0E1512] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Dashboard
                </a>

                @if(in_array(auth()->user()->role,['admin', 'super_admin', 'cg', 'dcg', 'pso', 'nsa', 'hmi', 'sa_cgis', 'foreign_attache']))
                    <a href="{{ route('command.dispatch') }}" class="px-6 py-2.5 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide transition-all flex items-center gap-2 {{ request()->routeIs('command.dispatch') ? 'bg-[#075C2E] text-white' : 'bg-nis-green text-white hover:bg-[#075C2E]' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4M16 17H4m0 0l4 4m-4-4l4-4"></path></svg> Share Files
                    </a>
                @endif

                <a href="{{ route('repository') }}" class="px-6 py-2.5 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide transition-all flex items-center gap-2 {{ request()->routeIs('repository') ? 'bg-[#0E1512] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"></path></svg> Repository
                </a>

                @if(in_array(auth()->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache']))
                    <a href="{{ route('chat.index') }}" class="px-6 py-2.5 rounded-[3px] font-mono text-[10.5px] font-semibold uppercase tracking-wide transition-all flex items-center gap-2 {{ request()->routeIs('chat.*') ? 'bg-[#A4261E] text-white' : 'bg-red-50 text-red-700 hover:bg-red-100' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        Secure Chat
                    </a>
                @endif

                @if(auth()->user()->role === 'super_admin')
                    <div class="flex bg-slate-100 rounded-[3px] p-1 ml-2">
                        <a href="{{ route('super.admins') }}" class="text-slate-600 hover:text-black hover:bg-white px-5 py-2 rounded-[2px] font-mono text-[9.5px] font-semibold uppercase tracking-wide transition {{ request()->routeIs('super.admins') ? 'bg-white text-black shadow-sm' : '' }}">Admins</a>
                        <a href="{{ route('super.members') }}" class="text-slate-600 hover:text-black hover:bg-white px-5 py-2 rounded-[2px] font-mono text-[9.5px] font-semibold uppercase tracking-wide transition {{ request()->routeIs('super.members') ? 'bg-white text-black shadow-sm' : '' }}">Members</a>
                        <a href="{{ route('super.groups') }}" class="text-slate-600 hover:text-black hover:bg-white px-5 py-2 rounded-[2px] font-mono text-[9.5px] font-semibold uppercase tracking-wide transition {{ request()->routeIs('super.groups') ? 'bg-white text-black shadow-sm' : '' }}">Groups</a>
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

                    <button @click="dropdownOpen = !dropdownOpen" class="flex items-center gap-3 bg-slate-50 hover:bg-slate-100 border border-slate-200 p-1.5 pr-4 rounded-[3px] transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-nis-green/20">
                        <div class="w-10 h-10 rounded-[2px] bg-[#0E1512] flex items-center justify-center text-white font-oswald text-sm shadow-inner">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="font-sans text-sm font-semibold text-slate-800 leading-none truncate max-w-[150px]">
                                @if(auth()->user()->role === 'cg') CG @else {{ explode(' ', auth()->user()->name)[0] }} @endif
                            </span>
                            <span class="font-mono text-[9px] font-semibold text-nis-green uppercase tracking-widest mt-1.5">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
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
                         class="absolute right-0 mt-3 w-72 bg-white rounded-[4px] shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-slate-100 overflow-hidden"
                         style="display: none;">

                        <div class="px-6 py-5 bg-slate-50 border-b border-slate-100">
                            <p class="font-mono text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-1.5">Authenticated As</p>
                            <p class="font-sans text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->email }}</p>
                            <p class="font-mono text-xs text-slate-500 mt-1 font-semibold">{{ auth()->user()->service_number }}</p>
                        </div>

                        <div class="p-3 space-y-1">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-4 px-4 py-3.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-nis-green rounded-[3px] transition-colors">
                                <div class="bg-white p-1.5 rounded-[3px] shadow-sm border border-slate-200">
                                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                Account Security
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-slate-100 pt-2">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-4 px-4 py-3.5 text-sm font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 rounded-[3px] transition-colors">
                                    <div class="bg-white p-1.5 rounded-[3px] shadow-sm border border-red-100">
                                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    </div>
                                    Secure Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- APP-STYLE BOTTOM TAB BAR (Mobile Only) -->
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-[100] bg-white border-t border-slate-200 shadow-[0_-4px_16px_rgba(0,0,0,0.06)] grid {{ in_array(auth()->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache']) ? 'grid-cols-4' : 'grid-cols-3' }}" style="padding-bottom: env(safe-area-inset-bottom);">

        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-1 py-2.5 {{ request()->routeIs('dashboard') ? 'text-nis-green' : 'text-slate-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ request()->routeIs('dashboard') ? 2.2 : 1.8 }}" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="font-mono text-[9px] font-semibold uppercase tracking-wide">Home</span>
        </a>

        <a href="{{ route('repository') }}" class="flex flex-col items-center justify-center gap-1 py-2.5 {{ request()->routeIs('repository') ? 'text-nis-green' : 'text-slate-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ request()->routeIs('repository') ? 2.2 : 1.8 }}" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
            <span class="font-mono text-[9px] font-semibold uppercase tracking-wide">Files</span>
        </a>

        @if(in_array(auth()->user()->role,['cg', 'dcg', 'pso', 'nsa', 'hmi', 'comptroller', 'sa_cgis', 'foreign_attache']))
        <a href="{{ route('chat.index') }}" class="relative flex flex-col items-center justify-center gap-1 py-2.5 {{ request()->routeIs('chat.*') ? 'text-nis-green' : 'text-slate-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ request()->routeIs('chat.*') ? 2.2 : 1.8 }}" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            <span class="font-mono text-[9px] font-semibold uppercase tracking-wide">Chat</span>
        </a>
        @endif

        <a href="{{ route('profile.edit') }}" class="flex flex-col items-center justify-center gap-1 py-2.5 {{ request()->routeIs('profile.edit') ? 'text-nis-green' : 'text-slate-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ request()->routeIs('profile.edit') ? 2.2 : 1.8 }}" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <span class="font-mono text-[9px] font-semibold uppercase tracking-wide">Account</span>
        </a>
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
