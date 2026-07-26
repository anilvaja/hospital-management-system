<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pharmacy Stock Inventory & Bulk Excel Operations</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('pharmacy.stock.export') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-md transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export Existing Stock (.xlsx)
                </a>
                <a href="{{ route('pharmacy.stock.import-sample') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-md transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download Sample Template (.xlsx)
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Success / Alert Messages -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-xl shadow-sm font-medium text-sm flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('warning'))
                <div class="p-4 bg-amber-50 border-l-4 border-amber-500 text-amber-800 rounded-xl shadow-sm font-medium text-sm flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>{{ session('warning') }}</span>
                    </div>
                </div>
            @endif

            <!-- Excel Bulk Import Box -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-4">
                    <div>
                        <h3 class="font-bold text-gray-900 text-base flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <span>Bulk Import & Update Stock via Excel</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Import new medicines stock or re-upload modified exported stock files to update quantities and prices.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Supports Create & Update
                    </span>
                </div>

                <form method="POST" action="{{ route('pharmacy.stock.import') }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-4 items-stretch sm:items-center">
                    @csrf
                    <div class="flex-1">
                        <input type="file" name="excel_file" required accept=".xlsx,.xls,.csv" class="block w-full text-sm text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-slate-200 rounded-xl p-1 bg-slate-50 focus:outline-none">
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold px-6 py-2.5 rounded-xl text-xs transition shadow-lg shadow-emerald-600/20 shrink-0 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Upload & Process Excel</span>
                    </button>
                </form>
            </div>

            <!-- Medicines Inventory Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-4 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <form method="GET" action="{{ route('pharmacy.stock.index') }}" class="flex gap-2 w-full sm:w-auto">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search medicine name or generic..." class="px-3.5 py-2 text-xs border border-slate-300 rounded-xl w-full sm:w-72 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-bold px-4 py-2 rounded-xl text-xs shadow shrink-0">Filter</button>
                    </form>
                    <div class="text-xs text-slate-500 font-semibold">
                        Showing {{ $medicines->firstItem() ?? 0 }} - {{ $medicines->lastItem() ?? 0 }} of {{ $medicines->total() }} Medicines
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead class="bg-slate-900 text-slate-200 uppercase text-[11px] font-bold tracking-wider">
                            <tr>
                                <th class="p-3.5">Medicine Name</th>
                                <th class="p-3.5">Generic Name</th>
                                <th class="p-3.5">Category</th>
                                <th class="p-3.5">Unit</th>
                                <th class="p-3.5">Active Batches (FEFO)</th>
                                <th class="p-3.5 text-right">Total Stock</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($medicines as $med)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="p-3.5 font-bold text-indigo-950">
                                        {{ $med->name }}
                                        <div class="text-[11px] font-normal text-slate-400">ID: {{ $med->id }}</div>
                                    </td>
                                    <td class="p-3.5 text-slate-600 text-xs">{{ $med->generic_name ?? '-' }}</td>
                                    <td class="p-3.5"><span class="px-2.5 py-1 bg-slate-100 border border-slate-200 rounded-lg text-xs text-slate-700 font-semibold">{{ $med->category->name ?? 'General' }}</span></td>
                                    <td class="p-3.5 uppercase text-xs font-bold text-slate-500">{{ $med->unit }}</td>
                                    <td class="p-3.5 text-xs">
                                        @forelse($med->batches as $batch)
                                            <div class="inline-block px-2.5 py-1 mr-1 mb-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-[11px]">
                                                <strong>Batch:</strong> {{ $batch->batch_no }} (ID: {{ $batch->id }}) | <strong>Exp:</strong> {{ $batch->expiry_date ? $batch->expiry_date->format('M Y') : 'N/A' }} | <strong>MRP:</strong> ₹{{ number_format($batch->mrp, 2) }} | <strong>Qty: {{ $batch->quantity_in_stock }}</strong>
                                            </div>
                                        @empty
                                            <span class="text-slate-400 italic">No active batches</span>
                                        @endforelse
                                    </td>
                                    <td class="p-3.5 text-right font-black text-base {{ $med->total_stock <= $med->reorder_level ? 'text-red-600' : 'text-emerald-700' }}">
                                        {{ $med->total_stock }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-12 text-center text-slate-500">
                                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        No medicines found in inventory. Use the Excel importer above to add or update stock.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-200">
                    {{ $medicines->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
