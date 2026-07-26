<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Patient File: {{ $patient->full_name }} ({{ $patient->patient_code }})</h2>
            <div class="flex gap-2">
                <a href="{{ route('opd.create', ['patient_id' => $patient->id]) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg text-sm shadow">+ Generate OPD Token</a>
                <a href="{{ route('admissions.create', ['patient_id' => $patient->id]) }}" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-lg text-sm shadow">+ Admit Patient</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Patient Demographics Card -->
            <div class="bg-white p-6 rounded-xl shadow grid grid-cols-1 md:grid-cols-4 gap-4">
                <div><span class="text-xs text-gray-500 font-bold uppercase block">Date of Birth</span><span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($patient->dob)->format('d M Y') }} ({{ \Carbon\Carbon::parse($patient->dob)->age }} Yrs)</span></div>
                <div><span class="text-xs text-gray-500 font-bold uppercase block">Gender & Blood Group</span><span class="font-bold text-gray-800">{{ ucfirst($patient->gender) }} / {{ $patient->blood_group ?? 'N/A' }}</span></div>
                <div><span class="text-xs text-gray-500 font-bold uppercase block">Phone</span><span class="font-bold text-gray-800">{{ $patient->phone }}</span></div>
                <div><span class="text-xs text-gray-500 font-bold uppercase block">Allergies</span><span class="font-bold text-red-600">{{ $patient->allergies ?? 'None Reported' }}</span></div>
            </div>

            <!-- History Tabs -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-lg text-gray-900 mb-4 border-b pb-2">Medical History & Records</h3>
                
                <h4 class="font-bold text-indigo-900 mb-2 text-sm">OPD Consultations</h4>
                <table class="w-full text-left text-sm mb-6 border">
                    <thead class="bg-gray-100 uppercase text-xs text-gray-600">
                        <tr><th>Date</th><th>Token</th><th>Doctor</th><th>Complaint</th><th>Fee</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($patient->opdVisits as $visit)
                            <tr>
                                <td class="p-2">{{ $visit->visit_date->format('d M Y') }}</td>
                                <td class="p-2 font-bold">#{{ $visit->token_number }}</td>
                                <td class="p-2">{{ $visit->doctor->name }}</td>
                                <td class="p-2">{{ $visit->chief_complaint }}</td>
                                <td class="p-2">₹{{ number_format($visit->consultation_fee, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-3 text-center text-gray-400 text-xs">No OPD records.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <h4 class="font-bold text-purple-900 mb-2 text-sm">Digital Prescriptions</h4>
                <div class="space-y-3">
                    @forelse($patient->prescriptions as $rx)
                        <div class="p-4 bg-purple-50 rounded-lg border border-purple-200 flex justify-between items-center">
                            <div>
                                <div class="font-bold text-purple-900">Prescription #{{ $rx->id }} — {{ $rx->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-600">Doctor: {{ $rx->doctor->name }} | Diagnosis: {{ $rx->diagnosis_notes }}</div>
                            </div>
                            <a href="{{ route('doctor.prescriptions.pdf', $rx->id) }}" class="px-3 py-1 bg-purple-700 hover:bg-purple-800 text-white rounded text-xs font-bold shadow">Download PDF</a>
                        </div>
                    @empty
                        <div class="text-xs text-gray-400 p-2">No prescriptions recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
