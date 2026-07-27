<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inpatient Record: {{ $admission->admission_number }}</h2>
            @if($admission->status === 'discharged')
                <a href="{{ route('admissions.pdf', $admission->id) }}" class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded-lg text-sm shadow">Download Consolidated PDF</a>
            @endif
        </div>
    </x-slot>

    <div class="py-6" x-data="{ showTransferModal: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Patient Info Card -->
            <div class="bg-purple-900 text-white p-6 rounded-2xl shadow grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
                <div><span class="text-xs text-purple-300 font-bold uppercase block">Patient</span><span class="font-bold text-lg">{{ $admission->patient->full_name }}</span> ({{ $admission->patient->patient_code }})</div>
                <div><span class="text-xs text-purple-300 font-bold uppercase block">Attending Doctor</span>{{ $admission->doctor->name }}</div>
                <div>
                    <span class="text-xs text-purple-300 font-bold uppercase block">Current Room</span>
                    <span class="font-bold text-emerald-400 text-base">{{ $admission->currentRoom->room_number ?? 'Unallocated' }}</span>
                    <span class="text-xs text-purple-200">({{ $admission->currentRoom->roomType->name ?? 'Standard' }})</span>
                </div>
                <div class="flex flex-col gap-2 items-start md:items-end">
                    <div>
                        <span class="text-xs text-purple-300 font-bold uppercase block">Status</span>
                        <span class="px-2.5 py-0.5 rounded text-xs font-black uppercase {{ $admission->status === 'admitted' ? 'bg-emerald-400 text-emerald-950' : 'bg-purple-200 text-purple-900' }}">{{ $admission->status }}</span>
                    </div>
                    @if($admission->status === 'admitted')
                        <button @click="showTransferModal = true" class="mt-1 px-3 py-1.5 bg-purple-700 hover:bg-purple-600 text-white font-bold rounded-xl text-xs shadow border border-purple-500 flex items-center gap-1.5 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            <span>Transfer Room</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Room Allocation History & Accumulated Charges Card -->
            <div class="bg-white p-6 rounded-2xl shadow border border-slate-100 space-y-4">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-bold text-lg text-slate-900">Room Stay & Tariff Charges Breakdown</h3>
                        <p class="text-xs text-slate-500">Itemized history of all rooms allocated during this admission stay.</p>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-slate-500 uppercase font-bold">Estimated Room Charges</div>
                        <div class="text-2xl font-black text-emerald-600">₹{{ number_format($estimatedTotalRoomCharges, 2) }}</div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="p-3">Room No.</th>
                                <th class="p-3">Category</th>
                                <th class="p-3">Allocated From</th>
                                <th class="p-3">Allocated To</th>
                                <th class="p-3">Billed Days</th>
                                <th class="p-3">Per Day Rate</th>
                                <th class="p-3">Subtotal</th>
                                <th class="p-3">Allocation Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($allocationsSummary as $alloc)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="p-3 font-bold text-slate-900">{{ $alloc['room_number'] }}</td>
                                    <td class="p-3 font-medium text-slate-700">{{ $alloc['room_type'] }}</td>
                                    <td class="p-3 text-slate-500 font-mono">{{ \Carbon\Carbon::parse($alloc['allocated_from'])->format('d M Y h:i A') }}</td>
                                    <td class="p-3 text-slate-500 font-mono">
                                        {{ $alloc['allocated_to'] ? \Carbon\Carbon::parse($alloc['allocated_to'])->format('d M Y h:i A') : 'Currently Occupying' }}
                                    </td>
                                    <td class="p-3 font-bold text-slate-800">{{ $alloc['days'] }} Day(s)</td>
                                    <td class="p-3 text-slate-600">₹{{ number_format($alloc['rate'], 2) }}</td>
                                    <td class="p-3 font-bold text-emerald-600">₹{{ number_format($alloc['subtotal'], 2) }}</td>
                                    <td class="p-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $alloc['status'] === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $alloc['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Nursing Care Vitals Log Section -->
                <div class="bg-white p-6 rounded-2xl shadow border border-slate-100 space-y-4">
                    <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-2">Nursing Care & Vitals Chart</h3>

                    @if($admission->status === 'admitted')
                        <form method="POST" action="{{ route('admissions.vitals', $admission->id) }}" class="bg-purple-50 p-4 rounded-xl border border-purple-200">
                            @csrf
                            <h4 class="font-bold text-xs uppercase text-purple-900 mb-2">+ Record Nursing Vitals</h4>
                            <div class="grid grid-cols-2 gap-2 mb-2 text-xs">
                                <div><label class="font-semibold text-gray-600">BP</label><input type="text" name="blood_pressure" placeholder="120/80" class="w-full rounded-lg border-gray-300 text-xs"></div>
                                <div><label class="font-semibold text-gray-600">Pulse (bpm)</label><input type="number" name="pulse_rate" placeholder="75" class="w-full rounded-lg border-gray-300 text-xs"></div>
                                <div><label class="font-semibold text-gray-600">Temp (°F)</label><input type="number" step="0.1" name="temperature" placeholder="98.6" class="w-full rounded-lg border-gray-300 text-xs"></div>
                                <div><label class="font-semibold text-gray-600">SpO2 (%)</label><input type="number" step="0.1" name="spo2" placeholder="99" class="w-full rounded-lg border-gray-300 text-xs"></div>
                            </div>
                            <input type="text" name="notes" placeholder="Nursing care notes / observations..." class="w-full rounded-lg border-gray-300 text-xs mb-2">
                            <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white rounded-xl font-extrabold text-xs shadow-md transition hover:scale-[1.02] flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Save Vitals Log</span>
                            </button>
                        </form>
                    @endif

                    <div class="space-y-2 max-h-60 overflow-y-auto">
                        @forelse($admission->vitalsLogs as $v)
                            <div class="p-3 bg-gray-50 rounded-xl border text-xs flex justify-between items-center">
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

                <!-- Discharge Summary & Invoice Section -->
                <div class="bg-white p-6 rounded-2xl shadow border border-slate-100 space-y-4">
                    <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-2">Discharge Summary & Itemized Bill</h3>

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
                                <span>Finalize Discharge & Generate Itemized IPD Invoice</span>
                            </button>
                        </form>
                    @else
                        <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-200 text-xs space-y-2">
                            <div class="font-bold text-emerald-900 text-sm">Discharged on {{ $admission->dischargeSummary?->discharge_date?->format('d M Y h:i A') }}</div>
                            <div><strong>Final Diagnosis:</strong> {{ $admission->dischargeSummary?->final_diagnosis }}</div>
                            <div><strong>Condition:</strong> {{ $admission->dischargeSummary?->condition_on_discharge }}</div>
                            <div><strong>Advice:</strong> {{ $admission->dischargeSummary?->follow_up_instructions }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Modal: Room Transfer -->
            @if($admission->status === 'admitted')
                <div x-show="showTransferModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-cloak>
                    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                        <div class="flex justify-between items-center border-b pb-2">
                            <h3 class="font-bold text-slate-900 text-base">Transfer Patient Room</h3>
                            <button @click="showTransferModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
                        </div>

                        <div class="bg-slate-50 p-3 rounded-xl text-xs space-y-1">
                            <div><strong>Patient:</strong> {{ $admission->patient->full_name }}</div>
                            <div><strong>Current Room:</strong> {{ $admission->currentRoom->room_number ?? 'N/A' }} ({{ $admission->currentRoom->roomType->name ?? 'N/A' }})</div>
                        </div>

                        <form method="POST" action="{{ route('admissions.transfer-room', $admission->id) }}" class="space-y-4 text-xs">
                            @csrf
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Select Destination Available Room *</label>
                                <select name="new_room_id" required class="w-full rounded-xl border-slate-200 text-xs">
                                    <option value="">Choose Destination Room</option>
                                    @foreach($availableRooms as $room)
                                        <option value="{{ $room->id }}">Room {{ $room->room_number }} — {{ $room->roomType->name }} (₹{{ number_format($room->roomType->per_day_rate, 2) }}/day)</option>
                                    @endforeach
                                </select>
                            </div>

                            <p class="text-[11px] text-amber-700 bg-amber-50 p-2.5 rounded-lg border border-amber-200">
                                💡 Transferring will close the active stay in Room {{ $admission->currentRoom->room_number }} and start a new allocation period. Room charges for both rooms will be itemized automatically upon discharge.
                            </p>

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" @click="showTransferModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs">Cancel</button>
                                <button type="submit" class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded-xl text-xs shadow">Execute Transfer</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
