<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Financial & Revenue Collections Report</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Date Filter -->
            <div class="bg-white p-4 rounded-xl shadow">
                <form method="GET" action="{{ route('reports.financial') }}" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-600 mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border-gray-300 text-sm">
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-semibold">Generate Report</button>
                </form>
            </div>

            <!-- Financial Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow border-t-4 border-blue-600">
                    <div class="text-xs font-bold uppercase text-gray-500">Gross Billed Amount</div>
                    <div class="text-3xl font-black text-blue-900 mt-1">₹{{ number_format($totalBilled, 2) }}</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow border-t-4 border-emerald-600">
                    <div class="text-xs font-bold uppercase text-gray-500">Total Revenue Collected</div>
                    <div class="text-3xl font-black text-emerald-900 mt-1">₹{{ number_format($totalCollected, 2) }}</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow border-t-4 border-red-600">
                    <div class="text-xs font-bold uppercase text-gray-500">Outstanding Dues</div>
                    <div class="text-3xl font-black text-red-900 mt-1">₹{{ number_format($totalOutstanding, 2) }}</div>
                </div>
            </div>

            <!-- Revenue Breakdown Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Revenue by Service Category (OPD / IPD / Pharmacy)</h3>
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-100 uppercase text-xs">
                            <tr><th>Category</th><th class="text-right">Total Billed</th><th class="text-right">Collected</th></tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($byType as $t)
                                <tr>
                                    <td class="p-2 font-bold uppercase text-gray-700">{{ $t->invoice_type }}</td>
                                    <td class="p-2 text-right font-semibold">₹{{ number_format($t->total_billed, 2) }}</td>
                                    <td class="p-2 text-right font-bold text-emerald-700">₹{{ number_format($t->total_collected, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Collections by Payment Mode</h3>
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-100 uppercase text-xs">
                            <tr><th>Payment Mode</th><th class="text-right">Amount Collected</th></tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($byMode as $m)
                                <tr>
                                    <td class="p-2 font-bold uppercase text-gray-700">{{ $m->mode }}</td>
                                    <td class="p-2 text-right font-bold text-emerald-700">₹{{ number_format($m->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
