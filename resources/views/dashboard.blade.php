<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Hospital Executive Overview</h2>
                <p class="text-xs text-slate-500 font-medium">Real-time operational summary, doctor availability, appointment queue & follow-up tracking</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-ping"></span> Live Hospital Command Center
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ rescheduleAppointment: null }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Flash Notification Messages -->
            @if(session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-800 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-semibold text-sm">{{ session('error') }}</span>
                </div>
            @endif

            <!-- 1. PRIOR DOCTOR ABSENCE & RESCHEDULE CONFLICT ALERT BANNER -->
            @if(isset($doctorUnavailabilityAlerts) && $doctorUnavailabilityAlerts->isNotEmpty())
                <div class="bg-gradient-to-r from-amber-500/10 via-rose-500/10 to-amber-500/10 border-2 border-rose-400/40 rounded-3xl p-6 shadow-xl space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rose-500 text-white flex items-center justify-center shadow-lg shadow-rose-500/30 shrink-0">
                                <svg class="w-6 h-6 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-rose-950 uppercase tracking-tight flex items-center gap-2">
                                    <span>Doctor Absence Conflict Notice</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-rose-600 text-white font-extrabold">{{ $doctorUnavailabilityAlerts->count() }} Conflict(s)</span>
                                </h3>
                                <p class="text-xs text-rose-800 font-medium">The following upcoming appointments conflict with approved doctor leaves or require timing rescheduling.</p>
                            </div>
                        </div>
                        <a href="{{ route('appointments.index') }}" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-md transition-all">
                            Manage All Conflicts
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($doctorUnavailabilityAlerts as $alertAppt)
                            <div class="bg-white/90 rounded-2xl p-4 border border-rose-200 shadow-sm flex flex-col justify-between space-y-3">
                                <div>
                                    <div class="flex items-center justify-between text-xs font-bold text-slate-900 mb-1">
                                        <span>Patient: {{ $alertAppt->patient->full_name }}</span>
                                        <span class="text-rose-600 font-mono">{{ $alertAppt->appointment_date->format('M d, Y') }}</span>
                                    </div>
                                    <div class="text-xs font-semibold text-slate-600">
                                        Doctor: <span class="font-bold text-slate-900">{{ $alertAppt->doctor->name }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500">
                                        Time Slot: <span class="font-mono font-bold text-slate-800">{{ $alertAppt->slot_start_time }} - {{ $alertAppt->slot_end_time }}</span>
                                    </div>
                                    @if($alertAppt->notes)
                                        <div class="text-[10px] text-rose-700 bg-rose-50 p-2 rounded-lg mt-2 border border-rose-100 font-medium">
                                            {{ $alertAppt->notes }}
                                        </div>
                                    @endif
                                </div>
                                <button @click="rescheduleAppointment = {{ json_encode($alertAppt) }}" class="w-full py-1.5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-sm transition">
                                    Reschedule Timing
                                </button>
                            </div>
                        @endforeach
                    </div>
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
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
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

            <!-- 2. UPCOMING NEXT 2-DAYS APPOINTMENTS QUEUE (ACCURATE TIME SLOT ORDER) -->
            <div class="bg-white rounded-3xl p-6 shadow-xl border border-slate-200/80 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-teal-500/10 text-teal-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-lg">Upcoming 2-Day Appointments Queue</h3>
                            <p class="text-xs text-slate-500 font-medium">Sorted chronologically by target date and exact time slot order</p>
                        </div>
                    </div>
                    <a href="{{ route('appointments.index') }}" class="text-xs font-bold text-teal-600 hover:text-teal-700 hover:underline">Manage All Appointments &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-900 text-slate-200 uppercase tracking-wider text-[10px] font-bold">
                                <th class="p-3.5 rounded-l-xl">Target Date</th>
                                <th class="p-3.5">Accurate Time Slot</th>
                                <th class="p-3.5">Patient Details</th>
                                <th class="p-3.5">Attending Physician</th>
                                <th class="p-3.5">Department</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 text-right rounded-r-xl">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse($upcomingTwoDaysAppointments as $appt)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="p-3.5 font-bold">
                                        @if($appt->appointment_date->isToday())
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">Today</span>
                                        @elseif($appt->appointment_date->isTomorrow())
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-indigo-100 text-indigo-800 border border-indigo-200">Tomorrow</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-slate-100 text-slate-700 border border-slate-200">{{ $appt->appointment_date->format('M d') }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 font-mono font-black text-slate-900 text-xs">
                                        {{ $appt->slot_start_time }} - {{ $appt->slot_end_time }}
                                    </td>
                                    <td class="p-3.5 font-bold text-slate-900">
                                        {{ $appt->patient->full_name }}<br>
                                        <span class="text-[10px] font-normal text-slate-400 font-mono">{{ $appt->patient->patient_code }}</span>
                                    </td>
                                    <td class="p-3.5 text-slate-800 font-semibold">{{ $appt->doctor->name }}</td>
                                    <td class="p-3.5 text-slate-600 font-medium">{{ $appt->department->name ?? 'General Medicine' }}</td>
                                    <td class="p-3.5">
                                        @if($appt->status === 'needs_reschedule')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wide uppercase bg-rose-100 text-rose-800 border border-rose-300 animate-pulse">Needs Reschedule</span>
                                        @elseif($appt->status === 'confirmed')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wide uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">Confirmed</span>
                                        @elseif($appt->status === 'completed')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wide uppercase bg-blue-100 text-blue-800 border border-blue-200">Completed</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wide uppercase bg-amber-100 text-amber-800 border border-amber-200">Booked</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-right space-x-2">
                                        <button @click="rescheduleAppointment = {{ json_encode($appt) }}" class="px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold rounded-lg transition-colors">
                                            Change Slot
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="p-6 text-center text-slate-400 font-medium">No appointments scheduled for the next 2 days.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. NEXT FOLLOW-UP PATIENTS DETAILS -->
            <div class="bg-white rounded-3xl p-6 shadow-xl border border-slate-200/80 space-y-6">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="w-10 h-10 rounded-2xl bg-purple-500/10 text-purple-600 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-lg">Next Follow-Up Patients Details</h3>
                        <p class="text-xs text-slate-500 font-medium">Patients due for clinical follow-up consultations based on medical prescriptions</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-900 text-slate-200 uppercase tracking-wider text-[10px] font-bold">
                                <th class="p-3.5 rounded-l-xl">Target Follow-Up Date</th>
                                <th class="p-3.5">Patient Details</th>
                                <th class="p-3.5">Prescribing Physician</th>
                                <th class="p-3.5">Diagnosis / Advice Notes</th>
                                <th class="p-3.5 text-right rounded-r-xl">Quick Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse($nextFollowUpPatients as $prescription)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="p-3.5 font-bold">
                                        @if($prescription->follow_up_date->isToday())
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-rose-100 text-rose-800 border border-rose-200 animate-pulse">Today</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-purple-100 text-purple-800 border border-purple-200">{{ $prescription->follow_up_date->format('M d, Y') }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 font-bold text-slate-900">
                                        {{ $prescription->patient->full_name }}<br>
                                        <span class="text-[10px] font-normal text-slate-400 font-mono">{{ $prescription->patient->patient_code }} | {{ $prescription->patient->phone }}</span>
                                    </td>
                                    <td class="p-3.5 text-slate-800 font-semibold">{{ $prescription->doctor->name }}</td>
                                    <td class="p-3.5 text-slate-600 max-w-xs truncate">
                                        {{ $prescription->diagnosis_notes ?: ($prescription->advice ?: 'Routine Follow-Up') }}
                                    </td>
                                    <td class="p-3.5 text-right space-x-2">
                                        <a href="{{ route('opd.create', ['patient_id' => $prescription->patient_id]) }}" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded-lg transition-colors">
                                            Issue Token
                                        </a>
                                        <a href="{{ route('appointments.create', ['patient_id' => $prescription->patient_id]) }}" class="px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold rounded-lg transition-colors">
                                            Book Slot
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-6 text-center text-slate-400 font-medium">No upcoming patient follow-ups recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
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

        <!-- Reschedule Appointment Modal -->
        <template x-if="rescheduleAppointment">
            <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="rescheduleAppointment = null"></div>

                    <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200">
                        <form :action="'{{ url('appointments') }}/' + rescheduleAppointment.id + '/timing'" method="POST" class="p-6 sm:p-8 space-y-6">
                            @csrf
                            @method('PATCH')
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <h3 class="text-lg font-extrabold text-slate-900">Reschedule Appointment Timing</h3>
                                <button type="button" @click="rescheduleAppointment = null" class="text-slate-400 hover:text-slate-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <div class="space-y-4 text-xs">
                                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200">
                                    <div class="font-bold text-slate-900" x-text="'Patient: ' + (rescheduleAppointment.patient ? rescheduleAppointment.patient.first_name + ' ' + rescheduleAppointment.patient.last_name : '')"></div>
                                    <div class="text-slate-600 mt-0.5" x-text="'Doctor: ' + (rescheduleAppointment.doctor ? rescheduleAppointment.doctor.name : '')"></div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">New Appointment Date <span class="text-rose-500">*</span></label>
                                    <input type="date" name="appointment_date" :value="rescheduleAppointment.appointment_date" min="{{ now()->toDateString() }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Start Time <span class="text-rose-500">*</span></label>
                                        <input type="time" name="slot_start_time" :value="rescheduleAppointment.slot_start_time" required class="w-full px-4 py-2 rounded-xl border border-slate-300 text-xs font-mono font-bold text-slate-900">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">End Time <span class="text-rose-500">*</span></label>
                                        <input type="time" name="slot_end_time" :value="rescheduleAppointment.slot_end_time" required class="w-full px-4 py-2 rounded-xl border border-slate-300 text-xs font-mono font-bold text-slate-900">
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                                <button type="button" @click="rescheduleAppointment = null" class="px-5 py-2.5 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-200">Cancel</button>
                                <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/30 hover:bg-emerald-700">Save Rescheduled Timing</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>
