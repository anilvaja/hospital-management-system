<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inpatient Record: {{ $admission->admission_number }}</h2>
            @if($admission->status === 'discharged')
                <a href="{{ route('admissions.pdf', $admission->id) }}" class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded-lg text-sm shadow">Download Consolidated PDF</a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Patient Info Card -->
            <div class="bg-purple-900 text-white p-6 rounded-xl shadow grid grid-cols-1 md:grid-cols-4 gap-4">
                <div><span class="text-xs text-purple-300 font-bold uppercase block">Patient</span><span class="font-bold text-lg">{{ $admission->patient->full_name }}</span> ({{ $admission->patient->patient_code }})</div>
                <div><span class="text-xs text-purple-300 font-bold uppercase block">Attending Doctor</span>{{ $admission->doctor->name }}</div>
                <div><span class="text-xs text-purple-300 font-bold uppercase block">Allocated Room</span><span class="font-bold text-emerald-400">{{ $admission->currentRoom->room_number }}</span> ({{ $admission->currentRoom->roomType->name }})</div>
                <div><span class="text-xs text-purple-300 font-bold uppercase block">Admission Status</span><span class="px-2 py-0.5 rounded text-xs font-bold uppercase bg-purple-200 text-purple-900">{{ $admission->status }}</span></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Nursing Care Vitals Log Section -->
                <div class="bg-white p-6 rounded-xl shadow space-y-4">
                    <h3 class="font-bold text-lg text-gray-800 border-b pb-2">Nursing Care & Vitals Chart</h3>

                    @if($admission->status === 'admitted')
                        <form method="POST" action="{{ route('admissions.vitals', $admission->id) }}" class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                            @csrf
                            <h4 class="font-bold text-xs uppercase text-purple-900 mb-2">+ Record Nursing Vitals</h4>
                            <div class="grid grid-cols-2 gap-2 mb-2 text-xs">
                                <div><label class="font-semibold text-gray-600">BP</label><input type="text" name="blood_pressure" placeholder="120/80" class="w-full rounded border-gray-300 text-xs"></div>
                                <div><label class="font-semibold text-gray-600">Pulse (bpm)</label><input type="number" name="pulse_rate" placeholder="75" class="w-full rounded border-gray-300 text-xs"></div>
                                <div><label class="font-semibold text-gray-600">Temp (°F)</label><input type="number" step="0.1" name="temperature" placeholder="98.6" class="w-full rounded border-gray-300 text-xs"></div>
                                <div><label class="font-semibold text-gray-600">SpO2 (%)</label><input type="number" step="0.1" name="spo2" placeholder="99" class="w-full rounded border-gray-300 text-xs"></div>
                            </div>
                            <input type="text" name="notes" placeholder="Nursing care notes / observations..." class="w-full rounded border-gray-300 text-xs mb-2">
                            <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white rounded-xl font-extrabold text-xs shadow-md transition hover:scale-[1.02] flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Save Vitals Log</span>
                            </button>
                        </form>
                    @endif

                    <div class="space-y-2 max-h-60 overflow-y-auto">
                        @forelse($admission->vitalsLogs as $v)
                            <div class="p-3 bg-gray-50 rounded border text-xs flex justify-between items-center">
                                <div>
                                    <strong>BP: {{ $v->blood_pressure ?? 'N/A' }} | Pulse: {{ $v->pulse_rate ?? 'N/A' }} bpm | Temp: {{ $v->temperature ?? 'N/A' }}°F | SpO2: {{ $v->spo2 ?? 'N/A' }}%</strong>
                                    <div class="text-gray-500">{{ $v->notes }}</div>
                                </div>
                                <div class="text-gray-400 font-mono text-[10px]">{{ $v->created_at->format('d M h:i A') }}</div>
                            </div>
                        @empty
                            <div class="text-xs text-gray-400 p-2">No vitals logs recorded yet.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Discharge Summary Section -->
                <div class="bg-white p-6 rounded-xl shadow space-y-4">
                    <h3 class="font-bold text-lg text-gray-800 border-b pb-2">Discharge Summary & Final Bill</h3>

                    @if($admission->status === 'admitted')
                        <form method="POST" action="{{ route('admissions.discharge', $admission->id) }}" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Final Diagnosis *</label>
                                <textarea name="final_diagnosis" required rows="2" class="w-full rounded-lg border-gray-300 text-xs" placeholder="Final confirmed diagnosis..."></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Treatment & Procedures Summary *</label>
                                <textarea name="treatment_summary" required rows="3" class="w-full rounded-lg border-gray-300 text-xs" placeholder="Summary of treatment provided during hospital stay..."></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Condition on Discharge *</label>
                                <select name="condition_on_discharge" required class="w-full rounded-lg border-gray-300 text-xs">
                                    <option value="Recovered / Stable">Recovered / Stable</option>
                                    <option value="Improved">Improved</option>
                                    <option value="Transferred">Transferred to specialized facility</option>
                                    <option value="Discharged against medical advice (DAMA)">Discharged Against Advice (DAMA)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Follow-up Instructions</label>
                                <textarea name="follow_up_instructions" rows="2" class="w-full rounded-lg border-gray-300 text-xs" placeholder="Medication schedule, follow-up OPD date..."></textarea>
                            </div>
                            <button type="submit" class="w-full py-3 bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-500 hover:to-red-500 text-white font-extrabold rounded-xl text-xs shadow-lg shadow-rose-600/30 transition hover:scale-[1.02] flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Finalize Discharge & Generate Final IPD Invoice</span>
                            </button>
                        </form>
                    @else
                        <div class="bg-emerald-50 p-4 rounded-lg border border-emerald-200 text-xs space-y-2">
                            <div class="font-bold text-emerald-900 text-sm">Discharged on {{ $admission->dischargeSummary?->discharge_date?->format('d M Y h:i A') }}</div>
                            <div><strong>Final Diagnosis:</strong> {{ $admission->dischargeSummary?->final_diagnosis }}</div>
                            <div><strong>Condition:</strong> {{ $admission->dischargeSummary?->condition_on_discharge }}</div>
                            <div><strong>Advice:</strong> {{ $admission->dischargeSummary?->follow_up_instructions }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
