<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pharmacy Stock Valuation & Expiry Alerts Report</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Summary Banner -->
            <div class="bg-gradient-to-r from-emerald-800 to-teal-800 text-white p-6 rounded-xl shadow">
                <div class="text-xs uppercase font-bold text-emerald-200">Total Pharmacy Inventory Valuation (MRP)</div>
                <div class="text-4xl font-black mt-1">₹{{ number_format($totalStockValuation, 2) }}</div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Expiring Soon Batches -->
                <div class="bg-white p-6 rounded-xl shadow border-t-4 border-amber-500">
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Medicine Batches Expiring Within 3 Months</h3>
                    <table class="w-full text-left text-sm">
                        <thead class="bg-amber-50 uppercase text-xs text-amber-900">
                            <tr><th>Medicine</th><th>Batch #</th><th>Expiry Date</th><th class="text-right">Qty</th></tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($expiringBatches as $batch)
                                <tr>
                                    <td class="p-2 font-semibold text-gray-900">{{ $batch->medicine->name }}</td>
                                    <td class="p-2 font-mono text-xs">{{ $batch->batch_no }}</td>
                                    <td class="p-2 font-bold text-amber-700">{{ $batch->expiry_date->format('d M Y') }}</td>
                                    <td class="p-2 text-right font-bold">{{ $batch->quantity_in_stock }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="p-4 text-center text-gray-400 text-xs">No batches expiring within 3 months.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Low Stock Batches -->
                <div class="bg-white p-6 rounded-xl shadow border-t-4 border-red-500">
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Low Stock Reorder Alert Batches (Qty &le; 20)</h3>
                    <table class="w-full text-left text-sm">
                        <thead class="bg-red-50 uppercase text-xs text-red-900">
                            <tr><th>Medicine</th><th>Batch #</th><th class="text-right">In Stock</th></tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($lowStockBatches as $batch)
                                <tr>
                                    <td class="p-2 font-semibold text-gray-900">{{ $batch->medicine->name }}</td>
                                    <td class="p-2 font-mono text-xs">{{ $batch->batch_no }}</td>
                                    <td class="p-2 text-right font-black text-red-600">{{ $batch->quantity_in_stock }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="p-4 text-center text-gray-400 text-xs">All active batches have healthy stock levels.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
