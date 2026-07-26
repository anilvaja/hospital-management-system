<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Patient Directory</h2>
            <a href="{{ route('patients.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2 rounded-lg text-sm transition shadow">+ Register New Patient</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search & Filters -->
            <div class="bg-white p-4 rounded-xl shadow mb-6">
                <form method="GET" action="{{ route('patients.index') }}" class="flex gap-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, phone, or Patient Code (PT-000...)" class="flex-1 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-semibold hover:bg-gray-900 transition">Search</button>
                    @if(request('search'))
                        <a href="{{ route('patients.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-300">Clear</a>
                    @endif
                </form>
            </div>

            <!-- Patient Table -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-indigo-900 text-white uppercase text-xs">
                        <tr>
                            <th class="p-3">Patient Code</th>
                            <th class="p-3">Full Name</th>
                            <th class="p-3">Gender / Age</th>
                            <th class="p-3">Blood Group</th>
                            <th class="p-3">Phone</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($patients as $patient)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-3 font-bold text-indigo-700">{{ $patient->patient_code }}</td>
                                <td class="p-3 font-semibold text-gray-900">{{ $patient->full_name }}</td>
                                <td class="p-3 text-gray-600">{{ ucfirst($patient->gender) }} ({{ \Carbon\Carbon::parse($patient->dob)->age }} yrs)</td>
                                <td class="p-3"><span class="px-2 py-1 bg-red-100 text-red-800 rounded font-bold text-xs">{{ $patient->blood_group ?? 'N/A' }}</span></td>
                                <td class="p-3 font-mono text-gray-700">{{ $patient->phone }}</td>
                                <td class="p-3 flex space-x-2">
                                    <a href="{{ route('patients.show', $patient->id) }}" class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded font-semibold text-xs hover:bg-indigo-200">History</a>
                                    <a href="{{ route('opd.create', ['patient_id' => $patient->id]) }}" class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded font-semibold text-xs hover:bg-emerald-200">OPD Visit</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">No patients found matching criteria.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t">
                    {{ $patients->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
