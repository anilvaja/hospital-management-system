<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pharmacy Stock Inventory & Bulk Import</h2>
            <div class="flex gap-2">
                <a href="{{ route('pharmacy.stock.import-sample') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2 rounded-lg text-xs shadow flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download Sample Template (.xlsx)
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Excel Bulk Import Box -->
            <div class="bg-white p-6 rounded-xl shadow border-2 border-dashed border-indigo-200">
                <h3 class="font-bold text-gray-800 text-base mb-2">Bulk Import Medicines Stock via Excel</h3>
                <form method="POST" action="{{ route('pharmacy.stock.import') }}" enctype="multipart/form-data" class="flex gap-4 items-center">
                    @csrf
                    <input type="file" name="excel_file" required accept=".xlsx,.xls,.csv" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2 rounded-lg text-sm transition shadow shrink-0">Upload & Import</button>
                    <a href="{{ route('pharmacy.stock.import-sample') }}" class="text-xs text-indigo-600 font-bold hover:underline shrink-0">Download Template</a>
                </form>
            </div>

            <!-- Medicines Inventory Table -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-900 text-white uppercase text-xs">
                        <tr>
                            <th class="p-3">Medicine Name</th>
                            <th class="p-3">Generic Name</th>
                            <th class="p-3">Category</th>
                            <th class="p-3">Unit</th>
                            <th class="p-3">Active Batches (FEFO)</th>
                            <th class="p-3">Total In Stock</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($medicines as $med)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 font-bold text-indigo-900">{{ $med->name }}</td>
                                <td class="p-3 text-gray-600">{{ $med->generic_name ?? '-' }}</td>
                                <td class="p-3"><span class="px-2 py-1 bg-gray-100 rounded text-xs text-gray-700 font-medium">{{ $med->category->name ?? 'General' }}</span></td>
                                <td class="p-3 uppercase text-xs font-semibold text-gray-500">{{ $med->unit }}</td>
                                <td class="p-3 text-xs">
                                    @foreach($med->batches as $batch)
                                        <div class="inline-block px-2 py-0.5 mr-1 mb-1 rounded bg-amber-50 border border-amber-200">
                                            Batch: {{ $batch->batch_no }} | Exp: {{ $batch->expiry_date->format('M Y') }} | MRP: ₹{{ number_format($batch->mrp, 2) }} | <strong>Qty: {{ $batch->quantity_in_stock }}</strong>
                                        </div>
                                    @endforeach
                                </td>
                                <td class="p-3 font-black text-base {{ $med->total_stock <= $med->reorder_level ? 'text-red-600' : 'text-emerald-700' }}">
                                    {{ $med->total_stock }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">No medicines in inventory. Use the Excel importer above to add stock.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t">
                    {{ $medicines->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
