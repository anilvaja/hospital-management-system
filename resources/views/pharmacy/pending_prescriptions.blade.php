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
                                <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-sm shadow">
                                    Dispense & Create Invoice &rarr;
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
