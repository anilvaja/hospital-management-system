<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Patient Hospitalization Admission</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow">
                <form method="POST" action="{{ route('admissions.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Select Patient *</label>
                        <select name="patient_id" required class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="">-- Choose Patient --</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ request('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->patient_code }} — {{ $patient->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Attending Physician *</label>
                            <select name="doctor_id" required class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="">-- Choose Doctor --</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}">{{ $doc->name }} ({{ $doc->staffProfile->speciality ?? 'General' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Assign Room & Bed *</label>
                            <select name="room_id" required class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="">-- Choose Available Room --</option>
                                @foreach($availableRooms as $room)
                                    <option value="{{ $room->id }}">
                                        {{ $room->room_number }} ({{ $room->roomType->name }}) — Rate: ₹{{ number_format($room->roomType->per_day_rate, 2) }}/day
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Admission Reason *</label>
                        <textarea name="admission_reason" required rows="2" placeholder="Clinical reason for hospitalization..." class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Initial Diagnosis</label>
                        <textarea name="diagnosis" rows="2" placeholder="Provisional diagnosis..." class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-200 flex justify-end gap-3">
                        <a href="{{ route('admissions.index') }}" class="px-5 py-2.5 bg-slate-200 text-slate-700 hover:bg-slate-300 rounded-xl text-xs font-bold transition">Cancel</a>
                        <button type="submit" style="background-color: #7c3aed; color: #ffffff;" class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-extrabold shadow-lg shadow-purple-600/30 transition-all hover:scale-105 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>Admit Patient & Allocate Room</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
