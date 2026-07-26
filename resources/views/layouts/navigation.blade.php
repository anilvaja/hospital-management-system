<nav x-data="{ open: false }" class="bg-slate-950/95 backdrop-blur-md border-b border-slate-800/80 text-white sticky top-0 z-30 shadow-xl">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center space-x-6">
                <!-- Brand Logo & Health Pulse Indicator -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 text-white font-extrabold text-xl tracking-tight group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-400 p-2 flex items-center justify-center shadow-lg shadow-emerald-500/25 group-hover:scale-105 transition-transform duration-300">
                            <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="bg-gradient-to-r from-white via-slate-100 to-slate-300 bg-clip-text text-transparent">Bharda Hospital HMS</span>
                            <span class="text-[10px] text-emerald-400 font-semibold tracking-widest uppercase flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Medical System
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1.5 sm:-my-px sm:flex text-sm font-medium">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('dashboard') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Dashboard
                    </a>

                    @can('staff.manage')
                    <a href="{{ route('users.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('users.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Staff & Users
                    </a>
                    <a href="{{ route('admin.payroll.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('admin.payroll.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Payroll & Salary
                    </a>
                    <a href="{{ route('admin.activity-logs') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('admin.activity-logs') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Audit Logs
                    </a>
                    @endcan

                    @can('patients.view')
                    <a href="{{ route('patients.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('patients.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Patients
                    </a>
                    @endcan

                    @can('opd.view')
                    <a href="{{ route('opd.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('opd.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        OPD Queue
                    </a>
                    @endcan

                    @can('appointments.view-all')
                    <a href="{{ route('appointments.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('appointments.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Appointments
                    </a>
                    @endcan

                    @hasrole('Doctor')
                    <a href="{{ route('doctor.consultations.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('doctor.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Doctor Room
                    </a>
                    @endhasrole

                    @can('pharmacy.sell')
                    <a href="{{ route('pharmacy.pending-prescriptions') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('pharmacy.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Pharmacy
                    </a>
                    @endcan

                    @can('hospitalization.manage')
                    <a href="{{ route('admissions.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('admissions.*') || request()->routeIs('rooms.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        IPD / Wards
                    </a>
                    @endcan

                    @can('billing.view')
                    <a href="{{ route('billing.invoices.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('billing.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Billing
                    </a>
                    @endcan

                    @can('reports.view')
                    <a href="{{ route('reports.financial') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('reports.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Reports
                    </a>
                    @endcan

                    <a href="{{ route('staff.leaves.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('staff.leaves.*') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.15)]' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Leaves
                    </a>
                </div>
            </div>

            <!-- User Badge & Logout -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-3">
                <div class="text-right">
                    <div class="font-bold text-xs text-white leading-snug">{{ Auth::user()->name }}</div>
                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        {{ Auth::user()->getRoleNames()->first() ?? 'Staff' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-xs bg-rose-600/90 hover:bg-rose-600 text-white font-bold rounded-xl shadow-lg shadow-rose-600/20 transition-all hover:scale-105">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
