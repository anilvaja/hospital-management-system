<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Hospital Executive Overview</h2>
                <p class="text-xs text-slate-500 font-medium">Real-time operational summary & patient care activity</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-ping"></span> Live Hospital Server Active
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Flash Message -->
            @if(session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <!-- 6 Premium Metric Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-5">
                <!-- Patients -->
                <div class="bg-white p-5 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-200/80 hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Total Patients</span>
                        <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ number_format($stats['total_patients']) }}</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-1">Registered in Database</div>
                </div>

                <!-- Today OPD -->
                <div class="bg-white p-5 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-200/80 hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">OPD Visits</span>
                        <div class="w-9 h-9 rounded-xl bg-indigo-500/10 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-indigo-950 mt-2">{{ $stats['today_opd_visits'] }}</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-1">Tokens Issued Today</div>
                </div>

                <!-- Appointments -->
                <div class="bg-white p-5 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-200/80 hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Appointments</span>
                        <div class="w-9 h-9 rounded-xl bg-teal-500/10 text-teal-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-teal-950 mt-2">{{ $stats['today_appointments'] }}</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-1">Scheduled Today</div>
                </div>

                <!-- Inpatients -->
                <div class="bg-white p-5 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-200/80 hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Inpatients</span>
                        <div class="w-9 h-9 rounded-xl bg-purple-500/10 text-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-purple-950 mt-2">{{ $stats['active_admissions'] }}</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-1">Active Room Beds</div>
                </div>

                <!-- Today Revenue -->
                <div class="bg-white p-5 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-200/80 hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Today Collection</span>
                        <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-emerald-600 mt-2">₹{{ number_format($stats['today_revenue'], 2) }}</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-1">Payments Collected</div>
                </div>

                <!-- Stock Alert -->
                <div class="bg-white p-5 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-200/80 hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Stock Alert</span>
                        <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['low_stock_batches'] }}</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-1">Batches Near Expiry/Reorder</div>
                </div>
            </div>

            <!-- Hero Action Banner -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white p-8 shadow-2xl border border-slate-800">
                <div class="relative z-10">
                    <h3 class="text-2xl font-black tracking-tight mb-2">Hospital Operations Command Center</h3>
                    <p class="text-slate-300 text-sm max-w-2xl mb-6">Execute patient registrations, OPD queue token issuance, appointment bookings, and inpatient bed allocations seamlessly.</p>
                    
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('patients.create') }}" class="bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 font-extrabold px-5 py-2.5 rounded-xl text-xs tracking-wide transition shadow-lg shadow-emerald-500/20 hover:scale-105 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            Register New Patient
                        </a>
                        <a href="{{ route('opd.create') }}" class="bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-400 hover:to-indigo-400 text-white font-extrabold px-5 py-2.5 rounded-xl text-xs tracking-wide transition shadow-lg shadow-blue-500/20 hover:scale-105 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            Issue OPD Token
                        </a>
                        <a href="{{ route('appointments.create') }}" class="bg-slate-800 hover:bg-slate-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition border border-slate-700 hover:scale-105 flex items-center gap-2">
                            Book Appointment
                        </a>
                        <a href="{{ route('admissions.create') }}" class="bg-slate-800 hover:bg-slate-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition border border-slate-700 hover:scale-105 flex items-center gap-2">
                            Admit Inpatient
                        </a>
                        <a href="{{ route('pharmacy.pending-prescriptions') }}" class="bg-slate-800 hover:bg-slate-700 text-emerald-400 font-bold px-5 py-2.5 rounded-xl text-xs transition border border-slate-700 hover:scale-105 flex items-center gap-2">
                            Pharmacy Queue
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent OPD Visits & Admissions Table -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- OPD Queue -->
                <div class="bg-white p-6 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-lg">Today OPD Queue</h3>
                            <p class="text-xs text-slate-500 font-medium">Real-time consultation status</p>
                        </div>
                        <a href="{{ route('opd.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline">View All &rarr;</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-900 text-slate-200 uppercase tracking-wider text-[10px] font-bold">
                                <tr>
                                    <th class="p-3.5 rounded-l-xl">Token</th>
                                    <th class="p-3.5">Patient Details</th>
                                    <th class="p-3.5">Attending Doctor</th>
                                    <th class="p-3.5 rounded-r-xl">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @forelse($recentVisits as $visit)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="p-3.5 font-black text-emerald-600 text-sm">#{{ $visit->token_number }}</td>
                                        <td class="p-3.5 font-bold text-slate-900">{{ $visit->patient->full_name }}<br><span class="text-[10px] font-normal text-slate-400">{{ $visit->patient->patient_code }}</span></td>
                                        <td class="p-3.5 text-slate-700">{{ $visit->doctor->name }}</td>
                                        <td class="p-3.5">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wide uppercase
                                                {{ $visit->status === 'completed' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                                                {{ ucfirst(str_replace('_', ' ', $visit->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="p-6 text-center text-slate-400 font-medium">No OPD visits recorded for today.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- IPD Admissions -->
                <div class="bg-white p-6 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-lg">Active Inpatient Beds</h3>
                            <p class="text-xs text-slate-500 font-medium">Currently admitted hospital patients</p>
                        </div>
                        <a href="{{ route('admissions.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline">View All &rarr;</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-900 text-slate-200 uppercase tracking-wider text-[10px] font-bold">
                                <tr>
                                    <th class="p-3.5 rounded-l-xl">Adm No</th>
                                    <th class="p-3.5">Patient Details</th>
                                    <th class="p-3.5">Allocated Room</th>
                                    <th class="p-3.5 rounded-r-xl">Physician</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @forelse($recentAdmissions as $adm)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="p-3.5 font-bold text-purple-700">{{ $adm->admission_number }}</td>
                                        <td class="p-3.5 font-bold text-slate-900">{{ $adm->patient->full_name }}</td>
                                        <td class="p-3.5 font-semibold text-slate-700">
                                            {{ $adm->currentRoom->room_number ?? 'N/A' }} <span class="text-[10px] font-normal text-slate-400">({{ $adm->currentRoom->roomType->name ?? '' }})</span>
                                        </td>
                                        <td class="p-3.5 text-slate-700">{{ $adm->doctor->name }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="p-6 text-center text-slate-400 font-medium">No active inpatients in wards.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
