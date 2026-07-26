<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Nursing Care & Ward Station</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Inpatient Wards Card -->
            <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                <h3 class="font-extrabold text-slate-900 text-base mb-4">Active Inpatient Ward Beds & Vitals History</h3>
                <div class="space-y-4">
                    @forelse($activeAdmissions as $adm)
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex justify-between items-center">
                            <div>
                                <div class="font-bold text-slate-900 text-sm">{{ $adm->patient->full_name }} ({{ $adm->patient->patient_code }})</div>
                                <div class="text-xs text-slate-600">Room: <strong class="text-purple-700">{{ $adm->currentRoom->room_number }}</strong> ({{ $adm->currentRoom->roomType->name }}) | Attending: {{ $adm->doctor->name }}</div>
                                <div class="text-[11px] text-slate-500 mt-1">Latest Vitals: {{ $adm->vitalsLogs->last()?->blood_pressure ? 'BP: '.$adm->vitalsLogs->last()->blood_pressure.' | Temp: '.$adm->vitalsLogs->last()->temperature.'°F' : 'No vitals logged yet' }}</div>
                            </div>
                            <a href="{{ route('admissions.show', $adm->id) }}" class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white rounded-xl text-xs font-bold shadow">+ Record Vitals / View Chart</a>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 p-4 text-center">No active inpatients in ward beds.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
