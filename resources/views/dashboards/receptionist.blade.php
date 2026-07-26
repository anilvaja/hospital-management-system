<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Front Desk & Reception Desk</h2>
                <p class="text-xs text-slate-500 font-medium">Patient Check-in, OPD Tokens, and Appointments</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('patients.create') }}" class="bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 font-extrabold px-4 py-2 rounded-xl text-xs shadow-lg shadow-emerald-500/20 transition hover:scale-105">+ Register Patient</a>
                <a href="{{ route('opd.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow transition hover:scale-105">+ Issue OPD Token</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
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

            <!-- Scheduled Appointments -->
            <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                <h3 class="font-extrabold text-slate-900 text-base mb-4">Appointments Today</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-900 text-slate-200 uppercase text-[10px] font-bold">
                            <tr>
                                <th class="p-3.5 rounded-l-xl">Slot Time</th>
                                <th class="p-3.5">Patient Details</th>
                                <th class="p-3.5">Doctor</th>
                                <th class="p-3.5 rounded-r-xl">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse($todayAppointments as $app)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3.5 font-bold text-teal-700">{{ $app->slot_start_time }} - {{ $app->slot_end_time }}</td>
                                    <td class="p-3.5 font-bold text-slate-900">{{ $app->patient->full_name }}</td>
                                    <td class="p-3.5 text-slate-700">{{ $app->doctor->name }}</td>
                                    <td class="p-3.5"><span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-teal-100 text-teal-800">{{ $app->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="p-6 text-center text-slate-400 font-medium">No appointments scheduled today.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
