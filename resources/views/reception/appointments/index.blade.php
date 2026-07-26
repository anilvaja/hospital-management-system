<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Appointment Booking & Management</h2>
            <a href="{{ route('appointments.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white font-bold px-4 py-2 rounded-lg text-sm transition shadow">+ Book New Appointment</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-4 rounded-xl shadow mb-6">
                <form method="GET" action="{{ route('appointments.index') }}" class="flex gap-4">
                    <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}" class="rounded-lg border-gray-300 text-sm">
                    <select name="doctor_id" class="rounded-lg border-gray-300 text-sm">
                        <option value="">All Doctors</option>
                        @foreach($doctors as $doc)
                            <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>{{ $doc->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-semibold">Filter Appointments</button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-teal-900 text-white uppercase text-xs">
                        <tr>
                            <th class="p-3">Date & Slot</th>
                            <th class="p-3">Patient</th>
                            <th class="p-3">Doctor</th>
                            <th class="p-3">Booking Source</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($appointments as $app)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-3">
                                    <div class="font-bold text-gray-900">{{ $app->appointment_date->format('d M Y') }}</div>
                                    <div class="text-xs text-teal-700 font-bold">{{ $app->slot_start_time }} - {{ $app->slot_end_time }}</div>
                                </td>
                                <td class="p-3 font-semibold text-gray-900">{{ $app->patient->full_name }}<br><span class="text-xs text-gray-400">{{ $app->patient->phone }}</span></td>
                                <td class="p-3 text-gray-700">{{ $app->doctor->name }}</td>
                                <td class="p-3"><span class="px-2 py-1 bg-gray-100 text-gray-800 rounded font-semibold text-xs uppercase">{{ $app->booking_source }}</span></td>
                                <td class="p-3">
                                    <span class="px-3 py-1 rounded text-xs font-bold uppercase
                                        {{ $app->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($app->status === 'needs_reschedule' ? 'bg-red-100 text-red-800 animate-pulse' : 'bg-teal-100 text-teal-800') }}">
                                        {{ str_replace('_', ' ', $app->status) }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    @if($app->status !== 'completed' && $app->status !== 'cancelled')
                                        <form method="POST" action="{{ route('appointments.update-status', $app->id) }}" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="px-2 py-1 bg-emerald-600 text-white rounded text-xs font-bold hover:bg-emerald-700">Mark Completed</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">No appointments scheduled.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
