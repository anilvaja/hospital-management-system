<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Billing & Accounts Dashboard</h2>
                <p class="text-xs text-slate-500 font-medium">Daily collections and invoice tracking</p>
            </div>
            <a href="{{ route('reports.financial') }}" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-4 py-2 rounded-xl text-xs shadow">Full Financial Report</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Revenue Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 border-t-4 border-emerald-500">
                    <div class="text-xs font-extrabold uppercase text-slate-400">Total Payments Collected Today</div>
                    <div class="text-3xl font-black text-emerald-600 mt-1">₹{{ number_format($todayRevenue, 2) }}</div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 border-t-4 border-indigo-500">
                    <div class="text-xs font-extrabold uppercase text-slate-400">Gross Billed Invoices Today</div>
                    <div class="text-3xl font-black text-indigo-950 mt-1">₹{{ number_format($todayBilled, 2) }}</div>
                </div>
            </div>

            <!-- Recent Invoices -->
            <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                <h3 class="font-extrabold text-slate-900 text-base mb-4">Recent Invoices</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-900 text-slate-200 uppercase text-[10px] font-bold">
                            <tr>
                                <th class="p-3.5 rounded-l-xl">Invoice No</th>
                                <th class="p-3.5">Patient Name</th>
                                <th class="p-3.5">Type</th>
                                <th class="p-3.5">Total Amount</th>
                                <th class="p-3.5">Paid</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 rounded-r-xl">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse($recentInvoices as $inv)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3.5 font-bold text-emerald-800">{{ $inv->invoice_number }}</td>
                                    <td class="p-3.5 font-bold text-slate-900">{{ $inv->patient->full_name }}</td>
                                    <td class="p-3.5 uppercase font-bold text-slate-500 text-[10px]">{{ $inv->invoice_type }}</td>
                                    <td class="p-3.5 font-bold">₹{{ number_format($inv->total_amount, 2) }}</td>
                                    <td class="p-3.5 font-bold text-emerald-700">₹{{ number_format($inv->paid_amount, 2) }}</td>
                                    <td class="p-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $inv->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $inv->status }}
                                        </span>
                                    </td>
                                    <td class="p-3.5">
                                        <a href="{{ route('billing.invoices.show', $inv->id) }}" class="px-3 py-1 bg-emerald-700 text-white rounded-lg font-bold text-[10px] hover:bg-emerald-800">View / Collect Payment</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="p-6 text-center text-slate-400 font-medium">No recent invoices recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
