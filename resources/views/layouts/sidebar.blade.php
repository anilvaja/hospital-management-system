<!-- Left Sidebar Navigation Panel -->
<aside x-show="sidebarOpen" 
       x-cloak
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="-translate-x-full opacity-0"
       x-transition:enter-end="translate-x-0 opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="translate-x-0 opacity-100"
       x-transition:leave-end="-translate-x-full opacity-0"
       class="w-64 shrink-0 bg-slate-900 border-r border-slate-800 text-slate-200 flex flex-col sticky top-16 h-[calc(100vh-4rem)] z-30 shadow-2xl transition-colors"
       style="background-color: {{ $hospitalSetting->secondary_color ?? '#0f172a' }};">
    
    <!-- Scrollable Navigation Links -->
    <nav class="flex-1 px-3 py-4 space-y-6 overflow-y-auto custom-scrollbar">
        
        <!-- Section: MAIN -->
        <div>
            <div class="px-3 text-[10px] font-extrabold text-slate-500 tracking-wider uppercase mb-2">Main</div>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                <svg class="w-4 h-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Dashboard</span>
            </a>
        </div>

        <!-- Section: CLINICAL OPERATIONS -->
        <div>
            <div class="px-3 text-[10px] font-extrabold text-slate-500 tracking-wider uppercase mb-2">Clinical Operations</div>
            <div class="space-y-1">
                @can('patients.view')
                <a href="{{ route('patients.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('patients.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Patients</span>
                </a>
                @endcan

                @can('opd.view')
                <a href="{{ route('opd.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('opd.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    <span>OPD Queue</span>
                </a>
                @endcan

                @can('appointments.view-all')
                <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('appointments.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Appointments</span>
                </a>
                @endcan

                @hasrole('Doctor')
                <a href="{{ route('doctor.consultations.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('doctor.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Doctor Room</span>
                </a>
                @endhasrole
            </div>
        </div>

        <!-- Section: HOSPITAL CARE & PHARMACY -->
        <div>
            <div class="px-3 text-[10px] font-extrabold text-slate-500 tracking-wider uppercase mb-2">Hospital Care</div>
            <div class="space-y-1">
                @can('hospitalization.manage')
                <a href="{{ route('admissions.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admissions.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>IPD Admissions</span>
                </a>
                <a href="{{ route('rooms.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('rooms.index') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    </svg>
                    <span>Rooms & Tariff Rates</span>
                </a>
                <a href="{{ route('rooms.grid') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('rooms.grid') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Occupancy Matrix</span>
                </a>
                @endcan

                @can('pharmacy.sell')
                <a href="{{ route('pharmacy.pending-prescriptions') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('pharmacy.pending-prescriptions') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                    <span>Pharmacy POS</span>
                </a>
                <a href="{{ route('pharmacy.stock.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('pharmacy.stock.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Medicine Stock & Import</span>
                </a>
                @endcan
            </div>
        </div>

        <!-- Section: FINANCIAL & ANALYTICS -->
        <div>
            <div class="px-3 text-[10px] font-extrabold text-slate-500 tracking-wider uppercase mb-2">Billing & Analytics</div>
            <div class="space-y-1">
                @can('billing.view')
                <a href="{{ route('billing.invoices.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('billing.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Billing</span>
                </a>
                @endcan

                @can('reports.view')
                <a href="{{ route('reports.financial') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('reports.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Reports</span>
                </a>
                @endcan
            </div>
        </div>

        <!-- Section: ADMIN & HR -->
        <div>
            <div class="px-3 text-[10px] font-extrabold text-slate-500 tracking-wider uppercase mb-2">Administration</div>
            <div class="space-y-1">
                @can('staff.manage')
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>System Settings</span>
                </a>
                <a href="{{ route('admin.departments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.departments.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Departments & Specialties</span>
                </a>
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('users.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Staff & Users</span>
                </a>
                <a href="{{ route('admin.payroll.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.payroll.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Payroll & Salary</span>
                </a>
                <a href="{{ route('admin.activity-logs') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.activity-logs') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Audit Logs</span>
                </a>
                @endcan

                <a href="{{ route('staff.leaves.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 {{ request()->routeIs('staff.leaves.*') ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <svg class="w-4 h-4 shrink-0 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Leaves</span>
                </a>
            </div>
        </div>
    </nav>
</aside>
