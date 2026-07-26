<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Today's OPD Token Queue</h2>
            <a href="{{ route('opd.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-sm transition shadow">+ Issue OPD Token</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-4 rounded-xl shadow mb-6">
                <form method="GET" action="{{ route('opd.index') }}" class="flex gap-4">
                    <select name="doctor_id" class="rounded-lg border-gray-300 text-sm">
                        <option value="">All Doctors</option>
                        @foreach($doctors as $doc)
                            <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>{{ $doc->name }} ({{ $doc->staffProfile->speciality ?? '' }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-semibold">Filter Queue</button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-blue-900 text-white uppercase text-xs">
                        <tr>
                            <th class="p-3">Token #</th>
                            <th class="p-3">Patient Code & Name</th>
                            <th class="p-3">Doctor</th>
                            <th class="p-3">Chief Complaint</th>
                            <th class="p-3">Fee</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($visits as $visit)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-3 text-2xl font-black text-blue-600">#{{ $visit->token_number }}</td>
                                <td class="p-3 font-semibold text-gray-900">{{ $visit->patient->full_name }} <br><span class="text-xs text-gray-400">{{ $visit->patient->patient_code }}</span></td>
                                <td class="p-3 text-gray-700">{{ $visit->doctor->name }}</td>
                                <td class="p-3 text-gray-600">{{ $visit->chief_complaint ?? '-' }}</td>
                                <td class="p-3 font-semibold text-emerald-700">₹{{ number_format($visit->consultation_fee, 2) }}</td>
                                <td class="p-3">
                                    <span class="px-3 py-1 rounded text-xs font-bold uppercase
                                        {{ $visit->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($visit->status === 'in_consultation' ? 'bg-blue-100 text-blue-800 animate-pulse' : 'bg-amber-100 text-amber-800') }}">
                                        {{ str_replace('_', ' ', $visit->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">No OPD tokens issued today yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
