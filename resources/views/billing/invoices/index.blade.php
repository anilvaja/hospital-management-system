<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Unified Hospital Billing & Invoices</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter Bar -->
            <div class="bg-white p-4 rounded-xl shadow mb-6">
                <form method="GET" action="{{ route('billing.invoices.index') }}" class="flex gap-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Invoice No (INV-...) or Patient Name..." class="flex-1 rounded-lg border-gray-300 text-sm">
                    <select name="type" class="rounded-lg border-gray-300 text-sm">
                        <option value="">All Invoice Types</option>
                        <option value="opd" {{ request('type') == 'opd' ? 'selected' : '' }}>OPD Visits</option>
                        <option value="admission" {{ request('type') == 'admission' ? 'selected' : '' }}>Hospital Admissions (IPD)</option>
                        <option value="pharmacy" {{ request('type') == 'pharmacy' ? 'selected' : '' }}>Pharmacy OTC / Sales</option>
                    </select>
                    <select name="status" class="rounded-lg border-gray-300 text-sm">
                        <option value="">All Statuses</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                        <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    </select>
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-semibold">Filter</button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-emerald-900 text-white uppercase text-xs">
                        <tr>
                            <th class="p-3">Invoice No</th>
                            <th class="p-3">Patient</th>
                            <th class="p-3">Type</th>
                            <th class="p-3">Total Amount</th>
                            <th class="p-3">Paid Amount</th>
                            <th class="p-3">Balance Due</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($invoices as $inv)
                            <tr class="hover:bg-emerald-50 transition">
                                <td class="p-3 font-bold text-emerald-800">{{ $inv->invoice_number }}</td>
                                <td class="p-3 font-semibold text-gray-900">{{ $inv->patient->full_name }}</td>
                                <td class="p-3"><span class="px-2 py-1 bg-gray-100 rounded text-xs uppercase font-bold text-gray-700">{{ $inv->invoice_type }}</span></td>
                                <td class="p-3 font-bold text-gray-900">₹{{ number_format($inv->total_amount, 2) }}</td>
                                <td class="p-3 font-bold text-emerald-700">₹{{ number_format($inv->paid_amount, 2) }}</td>
                                <td class="p-3 font-bold text-red-600">₹{{ number_format($inv->balance_due, 2) }}</td>
                                <td class="p-3">
                                    <span class="px-3 py-1 rounded text-xs font-bold uppercase
                                        {{ $inv->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($inv->status === 'partial' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $inv->status }}
                                    </span>
                                </td>
                                <td class="p-3 flex space-x-2">
                                    <a href="{{ route('billing.invoices.show', $inv->id) }}" class="px-3 py-1 bg-emerald-700 text-white rounded text-xs font-bold hover:bg-emerald-800">View / Pay</a>
                                    <a href="{{ route('billing.invoices.pdf', $inv->id) }}" class="px-3 py-1 bg-gray-200 text-gray-800 rounded text-xs font-bold hover:bg-gray-300">PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="p-8 text-center text-gray-500">No invoices found matching filter criteria.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t">
                    {{ $invoices->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
