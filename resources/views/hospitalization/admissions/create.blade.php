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

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admissions.index') }}" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-bold shadow">Admit Patient</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
