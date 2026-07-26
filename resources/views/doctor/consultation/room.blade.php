<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Consultation Room: {{ $visit->patient->full_name }} (Token #{{ $visit->token_number }})</h2>
    </x-slot>

    <div class="py-6" x-data="{
        items: [
            { medicine_id: '', dosage: '1-0-1', duration_days: 5, instructions: 'Take after food', quantity: 10 }
        ],
        addItem() {
            this.items.push({ medicine_id: '', dosage: '1-0-1', duration_days: 5, instructions: 'Take after food', quantity: 10 });
        },
        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Patient Banner -->
            <div class="bg-indigo-900 text-white p-6 rounded-xl shadow grid grid-cols-1 md:grid-cols-4 gap-4">
                <div><span class="text-xs text-indigo-300 uppercase font-bold block">Patient</span><span class="font-bold text-lg">{{ $visit->patient->full_name }}</span> ({{ $visit->patient->patient_code }})</div>
                <div><span class="text-xs text-indigo-300 uppercase font-bold block">Age / Gender</span>{{ \Carbon\Carbon::parse($visit->patient->dob)->age }} Yrs / {{ ucfirst($visit->patient->gender) }}</div>
                <div><span class="text-xs text-indigo-300 uppercase font-bold block">Vitals Snapshot</span>BP: {{ $visit->vitals_snapshot['blood_pressure'] ?? 'N/A' }} | Pulse: {{ $visit->vitals_snapshot['pulse_rate'] ?? 'N/A' }}</div>
                <div><span class="text-xs text-indigo-300 uppercase font-bold block">Allergies</span><span class="text-red-300 font-bold">{{ $visit->patient->allergies ?? 'None' }}</span></div>
            </div>

            <!-- Prescription Form -->
            <div class="bg-white p-6 rounded-xl shadow">
                <form method="POST" action="{{ route('doctor.consultations.prescription', $visit->id) }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Clinical Diagnosis & Notes *</label>
                            <textarea name="diagnosis_notes" required rows="3" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Enter clinical diagnosis, symptoms, examination findings..."></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Advice & Instructions</label>
                            <textarea name="advice" rows="3" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Diet, rest, lab test recommendations..."></textarea>
                        </div>
                    </div>

                    <!-- Prescription Items Builder -->
                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-bold text-gray-800 text-sm uppercase">Prescribed Medications</h4>
                            <button type="button" @click="addItem()" class="px-3 py-1 bg-indigo-100 text-indigo-700 font-bold rounded text-xs hover:bg-indigo-200">+ Add Medicine</button>
                        </div>

                        <template x-for="(item, index) in items" :key="index">
                            <div class="grid grid-cols-12 gap-2 mb-3 bg-gray-50 p-3 rounded-lg border items-center">
                                <div class="col-span-4">
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase">Medicine</label>
                                    <select :name="'items['+index+'][medicine_id]'" x-model="item.medicine_id" required class="w-full rounded border-gray-300 text-xs">
                                        <option value="">-- Choose Medicine --</option>
                                        @foreach($medicines as $med)
                                            <option value="{{ $med->id }}">{{ $med->name }} ({{ $med->unit }}) — Stock: {{ $med->total_stock }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase">Dosage</label>
                                    <input type="text" :name="'items['+index+'][dosage]'" x-model="item.dosage" placeholder="1-0-1" required class="w-full rounded border-gray-300 text-xs">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase">Days</label>
                                    <input type="number" :name="'items['+index+'][duration_days]'" x-model="item.duration_days" required class="w-full rounded border-gray-300 text-xs">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase">Qty</label>
                                    <input type="number" :name="'items['+index+'][quantity]'" x-model="item.quantity" required class="w-full rounded border-gray-300 text-xs">
                                </div>
                                <div class="col-span-2 text-right">
                                    <button type="button" @click="removeItem(index)" class="mt-3 px-2 py-1 bg-red-100 text-red-600 font-bold rounded text-xs hover:bg-red-200">Remove</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mb-6">
                        <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Follow-up Date</label>
                        <input type="date" name="follow_up_date" class="rounded-lg border-gray-300 text-sm">
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-200 flex justify-end gap-3">
                        <a href="{{ route('doctor.consultations.index') }}" class="px-5 py-2.5 bg-slate-200 text-slate-700 hover:bg-slate-300 rounded-xl text-xs font-bold transition">Cancel</a>
                        <button type="submit" style="background-color: #059669; color: #ffffff;" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-extrabold shadow-lg shadow-emerald-600/30 transition-all hover:scale-105 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Complete Consultation & Send to Pharmacy</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
