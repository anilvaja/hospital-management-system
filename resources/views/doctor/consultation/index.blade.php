<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Doctor OPD Consultation Room</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Patient Queue Waiting Today</h3>
            <div class="bg-white rounded-xl shadow overflow-hidden mb-8">
                <table class="w-full text-left text-sm">
                    <thead class="bg-indigo-900 text-white uppercase text-xs">
                        <tr>
                            <th class="p-3">Token #</th>
                            <th class="p-3">Patient Name</th>
                            <th class="p-3">Gender / Age</th>
                            <th class="p-3">Blood Pressure / Vitals</th>
                            <th class="p-3">Chief Complaint</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($queueVisits as $visit)
                            <tr class="hover:bg-indigo-50 transition">
                                <td class="p-3 text-2xl font-black text-indigo-700">#{{ $visit->token_number }}</td>
                                <td class="p-3 font-bold text-gray-900">{{ $visit->patient->full_name }}<br><span class="text-xs text-gray-400">{{ $visit->patient->patient_code }}</span></td>
                                <td class="p-3 text-gray-600">{{ ucfirst($visit->patient->gender) }} ({{ \Carbon\Carbon::parse($visit->patient->dob)->age }} yrs)</td>
                                <td class="p-3 text-xs font-mono">
                                    BP: {{ $visit->vitals_snapshot['blood_pressure'] ?? 'N/A' }} | Pulse: {{ $visit->vitals_snapshot['pulse_rate'] ?? 'N/A' }} bpm
                                </td>
                                <td class="p-3 text-gray-700">{{ $visit->chief_complaint ?? '-' }}</td>
                                <td class="p-3">
                                    <a href="{{ route('doctor.consultations.room', $visit->id) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg shadow">Start Consultation &rarr;</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">No patients waiting in queue.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <h3 class="text-lg font-bold text-gray-800 mb-4">Completed Consultations Today</h3>
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-800 text-white uppercase text-xs">
                        <tr>
                            <th class="p-3">Token #</th>
                            <th class="p-3">Patient</th>
                            <th class="p-3">Prescription PDF</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($completedToday as $c)
                            <tr>
                                <td class="p-3 font-bold text-gray-700">#{{ $c->token_number }}</td>
                                <td class="p-3 font-medium">{{ $c->patient->full_name }}</td>
                                <td class="p-3">
                                    @if($c->prescription)
                                        <a href="{{ route('doctor.prescriptions.pdf', $c->prescription->id) }}" class="px-3 py-1 bg-purple-100 text-purple-700 rounded text-xs font-bold hover:bg-purple-200">Download Prescription PDF</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-4 text-center text-gray-400 text-xs">None completed yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
