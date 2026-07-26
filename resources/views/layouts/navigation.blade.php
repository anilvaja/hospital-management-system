<!-- Top Header Bar (Hospital Name, Brand, User Profile, Toggle Button) -->
<header class="bg-slate-900 border-b border-slate-800 text-white sticky top-0 z-50 h-16 shadow-xl flex items-center justify-between px-4 sm:px-6" style="background-color: #0f172a;">
    
    <!-- Left: Sidebar Toggle Button & Hospital Brand -->
    <div class="flex items-center space-x-4">
        <!-- Sidebar Toggle Button -->
        <button @click="sidebarOpen = !sidebarOpen" 
                title="Toggle Navigation Menu"
                class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white transition-colors focus:outline-none border border-slate-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Hospital Brand Logo & Name -->
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-400 p-2 flex items-center justify-center shadow-lg shadow-emerald-500/30 group-hover:scale-105 transition-transform duration-300">
                <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </div>
            <div class="flex flex-col">
                <span class="font-extrabold text-lg sm:text-xl text-white tracking-tight group-hover:text-emerald-400 transition-colors" style="color: #ffffff;">Bharda Hospital HMS</span>
                <span class="text-[10px] text-emerald-400 font-bold tracking-wider uppercase flex items-center gap-1.5 -mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Medical System
                </span>
            </div>
        </a>
    </div>

    <!-- Right: User Badge & Logout -->
    <div class="flex items-center space-x-4">
        <div class="flex items-center space-x-3 border-r border-slate-800 pr-4">
            <div class="w-9 h-9 rounded-full bg-emerald-500/20 text-emerald-400 font-bold text-xs flex items-center justify-center border border-emerald-500/30">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="hidden sm:block text-right">
                <div class="font-bold text-xs text-white leading-tight" style="color: #ffffff;">{{ Auth::user()->name }}</div>
                <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mt-0.5">
                    {{ implode(' & ', Auth::user()->getRoleNames()->toArray()) ?: 'Staff' }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Logout Account" class="px-3.5 py-1.5 text-xs bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-lg shadow-rose-600/30 transition-all hover:scale-105 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="hidden sm:inline">Logout</span>
            </button>
        </form>
    </div>
</header>
