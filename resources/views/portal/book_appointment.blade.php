<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Request Online Doctor Appointment</h2>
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
                    this.noSlotsMsg = 'Doctor is unavailable or on leave on this date. Please select another date.';
                }
            } catch (e) {
                console.error(e);
            }
            this.loading = false;
        }
    }">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow">
                <form method="POST" action="{{ route('portal.store-appointment') }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Select Doctor Specialist *</label>
                            <select name="doctor_id" x-model="doctorId" @change="fetchSlots()" required class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="">-- Select Doctor --</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}">{{ $doc->name }} ({{ $doc->staffProfile->speciality ?? 'Specialist' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Preferred Date *</label>
                            <input type="date" name="appointment_date" x-model="date" @change="fetchSlots()" required class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                    </div>

                    <!-- Available Slots Picker Grid -->
                    <div class="mb-6 border-t pt-4">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-3">Available Appointment Slots</label>
                        
                        <div x-show="loading" class="text-sm text-gray-500 italic">Checking doctor live schedule...</div>
                        
                        <div x-show="noSlotsMsg" class="p-3 bg-amber-50 border-l-4 border-amber-500 text-amber-800 text-sm rounded" x-text="noSlotsMsg"></div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" x-show="slots.length > 0">
                            <template x-for="s in slots" :key="s.start_time">
                                <button type="button" 
                                    @click="selectedSlot = s"
                                    :class="selectedSlot === s ? 'bg-indigo-600 text-white font-bold border-indigo-700' : 'bg-gray-50 text-gray-800 hover:bg-indigo-50 border-gray-200'"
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
                        <textarea name="reason" rows="2" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Describe symptoms or reason for consulting..."></textarea>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-200 flex justify-end gap-3">
                        <a href="{{ route('portal.dashboard') }}" class="px-5 py-2.5 bg-slate-200 text-slate-700 hover:bg-slate-300 rounded-xl text-xs font-bold transition">Cancel</a>
                        <button type="submit" :disabled="!selectedSlot" :class="!selectedSlot ? 'opacity-50 cursor-not-allowed bg-slate-400' : 'bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 shadow-lg shadow-indigo-600/20 hover:scale-105'" class="px-6 py-2.5 text-white rounded-xl text-xs font-extrabold transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Submit Online Booking</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
