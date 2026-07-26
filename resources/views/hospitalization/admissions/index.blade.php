<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">IPD Admissions & Inpatient Management</h2>
            <div class="flex gap-2">
                <a href="{{ route('rooms.grid') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2 rounded-lg text-sm shadow">Visual Room Matrix Grid</a>
                <a href="{{ route('admissions.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-4 py-2 rounded-lg text-sm shadow">+ Admit New Patient</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-purple-900 text-white uppercase text-xs">
                        <tr>
                            <th class="p-3">Admission No</th>
                            <th class="p-3">Patient Code & Name</th>
                            <th class="p-3">Attending Doctor</th>
                            <th class="p-3">Room / Bed</th>
                            <th class="p-3">Admission Date</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($admissions as $adm)
                            <tr class="hover:bg-purple-50 transition">
                                <td class="p-3 font-bold text-purple-800">{{ $adm->admission_number }}</td>
                                <td class="p-3 font-semibold text-gray-900">{{ $adm->patient->full_name }}<br><span class="text-xs text-gray-400">{{ $adm->patient->patient_code }}</span></td>
                                <td class="p-3 text-gray-700">{{ $adm->doctor->name }}</td>
                                <td class="p-3 font-bold text-indigo-700">{{ $adm->currentRoom->room_number ?? 'N/A' }} ({{ $adm->currentRoom->roomType->name ?? '' }})</td>
                                <td class="p-3 text-xs text-gray-600">{{ $adm->admission_date->format('d M Y h:i A') }}</td>
                                <td class="p-3">
                                    <span class="px-3 py-1 rounded text-xs font-bold uppercase
                                        {{ $adm->status === 'admitted' ? 'bg-purple-100 text-purple-800 animate-pulse' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($adm->status) }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    <a href="{{ route('admissions.show', $adm->id) }}" class="px-3 py-1 bg-purple-700 text-white rounded text-xs font-semibold hover:bg-purple-800">Manage Record &rarr;</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-8 text-center text-gray-500">No inpatient admissions recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t">
                    {{ $admissions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
