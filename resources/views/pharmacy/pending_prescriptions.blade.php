<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pharmacy Pending Prescriptions Queue</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-4">
                @forelse($prescriptions as $rx)
                    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-amber-500">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="font-bold text-lg text-gray-900">Prescription #{{ $rx->id }} — {{ $rx->patient->full_name }} ({{ $rx->patient->patient_code }})</h3>
                                <div class="text-xs text-gray-500">Prescribed by {{ $rx->doctor->name }} on {{ $rx->created_at->format('d M Y h:i A') }}</div>
                            </div>
                            <form method="POST" action="{{ route('pharmacy.dispense', $rx->id) }}">
                                @csrf
                                <button type="submit" style="background-color: #059669; color: #ffffff;" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl text-xs shadow-lg shadow-emerald-600/30 transition hover:scale-105 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                    <span>Dispense & Create Invoice &rarr;</span>
                                </button>
                            </form>
                        </div>

                        <!-- Items to dispense -->
                        <div class="bg-gray-50 p-4 rounded-lg border">
                            <h4 class="font-bold text-xs uppercase text-gray-600 mb-2">Prescribed Line Items:</h4>
                            <ul class="divide-y divide-gray-200 text-sm">
                                @foreach($rx->items as $item)
                                    <li class="py-2 flex justify-between">
                                        <div>
                                            <strong>{{ $item->medicine->name }}</strong> (Dosage: {{ $item->dosage }}, {{ $item->instructions }})
                                        </div>
                                        <div class="font-bold text-indigo-700">
                                            Qty: {{ $item->quantity }}
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-xl shadow text-center text-gray-500">
                        No pending doctor prescriptions in queue for dispensing.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
