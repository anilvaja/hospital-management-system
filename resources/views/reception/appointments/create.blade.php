<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Book Appointment</h2>
    </x-slot>

    <div class="py-6" x-data="{
        doctorId: '',
        date: '{{ now()->toDateString() }}',
        slots: [],
        selectedSlot: null,
        loading: false,
        noSlotsMsg: '',
        async fetchSlots() {
            if (!this.doctorId || !this.date) return;
            this.loading = true;
            this.slots = [];
            this.selectedSlot = null;
            this.noSlotsMsg = '';
            try {
                let res = await fetch('{{ route('appointments.fetch-slots') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ doctor_id: this.doctorId, date: this.date })
                });
                let data = await res.json();
                this.slots = data.slots;
                if (data.is_empty) {
                    this.noSlotsMsg = 'Doctor unavailable or on leave on selected date.';
                }
            } catch (e) {
                console.error(e);
            }
            this.loading = false;
        }
    }">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow">
                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Select Patient *</label>
                        <select name="patient_id" required class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="">-- Choose Patient --</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->patient_code }} — {{ $patient->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Select Doctor *</label>
                            <select name="doctor_id" x-model="doctorId" @change="fetchSlots()" required class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="">-- Choose Doctor --</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}">{{ $doc->name }} ({{ $doc->staffProfile->speciality ?? 'General' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Appointment Date *</label>
                            <input type="date" name="appointment_date" x-model="date" @change="fetchSlots()" required class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                    </div>

                    <!-- Available Slots Picker Grid -->
                    <div class="mb-6 border-t pt-4">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-3">Available Time Slots</label>
                        
                        <div x-show="loading" class="text-sm text-gray-500 italic">Checking doctor schedule & leave status...</div>
                        
                        <div x-show="noSlotsMsg" class="p-3 bg-amber-50 border-l-4 border-amber-500 text-amber-800 text-sm rounded" x-text="noSlotsMsg"></div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3" x-show="slots.length > 0">
                            <template x-for="s in slots" :key="s.start_time">
                                <button type="button" 
                                    @click="selectedSlot = s"
                                    :class="selectedSlot === s ? 'bg-teal-600 text-white font-bold border-teal-700' : 'bg-gray-50 text-gray-800 hover:bg-teal-50 border-gray-200'"
                                    class="p-3 rounded-lg border text-center transition">
                                    <div class="text-xs font-bold" x-text="s.display_time"></div>
                                </button>
                            </template>
                        </div>

                        <input type="hidden" name="slot_start_time" :value="selectedSlot ? selectedSlot.start_time : ''" required>
                        <input type="hidden" name="slot_end_time" :value="selectedSlot ? selectedSlot.end_time : ''" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Reason for Visit</label>
                        <textarea name="reason" rows="2" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Reason for booking..."></textarea>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('appointments.index') }}" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold">Cancel</a>
                        <button type="submit" :disabled="!selectedSlot" :class="!selectedSlot ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-teal-600 hover:bg-teal-700 bg-teal-600'" class="px-6 py-2 text-white rounded-lg text-sm font-bold shadow">Confirm Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
