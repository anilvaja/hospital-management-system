<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Patient Portal — Welcome {{ $patient->full_name }}</h2>
            <a href="{{ route('portal.book-appointment') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2 rounded-lg text-sm shadow">+ Request Online Appointment</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-gradient-to-r from-indigo-900 to-purple-900 text-white p-6 rounded-xl shadow grid grid-cols-1 md:grid-cols-3 gap-4">
                <div><span class="text-xs text-indigo-300 font-bold uppercase block">Patient Code</span><span class="text-2xl font-black text-emerald-400">{{ $patient->patient_code }}</span></div>
                <div><span class="text-xs text-indigo-300 font-bold uppercase block">Phone & Email</span>{{ $patient->phone }} | {{ $patient->email }}</div>
                <div><span class="text-xs text-indigo-300 font-bold uppercase block">Allergies Warning</span><span class="text-red-300 font-bold">{{ $patient->allergies ?? 'None' }}</span></div>
            </div>

            <!-- Digital Prescriptions Card -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-lg text-gray-900 mb-4 border-b pb-2">Your Digital Prescriptions</h3>
                <div class="space-y-3">
                    @forelse($patient->prescriptions as $rx)
                        <div class="p-4 bg-purple-50 rounded-lg border border-purple-200 flex justify-between items-center">
                            <div>
                                <div class="font-bold text-purple-900">Prescription #{{ $rx->id }} — {{ $rx->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-600">Doctor: {{ $rx->doctor->name }} | Diagnosis: {{ $rx->diagnosis_notes }}</div>
                            </div>
                            <a href="{{ route('doctor.prescriptions.pdf', $rx->id) }}" class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white rounded-lg text-xs font-bold shadow">Download PDF</a>
                        </div>
                    @empty
                        <div class="text-xs text-gray-400 p-2">No digital prescriptions available.</div>
                    @endforelse
                </div>
            </div>

            <!-- Invoices & Billing History -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-lg text-gray-900 mb-4 border-b pb-2">Your Invoices & Payment History</h3>
                <table class="w-full text-left text-sm border">
                    <thead class="bg-gray-100 uppercase text-xs text-gray-600">
                        <tr><th>Invoice No</th><th>Type</th><th>Total</th><th>Paid</th><th>Status</th><th>Receipt</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($patient->invoices as $inv)
                            <tr>
                                <td class="p-2 font-bold text-indigo-900">{{ $inv->invoice_number }}</td>
                                <td class="p-2 uppercase text-xs font-bold text-gray-600">{{ $inv->invoice_type }}</td>
                                <td class="p-2 font-bold">₹{{ number_format($inv->total_amount, 2) }}</td>
                                <td class="p-2 text-emerald-700 font-bold">₹{{ number_format($inv->paid_amount, 2) }}</td>
                                <td class="p-2"><span class="px-2 py-0.5 rounded text-xs font-bold uppercase {{ $inv->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">{{ $inv->status }}</span></td>
                                <td class="p-2"><a href="{{ route('billing.invoices.pdf', $inv->id) }}" class="text-xs font-bold text-indigo-600 hover:underline">Download PDF</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-4 text-center text-gray-400 text-xs">No billing history found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
