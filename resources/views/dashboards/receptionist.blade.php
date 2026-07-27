<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Front Desk & Reception Desk</h2>
                <p class="text-xs text-slate-500 font-medium">Patient Check-in, OPD Tokens, Appointments Queue, and Doctor Availability</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('patients.create') }}" class="bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 font-extrabold px-4 py-2 rounded-xl text-xs shadow-lg shadow-emerald-500/20 transition hover:scale-105">+ Register Patient</a>
                <a href="{{ route('opd.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow transition hover:scale-105">+ Issue OPD Token</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="{ rescheduleAppointment: null }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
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

            <!-- 1. PRIOR DOCTOR ABSENCE CONFLICT ALERT BANNER -->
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

            <!-- 2. UPCOMING NEXT 2-DAYS APPOINTMENTS QUEUE (ACCURATE TIME SLOT ORDER) -->
            <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 space-y-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base">Upcoming 2-Day Appointments Queue</h3>
                        <p class="text-xs text-slate-500 font-medium">Sorted chronologically by target date and exact time slot order</p>
                    </div>
                    <a href="{{ route('appointments.create') }}" class="text-xs font-bold text-teal-600 hover:text-teal-700 hover:underline">+ Book New Appointment</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-900 text-slate-200 uppercase text-[10px] font-bold">
                            <tr>
                                <th class="p-3.5 rounded-l-xl">Target Date</th>
                                <th class="p-3.5">Accurate Slot Time</th>
                                <th class="p-3.5">Patient Details</th>
                                <th class="p-3.5">Doctor</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 text-right rounded-r-xl">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse($upcomingTwoDaysAppointments as $app)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3.5 font-bold">
                                        @if($app->appointment_date->isToday())
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800">Today</span>
                                        @elseif($app->appointment_date->isTomorrow())
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-indigo-100 text-indigo-800">Tomorrow</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-slate-100 text-slate-700">{{ $app->appointment_date->format('M d') }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 font-bold font-mono text-teal-700 text-xs">{{ $app->slot_start_time }} - {{ $app->slot_end_time }}</td>
                                    <td class="p-3.5 font-bold text-slate-900">{{ $app->patient->full_name }}<br><span class="text-[10px] font-normal text-slate-400 font-mono">{{ $app->patient->patient_code }}</span></td>
                                    <td class="p-3.5 text-slate-700">{{ $app->doctor->name }}</td>
                                    <td class="p-3.5">
                                        @if($app->status === 'needs_reschedule')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-rose-100 text-rose-800">Needs Reschedule</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-teal-100 text-teal-800">{{ $app->status }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-right">
                                        <button @click="rescheduleAppointment = {{ json_encode($app) }}" class="px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold rounded-lg transition-colors">
                                            Change Slot
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-6 text-center text-slate-400 font-medium">No appointments scheduled for the next 2 days.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. NEXT FOLLOW-UP PATIENTS DETAILS -->
            @if(isset($nextFollowUpPatients) && $nextFollowUpPatients->isNotEmpty())
                <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 space-y-4">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base">Next Follow-Up Patients Details</h3>
                        <p class="text-xs text-slate-500 font-medium">Patients scheduled for clinical follow-ups</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead class="bg-slate-900 text-slate-200 uppercase text-[10px] font-bold">
                                <tr>
                                    <th class="p-3.5 rounded-l-xl">Follow-Up Date</th>
                                    <th class="p-3.5">Patient Details</th>
                                    <th class="p-3.5">Physician</th>
                                    <th class="p-3.5">Notes</th>
                                    <th class="p-3.5 text-right rounded-r-xl">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @foreach($nextFollowUpPatients as $prescription)
                                    <tr class="hover:bg-slate-50">
                                        <td class="p-3.5 font-bold">
                                            @if($prescription->follow_up_date->isToday())
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-rose-100 text-rose-800">Today</span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-purple-100 text-purple-800">{{ $prescription->follow_up_date->format('M d, Y') }}</span>
                                            @endif
                                        </td>
                                        <td class="p-3.5 font-bold text-slate-900">{{ $prescription->patient->full_name }} ({{ $prescription->patient->patient_code }})</td>
                                        <td class="p-3.5 text-slate-700">{{ $prescription->doctor->name }}</td>
                                        <td class="p-3.5 text-slate-600 max-w-xs truncate">{{ $prescription->diagnosis_notes ?: 'Routine Follow-Up' }}</td>
                                        <td class="p-3.5 text-right space-x-2">
                                            <a href="{{ route('opd.create', ['patient_id' => $prescription->patient_id]) }}" class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-bold rounded-lg hover:bg-emerald-100">Issue Token</a>
                                            <a href="{{ route('appointments.create', ['patient_id' => $prescription->patient_id]) }}" class="px-2.5 py-1 bg-blue-50 text-blue-700 font-bold rounded-lg hover:bg-blue-100">Book Slot</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Today OPD Queue -->
            <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                <h3 class="font-extrabold text-slate-900 text-base mb-4">Today OPD Queue Tokens</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-900 text-slate-200 uppercase text-[10px] font-bold">
                            <tr>
                                <th class="p-3.5 rounded-l-xl">Token #</th>
                                <th class="p-3.5">Patient Details</th>
                                <th class="p-3.5">Doctor</th>
                                <th class="p-3.5">Complaint</th>
                                <th class="p-3.5 rounded-r-xl">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse($todayVisits as $visit)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3.5 font-black text-blue-600 text-base">#{{ $visit->token_number }}</td>
                                    <td class="p-3.5 font-bold text-slate-900">{{ $visit->patient->full_name }} ({{ $visit->patient->patient_code }})</td>
                                    <td class="p-3.5 text-slate-700">{{ $visit->doctor->name }}</td>
                                    <td class="p-3.5 text-slate-600">{{ $visit->chief_complaint ?? '-' }}</td>
                                    <td class="p-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $visit->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ str_replace('_', ' ', $visit->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-6 text-center text-slate-400 font-medium">No OPD tokens issued today.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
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
