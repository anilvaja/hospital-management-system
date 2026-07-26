<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Generate OPD Visit Token</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow">
                <form method="POST" action="{{ route('opd.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Select Patient *</label>
                        <select name="patient_id" required class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="">-- Choose Existing Patient --</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ request('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->patient_code }} — {{ $patient->full_name }} (Phone: {{ $patient->phone }})
                                </option>
                            @endforeach
                        </select>
                        <div class="text-xs text-indigo-600 mt-1">Patient not registered yet? <a href="{{ route('patients.create') }}" class="underline font-bold">Register Patient Here</a></div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Attending Doctor *</label>
                        <select name="doctor_id" required class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="">-- Select Doctor --</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}">
                                    {{ $doc->name }} ({{ $doc->staffProfile->speciality ?? 'General' }}) — Fee: ₹{{ number_format($doc->staffProfile->consultation_fee ?? 300, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Blood Pressure</label>
                            <input type="text" name="blood_pressure" placeholder="120/80" class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Pulse (bpm)</label>
                            <input type="number" name="pulse_rate" placeholder="72" class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Temp (°F)</label>
                            <input type="number" step="0.1" name="temperature" placeholder="98.6" class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Weight (kg)</label>
                            <input type="number" step="0.5" name="weight_kg" placeholder="70" class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Chief Complaint / Symptoms</label>
                        <textarea name="chief_complaint" rows="3" placeholder="Describe symptoms..." class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-200 flex justify-end gap-3">
                        <a href="{{ route('opd.index') }}" class="px-5 py-2.5 bg-slate-200 text-slate-700 hover:bg-slate-300 rounded-xl text-xs font-bold transition">Cancel</a>
                        <button type="submit" style="background-color: #2563eb; color: #ffffff;" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-extrabold shadow-lg shadow-blue-600/30 transition-all hover:scale-105 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            <span>Generate Token & Create Invoice</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
