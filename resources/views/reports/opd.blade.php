<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">OPD Visits & Doctor Performance Report</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-4 rounded-xl shadow">
                <form method="GET" action="{{ route('reports.opd') }}" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-600 mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border-gray-300 text-sm">
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-semibold">Filter Report</button>
                </form>
            </div>

            <!-- Doctor Performance Table -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Doctor Wise OPD Consultations & Consultation Fee Revenue</h3>
                <table class="w-full text-left text-sm">
                    <thead class="bg-indigo-900 text-white uppercase text-xs">
                        <tr><th>Doctor Name</th><th>Department</th><th class="text-center">Total OPD Patients</th><th class="text-right">Consultation Revenue</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($doctorStats as $stat)
                            <tr>
                                <td class="p-3 font-bold text-gray-900">{{ $stat->doctor->name }}</td>
                                <td class="p-3 text-gray-600">{{ $stat->doctor->staffProfile->department->name ?? 'General' }}</td>
                                <td class="p-3 text-center font-bold text-indigo-700">{{ $stat->total_visits }}</td>
                                <td class="p-3 text-right font-black text-emerald-700">₹{{ number_format($stat->revenue, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
